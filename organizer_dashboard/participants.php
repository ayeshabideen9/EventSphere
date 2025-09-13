<?php
session_start();
include("header.php");
include "../db.php";

// Fetch all participants (active users only)
$sql = "SELECT user_id, email, role, status, created_at, updated_at 
        FROM users 
        WHERE role='participant' AND status='active' 
        ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Participants Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            margin: 0;
            padding: 0;
        }
        .dashboard {
            max-width: 1200px;
            margin: 30px auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #0056b3;
            margin-bottom: 20px;
        }
        .participants {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .card {
            background: #f9f9f9;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 20px;
            text-align: center;
            transition: 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        }
        .avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #007BFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            font-weight: bold;
            color: white;
            margin: 0 auto 15px auto;
        }
        .email {
            font-size: 14px;
            color: #555;
            margin-bottom: 8px;
        }
        .meta {
            font-size: 13px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <h2>Registered Participants</h2>

        <div class="participants">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="card">
                        <!-- Avatar (first letter of email) -->
                        <div class="avatar">
                            <?= strtoupper(substr($row['email'], 0, 1)); ?>
                        </div>

                        <h3><?= htmlspecialchars($row['email']); ?></h3>
                        <p class="email">Role: <?= htmlspecialchars($row['role']); ?></p>
                        <p class="meta">Status: <?= htmlspecialchars($row['status']); ?></p>
                        <p class="meta">Joined: <?= date("M d, Y", strtotime($row['created_at'])); ?></p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No participants found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
