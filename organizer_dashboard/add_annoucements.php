<?php
include("header.php");
include "../db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $target = $_POST['target'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);

    if ($target == "all") {
    $res = mysqli_query($conn, "SELECT user_id FROM users WHERE role='participant'");
    if (mysqli_num_rows($res) > 0) {
        while ($row = mysqli_fetch_assoc($res)) {
            $user_id = (int) $row['user_id'];
            mysqli_query(
                $conn,
                "INSERT INTO notifications (user_id, title, message, type, is_read, created_at) 
                 VALUES ($user_id, '$title', '$message', '$type', 0, NOW())"
            );
        }
        echo "<div class='alert success'>✅ Notification sent to ALL participants!</div>";
    } else {
        echo "<div class='alert danger'>⚠️ No participants found!</div>";
    }
} else {
    $user_id = (int) $_POST['user_id'];
    $check = mysqli_query($conn, "SELECT user_id FROM users WHERE user_id=$user_id LIMIT 1");

    if (mysqli_num_rows($check) > 0) {
        mysqli_query(
            $conn,
            "INSERT INTO notifications (user_id, title, message, type, is_read, created_at) 
             VALUES ($user_id, '$title', '$message', '$type', 0, NOW())"
        );
        echo "<div class='alert success'>✅ Notification sent to participant (ID: $user_id)!</div>";
    } else {
        echo "<div class='alert danger'>❌ Invalid user ID ($user_id). Notification not sent.</div>";
    }
}

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }
        .container {
            background: #fff;
            padding: 25px;
            max-width: 500px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #2a5298;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }
        input, textarea, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        textarea {
            resize: none;
            height: 90px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #2a5298, #1e3c72);
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background: linear-gradient(135deg, #1e3c72, #0f2d56);
        }
        .alert {
    max-width: 500px;
    margin: 15px auto;
    padding: 12px 18px;
    border-radius: 6px;
    font-size: 15px;
    font-family: Arial, sans-serif;
    font-weight: 500;
    text-align: center;
    position: relative;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}
.alert.success {
    background: #ecfdf5;
    border-left: 5px solid #16a34a;
    color: #065f46;
}
.alert.danger {
    background: #fef2f2;
    border-left: 5px solid #dc2626;
    color: #7f1d1d;
}

    </style>
</head>
<body>
    <div class="container">
        <h2>Send Notification</h2>
        <form method="POST">
            <div class="form-group">
                <label for="target">Send To</label>
                <select name="target" id="target" required onchange="toggleUserField(this.value)">
                    <option value="all">All Participants</option>
                    <option value="single">Specific Participant</option>
                </select>
            </div>

            <div class="form-group" id="userField" style="display:none;">
                <label for="user_id">Participant User ID</label>
                <input type="number" name="user_id" id="user_id" placeholder="Enter User ID">
            </div>

            <div class="form-group">
                <label for="title">Notification Title</label>
                <input type="text" name="title" id="title" required>
            </div>

            <div class="form-group">
                <label for="message">Message</label>
                <textarea name="message" id="message" required></textarea>
            </div>

            <div class="form-group">
                <label for="type">Type</label>
                <select name="type" id="type" required>
                    <option value="event">Event</option>
                    <option value="system">System</option>
                    <option value="registration">Registration</option>
                    <option value="reminder">Reminder</option>
                </select>
            </div>

            <button type="submit">Send Notification</button>
        </form>
    </div>

    <script>
        function toggleUserField(value) {
            document.getElementById("userField").style.display = (value === "single") ? "block" : "none";
        }
    </script>
</body>
</html>
