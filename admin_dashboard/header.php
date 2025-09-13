<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Function to get current page name
function getCurrentPage() {
    return basename($_SERVER['PHP_SELF'], '.php');
}

// Function to check if menu item is active
function isActive($page) {
    return getCurrentPage() === $page ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventSphere - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #4e73df;
            --secondary: #858796;
            --success: #1cc88a;
            --info: #36b9cc;
            --warning: #f6c23e;
            --danger: #e74a3b;
            --light: #f8f9fc;
            --dark: #5a5c69;
        }
        
        body {
            background-color: #f8f9fc;
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        #wrapper {
            display: flex;
        }
        
        #sidebar {
            min-width: 250px;
            max-width: 250px;
            background: var(--primary);
            color: #fff;
            transition: all 0.3s;
            min-height: 100vh;
        }
        
        #sidebar.active {
            margin-left: -250px;
        }
        
        #sidebar .sidebar-header {
            padding: 20px;
            background: var(--primary);
        }
        
        #sidebar ul.components {
            padding: 20px 0;
        }
        
        #sidebar ul li a {
            padding: 10px 15px;
            display: block;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        #sidebar ul li a:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.1);
        }
        
        #sidebar ul li.active > a {
            color: #fff;
            background: rgba(255, 255, 255, 0.2);
        }
        
        #content {
            width: 100%;
            padding: 20px;
            min-height: 100vh;
            transition: all 0.3s;
        }
        
        .navbar {
            background: #fff;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }
        
        .card {
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            border: none;
            margin-bottom: 1.5rem;
        }
        
        .card-header {
            background: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
        }
        
        .dashboard-card {
            border-left: 4px solid;
            transition: transform 0.2s;
        }
        
        .dashboard-card:hover {
            transform: translateY(-5px);
        }
        
        .card-primary { border-left-color: var(--primary); }
        .card-success { border-left-color: var(--success); }
        .card-info { border-left-color: var(--info); }
        .card-warning { border-left-color: var(--warning); }
        
        .stat-number {
            font-size: 1.5rem;
            font-weight: bold;
        }
        
        .small-chart {
            height: 60px;
            width: 100%;
        }
        
        .table-responsive {
            max-height: 400px;
        }
        
        .badge-pending { background-color: var(--warning); }
        .badge-approved { background-color: var(--success); }
        .badge-rejected { background-color: var(--danger); }
        .badge-cancelled { background-color: var(--secondary); }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            padding: 5px 8px;
            border-radius: 50%;
            background: var(--danger);
            color: white;
            font-size: 0.7rem;
        }

        @media (max-width: 768px) {
            #sidebar {
                margin-left: -250px;
            }
            #sidebar.active {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div id="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <h3>EventSphere</h3>
                <strong>ES</strong>
            </div>
            
            <ul class="list-unstyled components">
                <li class="<?= isActive('dashboard') ?>">
                    <a href="index.php">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    </a>
                </li>
                <li class="<?= isActive('users') ?>">
                    <a href="add_organizer.php">
                        <i class="fas fa-users me-2"></i> Add Organizer
                    </a>
                </li>
                <li class="<?= isActive('users') ?>">
                    <a href="participants.php">
                        <i class="fas fa-users me-2"></i> All Participants
                    </a>
                </li>
                <li class="<?= isActive('events') ?>">
                    <a href="all_organizers.php">
                        <i class="fas fa-calendar-alt me-2"></i> All Organizers
                    </a>
                </li>
                <li class="<?= isActive('registrations') ?>">
                    <a href="approvals.php">
                        <i class="fas fa-clipboard-list me-2"></i> All Events
                    </a>
                </li>
                <li class="<?= isActive('attendance') ?>">
                    <a href="feedbacks.php">
                        <i class="fas fa-check-circle me-2"></i> Feedback
                    </a>
                </li>
                <li class="<?= isActive('payments') ?>">
                    <a href="add_annoucements.php">
                        <i class="fas fa-money-bill-wave me-2"></i> Add Announcement
                    </a>
                </li>
                <li class="<?= isActive('media') ?>">
                    <a href="media.php">
                        <i class="fas fa-images me-2"></i> Media Gallery
                    </a>
                </li>
                <li class="<?= isActive('notifications') ?>">
                    <a href="admin_reset_requests.php">
                        <i class="fas fa-bell me-2"></i> Forget Password APV
                    </a>
                </li>
                <li>
                    <a href="logout.php">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Content -->
        <div id="content">
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4 rounded">
                <div class="container-fluid">
                    <button type="button" id="sidebarCollapse" class="btn btn-primary">
                        <i class="fas fa-bars"></i>
                    </button>
                    
                    <div class="d-flex align-items-center">
                        <?php
                        // Get notification count if database connection exists
                        $notification_count = 0;
                        if (isset($pdo)) {
                            $notification_count = getUnreadNotificationsCount($pdo);
                        }
                        ?>
                        <div class="dropdown me-3 position-relative">
                            <button class="btn btn-primary dropdown-toggle" type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-bell"></i>
                                <?php if ($notification_count > 0): ?>
                                    <span class="notification-badge"><?= $notification_count ?></span>
                                <?php endif; ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdown">
                                <?php if (isset($pdo)): 
                                    $recent_notifications = getRecentNotifications($pdo, 3);
                                    foreach ($recent_notifications as $notification): ?>
                                    <li><a class="dropdown-item" href="notifications.php"><?= htmlspecialchars($notification['title']) ?></a></li>
                                <?php endforeach; 
                                else: ?>
                                    <li><a class="dropdown-item" href="#">New event approval request</a></li>
                                    <li><a class="dropdown-item" href="#">5 new registrations</a></li>
                                    <li><a class="dropdown-item" href="#">System update available</a></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        
                        <div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle me-1"></i> 
                                <?= isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'Admin User' ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                                <li><a class="dropdown-item" href="settings.php">Settings</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>