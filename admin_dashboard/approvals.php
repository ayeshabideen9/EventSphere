<?php
session_start();

// Start output buffering to prevent header issues
ob_start();

// Include necessary files
include("header.php");
include "../db.php";

// Handle approval and rejection actions
if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    mysqli_query($conn, "UPDATE events SET status='approved', updated_at=NOW() WHERE event_id=$id");
    $res = mysqli_query($conn, "SELECT title FROM events WHERE event_id=$id LIMIT 1");
    $row = mysqli_fetch_assoc($res);
    $event_title = $row['title'];

    $_SESSION['approved'] = "Event '$event_title' Accepted!!!";
    header("Location: approvals.php");
    exit;
}

if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    mysqli_query($conn, "UPDATE events SET status='rejected', updated_at=NOW() WHERE event_id=$id");
    $res = mysqli_query($conn, "SELECT title FROM events WHERE event_id=$id LIMIT 1");
    $row = mysqli_fetch_assoc($res);
    $event_title = $row['title'];
    $_SESSION['reject'] = "Event '$event_title' Rejected!!!";
    header("Location: approvals.php");
    exit;
}

// Fetch events from the database
$result = mysqli_query($conn, "SELECT * FROM events ORDER BY created_at DESC");

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Event Panel</title>
  <style>
    /* Scoped styles for approvals page only */
    .approvals-container {
      max-width: 1200px;
      margin: 20px auto;
      padding: 20px;
    }

    .approvals-title {
      text-align: center;
      color: #333;
      font-size: 24px;
      margin-bottom: 30px;
      font-weight: 600;
    }

    .approvals-table-wrapper {
      overflow-x: auto;
      background: white;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .approvals-table {
      width: 100%;
      border-collapse: collapse;
      margin: 0;
    }

    .approvals-table th,
    .approvals-table td {
      padding: 12px 8px;
      border-bottom: 1px solid #e9ecef;
      text-align: left;
      font-size: 14px;
    }

    .approvals-table th {
      background: #f8f9fa;
      color: #495057;
      font-weight: 600;
      border-bottom: 2px solid #dee2e6;
    }

    .approvals-table td {
      vertical-align: middle;
    }

    .approvals-table tr:hover {
      background: #f8f9fa;
    }

    .approvals-btn {
      display: inline-block;
      text-decoration: none;
      padding: 6px 12px;
      border-radius: 4px;
      color: white;
      font-size: 12px;
      font-weight: 500;
      margin-right: 5px;
      transition: background-color 0.2s;
    }

    .approvals-btn-approve {
      background: #28a745;
    }

    .approvals-btn-approve:hover {
      background: #218838;
    }

    .approvals-btn-reject {
      background: #dc3545;
    }

    .approvals-btn-reject:hover {
      background: #c82333;
    }

    .approvals-status-pending {
      color: #fd7e14;
      font-weight: 500;
    }

    .approvals-status-approved {
      color: #28a745;
      font-weight: 500;
    }

    .approvals-status-rejected {
      color: #dc3545;
      font-weight: 500;
    }

    .approvals-no-action {
      color: #6c757d;
      font-style: italic;
    }

    /* Responsive design */
    @media (max-width: 768px) {
      .approvals-container {
        padding: 10px;
      }
      
      .approvals-table th,
      .approvals-table td {
        padding: 8px 4px;
        font-size: 12px;
      }
      
      .approvals-btn {
        padding: 4px 8px;
        font-size: 11px;
        margin: 2px;
        display: block;
        text-align: center;
      }
    }
  </style>
</head>

<body>
  <div class="approvals-container">
    <h2 class="approvals-title">Admin Event Management</h2>
    
    <div class="approvals-table-wrapper">
      <table class="approvals-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Category</th>
            <th>Date</th>
            <th>Time</th>
            <th>Venue</th>
            <th>Participants</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
              <td><?php echo $row['event_id']; ?></td>
              <td><?php echo htmlspecialchars($row['title']); ?></td>
              <td><?php echo htmlspecialchars($row['category']); ?></td>
              <td><?php echo $row['event_date']; ?></td>
              <td><?php echo $row['event_time']; ?></td>
              <td><?php echo htmlspecialchars($row['venue']); ?></td>
              <td><?php echo $row['max_participants']; ?></td>
              <td>
                <span class="approvals-status-<?php echo $row['status']; ?>">
                  <?php echo ucfirst($row['status']); ?>
                </span>
              </td>
              <td>
                <?php if ($row['status'] == 'pending') { ?>
                  <a href="approvals.php?approve=<?php echo $row['event_id']; ?>" class="approvals-btn approvals-btn-approve">Approve</a>
                  <a href="approvals.php?reject=<?php echo $row['event_id']; ?>" class="approvals-btn approvals-btn-reject">Reject</a>
                <?php } else { ?>
                  <span class="approvals-no-action">-</span>
                <?php } ?>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</body>

</html>

<?php
// End output buffering and send the output to the browser
ob_end_flush();
?>