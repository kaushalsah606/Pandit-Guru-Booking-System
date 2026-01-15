<?php
session_start();
require_once '../config/database.php';

if ($_POST) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $_SESSION['error'] = 'Please enter both username and password.';
        header('Location: login.php');
        exit;
    }
    
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        $stmt = $conn->prepare("SELECT id, username, password FROM admin_users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['admin_logged_in'] = true;
            
            header('Location: dashboard.php');
            exit;
        } else {
            // More specific error message for debugging
            if (!$user) {
                $_SESSION['error'] = 'Username not found.';
            } else {
                $_SESSION['error'] = 'Invalid password.';
            }
            header('Location: login.php');
            exit;
        }
        
    } catch (Exception $e) {
        $_SESSION['error'] = 'Database error. Please try again.';
        header('Location: login.php');
        exit;
    }
} else {
    header('Location: login.php');
    exit;
}
?>
