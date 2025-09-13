<?php
session_start();
include("db.php");

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $user_check = mysqli_query($conn, "SELECT user_id FROM users WHERE email='$email'");

    if (mysqli_num_rows($user_check) > 0) {
        $user = mysqli_fetch_assoc($user_check);
        $user_id = $user['user_id'];

        // Insert reset request
        mysqli_query($conn, "INSERT INTO password_reset_requests (user_id) VALUES ($user_id)");
        $msg = "Your password reset request has been sent. Admin will provide a token.";
    } else {
        $msg = "Email not found!";
    }
}
?>

<h2>Forgot Password</h2>
<?php if($msg) echo "<p>$msg</p>"; ?>
<form method="POST">
    <input type="email" name="email" placeholder="Enter your email" required>
    <button type="submit"><a href="reset_password.php">Send Request</a></button>
</form>
<a href="login.php">Back to Login</a>
