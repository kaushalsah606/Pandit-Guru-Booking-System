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
        
        $id = $_POST['id'] ?? null;
        $status = $_POST['status'] ?? '';
        
        if (!$id || !$status) {
            throw new Exception('Booking ID and status are required');
        }
        
        // Get current booking details
        $stmt = $conn->prepare("
            SELECT b.*, s.name as service_name, p.name as pandit_name 
            FROM bookings b 
            LEFT JOIN services s ON b.service_id = s.id 
            LEFT JOIN pandits p ON b.pandit_id = p.id 
            WHERE b.id = ?
        ");
        $stmt->execute([$id]);
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$booking) {
            throw new Exception('Booking not found');
        }
        
        // Update booking status
        $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        
        // Get SMS settings
        $stmt = $conn->prepare("SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('aakash_sms_token', 'user_sms_notifications')");
        $stmt->execute();
        $settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        
        $sms_token = $settings['aakash_sms_token'] ?? '';
        $user_notifications_enabled = ($settings['user_sms_notifications'] ?? '1') == '1';
        
        // Send SMS notification to user about status update (if enabled)
        if ($user_notifications_enabled && !empty($booking['user_phone']) && !empty($sms_token)) {
            $status_messages = [
                'confirmed' => "Dear {$booking['user_name']}, your booking has been confirmed! Service: {$booking['service_name']} on " . date('M d, Y', strtotime($booking['booking_date'])) . " at " . date('g:i A', strtotime($booking['booking_time'])) . ". Booking ID: #{$booking['id']}. Thank you!",
                'completed' => "Dear {$booking['user_name']}, your booking has been completed successfully! Thank you for choosing our services. Service: {$booking['service_name']} - Booking ID: #{$booking['id']}.",
                'cancelled' => "Dear {$booking['user_name']}, your booking has been cancelled. Service: {$booking['service_name']} on " . date('M d, Y', strtotime($booking['booking_date'])) . ". Booking ID: #{$booking['id']}. For any queries, please contact us.",
                'pending' => "Dear {$booking['user_name']}, your booking status has been updated to pending. Service: {$booking['service_name']} on " . date('M d, Y', strtotime($booking['booking_date'])) . ". Booking ID: #{$booking['id']}."
            ];
            
            $user_message = $status_messages[$status] ?? "Dear {$booking['user_name']}, your booking status has been updated to " . strtoupper($status) . ". Booking ID: #{$booking['id']}.";
            
            $userSmsResult = sendSMS($booking['user_phone'], $user_message, $sms_token);
            
            // Log SMS result
            if (!$userSmsResult['success']) {
                error_log('User SMS sending failed: ' . $userSmsResult['error']);
            }
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Booking status updated successfully'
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
