<?php
session_start();
include("header.php");
include "../db.php";

// Fetch only organizers
$sql = "SELECT user_id, email, role, status, created_at, updated_at 
        FROM users 
        WHERE role='organizer'
        ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = (int) $_POST['user_id'];

    if (isset($_POST['toggle_status'])) {
        $new_status = $_POST['toggle_status'] === 'active' ? 'inactive' : 'active';
        $update_sql = "UPDATE users SET status='$new_status' WHERE user_id=$user_id";
        mysqli_query($conn, $update_sql);
    }

    header("Location: organizers.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Organizers Dashboard</title>
    <style>
        /* Scoped styles for organizers page only */
        .organizers-container {
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
        }
        
        .organizers-title {
            text-align: center;
            color: #333;
            font-size: 24px;
            margin-bottom: 30px;
            font-weight: 600;
        }
        
        .organizers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .organizer-card {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
        }
        
        .organizer-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #007bff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            color: white;
            margin: 0 auto 15px auto;
        }
        
        .organizer-email {
            font-size: 16px;
            font-weight: 500;
            color: #333;
            margin-bottom: 8px;
        }
        
        .organizer-info {
            font-size: 14px;
            color: #666;
            margin: 4px 0;
        }
        
        .organizer-actions {
            margin-top: 15px;
        }
        
        .organizer-btn {
            padding: 8px 16px;
            font-size: 14px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            color: white;
            transition: background-color 0.2s;
        }
        
        .organizer-btn-suspend {
            background: #dc3545;
        }
        
        .organizer-btn-suspend:hover {
            background: #c82333;
        }
        
        .organizer-btn-activate {
            background: #28a745;
        }
        
        .organizer-btn-activate:hover {
            background: #218838;
        }
        
        .no-organizers {
            text-align: center;
            color: #666;
            font-size: 16px;
            padding: 40px;
        }
        
        .status-active {
            color: #28a745;
            font-weight: 500;
        }
        
        .status-inactive {
            color: #dc3545;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="organizers-container">
        <h2 class="organizers-title">Registered Organizers</h2>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="organizers-grid">
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="organizer-card">
                        <div class="organizer-avatar">
                            <?= strtoupper(substr($row['email'], 0, 1)); ?>
                        </div>

                        <div class="organizer-email"><?= htmlspecialchars($row['email']); ?></div>
                        <div class="organizer-info">Role: <?= htmlspecialchars($row['role']); ?></div>
                        <div class="organizer-info">
                            Status: <span class="status-<?= $row['status']; ?>"><?= htmlspecialchars($row['status']); ?></span>
                        </div>
                        <div class="organizer-info">Joined: <?= date("M d, Y", strtotime($row['created_at'])); ?></div>

                        <div class="organizer-actions">
                            <form method="post" style="display: inline;">
                                <input type="hidden" name="user_id" value="<?= $row['user_id']; ?>">
                                <button type="submit" name="toggle_status" value="<?= $row['status']; ?>"
                                    class="organizer-btn organizer-btn-<?= $row['status'] === 'active' ? 'suspend' : 'activate'; ?>">
                                    <?= $row['status'] === 'active' ? 'Suspend' : 'Activate'; ?>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-organizers">No organizers found.</div>
        <?php endif; ?>
    </div>
</body>
</html>