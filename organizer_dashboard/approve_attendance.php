<?php
session_start();
include("header.php");
include "../db.php";

// Approve Attendance
if (isset($_GET['approve'])) {
  $id = (int)$_GET['approve'];
  mysqli_query($conn, "UPDATE attendance SET attended=1, marked_on=NOW() WHERE attendance_id=$id");
  $_SESSION['approved'] = "Attendance #$id Approved!";
  header("Location: approve_attendance.php");
  exit;
}

// Reject Attendance
if (isset($_GET['reject'])) {
  $id = (int)$_GET['reject'];
  mysqli_query($conn, "DELETE FROM attendance WHERE attendance_id=$id");
  $_SESSION['reject'] = "Attendance #$id Rejected!";
  header("Location: approve_attendance.php");
  exit;
}

// Fetch all attendance requests
$result = mysqli_query($conn, "SELECT * FROM attendance ORDER BY marked_on DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Attendance Approvals</title>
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

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: white;
    }

    table {
      width: 100%;
      max-width: 1000px;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    th, td {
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

    .approve { background: #28a745; }
    .reject { background: #dc3545; }
    .pending { color: orange; font-weight: bold; }
    .approved { color: green; font-weight: bold; }
  </style>
</head>
<body>
  <div class="main">
    <div>
    <h2>Attendance Management</h2>
    <?php
      if (isset($_SESSION['approved'])) {
        echo "<p style='color:green;font-weight:bold;'>✅ " . $_SESSION['approved'] . "</p>";
        unset($_SESSION['approved']);
      }
      if (isset($_SESSION['reject'])) {
        echo "<p style='color:red;font-weight:bold;'>❌ " . $_SESSION['reject'] . "</p>";
        unset($_SESSION['reject']);
      }
    ?>
    <table>
      <tr>
        <th>ID</th>
        <th>Event ID</th>
        <th>Student ID</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo $row['attendance_id']; ?></td>
          <td><?php echo $row['event_id']; ?></td>
          <td><?php echo $row['student_id']; ?></td>
          <td>
            <span class="<?php echo $row['attended'] == 1 ? 'approved' : 'pending'; ?>">
              <?php echo $row['attended'] == 1 ? 'Approved' : 'Pending'; ?>
            </span>
          </td>
          <td>
            <?php if ($row['attended'] == 0) { ?>
              <a href="approve_attendance.php?approve=<?php echo $row['attendance_id']; ?>" class="approve">Approve</a>
              <a href="approve_attendance.php?reject=<?php echo $row['attendance_id']; ?>" class="reject">Reject</a>
            <?php } else { echo "-"; } ?>
          </td>
        </tr>
      <?php } ?>
    </table>
  </div>
  </div>
</body>
</html>
