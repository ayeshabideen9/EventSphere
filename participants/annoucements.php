<?php
session_start();
include("header.php");
include("sidebar.php");
include "../db.php";

$user_id = (int) $_SESSION['user_id'];

// Fetch all notifications for this participant
$sql = "SELECT * FROM notifications WHERE user_id = $user_id ORDER BY created_at DESC";
$res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Participant Dashboard</title>
  <style>
    body {font-family: Arial, sans-serif;background:#f4f6f9;margin:0;padding:20px;}
    .container {max-width: 800px;margin:auto;background:#fff;padding:25px;border-radius:10px;box-shadow:0 6px 15px rgba(0,0,0,0.1);}
    h2 {text-align:center;color:#2a5298;margin-bottom:20px;}
    .notif {border-left:5px solid #2a5298;background:#f9fafb;padding:15px 20px;margin-bottom:15px;border-radius:6px;position:relative;}
    .notif h3 {margin:0 0 8px;font-size:18px;color:#1e3c72;}
    .notif p {margin:0;font-size:14px;color:#374151;}
    .meta {font-size:12px;color:#6b7280;margin-top:6px;}
    .close-btn {position:absolute;top:8px;right:12px;cursor:pointer;font-size:18px;font-weight:bold;color:#555;}
    .close-btn:hover {color:#000;}
    .alert-session {border-left:5px solid #f59e0b;background:#fffbea;color:#7c2d12;}
  </style>
</head>
<body>
  <div class="container">
    <h2>📢 My Announcements</h2>

    <!-- Session alerts (approve/reject messages) -->
    <?php if (isset($_SESSION['request_approved'])): ?>
      <div class="notif alert-session">
        <h3>System Alert</h3>
        <p><?= $_SESSION['request_approved']; ?></p>
        <?php unset($_SESSION['request_approved']); ?>
      </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['request_rejected'])): ?>
      <div class="notif alert-session">
        <h3>System Alert</h3>
        <p><?= $_SESSION['request_rejected']; ?></p>
        <?php unset($_SESSION['request_rejected']); ?>
      </div>
    <?php endif; ?>

    <!-- Notifications from DB -->
    <?php if(mysqli_num_rows($res) > 0): ?>
      <?php while($row = mysqli_fetch_assoc($res)): ?>
        <div class="notif" id="notif-<?= (int)$row['notification_id']; ?>">
          <span class="close-btn" onclick="removeNotif(<?= (int)$row['notification_id']; ?>)">×</span>
          <h3><?= htmlspecialchars($row['title']); ?> (<?= ucfirst($row['type']); ?>)</h3>
          <p><?= nl2br(htmlspecialchars($row['message'])); ?></p>
          <div class="meta">Posted on <?= date("M d, Y h:i A", strtotime($row['created_at'])); ?></div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No notifications yet.</p>
    <?php endif; ?>
  </div>

  <script>
    function removeNotif(id) {
      fetch("remove_notif.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "id=" + id
      })
      .then(res => res.text())
      .then(data => {
        if (data === "ok") {
          document.getElementById("notif-" + id).remove();
        }
      });
    }
  </script>
</body>
</html>
