<?php
session_start();
include("db.php");

$msg = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = $_POST['email'];
    $token = $_POST['token'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $res = mysqli_query($conn, "SELECT r.*, u.user_id 
        FROM password_reset_requests r 
        JOIN users u ON r.user_id=u.user_id 
        WHERE u.email='$email' AND r.token='$token' AND r.status='approved'");

    if(mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $user_id = $row['user_id'];
        $req_id = $row['id'];

        mysqli_query($conn, "UPDATE users SET password='$password' WHERE user_id=$user_id");
        mysqli_query($conn, "UPDATE password_reset_requests SET status='used' WHERE id=$req_id");

        $msg = "Password updated successfully! You can now <a href='login.php'>login</a>.";
    } else {
        $msg = "Invalid email or token.";
    }
}
?>

<?php
if (isset($_SESSION['token_approved'])) { ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-6">
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['token_approved'];
                    unset($_SESSION['token_approved']);
                    ?>
                </div>
            </div>
        </div>
    </div>
<?php
}
?>
<?php
if (isset($_SESSION['token_rejected'])) { ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-6">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['token_rejected'];
                    unset($_SESSION['token_rejected']);
                    ?>
                </div>
            </div>
        </div>
    </div>
<?php
}
?>
<h2>Reset Password</h2>
<?php if($msg) echo "<p>$msg</p>"; ?>
<form method="POST">
    <input type="email" name="email" placeholder="Enter your email" required><br><br>
    <input type="text" name="token" placeholder="Enter token from admin" required><br><br>
    <input type="password" name="password" placeholder="Enter new password" required><br><br>
    <button type="submit">Reset Password</button>
</form>
