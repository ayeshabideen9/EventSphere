<?php
session_start();
include "../db.php";
include('header.php');

// check organizer role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'organizer') {
    header("Location: ../login.php");
    exit;
}

// handle form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $event_id = intval($_POST['event_id']);
    $file_type = $_POST['file_type'];
    $caption = mysqli_real_escape_string($conn, $_POST['caption']);
    $uploaded_by = $_SESSION['user_id'];

    // upload file
    $targetDir = "../uploads/gallery/";
    if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);

    $fileName = time() . "_" . basename($_FILES["media"]["name"]);
    $targetFile = $targetDir . $fileName;
    $file_url = "uploads/gallery/" . $fileName;

    if (move_uploaded_file($_FILES["media"]["tmp_name"], $targetFile)) {
        $sql = "INSERT INTO media_gallery (event_id, file_type, file_url, uploaded_by, caption, status) 
                VALUES ($event_id, '$file_type', '$file_url', $uploaded_by, '$caption', 'active')";
        mysqli_query($conn, $sql);
        echo "<p style='color:green'>Media uploaded successfully!</p>";
    } else {
        echo "<p style='color:red'>Upload failed.</p>";
    }
}
?>

<h2>Add Media to Gallery</h2>
<form method="post" enctype="multipart/form-data">
    <label>Event:</label>
    <select name="event_id" required>
        <?php
        $organizer_id = (int)$_SESSION['user_id'];
        $res = mysqli_query($conn, "SELECT event_id, title FROM events WHERE organizer_id = 2");

        if (mysqli_num_rows($res) == 0) {
            echo "<option disabled>No events found</option>";
        } else {
            while ($row = mysqli_fetch_assoc($res)) {
                echo "<option value='{$row['event_id']}'>{$row['title']}</option>";
            }
        }
        ?>
    </select><br><br>



    <label>File Type:</label>
    <select name="file_type" required>
        <option value="image">Image</option>
        <option value="video">Video</option>
    </select><br><br>

    <label>Media File:</label>
    <input type="file" name="media" required><br><br>

    <label>Caption:</label>
    <input type="text" name="caption"><br><br>

    <button type="submit">Upload</button>
</form>