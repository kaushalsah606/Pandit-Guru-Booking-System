<?php
header('Content-Type: application/json');
require_once '../config/database.php';

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Get all tables
    $stmt = $conn->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $optimized = [];
    
    foreach ($tables as $table) {
        $stmt = $conn->query("OPTIMIZE TABLE $table");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $optimized[] = $table . ': ' . $result['Msg_text'];
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Database optimized successfully',
        'details' => $optimized
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
