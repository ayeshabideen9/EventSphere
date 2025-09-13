<?php
session_start();
include('header.php');
?>

<?php
include "../db.php";

$user_id = (int) $_SESSION['user_id'];

// Fetch notifications for this organizer
$sql = "SELECT * FROM notifications WHERE user_id = $user_id ORDER BY created_at DESC";
$res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Organizer Notifications</title>
  <style>
    body {font-family: Arial, sans-serif;background:#f4f6f9;margin:0;padding:20px;}
    .container {max-width: 700px;margin:auto;background:#fff;padding:25px;border-radius:10px;box-shadow:0 6px 15px rgba(0,0,0,0.1);}
    h2 {text-align:center;color:#1e3c72;margin-bottom:20px;}
    .notif {border-left:5px solid #1e3c72;background:#fefefe;padding:15px 20px;margin-bottom:15px;border-radius:6px;}
    .notif h3 {margin:0 0 8px;font-size:18px;color:#0f2d56;}
    .notif p {margin:0;font-size:14px;color:#374151;}
    .meta {font-size:12px;color:#6b7280;margin-top:6px;}
  </style>
</head>
<body>
  <div class="container">
    <h2>📢 Organizer Announcements</h2>
    <?php if(mysqli_num_rows($res) > 0): ?>
      <?php while($row = mysqli_fetch_assoc($res)): ?>
        <div class="notif">
          <h3><?= htmlspecialchars($row['title']); ?> (<?= ucfirst($row['type']); ?>)</h3>
          <p><?= htmlspecialchars($row['message']); ?></p>
          <div class="meta">Posted on <?= date("M d, Y h:i A", strtotime($row['created_at'])); ?></div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No notifications yet.</p>
    <?php endif; ?>
  </div>
</body>
</html>
