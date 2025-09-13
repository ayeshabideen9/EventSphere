<?php
session_start();
include "../db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if (!in_array($_SESSION['role'], ['admin', 'organizer'])) {
    echo "Unauthorized access!";
    exit();
}

if (isset($_GET['event_id'])) {
    $event_id = intval($_GET['event_id']); 

    // 1. Get event row
    $sql = "SELECT * FROM events WHERE event_id = $event_id";
    $result = mysqli_query($conn, $sql);
    $event = mysqli_fetch_assoc($result);

    if ($event) {
        // 2. Delete banner image if exists
        if (!empty($event['banner_image'])) {
            $imgPath = "../uploads/" . $event['banner_image'];
            if (file_exists($imgPath)) {
                unlink($imgPath);
            }
        }

        // 3. Delete dependent rows first (child tables)
        // Delete rows in attendance table
        $delete_attendance = "DELETE FROM attendance WHERE event_id = $event_id";
        mysqli_query($conn, $delete_attendance);

        // Delete rows in registrations table
        $delete_registrations = "DELETE FROM registrations WHERE event_id = $event_id";
        mysqli_query($conn, $delete_registrations);

        // Delete rows in feedback table
        $delete_feedback = "DELETE FROM feedback WHERE event_id = $event_id";
        mysqli_query($conn, $delete_feedback);

        // Delete rows in media_gallery table (to avoid foreign key constraint issue)
        $delete_media_gallery = "DELETE FROM media_gallery WHERE event_id = $event_id";
        mysqli_query($conn, $delete_media_gallery);

        // 4. Now delete event
        $delete_event_sql = "DELETE FROM events WHERE event_id = $event_id";
        if (mysqli_query($conn, $delete_event_sql)) {
            header("Location: all_events.php?msg=Event deleted successfully");
            exit();
        } else {
            echo "Error deleting event: " . mysqli_error($conn);
        }
    } else {
        echo "Event not found.";
    }
} else {
    echo "Invalid request. Event ID missing.";
}
?>
