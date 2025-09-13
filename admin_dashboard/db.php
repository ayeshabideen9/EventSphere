<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'eventsphere');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    // Create PDO connection
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", 
        DB_USER, 
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Function to get dashboard statistics
function getDashboardStats($pdo) {
    $stats = [];
    
    // Total events
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM events");
    $stats['total_events'] = $stmt->fetch()['total'];
    
    // Total users
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
    $stats['total_users'] = $stmt->fetch()['total'];
    
    // Total registrations
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM registrations");
    $stats['total_registrations'] = $stmt->fetch()['total'];
    
    // Pending events
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM events WHERE status = 'pending'");
    $stats['pending_events'] = $stmt->fetch()['total'];
    
    return $stats;
}

// Function to get recent events
function getRecentEvents($pdo, $limit = 10) {
    $stmt = $pdo->prepare("
        SELECT e.*, u.email as organizer_email 
        FROM events e 
        JOIN users u ON e.organizer_id = u.user_id 
        ORDER BY e.created_at DESC 
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

// Function to get new users
function getNewUsers($pdo, $limit = 10) {
    $stmt = $pdo->prepare("
        SELECT u.*, ud.full_name, ud.department 
        FROM users u 
        JOIN user_details ud ON u.user_id = ud.user_id 
        ORDER BY u.created_at DESC 
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

// Function to get events data for charts
function getEventsChartData($pdo) {
    $stmt = $pdo->query("
        SELECT 
            MONTH(created_at) as month,
            COUNT(*) as count 
        FROM events 
        WHERE YEAR(created_at) = YEAR(CURDATE())
        GROUP BY MONTH(created_at)
        ORDER BY month
    ");
    return $stmt->fetchAll();
}

// Function to get event status data for pie chart
function getEventStatusData($pdo) {
    $stmt = $pdo->query("
        SELECT 
            status,
            COUNT(*) as count 
        FROM events 
        GROUP BY status
    ");
    return $stmt->fetchAll();
}

// Function to get unread notifications count
function getUnreadNotificationsCount($pdo, $user_id = null) {
    if ($user_id) {
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0");
        $stmt->execute([$user_id]);
    } else {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM notifications WHERE is_read = 0");
    }
    return $stmt->fetch()['count'];
}

// Function to get recent notifications
function getRecentNotifications($pdo, $limit = 5) {
    $stmt = $pdo->prepare("
        SELECT n.*, u.email as user_email 
        FROM notifications n 
        JOIN users u ON n.user_id = u.user_id 
        ORDER BY n.created_at DESC 
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}
?>