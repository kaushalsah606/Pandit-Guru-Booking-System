<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';

$message = '';
$error = '';

// Handle form submission
if ($_POST) {
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        $aakash_sms_token = $_POST['aakash_sms_token'] ?? '';
        $admin_mobile_number = $_POST['admin_mobile_number'] ?? '';
        $user_sms_notifications = isset($_POST['user_sms_notifications']) ? '1' : '0';
        
        // Update or insert settings
        $stmt = $conn->prepare("
            INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) 
            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
        ");
        
        $stmt->execute(['aakash_sms_token', $aakash_sms_token]);
        $stmt->execute(['admin_mobile_number', $admin_mobile_number]);
        $stmt->execute(['user_sms_notifications', $user_sms_notifications]);
        
        $message = 'Settings updated successfully!';
        
    } catch (Exception $e) {
        $error = 'Error updating settings: ' . $e->getMessage();
    }
}

// Get current settings
$db = new Database();
$conn = $db->getConnection();

$stmt = $conn->query("SELECT setting_key, setting_value FROM settings");
$settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$aakash_sms_token = $settings['aakash_sms_token'] ?? '';
$admin_mobile_number = $settings['admin_mobile_number'] ?? '';
$user_sms_notifications = $settings['user_sms_notifications'] ?? '1';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="admin-container">
        <!-- Mobile Menu Toggle -->
        <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
            <i class="fas fa-bars"></i>
        </button>
        
        <!-- Sidebar -->
        <nav class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-om"></i> Pandit Admin</h2>
                <p>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="services.php"><i class="fas fa-list-alt"></i> Services</a></li>
                <li><a href="pandits.php"><i class="fas fa-user-friends"></i> Pandits</a></li>
                <li><a href="bookings.php"><i class="fas fa-calendar-check"></i> Bookings</a></li>
                <li><a href="settings.php" class="active"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <div class="top-bar">
                <h1>System Settings</h1>
            </div>

            <div class="content-area">
                <?php if ($message): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <!-- SMS Settings -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-sms"></i> SMS Notification Settings</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="form-group">
                                <label for="aakash_sms_token">
                                    <i class="fas fa-key"></i> Aakash SMS API Token
                                </label>
                                <input type="text" id="aakash_sms_token" name="aakash_sms_token" class="form-control" 
                                       value="<?php echo htmlspecialchars($aakash_sms_token); ?>" 
                                       placeholder="Enter your Aakash SMS API token">
                                <small class="form-text">
                                    Get your API token from <a href="https://aakashsms.com" target="_blank">Aakash SMS</a> dashboard.
                                </small>
                            </div>

                            <div class="form-group">
                                <label for="admin_mobile_number">
                                    <i class="fas fa-phone"></i> Admin Mobile Number
                                </label>
                                <input type="tel" id="admin_mobile_number" name="admin_mobile_number" class="form-control" 
                                       value="<?php echo htmlspecialchars($admin_mobile_number); ?>" 
                                       placeholder="Enter mobile number (e.g., 9876543210)">
                                <small class="form-text">
                                    This number will receive SMS notifications for new bookings and status updates.
                                </small>
                            </div>

                            <div class="form-group">
                                <label class="toggle-label">
                                    <i class="fas fa-bell"></i> User SMS Notifications
                                </label>
                                <div class="toggle-switch">
                                    <input type="checkbox" id="user_sms_notifications" name="user_sms_notifications" 
                                           <?php echo $user_sms_notifications == '1' ? 'checked' : ''; ?>>
                                    <label for="user_sms_notifications" class="slider">
                                        <span class="slider-text">
                                            <span class="on">ON</span>
                                            <span class="off">OFF</span>
                                        </span>
                                    </label>
                                </div>
                                <small class="form-text">
                                    Enable or disable SMS notifications to customers when they make bookings.
                                </small>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Settings
                            </button>
                        </form>
                    </div>
                </div>

                <!-- SMS Testing -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-paper-plane"></i> Test SMS</h3>
                    </div>
                    <div class="card-body">
                        <p>Test your SMS configuration by sending a test message.</p>
                        <button type="button" class="btn btn-secondary" onclick="testSMS()">
                            <i class="fas fa-paper-plane"></i> Send Test SMS
                        </button>
                        <div id="sms-test-result" style="margin-top: 1rem;"></div>
                    </div>
                </div>

                <!-- System Information -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-info-circle"></i> System Information</h3>
                    </div>
                    <div class="card-body">
                        <div class="detail-item">
                            <span><strong>System Version:</strong></span>
                            <span>1.0.0</span>
                        </div>
                        <div class="detail-item">
                            <span><strong>PHP Version:</strong></span>
                            <span><?php echo phpversion(); ?></span>
                        </div>
                        <div class="detail-item">
                            <span><strong>Server Time:</strong></span>
                            <span><?php echo date('Y-m-d H:i:s'); ?></span>
                        </div>
                        <div class="detail-item">
                            <span><strong>Database Status:</strong></span>
                            <span class="status-badge status-active">Connected</span>
                        </div>
                    </div>
                </div>

                <!-- Backup & Maintenance -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-database"></i> Database Management</h3>
                    </div>
                    <div class="card-body">
                        <p>Backup and restore your database.</p>
                        <div style="display: flex; gap: 1rem;">
                            <button type="button" class="btn btn-secondary" onclick="backupDatabase()">
                                <i class="fas fa-download"></i> Backup Database
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="optimizeDatabase()">
                                <i class="fas fa-wrench"></i> Optimize Database
                            </button>
                        </div>
                        <div id="database-result" style="margin-top: 1rem;"></div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        function testSMS() {
            const resultDiv = document.getElementById('sms-test-result');
            resultDiv.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending test SMS...';

            fetch('../api/test_sms.php', {
                method: 'POST'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    resultDiv.innerHTML = '<div class="alert alert-success">Test SMS sent successfully!</div>';
                } else {
                    resultDiv.innerHTML = '<div class="alert alert-danger">Error: ' + (data.error || 'Failed to send test SMS') + '</div>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                resultDiv.innerHTML = '<div class="alert alert-danger">Error sending test SMS. Please try again.</div>';
            });
        }

        function backupDatabase() {
            const resultDiv = document.getElementById('database-result');
            resultDiv.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating database backup...';

            fetch('../api/backup_database.php', {
                method: 'POST'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    resultDiv.innerHTML = '<div class="alert alert-success">Database backup created successfully!</div>';
                } else {
                    resultDiv.innerHTML = '<div class="alert alert-danger">Error: ' + (data.error || 'Failed to create backup') + '</div>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                resultDiv.innerHTML = '<div class="alert alert-danger">Error creating backup. Please try again.</div>';
            });
        }

        function optimizeDatabase() {
            const resultDiv = document.getElementById('database-result');
            resultDiv.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Optimizing database...';

            fetch('../api/optimize_database.php', {
                method: 'POST'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    resultDiv.innerHTML = '<div class="alert alert-success">Database optimized successfully!</div>';
                } else {
                    resultDiv.innerHTML = '<div class="alert alert-danger">Error: ' + (data.error || 'Failed to optimize database') + '</div>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                resultDiv.innerHTML = '<div class="alert alert-danger">Error optimizing database. Please try again.</div>';
            });
        }
        
        function toggleMobileMenu() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
        }
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.querySelector('.mobile-menu-toggle');
            
            if (!sidebar.contains(event.target) && !toggle.contains(event.target)) {
                sidebar.classList.remove('active');
            }
        });
    </script>
</body>
</html>
