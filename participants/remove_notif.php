<?php
session_start();
include "../db.php";

if (!isset($_SESSION['user_id'])) {
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$id = (int) ($_POST['id'] ?? 0);

if ($id > 0) {
    mysqli_query($conn, "UPDATE notifications SET is_read = 1 WHERE notification_id = $id AND user_id = $user_id");
    echo "ok";
}
