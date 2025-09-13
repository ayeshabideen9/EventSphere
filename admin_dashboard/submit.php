<?php
session_start();
include("../db.php");

$email        = mysqli_real_escape_string($conn, $_POST['email']);
$passwordRaw  = $_POST['password'];
$confirmPass  = $_POST['confirmPassword'];
$fullName     = mysqli_real_escape_string($conn, $_POST['fullName']);
$mobile       = mysqli_real_escape_string($conn, $_POST['mobile']);
$department   = mysqli_real_escape_string($conn, $_POST['department']);
$enrollmentNo = mysqli_real_escape_string($conn, $_POST['enrollmentNo']);
$status       = "active";

// Set default role as participant
$role = "organizer";

if ($passwordRaw !== $confirmPass) {
    echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
    exit;
}

$passwordHash = password_hash($passwordRaw, PASSWORD_BCRYPT);

$sql1 = "INSERT INTO users (email, password, role, status, created_at, updated_at) 
         VALUES ('$email', '$passwordHash', '$role', '$status', NOW(), NOW())";

if (mysqli_query($conn, $sql1)) {
    $user_id = mysqli_insert_id($conn);

    $sql2 = "INSERT INTO user_details (user_id, full_name, mobile, department, enrollment_no) 
             VALUES ('$user_id', '$fullName', '$mobile', '$department', '$enrollmentNo')";

    if (mysqli_query($conn, $sql2)) {
        $_SESSION['user_id'] = $user_id;
        $_SESSION['role'] = $role;
        echo "<script>alert('Registration successful!'); window.location.href='index.php';</script>";
    } else {
        echo "Error inserting into user_details: " . mysqli_error($conn);
    }
} else {
    echo "Error inserting into users: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
