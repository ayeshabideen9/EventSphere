<?php
session_start();
include("header.php");
include("sidebar.php");
include "../db.php";

$student_id = (int)$_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mark Attendance</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 40px; }
        .container { max-width: 500px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.2); }
        h2 { text-align: center; margin-bottom: 20px; }
        label { display: block; margin: 10px 0 5px; }
        input, select { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; }
        input[type=submit] { background: #667eea; color: white; font-weight: bold; cursor: pointer; }
        input[type=submit]:hover { background: #556cd6; }
    </style>
</head>
<body>
<div class="container">
    <h2>Mark Your Attendance</h2>
    <form method="POST" action="mark_attendance_request.php">
        
        <label for="student_id">Student ID</label>
        <input type="number" name="student_id" id="student_id" value="<?php echo $student_id; ?>" required readonly>

        <label for="email">Email</label>
        <input type="email" name="email" id="email" placeholder="Enter your email" required>

        <label for="event_id">Select Event</label>
        <select name="event_id" id="event_id" required>
            <option value="">-- Choose Event --</option>
            <?php
            // ✅ Show only approved events
            $res = mysqli_query($conn, "SELECT event_id, title FROM events WHERE status='approved' ORDER BY event_date DESC");
            while ($row = mysqli_fetch_assoc($res)) {
                echo "<option value='".$row['event_id']."'>".$row['title']."</option>";
            }
            ?>
        </select>

        <input type="submit" value="Submit Attendance Request">
    </form>
</div>
</body>
</html>
