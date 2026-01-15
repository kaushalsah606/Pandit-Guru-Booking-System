<?php
header('Content-Type: application/json');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        $id = $_POST['id'] ?? null;
        $name = $_POST['name'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $email = $_POST['email'] ?? '';
        $address = $_POST['address'] ?? '';
        $specialization = $_POST['specialization'] ?? '';
        $experience = $_POST['experience'] ?? 0;
        $status = $_POST['status'] ?? 'active';
        
        if (empty($name)) {
            throw new Exception('Pandit name is required');
        }
        
        if ($id) {
            // Update existing pandit
            $stmt = $conn->prepare("UPDATE pandits SET name = ?, phone = ?, email = ?, address = ?, specialization = ?, experience = ?, status = ? WHERE id = ?");
            $stmt->execute([$name, $phone, $email, $address, $specialization, $experience, $status, $id]);
        } else {
            // Create new pandit
            $stmt = $conn->prepare("INSERT INTO pandits (name, phone, email, address, specialization, experience, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $phone, $email, $address, $specialization, $experience, $status]);
        }
        
        echo json_encode([
            'success' => true,
            'message' => $id ? 'Pandit updated successfully' : 'Pandit created successfully'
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
