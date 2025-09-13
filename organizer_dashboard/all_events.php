<?php
include("header.php");
include "../db.php";

$sql = "SELECT * FROM events WHERE status='approved' ORDER BY event_date ASC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approved Events</title>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        .main {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .table-container {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            width: 95%;
            max-width: 1200px;
        }

        .table-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #0056b3;
            font-size: 26px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
        }

        thead {
            background: #007BFF;
            color: white;
        }

        thead th {
            padding: 12px;
            text-align: left;
            font-size: 15px;
        }

        tbody tr {
            border-bottom: 1px solid #ddd;
            transition: background 0.2s ease-in-out;
        }

        tbody tr:hover {
            background: #f0f8ff;
        }

        tbody td {
            padding: 12px;
            font-size: 14px;
            color: #333;
            vertical-align: middle;
        }

        img.banner {
            width: 100px;
            height: auto;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

        .action-icons a {
            margin: 0 5px;
            color: #007BFF;
            font-size: 18px;
            text-decoration: none;
        }

        .action-icons a.delete {
            color: #dc3545;
        }

        .action-icons a:hover {
            opacity: 0.7;
        }

        .no-events {
            text-align: center;
            color: #666;
            font-size: 16px;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="main">
        <div class="table-container">
            <h2>Approved Events</h2>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Venue</th>
                            <th>Max Participants</th>
                            <th>Banner</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['title']); ?></td>
                                <td><?= htmlspecialchars($row['category']); ?></td>
                                <td><?= htmlspecialchars($row['description']); ?></td>
                                <td><?= htmlspecialchars($row['event_date']); ?></td>
                                <td><?= htmlspecialchars($row['event_time']); ?></td>
                                <td><?= htmlspecialchars($row['venue']); ?></td>
                                <td><?= htmlspecialchars($row['max_participants']); ?></td>
                                <td>
                                    <?php if (!empty($row['banner_image'])): ?>
                                        <img src="uploads/<?= htmlspecialchars($row['banner_image']); ?>" class="banner" alt="Banner">
                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </td>
                                <td class="action-icons">
                                    <a href="update_event.php?id=<?php echo $row['event_id']; ?>" title="Edit"><i class="fas fa-edit"></i></a> |
                                    <a href="delete_event.php?event_id=<?php echo $row['event_id']; ?>" class="delete" title="Delete" onclick="return confirm('Are you sure you want to delete this event?');"><i class="fas fa-trash-alt"></i></a>
                                    

                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="no-events">No approved events available at the moment.</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>