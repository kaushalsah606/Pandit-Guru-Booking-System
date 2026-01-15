<?php
header('Content-Type: application/json');
require_once '../config/database.php';

// Function to send SMS using Aakash SMS API v4
function sendSMS($mobile, $message, $api_token) {
    if (empty($api_token)) {
        return ['success' => false, 'error' => 'No SMS API token configured'];
    }
    
    if (empty($mobile)) {
        return ['success' => false, 'error' => 'Mobile number is required'];
    }
    
    // Use v4 API endpoint
    $url = "https://sms.aakashsms.com/sms/v4/send-user";
    
    // Prepare data for v4 API (JSON format with arrays)
    $data = [
        'to' => [$mobile],
        'text' => [$message]
    ];
    
    // Headers for v4 API
    $headers = [
        'Content-Type: application/json',
        'auth-token: ' . $api_token
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        return ['success' => false, 'error' => 'Network error: ' . $error];
    }
    
    if ($httpCode !== 200) {
        return ['success' => false, 'error' => 'HTTP Error: ' . $httpCode . ' - ' . $response];
    }
    
    // Parse JSON response
    $responseData = json_decode($response, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        return ['success' => false, 'error' => 'Invalid JSON response: ' . $response];
    }
    
    // Check if there are any responses and if successful
    if (isset($responseData['responses']) && !empty($responseData['responses'])) {
        $firstResponse = $responseData['responses'][0];
        if (!$firstResponse['error'] && !empty($firstResponse['data']['valid'])) {
            return ['success' => true, 'response' => $response, 'data' => $responseData];
        } else {
            $errorMsg = $firstResponse['message'] ?? 'Unknown SMS error';
            return ['success' => false, 'error' => 'SMS API Error: ' . $errorMsg];
        }
    }
    
    // Check for direct error response
    if (isset($responseData['error']) && $responseData['error'] === true) {
        $errorMsg = $responseData['message'] ?? 'Unknown error from SMS API';
        return ['success' => false, 'error' => 'SMS API Error: ' . $errorMsg];
    }
    
    return ['success' => true, 'response' => $response, 'data' => $responseData];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        // Get form data
        $service_id = $_POST['service_id'] ?? null;
        $pandit_id = $_POST['pandit_id'] ?? null;
        $user_name = $_POST['user_name'] ?? '';
        $user_phone = $_POST['user_phone'] ?? '';
        $user_address = $_POST['user_address'] ?? '';
        $booking_date = $_POST['booking_date'] ?? '';
        $booking_time = $_POST['booking_time'] ?? '';
        $notes = $_POST['notes'] ?? '';
        
        // Validate required fields
        if (empty($service_id) || empty($pandit_id) || empty($user_name) || empty($user_phone) || empty($booking_date) || empty($booking_time)) {
            throw new Exception('All required fields must be filled');
        }
        
        // Validate service exists
        $stmt = $conn->prepare("SELECT id FROM services WHERE id = ?");
        $stmt->execute([$service_id]);
        if (!$stmt->fetch()) {
            throw new Exception('Selected service not found');
        }
        
        // Validate pandit exists and is active
        $stmt = $conn->prepare("SELECT id FROM pandits WHERE id = ? AND status = 'active'");
        $stmt->execute([$pandit_id]);
        if (!$stmt->fetch()) {
            throw new Exception('Selected pandit not available');
        }
        
        // Validate date is not in the past
        if (strtotime($booking_date) < strtotime(date('Y-m-d'))) {
            throw new Exception('Booking date cannot be in the past');
        }
        
        // Insert booking
        $stmt = $conn->prepare("
            INSERT INTO bookings (service_id, pandit_id, user_name, user_phone, user_address, booking_date, booking_time, notes, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')
        ");
        
        $stmt->execute([$service_id, $pandit_id, $user_name, $user_phone, $user_address, $booking_date, $booking_time, $notes]);
        $booking_id = $conn->lastInsertId();
        
        // Get booking details for response and SMS
        $stmt = $conn->prepare("
            SELECT b.*, s.name as service_name, p.name as pandit_name 
            FROM bookings b 
            LEFT JOIN services s ON b.service_id = s.id 
            LEFT JOIN pandits p ON b.pandit_id = p.id 
            WHERE b.id = ?
        ");
        $stmt->execute([$booking_id]);
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Get SMS settings
        $stmt = $conn->prepare("SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('aakash_sms_token', 'admin_mobile_number', 'user_sms_notifications')");
        $stmt->execute();
        $settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        
        $sms_token = $settings['aakash_sms_token'] ?? '';
        $admin_mobile = $settings['admin_mobile_number'] ?? '';
        $user_notifications_enabled = ($settings['user_sms_notifications'] ?? '1') == '1';
        
        // Send SMS notification to admin
        if (!empty($admin_mobile) && !empty($sms_token)) {
            $admin_message = "New Booking: {$booking['service_name']} by {$user_name} on " . date('M d, Y', strtotime($booking_date)) . " at " . date('g:i A', strtotime($booking_time)) . ". Booking ID: #{$booking_id}";
            $adminSmsResult = sendSMS($admin_mobile, $admin_message, $sms_token);
            
            // Log SMS result (optional - could be stored in database for debugging)
            if (!$adminSmsResult['success']) {
                error_log('Admin SMS sending failed: ' . $adminSmsResult['error']);
            }
        }
        
        // Send SMS notification to user (only if enabled)
        if ($user_notifications_enabled && !empty($user_phone) && !empty($sms_token)) {
            $user_message = "Dear {$user_name}, your booking has been placed successfully! Service: {$booking['service_name']} on " . date('M d, Y', strtotime($booking_date)) . " at " . date('g:i A', strtotime($booking_time)) . ". Booking ID: #{$booking_id}. We will contact you soon.";
            $userSmsResult = sendSMS($user_phone, $user_message, $sms_token);
            
            // Log SMS result
            if (!$userSmsResult['success']) {
                error_log('User SMS sending failed: ' . $userSmsResult['error']);
            }
        }
        
        echo json_encode([
            'success' => true,
            'booking' => $booking,
            'message' => 'Booking created successfully'
        ]);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'error' => 'Invalid request method'
    ]);
}
?>
