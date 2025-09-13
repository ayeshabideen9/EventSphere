<?php
session_start();
include "../db.php";
include("header.php");
include("sidebar.php");


$student_id = (int)$_SESSION['user_id'];
$msg = "";

// Handle payment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay_now'])) {
    $event_id = (int)$_POST['event_id'];
    $amount   = 500; // static fee

    // Insert payment only if not already paid
    $check = mysqli_query($conn, "SELECT * FROM payments WHERE event_id=$event_id AND student_id=$student_id AND status='paid'");
    if (mysqli_num_rows($check) == 0) {
        $sql = "INSERT INTO payments (event_id, student_id, amount, status, paid_on) 
                VALUES ($event_id, $student_id, $amount, 'paid', NOW())";
        if (mysqli_query($conn, $sql)) {
            $msg = "✅ Payment successful! You can now download your certificate.";
        } else {
            $msg = "❌ Error: " . mysqli_error($conn);
        }
    } else {
        $msg = "⚠️ Payment already exists.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Get Certificate</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f4f6f9; padding:30px; }
    .container { max-width:600px; margin:auto; background:white; padding:20px; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,0.2); }
    h2 { text-align:center; margin-bottom:20px; }
    table { width:100%; border-collapse:collapse; margin-top:15px; }
    th, td { border:1px solid #ccc; padding:10px; text-align:center; }
    th { background:#007BFF; color:white; }
    .btn { display:inline-block; padding:6px 12px; border-radius:5px; text-decoration:none; font-size:14px; }
    .get { background:#28a745; color:white; }
    .pay { background:#007BFF; color:white; }
    .msg { margin-bottom:15px; font-weight:bold; text-align:center; }
  </style>
</head>
<body>
<div class="container">
  <h2>Certificate Payment</h2>
  <?php if ($msg) echo "<p class='msg'>$msg</p>"; ?>

  <?php if (!isset($_GET['event'])) { ?>
    <!-- Step 1: Show attended events -->
    <table>
      <tr>
        <th>Event Title</th>
        <th>Date</th>
        <th>Action</th>
      </tr>
      <?php
      $res = mysqli_query($conn, "
        SELECT e.event_id, e.title, e.event_date 
        FROM events e
        INNER JOIN attendance a ON e.event_id = a.event_id
        WHERE a.student_id = $student_id AND a.attended = 1
        ORDER BY e.event_date DESC
      ");
      if (mysqli_num_rows($res) > 0) {
        while ($row = mysqli_fetch_assoc($res)) {
          echo "<tr>
                  <td>".htmlspecialchars($row['title'])."</td>
                  <td>".$row['event_date']."</td>
                  <td><a href='?event=".$row['event_id']."' class='btn get'>Get Certificate</a></td>
                </tr>";
        }
      } else {
        echo "<tr><td colspan='3'>❌ No attended events found.</td></tr>";
      }
      ?>
    </table>

  <?php } else { 
    $event_id = (int)$_GET['event'];
    $event = mysqli_query($conn, "SELECT title FROM events WHERE event_id=$event_id LIMIT 1");
    $eventData = mysqli_fetch_assoc($event);

    // Check if already paid
    $paid = mysqli_query($conn, "SELECT * FROM payments WHERE event_id=$event_id AND student_id=$student_id AND status='paid'");
    $alreadyPaid = mysqli_num_rows($paid) > 0;
  ?>
    <!-- Step 2: Payment OR Certificate -->
    <h3>Certificate for: <u><?php echo htmlspecialchars($eventData['title']); ?></u></h3>
    <?php if ($alreadyPaid) { ?>
        <p>✅ Payment already done.</p>
        <a href="certificate_template.php?event_id=<?php echo $event_id; ?>" class="btn get">Download Certificate</a>
    <?php } else { ?>
        <p><b>Amount:</b> 500 PKR</p>
        <p><b>Payment Method:</b> Bank Transfer / Easypaisa / JazzCash</p>
        <form method="POST">
          <input type="hidden" name="event_id" value="<?php echo $event_id; ?>">
          <button type="submit" name="pay_now" class="btn pay">Pay Now</button>
        </form>
    <?php } ?>
  <?php } ?>
</div>
</body>
</html>
