<?php
// --- DATABASE CONNECTION ---
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "eventsphere";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


// --- FETCH DATA ---
// You will need to determine which event and which user to display.
// This can be done via a GET parameter in the URL, for example: certificate.php?registration_id=22
// For this example, we will hardcode a registration_id.

$registration_id = 22; // Example: Fetches data for registration_id 22

$sql = "SELECT
            e.title AS event_title,
            ud.full_name AS participant_name,
            e.event_date AS completion_date
        FROM
            registrations r
        JOIN
            events e ON r.event_id = e.event_id
        JOIN
            users u ON r.student_id = u.user_id
        JOIN
            user_details ud ON u.user_id = ud.user_id
        WHERE
            r.registration_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $registration_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $eventName = htmlspecialchars($row['event_title']);
    $participantName = htmlspecialchars($row['participant_name']);
    // Format the date
    $completionDate = date("F j, Y", strtotime($row['completion_date']));
} else {
    // Default values if no record is found
    $eventName = "Sample Event Name";
    $participantName = "Participant Name";
    $completionDate = "September 15, 2025";
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Certificate of Achievement</title>
  <style>
    body {
      font-family: 'Times New Roman', serif;
      background: #f4f6f9;
      margin: 0;
      padding: 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .certificate-container {
      width: 900px;
      background: #fff;
      padding: 40px;
      border: 12px solid #1a3d6d;
      position: relative;
      box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    }

    .certificate-header {
      text-align: center;
      background: #1a3d6d;
      color: white;
      padding: 20px;
      font-size: 28px;
      font-weight: bold;
      letter-spacing: 2px;
    }

    .certificate-header span {
      display: block;
      font-size: 16px;
      font-weight: normal;
      margin-top: 5px;
    }

    .certificate-body {
      text-align: center;
      padding: 40px 20px;
      position: relative;
    }

    .certificate-body h2 {
      font-size: 20px;
      margin: 0;
      font-style: italic;
      color: #444;
    }

    .certificate-body h1 {
      font-size: 42px;
      margin: 20px 0 10px;
      color: #1a3d6d;
      font-weight: bold;
      border-bottom: 2px solid #f4d03f;
      display: inline-block;
      padding-bottom: 5px;
    }

    .certificate-body p {
      font-size: 16px;
      color: #555;
      margin: 15px 0;
    }

    .certificate-body h3 {
      font-size: 24px;
      margin: 15px 0;
      color: #1a3d6d;
    }

    .badge {
      display: inline-block;
      margin: 20px auto;
      padding: 6px 18px;
      background: #f4d03f;
      border-radius: 20px;
      font-weight: bold;
      font-size: 14px;
      color: #1a3d6d;
    }

    .certificate-footer {
      display: flex;
      justify-content: space-between;
      margin-top: 40px;
      padding: 0 40px;
    }

    .certificate-footer .sign-block {
      text-align: center;
      width: 40%;
    }

    .certificate-footer .sign-block hr {
      border: none;
      border-top: 2px solid #000;
      margin: 20px 0 10px;
    }

    .certificate-footer .sign-block p {
      margin: 0;
      font-size: 14px;
      color: #444;
    }

    /* Watermark */
    .certificate-container::before {
      content: "EVENTSPHERE";
      position: absolute;
      top: 40%;
      left: 50%;
      transform: translate(-50%, -50%) rotate(-20deg);
      font-size: 90px;
      color: rgba(0,0,0,0.05);
      font-weight: bold;
      z-index: 0;
      pointer-events: none;
      white-space: nowrap;
    }

    /* Download button */
    .download-btn {
      margin-top: 20px;
      padding: 12px 25px;
      background: #1a3d6d;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .download-btn:hover {
      background: #133058;
    }

    /* Hide button in print */
    @media print {
      .download-btn {
        display: none;
      }
      body {
        background: white;
      }
    }
  </style>
</head>
<body>
  <div class="certificate-container" id="certificate">
    <div class="certificate-header">
      CERTIFICATE
      <span>OF ACHIEVEMENT</span>
    </div>

    <div class="certificate-body">
      <h2>This certificate is proudly presented to</h2>
      <h1><?php echo $participantName; ?></h1>
      <p>For outstanding participation and successful completion of</p>
      <h3><?php echo $eventName; ?></h3>
      <div class="badge">★ EXCELLENCE IN LEARNING ★</div>
    </div>

    <div class="certificate-footer">
      <div class="sign-block">
        <hr>
        <p>Dr. Michael Chen<br>Course Director</p>
      </div>
      <div class="sign-block">
        <hr>
        <p>Lisa Rodriguez<br>Program Coordinator</p>
      </div>
    </div>
  </div>

  <button class="download-btn" onclick="window.print()">Download Certificate</button>
</body>
</html>
