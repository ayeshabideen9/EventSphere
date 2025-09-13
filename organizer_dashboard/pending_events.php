<?php
include("header.php");
include "../db.php";

if (isset($_GET['action']) && isset($_GET['id'])) {
  $event_id = (int) $_GET['id'];
  $action = $_GET['action'];

  if ($action == "approve") {
    $sql = "UPDATE events SET status='approved', updated_at=NOW() WHERE id=$event_id";
    mysqli_query($conn, $sql);
  } elseif ($action == "reject") {
    $sql = "UPDATE events SET status='rejected', updated_at=NOW() WHERE id=$event_id";
    mysqli_query($conn, $sql);
  }
  header("Location: pending_events.php");
  exit;
}

$sql = "SELECT * FROM events WHERE status='pending' ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pending Events</title>
  <style>
    .main {
      font-family: Arial, sans-serif;
      background: #f5f5f5;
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
      color: #007BFF;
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

    .btn {
      padding: 6px 12px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 13px;
      text-decoration: none;
      color: white;
    }

    .btn-approve {
      background: #28a745;
    }

    .btn-approve:hover {
      background: #218838;
    }

    .btn-reject {
      background: #dc3545;
    }

    .btn-reject:hover {
      background: #c82333;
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
      <h2>Pending Events</h2>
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
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p class="no-events">No pending events awaiting approval.</p>
      <?php endif; ?>
    </div>
  </div>
</body>

</html>