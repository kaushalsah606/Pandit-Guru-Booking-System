<?php
header('Content-Type: application/json');
require_once '../config/database.php';

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    $backup_dir = '../backups/';
    if (!is_dir($backup_dir)) {
        mkdir($backup_dir, 0755, true);
    }
    
    $backup_file = $backup_dir . 'backup_' . date('Y-m-d_H-i-s') . '.sql';
    
    // Get database name from config
    $db_name = 'pandit';
    
    // Create mysqldump command
    $command = "mysqldump -h localhost -u root pandit > $backup_file";
    
    // Execute the command
    exec($command, $output, $return_var);
    
    if ($return_var === 0 && file_exists($backup_file)) {
        echo json_encode([
            'success' => true,
            'message' => 'Database backup created successfully',
            'file' => basename($backup_file)
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Failed to create database backup'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
