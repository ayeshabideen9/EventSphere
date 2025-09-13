<?php
session_start();
include("header.php");
include "../db.php";

$organizer_id = $_SESSION['user_id'];

if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    mysqli_query($conn, "UPDATE registrations SET status='confirmed' WHERE registration_id=$id");
    $_SESSION['request_approved'] = "Your Request is accepted for Event: '$event_title'";
    header("Location: participants_request.php");
    exit;
}

if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    mysqli_query($conn, "UPDATE registrations SET status='cancelled' WHERE registration_id=$id");
    $_SESSION['request_rejected'] = "";
    header("Location: participants_request.php");
    exit;
}

$sql = "
    SELECT r.registration_id, r.status, u.user_id, u.email, u.role, e.title, e.event_date, e.venue
    FROM registrations r
    JOIN users u ON r.student_id = u.user_id
    JOIN events e ON r.event_id = e.event_id
    ORDER BY r.registration_id DESC
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Participant Requests</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            margin: 0;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #fff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #007BFF;
            color: white;
        }

        a {
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 5px;
            color: white;
            font-size: 14px;
        }

        .approve {
            background: #28a745;
        }

        .reject {
            background: #dc3545;
        }

        .wishlist {
            color: orange;
            font-weight: bold;
        }

        .approved {
            color: green;
            font-weight: bold;
        }

        .rejected {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h2>Participant Requests</h2>
    <?php
    if (mysqli_num_rows($result) == 0) {
        echo "<p style='color:white;text-align:center;'>No participant requests found.</p>";
    }
    ?>
    <table>
        <tr>
            <th>Registration ID</th>
            <th>Participant</th>
            <th>Email</th>
            <th>Event</th>
            <th>Date</th>
            <th>Venue</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['registration_id']; ?></td>
                <td><?php echo "User #" . $row['user_id']; ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['title']); ?></td>
                <td><?php echo htmlspecialchars($row['event_date']); ?></td>
                <td><?php echo htmlspecialchars($row['venue']); ?></td>
                <td>
                    <span class="<?php echo $row['status']; ?>">
                        <?php echo ucfirst($row['status']); ?>
                    </span>
                </td>
                <td>
                    <?php if (trim(strtolower($row['status'])) == 'waitlist') { ?>
                        <a href="participants_request.php?approve=<?php echo $row['registration_id']; ?>" class="approve">Approve</a>
                        <a href="participants_request.php?reject=<?php echo $row['registration_id']; ?>" class="reject">Reject</a>
                    <?php } else {
                        echo "-";
                    } ?>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>