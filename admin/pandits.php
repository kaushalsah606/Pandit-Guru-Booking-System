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

// Get all pandits
$stmt = $conn->query("SELECT * FROM pandits ORDER BY created_at DESC");
$pandits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pandits - Admin Panel</title>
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
                <li><a href="pandits.php" class="active"><i class="fas fa-user-friends"></i> Pandits</a></li>
                <li><a href="bookings.php"><i class="fas fa-calendar-check"></i> Bookings</a></li>
                <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <div class="top-bar">
                <h1>Pandits Management</h1>
                <div class="admin-info">
                    <button class="btn btn-primary btn-add" data-type="pandit">
                        <i class="fas fa-plus"></i> Add Pandit
                    </button>
                </div>
            </div>

            <div class="content-area">
                <div class="card">
                    <div class="card-header">
                        <h3>All Pandits</h3>
                    </div>
                    <div class="card-body">
                        <?php if (empty($pandits)): ?>
                            <p>No pandits found. <a href="#" class="btn-add" data-type="pandit">Add your first pandit</a></p>
                        <?php else: ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Specialization</th>
                                        <th>Experience</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pandits as $pandit): ?>
                                        <tr>
                                            <td><?php echo $pandit['id']; ?></td>
                                            <td><?php echo htmlspecialchars($pandit['name']); ?></td>
                                            <td><?php echo htmlspecialchars($pandit['phone']); ?></td>
                                            <td><?php echo htmlspecialchars($pandit['email']); ?></td>
                                            <td><?php echo htmlspecialchars(substr($pandit['specialization'], 0, 30)) . (strlen($pandit['specialization']) > 30 ? '...' : ''); ?></td>
                                            <td><?php echo $pandit['experience']; ?> years</td>
                                            <td><span class="status-badge status-<?php echo $pandit['status']; ?>"><?php echo ucfirst($pandit['status']); ?></span></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button class="btn btn-sm btn-edit" data-type="pandit" data-id="<?php echo $pandit['id']; ?>">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-delete" data-type="pandit" data-id="<?php echo $pandit['id']; ?>">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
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

    <!-- Pandit Modal -->
    <div id="panditModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add/Edit Pandit</h3>
                <span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <form id="panditForm" method="POST" action="../api/save_pandit.php">
                    <div class="form-group">
                        <label for="name">Pandit Name</label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="specialization">Specialization</label>
                        <textarea id="specialization" name="specialization" class="form-control" rows="2" placeholder="e.g., Vedic Rituals, Wedding Ceremonies, Puja Services"></textarea>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label for="experience">Experience (Years)</label>
                            <input type="number" id="experience" name="experience" class="form-control" min="0" placeholder="Enter years of experience">
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status" class="form-control">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Pandit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        // Handle form submission
        document.getElementById('panditForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const mode = this.dataset.mode || 'add';
            
            if (mode === 'edit') {
                formData.append('id', this.dataset.id);
            }
            
            fetch('../api/save_pandit.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error saving pandit: ' + (data.error || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error saving pandit. Please try again.');
            });
        });

        function closeModal() {
            document.getElementById('panditModal').style.display = 'none';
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
