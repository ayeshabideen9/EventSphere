<?php
session_start(); 
include("db.php");

$email    = mysqli_real_escape_string($conn, $_POST['email']);
$password = $_POST['password'];

// Admin login
if ($email === "admin@gmail.com" && $password === "admin") {
    $_SESSION['user_id'] = 0;
    $_SESSION['role']    = "admin";
    echo "<script>alert('Admin login successful!'); window.location.href='admin_dashboard/index.php';</script>";
    exit;
}

// Fetch user
$sql = "SELECT * FROM users WHERE email='$email' LIMIT 1";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $user_id     = $row['user_id'];
    $role        = $row['role'];
    $status      = $row['status'];
    $login_count = (int)$row['login_count'];

    if (password_verify($password, $row['password'])) {

        if ($role === "participant") {
            // Increment login count
            $login_count++;
            
            // Set status based on login_count
            $status = ($login_count >= 3) ? 'active' : 'inactive';

            // Update user record
            mysqli_query($conn, "UPDATE users SET login_count=$login_count, status='$status' WHERE user_id=$user_id");

            if ($status === "inactive") {
                echo "<script>alert('Your account is inactive. Login count must reach 3 to become active.'); window.location.href='login.php';</script>";
                exit;
            }
        }

        // Set session
        $_SESSION['user_id'] = $user_id;
        $_SESSION['role']    = $role;

        // Redirect based on role
        switch ($role) {
            case "organizer":
                $_SESSION['organizer_id'] = $user_id;
                $_SESSION['organizer_email'] = $email;
                echo "<script>alert('Login successful!'); window.location.href='organizer_dashboard/xyz.php';</script>";
                break;

            case "participant":
                echo "<script>alert('Login successful!'); window.location.href='participants/index.php';</script>";
                break;

            default:
                echo "<script>alert('Login successful!'); window.location.href='index.php';</script>";
                break;
        }

    } else {
        echo "<script>alert('Invalid password!'); window.history.back();</script>";
    }

} else {
    echo "<script>alert('User not found! Please register first.'); window.location.href='register.php';</script>";
}

mysqli_close($conn);
?>
