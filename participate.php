<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role']; 

if ($role !== 'participant') {
    header("Location: events.php?msg=Only participants can register for events");
    exit();
}

$event_id = intval($_GET['id']);

$check = mysqli_query($conn, "SELECT * FROM registrations WHERE event_id=$event_id AND student_id=$user_id");
if (mysqli_num_rows($check) > 0) {
    header("Location: events.php?msg=Already registered");
    exit();
}

$sql = "INSERT INTO registrations (event_id, student_id, status) 
        VALUES ($event_id, $user_id, 'waitlist')";


if (mysqli_query($conn, $sql)) {
    header("Location: events.php?msg=Participation request sent");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
