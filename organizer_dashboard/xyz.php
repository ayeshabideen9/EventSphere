<?php
session_start();
include "../db.php";
include "header.php";

$organizer_id = $_SESSION['organizer_id'];
echo $organizer_id;


$today = date('Y-m-d');

$sql_upcoming = "SELECT * FROM events WHERE organizer_id=$organizer_id AND event_date > '$today' ORDER BY event_date ASC";
$upcoming = mysqli_query($conn, $sql_upcoming);

$sql_ongoing = "SELECT * FROM events WHERE organizer_id=$organizer_id AND event_date = '$today'";
$ongoing = mysqli_query($conn, $sql_ongoing);

$sql_completed = "SELECT * FROM events WHERE organizer_id=$organizer_id AND event_date < '$today' ORDER BY event_date DESC";
$completed = mysqli_query($conn, $sql_completed);

// $sql_metrics = "
//     SELECT 
//         COUNT(DISTINCT r.participant_id) AS total_registrations,
//         ROUND(AVG(f.rating),1) AS avg_rating
//     FROM events e
//     LEFT JOIN registrations r ON e.event_id = r.event_id
//     LEFT JOIN feedback f ON e.event_id = f.event_id
//     WHERE e.organizer_id=$organizer_id
// ";
// $metrics = mysqli_fetch_assoc(mysqli_query($conn, $sql_metrics));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Organizer Dashboard</title>
    <style>
        body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 0;
    color: #333;
}

.dashboard {
    max-width: 1200px;
    margin: 40px auto;
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

h2 {
    text-align: center;
    color: #2c3e50;
    font-size: 28px;
    margin-bottom: 30px;
    letter-spacing: 1px;
}

.metrics {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-bottom: 40px;
    flex-wrap: wrap;
}

.metric-box {
    background: linear-gradient(135deg, #6a89cc, #4a69bd);
    padding: 25px 20px;
    border-radius: 12px;
    text-align: center;
    width: 250px;
    color: #fff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    transition: transform 0.2s;
}

.metric-box:hover {
    transform: translateY(-5px);
}

.metric-box h3 {
    margin: 0;
    font-size: 32px;
    font-weight: bold;
}

.metric-box p {
    margin-top: 8px;
    font-size: 14px;
    opacity: 0.9;
}

.event-section {
    margin-bottom: 40px;
}

.event-section h3 {
    margin-bottom: 15px;
    font-size: 20px;
    color: #34495e;
    border-left: 5px solid #4a69bd;
    padding-left: 10px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

thead {
    background: #4a69bd;
    color: white;
    font-size: 15px;
}

th, td {
    padding: 12px 15px;
    border: 1px solid #eaeaea;
    text-align: left;
    font-size: 14px;
}

tr:nth-child(even) {
    background: #f9f9f9;
}

tr:hover {
    background: #f1f5ff;
}

    </style>
</head>
<body>
    <div class="dashboard">
        <h2>Organizer Dashboard</h2>

        <!-- Metrics -->
        <div class="metrics">
            <div class="metric-box">
                <h3><?= $metrics['total_registrations'] ?? 0; ?></h3>
                <p>Total Registrations</p>
            </div>
            <div class="metric-box">
                <h3><?= $metrics['avg_rating'] ?? 'N/A'; ?></h3>
                <p>Average Feedback Rating</p>
            </div>
        </div>
        <div class="event-section">
            <h3>Upcoming Events</h3>
            <?php if (mysqli_num_rows($upcoming) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Date</th>
                            <th>Venue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($upcoming)): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['title']); ?></td>
                                <td><?= htmlspecialchars($row['event_date']); ?></td>
                                <td><?= htmlspecialchars($row['venue']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No upcoming events.</p>
            <?php endif; ?>
        </div>

        <div class="event-section">
            <h3>Ongoing Events (Today)</h3>
            <?php if (mysqli_num_rows($ongoing) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Date</th>
                            <th>Venue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($ongoing)): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['title']); ?></td>
                                <td><?= htmlspecialchars($row['event_date']); ?></td>
                                <td><?= htmlspecialchars($row['venue']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No events today.</p>
            <?php endif; ?>
        </div>

        <div class="event-section">
            <h3>Completed Events</h3>
            <?php if (mysqli_num_rows($completed) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Date</th>
                            <th>Venue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($completed)): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['title']); ?></td>
                                <td><?= htmlspecialchars($row['event_date']); ?></td>
                                <td><?= htmlspecialchars($row['venue']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No completed events.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
