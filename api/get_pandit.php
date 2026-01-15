<?php
header('Content-Type: application/json');
require_once '../config/database.php';

if (isset($_GET['id'])) {
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        $stmt = $conn->prepare("SELECT * FROM pandits WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $pandit = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($pandit) {
            echo json_encode([
                'success' => true,
                'item' => $pandit
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'error' => 'Pandit not found'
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
        'error' => 'Pandit ID is required'
    ]);
}
?>
