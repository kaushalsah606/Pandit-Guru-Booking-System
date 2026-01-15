<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';

$db = new Database();
$conn = $db->getConnection();

// Get all bookings with service and pandit details
$stmt = $conn->query("
    SELECT b.*, s.name as service_name, p.name as pandit_name 
    FROM bookings b 
    LEFT JOIN services s ON b.service_id = s.id 
    LEFT JOIN pandits p ON b.pandit_id = p.id 
    ORDER BY b.created_at DESC
");
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings - Admin Panel</title>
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
                <li><a href="bookings.php" class="active"><i class="fas fa-calendar-check"></i> Bookings</a></li>
                <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <div class="top-bar">
                <h1>Bookings Management</h1>
                <div class="admin-info">
                    <span><?php echo count($bookings); ?> Total Bookings</span>
                </div>
            </div>

            <div class="content-area">
                <div class="card">
                    <div class="card-header">
                        <h3>All Bookings</h3>
                    </div>
                    <div class="card-body">
                        <?php if (empty($bookings)): ?>
                            <p>No bookings found.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Customer</th>
                                            <th>Phone</th>
                                            <th>Service</th>
                                            <th>Pandit</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                <tbody>
                                    <?php foreach ($bookings as $booking): ?>
                                        <tr>
                                            <td>#<?php echo $booking['id']; ?></td>
                                            <td><?php echo htmlspecialchars($booking['user_name']); ?></td>
                                            <td><?php echo htmlspecialchars($booking['user_phone']); ?></td>
                                            <td><?php echo htmlspecialchars($booking['service_name'] ?? 'N/A'); ?></td>
                                            <td><?php echo htmlspecialchars($booking['pandit_name'] ?? 'N/A'); ?></td>
                                            <td><?php echo date('M d, Y', strtotime($booking['booking_date'])); ?></td>
                                            <td><?php echo date('g:i A', strtotime($booking['booking_time'])); ?></td>
                                            <td><span class="status-badge status-<?php echo $booking['status']; ?>"><?php echo ucfirst($booking['status']); ?></span></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button class="btn btn-sm btn-edit" onclick="viewBooking(<?php echo $booking['id']; ?>)" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <select class="form-control" style="width: auto; display: inline-block;" onchange="updateBookingStatus(<?php echo $booking['id']; ?>, this.value)">
                                                        <option value="pending" <?php echo $booking['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                        <option value="confirmed" <?php echo $booking['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                                        <option value="completed" <?php echo $booking['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                        <option value="cancelled" <?php echo $booking['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                    </select>
                                                    <button class="btn btn-sm btn-delete" onclick="deleteBooking(<?php echo $booking['id']; ?>)" title="Delete Booking">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Booking Details Modal -->
    <div id="bookingModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Booking Details</h3>
                <span class="close">&times;</span>
            </div>
            <div class="modal-body" id="bookingDetails">
                <!-- Booking details will be loaded here -->
            </div>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        function viewBooking(bookingId) {
            fetch(`../api/get_booking.php?id=${bookingId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const booking = data.booking;
                        document.getElementById('bookingDetails').innerHTML = `
                            <div class="booking-details">
                                <div class="detail-item">
                                    <span><strong>Booking ID:</strong></span>
                                    <span>#${booking.id}</span>
                                </div>
                                <div class="detail-item">
                                    <span><strong>Customer Name:</strong></span>
                                    <span>${booking.user_name}</span>
                                </div>
                                <div class="detail-item">
                                    <span><strong>Phone:</strong></span>
                                    <span>${booking.user_phone}</span>
                                </div>
                                <div class="detail-item">
                                    <span><strong>Address:</strong></span>
                                    <span>${booking.user_address}</span>
                                </div>
                                <div class="detail-item">
                                    <span><strong>Service:</strong></span>
                                    <span>${booking.service_name}</span>
                                </div>
                                <div class="detail-item">
                                    <span><strong>Pandit:</strong></span>
                                    <span>${booking.pandit_name}</span>
                                </div>
                                <div class="detail-item">
                                    <span><strong>Date:</strong></span>
                                    <span>${new Date(booking.booking_date).toLocaleDateString('en-IN', {
                                        year: 'numeric', month: 'long', day: 'numeric'
                                    })}</span>
                                </div>
                                <div class="detail-item">
                                    <span><strong>Time:</strong></span>
                                    <span>${new Date('2000-01-01 ' + booking.booking_time).toLocaleTimeString('en-IN', {
                                        hour: 'numeric', minute: '2-digit', hour12: true
                                    })}</span>
                                </div>
                                <div class="detail-item">
                                    <span><strong>Status:</strong></span>
                                    <span><span class="status-badge status-${booking.status}">${booking.status.charAt(0).toUpperCase() + booking.status.slice(1)}</span></span>
                                </div>
                                <div class="detail-item">
                                    <span><strong>Notes:</strong></span>
                                    <span>${booking.notes || 'None'}</span>
                                </div>
                                <div class="detail-item">
                                    <span><strong>Booked On:</strong></span>
                                    <span>${new Date(booking.created_at).toLocaleDateString('en-IN', {
                                        year: 'numeric', month: 'short', day: 'numeric', 
                                        hour: 'numeric', minute: '2-digit'
                                    })}</span>
                                </div>
                            </div>
                        `;
                        document.getElementById('bookingModal').style.display = 'block';
                    } else {
                        alert('Error loading booking details');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading booking details');
                });
        }

        function updateBookingStatus(bookingId, status) {
            if (confirm(`Are you sure you want to change the booking status to "${status}"?`)) {
                const formData = new FormData();
                formData.append('id', bookingId);
                formData.append('status', status);

                fetch('../api/update_booking_status.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error updating booking status: ' + (data.error || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error updating booking status. Please try again.');
                });
            }
        }

        function deleteBooking(bookingId) {
            const formData = new FormData();
            formData.append('id', bookingId);

            fetch('../api/delete_booking.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error deleting booking: ' + (data.error || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error deleting booking. Please try again.');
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

        // Close modal when clicking outside
        document.getElementById('bookingModal').addEventListener('click', function(e) {
            if (e.target === this) {
                this.style.display = 'none';
            }
        });

        // Close modal when clicking close button
        document.querySelector('.close').addEventListener('click', function() {
            document.getElementById('bookingModal').style.display = 'none';
        });
    </script>
</body>
</html>
