<?php
session_start();
include("header.php");
include("sidebar.php");
include "../db.php";

$event_id   = (int)$_POST['event_id'];
$student_id = (int)$_SESSION['user_id'];

// Insert or update attendance request
$sql = "INSERT INTO attendance (event_id, student_id, attended, marked_on, marked_by) 
        VALUES ($event_id, $student_id, '0', NOW(), $student_id)
        ON DUPLICATE KEY UPDATE attended='0', marked_on=NOW(), marked_by=$student_id";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Attendance request sent. Waiting for organizer approval.'); window.location.href='index.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
