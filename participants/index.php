
<?php
// Database configuration and connection
$servername = "127.0.0.1";
$username = "root"; // Change if needed
$password = ""; // Change if needed
$dbname = "eventsphere";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Start session
session_start();

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: ../login.php");
    exit();
}

// Check if user is logged in (simulate login for demo)
if (!isset($_SESSION['user_id'])) {
    // For demo purposes, we'll set the user to Jane Student (user_id = 3)
    $_SESSION['user_id'] = 3;
    $_SESSION['user_name'] = "Jane Student";
    $_SESSION['user_role'] = "participant";
}

$user_id = (int)$_SESSION['user_id'];

// Get user details using prepared statement
$user_query = "SELECT u.*, ud.* FROM users u 
               JOIN user_details ud ON u.user_id = ud.user_id 
               WHERE u.user_id = ?";
$user_stmt = $conn->prepare($user_query);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user_details = $user_result->fetch_assoc();
$user_stmt->close();

// Get registered events using prepared statement
$events_query = "SELECT e.*, r.status, r.registered_on 
                 FROM events e 
                 JOIN registrations r ON e.event_id = r.event_id 
                 WHERE r.student_id = ? 
                 ORDER BY e.event_date DESC";
$events_stmt = $conn->prepare($events_query);
$events_stmt->bind_param("i", $user_id);
$events_stmt->execute();
$events_result = $events_stmt->get_result();
$registered_events = [];
while ($row = $events_result->fetch_assoc()) {
    $registered_events[] = $row;
}
$events_stmt->close();

// Get attendance records using prepared statement
$attendance_query = "SELECT a.*, e.title, e.event_date 
                     FROM attendance a 
                     JOIN events e ON a.event_id = e.event_id 
                     WHERE a.student_id = ? 
                     ORDER BY e.event_date DESC";
$attendance_stmt = $conn->prepare($attendance_query);
$attendance_stmt->bind_param("i", $user_id);
$attendance_stmt->execute();
$attendance_result = $attendance_stmt->get_result();
$attendance_records = [];
while ($row = $attendance_result->fetch_assoc()) {
    $attendance_records[] = $row;
}
$attendance_stmt->close();

// Get notifications using prepared statement
$notifications_query = "SELECT * FROM notifications 
                        WHERE user_id = ? 
                        ORDER BY created_at DESC 
                        LIMIT 5";
$notifications_stmt = $conn->prepare($notifications_query);
$notifications_stmt->bind_param("i", $user_id);
$notifications_stmt->execute();
$notifications_result = $notifications_stmt->get_result();
$notifications = [];
while ($row = $notifications_result->fetch_assoc()) {
    $notifications[] = $row;
}
$notifications_stmt->close();

// Calculate statistics
$registered_count = count($registered_events);
$attended_count = 0;
$upcoming_count = 0;
$current_date = date('Y-m-d');

foreach ($registered_events as $event) {
    $event_date = $event['event_date'];
    if ($event_date > $current_date) {
        $upcoming_count++;
    }
}

foreach ($attendance_records as $record) {
    if ($record['attended']) {
        $attended_count++;
    }
}

// Get pending feedback count using prepared statement
?>

<?php
         include("sidebar.php");
        include('header.php');
       ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventSphere - Participant Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        
    </style>
    <style>
        :root {
            --primary: #4e73df;
            --secondary: #6f42c1;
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
        
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--primary) 10%, var(--secondary) 100%);
            color: white;
            position: fixed;
            z-index: 100;
            width: 224px;
        }
        
        .sidebar .nav-item {
            margin-bottom: 0.25rem;
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 1rem;
        }
        
        .sidebar .nav-link:hover {
            color: white;
        }
        
        .sidebar .nav-link.active {
            font-weight: bold;
            color: white;
            background: rgba(255, 255, 255, 0.1);
            border-left: 4px solid white;
        }
        
        .sidebar-heading {
            padding: 1.5rem 1rem 0.5rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.4);
        }
        
        #content-wrapper {
            margin-left: 224px;
            width: calc(100% - 224px);
        }
        
        .topbar {
            height: 4.375rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }
        
        .card {
            border: none;
            border-radius: 0.35rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
        }
        
        .card .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
        }
        
        .stat-card {
            border-left: 4px solid;
        }
        
        .stat-card.primary {
            border-left-color: var(--primary);
        }
        
        .stat-card.success {
            border-left-color: var(--success);
        }
        
        .stat-card.info {
            border-left-color: var(--info);
        }
        
        .stat-card.warning {
            border-left-color: var(--warning);
        }
        
        .event-card {
            transition: transform 0.2s;
        }
        
        .event-card:hover {
            transform: translateY(-5px);
        }
        
        .badge-attended {
            background-color: var(--success);
        }
        
        .badge-missed {
            background-color: var(--danger);
        }
        
        .badge-upcoming {
            background-color: var(--info);
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: var(--danger);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .profile-image {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }
            
            #content-wrapper {
                margin-left: 0;
                width: 100%;
            }
        }
        
        .star-rating {
            direction: rtl;
            display: inline-block;
        }
        
        .star-rating input[type=radio] {
            display: none;
        }
        
        .star-rating label {
            color: #ccc;
            cursor: pointer;
            font-size: 1.5rem;
            padding: 0 3px;
        }
        
        .star-rating input[type=radio]:checked ~ label {
            color: #f6c23e;
        }
        
        .star-rating label:hover,
        .star-rating label:hover ~ label {
            color: #f6c23e;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper">
        <!-- Topbar -->
        

        <!-- Main Content -->
        <div class="container-fluid">
            <!-- Display messages -->
            <?php if (isset($success_message)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($success_message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($error_message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4" id="dashboard">
                <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
                <a href="#events" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                    <i class="fas fa-calendar-plus fa-sm text-white-50"></i> Browse Events
                </a>
            </div>

            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card primary h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Registered Events</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $registered_count; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card success h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Attended Events</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $attended_count; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-user-check fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card info h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Upcoming Events</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $upcoming_count; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card warning h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Pending Feedback</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $pending_feedback; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-star-half-alt fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Row -->
            <div class="row">
                <!-- Upcoming Events -->
                <div class="col-lg-6 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Upcoming Events</h6>
                        </div>
                        <div class="card-body">
                            <?php if ($upcoming_count > 0): ?>
                                <?php foreach ($registered_events as $event): ?>
                                    <?php if ($event['event_date'] > $current_date): ?>
                                        <div class="card event-card mb-3">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between">
                                                    <h5 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h5>
                                                    <span class="badge bg-info text-white">Upcoming</span>
                                                </div>
                                                <p class="card-text mb-1"><i class="fas fa-calendar-day me-2"></i><?php echo date('F j, Y', strtotime($event['event_date'])); ?></p>
                                                <p class="card-text mb-1"><i class="fas fa-clock me-2"></i><?php echo date('g:i A', strtotime($event['event_time'])); ?></p>
                                                <p class="card-text"><i class="fas fa-map-marker-alt me-2"></i><?php echo htmlspecialchars($event['venue']); ?></p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <span class="badge bg-primary"><?php echo htmlspecialchars($event['category']); ?></span>
                                                    </div>
                                                    <a href="#" class="btn btn-sm btn-outline-primary">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-center text-muted">No upcoming events</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Recent Attendance -->
                <div class="col-lg-6 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Recent Attendance</h6>
                        </div>
                        <div class="card-body">
                            <?php if ($attended_count > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Event</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $count = 0;
                                            foreach ($attendance_records as $record): 
                                                if ($record['attended'] && $count < 5): 
                                                    $count++;
                                            ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($record['title']); ?></td>
                                                    <td><?php echo date('M j, Y', strtotime($record['event_date'])); ?></td>
                                                    <td><span class="badge bg-success">Attended</span></td>
                                                </tr>
                                            <?php 
                                                endif;
                                            endforeach; 
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <p class="text-center text-muted">No attendance records yet</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notifications Section -->
            <div class="row">
                <div class="col-lg-12 mb-4">
                    <div class="card shadow">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Recent Notifications</h6>
                        </div>
                        <div class="card-body">
                            <?php if (count($notifications) > 0): ?>
                                <div class="list-group">
                                    <?php foreach ($notifications as $notification): ?>
                                        <a href="#" class="list-group-item list-group-item-action <?php echo !$notification['is_read'] ? 'bg-light' : ''; ?>">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h6 class="mb-1"><?php echo htmlspecialchars($notification['title']); ?></h6>
                                                <small class="text-muted"><?php echo date('M j, Y', strtotime($notification['created_at'])); ?></small>
                                            </div>
                                            <p class="mb-1"><?php echo htmlspecialchars($notification['message']); ?></p>
                                            <small class="text-muted"><?php echo ucfirst($notification['type']); ?></small>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <p class="text-center text-muted">No notifications</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Section -->
            <div class="row" id="profile">
                <div class="col-lg-12 mb-4">
                    <div class="card shadow">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Profile Information</h6>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="full_name" class="form-label">Full Name</label>
                                        <input type="text" class="form-control" id="full_name" name="full_name" value="<?php echo htmlspecialchars($user_details['full_name']); ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" value="<?php echo htmlspecialchars($user_details['email']); ?>" disabled>
                                        <small class="text-muted">Email cannot be changed</small>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="mobile" class="form-label">Mobile</label>
                                        <input type="text" class="form-control" id="mobile" name="mobile" value="<?php echo htmlspecialchars($user_details['mobile']); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="department" class="form-label">Department</label>
                                        <input type="text" class="form-control" id="department" name="department" value="<?php echo htmlspecialchars($user_details['department']); ?>">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="enrollment_no" class="form-label">Enrollment Number</label>
                                        <input type="text" class="form-control" id="enrollment_no" name="enrollment_no" value="<?php echo htmlspecialchars($user_details['enrollment_no']); ?>">
                                    </div>
                                </div>
                                <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Feedback Section -->
            <!-- Feedback Section -->
             <?php
// Add this query after the existing queries to get events eligible for feedback
$feedback_events_query = "SELECT DISTINCT e.*, r.status, r.registered_on 
                          FROM events e 
                          JOIN registrations r ON e.event_id = r.event_id 
                          LEFT JOIN feedback f ON e.event_id = f.event_id AND f.student_id = ?
                          WHERE r.student_id = ? 
                          AND e.event_date < CURDATE() 
                          AND r.status = 'confirmed'
                          AND f.feedback_id IS NULL
                          ORDER BY e.event_date DESC";

$feedback_events_stmt = $conn->prepare($feedback_events_query);
$feedback_events_stmt->bind_param("ii", $user_id, $user_id);
$feedback_events_stmt->execute();
$feedback_events_result = $feedback_events_stmt->get_result();
$feedback_eligible_events = [];
while ($row = $feedback_events_result->fetch_assoc()) {
    $feedback_eligible_events[] = $row;
}
$feedback_events_stmt->close();
?>
<div class="row" id="feedback">
    <div class="col-lg-12 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Submit Feedback</h6>
            </div>
            <div class="card-body">
                <?php if (count($feedback_eligible_events) > 0): ?>
                    <form method="POST" action="">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="event_id" class="form-label">Select Event</label>
                                <select class="form-select" id="event_id" name="event_id" required>
                                    <option value="">Choose an event...</option>
                                    <?php foreach ($feedback_eligible_events as $event): ?>
                                        <option value="<?php echo $event['event_id']; ?>">
                                            <?php echo htmlspecialchars($event['title']); ?> 
                                            (<?php echo date('M j, Y', strtotime($event['event_date'])); ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="form-label">Overall Rating</label>
                                <div class="star-rating">
                                    <input type="radio" id="star5" name="rating" value="5" required>
                                    <label for="star5" title="5 stars"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="star4" name="rating" value="4">
                                    <label for="star4" title="4 stars"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="star3" name="rating" value="3">
                                    <label for="star3" title="3 stars"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="star2" name="rating" value="2">
                                    <label for="star2" title="2 stars"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="star1" name="rating" value="1">
                                    <label for="star1" title="1 star"><i class="fas fa-star"></i></label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Venue Rating</label>
                                <div class="star-rating">
                                    <input type="radio" id="venue_star5" name="venue_rating" value="5" required>
                                    <label for="venue_star5" title="5 stars"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="venue_star4" name="venue_rating" value="4">
                                    <label for="venue_star4" title="4 stars"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="venue_star3" name="venue_rating" value="3">
                                    <label for="venue_star3" title="3 stars"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="venue_star2" name="venue_rating" value="2">
                                    <label for="venue_star2" title="2 stars"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="venue_star1" name="venue_rating" value="1">
                                    <label for="venue_star1" title="1 star"><i class="fas fa-star"></i></label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Coordination Rating</label>
                                <div class="star-rating">
                                    <input type="radio" id="coordination_star5" name="coordination_rating" value="5" required>
                                    <label for="coordination_star5" title="5 stars"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="coordination_star4" name="coordination_rating" value="4">
                                    <label for="coordination_star4" title="4 stars"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="coordination_star3" name="coordination_rating" value="3">
                                    <label for="coordination_star3" title="3 stars"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="coordination_star2" name="coordination_rating" value="2">
                                    <label for="coordination_star2" title="2 stars"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="coordination_star1" name="coordination_rating" value="1">
                                    <label for="coordination_star1" title="1 star"><i class="fas fa-star"></i></label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Technical Rating</label>
                                <div class="star-rating">
                                    <input type="radio" id="technical_star5" name="technical_rating" value="5" required>
                                    <label for="technical_star5" title="5 stars"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="technical_star4" name="technical_rating" value="4">
                                    <label for="technical_star4" title="4 stars"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="technical_star3" name="technical_rating" value="3">
                                    <label for="technical_star3" title="3 stars"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="technical_star2" name="technical_rating" value="2">
                                    <label for="technical_star2" title="2 stars"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="technical_star1" name="technical_rating" value="1">
                                    <label for="technical_star1" title="1 star"><i class="fas fa-star"></i></label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Hospitality Rating</label>
                                <div class="star-rating">
                                    <input type="radio" id="hospitality_star5" name="hospitality_rating" value="5" required>
                                    <label for="hospitality_star5" title="5 stars"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="hospitality_star4" name="hospitality_rating" value="4">
                                    <label for="hospitality_star4" title="4 stars"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="hospitality_star3" name="hospitality_rating" value="3">
                                    <label for="hospitality_star3" title="3 stars"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="hospitality_star2" name="hospitality_rating" value="2">
                                    <label for="hospitality_star2" title="2 stars"><i class="fas fa-star"></i></label>
                                    <input type="radio" id="hospitality_star1" name="hospitality_rating" value="1">
                                    <label for="hospitality_star1" title="1 star"><i class="fas fa-star"></i></label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="comments" class="form-label">Comments</label>
                            <textarea class="form-control" id="comments" name="comments" rows="3" required></textarea>
                        </div>
                        <button type="submit" name="submit_feedback" class="btn btn-primary">Submit Feedback</button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        No events available for feedback at the moment. You can only provide feedback for events you attended that haven't received feedback yet.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Dashboard functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle sidebar on mobile
            const sidebarToggle = document.getElementById('sidebarToggle');
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function() {
                    document.querySelector('.sidebar').classList.toggle('active');
                    document.getElementById('content-wrapper').classList.toggle('active');
                });
            }
            
            // Mark notifications as read
            const notificationItems = document.querySelectorAll('.list-group-item');
            notificationItems.forEach(item => {
                item.addEventListener('click', function() {
                    this.classList.remove('bg-light');
                });
            });

            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth'
                        });
                    }
                });
            });

            // Auto-dismiss alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
</body>
</html>
<?php
// Close database connection
$conn->close();
?>