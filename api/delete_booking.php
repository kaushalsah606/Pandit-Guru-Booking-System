<?php
header('Content-Type: application/json');
require_once '../config/database.php';

// Check if user is admin (you may want to add proper admin authentication here)
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode([
        'success' => false,
        'error' => 'Unauthorized access'
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        $booking_id = $_POST['id'] ?? null;
        
        if (empty($booking_id)) {
            throw new Exception('Booking ID is required');
        }
        
        // Verify booking exists
        $stmt = $conn->prepare("SELECT id FROM bookings WHERE id = ?");
        $stmt->execute([$booking_id]);
        if (!$stmt->fetch()) {
            throw new Exception('Booking not found');
        }
        
        // Delete the booking
        $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ?");
        $stmt->execute([$booking_id]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'Booking deleted successfully'
            ]);
        } else {
            throw new Exception('Failed to delete booking');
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
        'error' => 'Invalid request method'
    ]);
}
?>
