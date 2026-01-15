<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';

// Get dashboard statistics
$db = new Database();
$conn = $db->getConnection();

// Get counts
$stats = [];

// Total services
$stmt = $conn->query("SELECT COUNT(*) as count FROM services");
$stats['services'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Total pandits
$stmt = $conn->query("SELECT COUNT(*) as count FROM pandits WHERE status = 'active'");
$stats['pandits'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Total bookings
$stmt = $conn->query("SELECT COUNT(*) as count FROM bookings");
$stats['total_bookings'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Pending bookings
$stmt = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'pending'");
$stats['pending_bookings'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Recent bookings
$stmt = $conn->query("
    SELECT b.*, s.name as service_name, p.name as pandit_name 
    FROM bookings b 
    LEFT JOIN services s ON b.service_id = s.id 
    LEFT JOIN pandits p ON b.pandit_id = p.id 
    ORDER BY b.created_at DESC 
    LIMIT 5
");
$recent_bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Pandit Booking System</title>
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
                <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="services.php"><i class="fas fa-list-alt"></i> Services</a></li>
                <li><a href="pandits.php"><i class="fas fa-user-friends"></i> Pandits</a></li>
                <li><a href="bookings.php"><i class="fas fa-calendar-check"></i> Bookings</a></li>
                <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <div class="top-bar">
                <h1>Dashboard</h1>
                <div class="admin-info">
                    <span>Admin Panel</span>
                </div>
            </div>

            <div class="content-area">
                <!-- Statistics Cards -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
                    <div class="card">
                        <div class="card-body" style="text-align: center;">
                            <i class="fas fa-list-alt" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                            <h2 style="color: var(--primary-color); margin-bottom: 0.5rem;"><?php echo $stats['services']; ?></h2>
                            <p style="color: var(--text-color); font-weight: 500;">Total Services</p>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-body" style="text-align: center;">
                            <i class="fas fa-user-friends" style="font-size: 3rem; color: var(--accent-color); margin-bottom: 1rem;"></i>
                            <h2 style="color: var(--accent-color); margin-bottom: 0.5rem;"><?php echo $stats['pandits']; ?></h2>
                            <p style="color: var(--text-color); font-weight: 500;">Active Pandits</p>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-body" style="text-align: center;">
                            <i class="fas fa-calendar-check" style="font-size: 3rem; color: var(--secondary-color); margin-bottom: 1rem;"></i>
                            <h2 style="color: var(--secondary-color); margin-bottom: 0.5rem;"><?php echo $stats['total_bookings']; ?></h2>
                            <p style="color: var(--text-color); font-weight: 500;">Total Bookings</p>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-body" style="text-align: center;">
                            <i class="fas fa-clock" style="font-size: 3rem; color: #e74c3c; margin-bottom: 1rem;"></i>
                            <h2 style="color: #e74c3c; margin-bottom: 0.5rem;"><?php echo $stats['pending_bookings']; ?></h2>
                            <p style="color: var(--text-color); font-weight: 500;">Pending Bookings</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Bookings -->
                <div class="card">
                    <div class="card-header">
                        <h3>Recent Bookings</h3>
                        <a href="bookings.php" class="btn btn-primary btn-sm">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recent_bookings)): ?>
                            <p>No bookings found.</p>
                        <?php else: ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Customer</th>
                                        <th>Service</th>
                                        <th>Pandit</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_bookings as $booking): ?>
                                        <tr>
                                            <td>#<?php echo $booking['id']; ?></td>
                                            <td><?php echo htmlspecialchars($booking['user_name']); ?></td>
                                            <td><?php echo htmlspecialchars($booking['service_name'] ?? 'N/A'); ?></td>
                                            <td><?php echo htmlspecialchars($booking['pandit_name'] ?? 'N/A'); ?></td>
                                            <td><?php echo date('M d, Y', strtotime($booking['booking_date'])); ?></td>
                                            <td><?php echo date('g:i A', strtotime($booking['booking_time'])); ?></td>
                                            <td><span class="status-badge status-<?php echo $booking['status']; ?>"><?php echo ucfirst($booking['status']); ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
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
