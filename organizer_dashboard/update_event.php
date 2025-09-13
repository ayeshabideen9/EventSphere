<?php
include("header.php");
include "../db.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Event ID");
}
$event_id = intval($_GET['id']);

$sql = "SELECT * FROM events WHERE event_id = $event_id LIMIT 1";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Event not found");
}

$event = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $venue = mysqli_real_escape_string($conn, $_POST['venue']);

    $datetime = $_POST['datetime'];
    $date = date('Y-m-d', strtotime($datetime));
    $time = date('H:i:s', strtotime($datetime));

    $participants = (int) $_POST['participants'];

    $media = $event['banner_image'];
    if (isset($_FILES['media']) && $_FILES['media']['error'] == 0) {
        $media = basename($_FILES['media']['name']);
        move_uploaded_file($_FILES['media']['tmp_name'], "../uploads/" . $media);
    }

    $sql_update = "UPDATE `events` SET `title`='$title',`description`='$description',`category`='$category',`event_date`='$date',`event_time`='$time',`venue`='$venue',`max_participants`='$participants',`banner_image`='$media',`status`='pending',`updated_at`=NOW() WHERE event_id=$event_id";

    if (mysqli_query($conn, $sql_update)) {
        echo "<p style='color:green; text-align:center;'>Event updated successfully!</p>";
        $result = mysqli_query($conn, "SELECT * FROM events WHERE event_id = $event_id LIMIT 1");
        $event = mysqli_fetch_assoc($result);
        header('location: all_events.php');
    } else {
        echo "Error updating event: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Update Event</title>
    <style>
        .main {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .form-container {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            width: 450px;
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #0056b3;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        textarea {
            height: 80px;
            resize: none;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #007BFF;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        img.preview {
            width: 120px;
            border-radius: 6px;
            margin-top: 5px;
        }
    </style>
</head>

<body>
    <div class="main">
        <div class="form-container">
            <h2>Update Event</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Event Title</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($event['title']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <input type="text" id="category" name="category" value="<?php echo htmlspecialchars($event['category']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" required><?php echo htmlspecialchars($event['description']); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="venue">Venue</label>
                    <input type="text" id="venue" name="venue" value="<?php echo htmlspecialchars($event['venue']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="datetime">Date & Time</label>
                    <input type="datetime-local" id="datetime" name="datetime"
                        value="<?php echo date('Y-m-d\TH:i', strtotime($event['event_date'] . ' ' . $event['event_time'])); ?>" required>
                </div>
                <div class="form-group">
                    <label for="participants">Maximum Participants</label>
                    <input type="number" id="participants" name="participants" min="1"
                        value="<?php echo htmlspecialchars($event['max_participants']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="media">Upload Media (leave blank to keep old)</label>
                    <input type="file" id="media" name="media">
                    <?php if (!empty($event['banner_image'])): ?>
                        <br><img src="uploads/<?php echo htmlspecialchars($event['banner_image']); ?>" class="preview">
                    <?php endif; ?>
                </div>
                <button type="submit">Update Event</button>
            </form>
        </div>
    </div>
</body>

</html>