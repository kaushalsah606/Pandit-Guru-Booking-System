<?php
header('Content-Type: application/json');
require_once '../config/database.php';

if (isset($_GET['id'])) {
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        $stmt = $conn->prepare("
            SELECT b.*, s.name as service_name, p.name as pandit_name 
            FROM bookings b 
            LEFT JOIN services s ON b.service_id = s.id 
            LEFT JOIN pandits p ON b.pandit_id = p.id 
            WHERE b.id = ?
        ");
        $stmt->execute([$_GET['id']]);
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($booking) {
            echo json_encode([
                'success' => true,
                'booking' => $booking
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'error' => 'Booking not found'
            ]);
        }
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'error' => 'Booking ID is required'
    ]);
}
?>
