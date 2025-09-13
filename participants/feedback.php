<?php
session_start();
include("header.php");
include("sidebar.php");
include "../db.php";

// ✅ Ensure participant is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'participant') {
    header("Location: ../login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$event_id = isset($_GET['event_id']) ? (int) $_GET['event_id'] : 0;

// ✅ Check attendance
$sql = "SELECT * FROM attendance 
        WHERE event_id = $event_id 
        AND student_id = $user_id 
        AND attended = 1 
        LIMIT 1";
$res = mysqli_query($conn, $sql);
$attended = (mysqli_num_rows($res) > 0);

// ✅ Check if feedback already submitted
$feedbackCheck = mysqli_query(
    $conn,
    "SELECT feedback_id FROM feedback 
     WHERE event_id=$event_id AND student_id=$user_id LIMIT 1"
);
$already_submitted = (mysqli_num_rows($feedbackCheck) > 0);

// ✅ Handle Feedback Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_feedback'])) {
    if ($attended && !$already_submitted) {
        $event_id = (int) $_POST['event_id'];
        $rating = (int) $_POST['rating'];
        $venue_rating = (int) $_POST['venue_rating'];
        $coordination_rating = (int) $_POST['coordination_rating'];
        $technical_rating = (int) $_POST['technical_rating'];
        $hospitality_rating = (int) $_POST['hospitality_rating'];
        $comments = mysqli_real_escape_string($conn, $_POST['comments']);
        $submitted_on = date("Y-m-d H:i:s");

        $insert = "INSERT INTO feedback 
                  (event_id, student_id, rating, venue_rating, coordination_rating, technical_rating, hospitality_rating, comments, submitted_on) 
                   VALUES 
                  ('$event_id', '$user_id', '$rating', '$venue_rating', '$coordination_rating', '$technical_rating', '$hospitality_rating', '$comments', '$submitted_on')";

        if (mysqli_query($conn, $insert)) {
            $success_msg = "✅ Feedback submitted successfully!";
            $already_submitted = true;
        } else {
            $error_msg = "❌ Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Event Feedback</title>
<style>
    body { font-family: Arial, sans-serif; background:#f4f4f9; margin:0; padding:20px; }
    .form-box { max-width:600px; margin:auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.2); }
    h2 { text-align:center; margin-bottom:20px; }
    label { display:block; margin-top:10px; font-weight:bold; }
    select, textarea { width:100%; padding:8px; margin-top:5px; border-radius:5px; border:1px solid #ccc; }
    textarea { height:100px; }
    button { margin-top:15px; padding:10px; background:#007bff; color:white; border:none; border-radius:5px; cursor:pointer; width:100%; }
    button:hover { background:#0056b3; }
    .msg { text-align:center; padding:10px; font-weight:bold; }
    .success { color:green; }
    .error { color:red; }
</style>
</head>
<body>

<div class="form-box">
    <h2>Event Feedback</h2>

    <?php if(isset($success_msg)): ?>
        <p class="msg success"><?= $success_msg; ?></p>
    <?php endif; ?>

    <?php if(isset($error_msg)): ?>
        <p class="msg error"><?= $error_msg; ?></p>
    <?php endif; ?>

    <?php if(!$attended): ?>
        <p class="msg error">❌ You cannot give feedback because you did not attend this event.</p>
    <?php elseif($already_submitted): ?>
        <p class="msg success">✅ You have already submitted feedback for this event.</p>
    <?php else: ?>
        <form method="POST">
            <input type="hidden" name="event_id" value="<?= $event_id; ?>">

            <label>Overall Rating</label>
            <select name="rating" required>
                <option value="">Select</option>
                <option value="1">1 - Very Poor</option>
                <option value="2">2 - Poor</option>
                <option value="3">3 - Average</option>
                <option value="4">4 - Good</option>
                <option value="5">5 - Excellent</option>
            </select>

            <label>Venue Rating</label>
            <select name="venue_rating" required>
                <option value="">Select</option>
                <?php for($i=1;$i<=5;$i++): ?>
                    <option value="<?= $i; ?>"><?= $i; ?></option>
                <?php endfor; ?>
            </select>

            <label>Coordination Rating</label>
            <select name="coordination_rating" required>
                <option value="">Select</option>
                <?php for($i=1;$i<=5;$i++): ?>
                    <option value="<?= $i; ?>"><?= $i; ?></option>
                <?php endfor; ?>
            </select>

            <label>Technical Rating</label>
            <select name="technical_rating" required>
                <option value="">Select</option>
                <?php for($i=1;$i<=5;$i++): ?>
                    <option value="<?= $i; ?>"><?= $i; ?></option>
                <?php endfor; ?>
            </select>

            <label>Hospitality Rating</label>
            <select name="hospitality_rating" required>
                <option value="">Select</option>
                <?php for($i=1;$i<=5;$i++): ?>
                    <option value="<?= $i; ?>"><?= $i; ?></option>
                <?php endfor; ?>
            </select>

            <label>Comments</label>
            <textarea name="comments" placeholder="Write your feedback..."></textarea>

            <button type="submit" name="submit_feedback">Submit Feedback</button>
        </form>
    <?php endif; ?>
</div>

</body>
</html>
