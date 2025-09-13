<?php
include('header.php');
include '../db.php'; 

$sql = "SELECT * FROM feedback ORDER BY submitted_on DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedbacks - Admin Panel</title>
    <style>
        /* Reset and base styles - scoped to avoid conflicts */
        .feedback-page {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8f9fa;
            min-height: 100vh;
            padding: 20px 0;
        }

        .feedback-page * {
            box-sizing: border-box;
        }

        /* Main container */
        .feedback-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Page title */
        .page-title {
            color: #2c3e50;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 30px;
            text-align: center;
        }

        /* Table wrapper */
        .table-wrapper {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        /* Table styles */
        .feedback-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .feedback-table th {
            background-color: #3498db;
            color: white;
            padding: 15px 10px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
        }

        .feedback-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        .feedback-table tbody tr:hover {
            background-color: #f8f9fa;
        }

        /* Rating badges */
        .rating-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            color: white;
            font-size: 12px;
            font-weight: 600;
            min-width: 35px;
            text-align: center;
        }

        .rating-5 { background-color: #27ae60; }
        .rating-4 { background-color: #2ecc71; }
        .rating-3 { background-color: #f39c12; }
        .rating-2 { background-color: #e67e22; }
        .rating-1 { background-color: #e74c3c; }

        /* Comments column */
        .comments-cell {
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .comments-cell:hover {
            white-space: normal;
            overflow: visible;
            background-color: #f0f0f0;
            position: relative;
            z-index: 1;
        }

        /* ID styling */
        .id-cell {
            font-family: 'Courier New', monospace;
            font-weight: 600;
            color: #495057;
        }

        /* Date styling */
        .date-cell {
            color: #6c757d;
            font-size: 13px;
        }

        /* Responsive design */
        @media (max-width: 1024px) {
            .feedback-table th:nth-child(n+6),
            .feedback-table td:nth-child(n+6) {
                display: none;
            }
            
            .page-title {
                font-size: 24px;
            }
        }

        @media (max-width: 768px) {
            .feedback-container {
                padding: 0 10px;
            }
            
            .feedback-table th:nth-child(n+5),
            .feedback-table td:nth-child(n+5) {
                display: none;
            }
            
            .feedback-table th,
            .feedback-table td {
                padding: 10px 8px;
                font-size: 12px;
            }
        }

        @media (max-width: 480px) {
            .feedback-table th:nth-child(n+4),
            .feedback-table td:nth-child(n+4) {
                display: none;
            }
            
            .page-title {
                font-size: 20px;
            }
        }

        /* Responsive table scroll */
        @media (max-width: 600px) {
            .table-wrapper {
                overflow-x: auto;
            }
            
            .feedback-table {
                min-width: 600px;
            }
        }
    </style>
</head>

<body>
    <div class="feedback-page">
        <div class="feedback-container">
            <h1 class="page-title">Feedbacks Overview</h1>
            
            <div class="table-wrapper">
                <table class="feedback-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Event ID</th>
                            <th>Student ID</th>
                            <th>Overall Rating</th>
                            <th>Venue</th>
                            <th>Coordination</th>
                            <th>Technical</th>
                            <th>Hospitality</th>
                            <th>Comments</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td class="id-cell"><?= htmlspecialchars($row['feedback_id']); ?></td>
                                    <td class="id-cell"><?= htmlspecialchars($row['event_id']); ?></td>
                                    <td class="id-cell"><?= htmlspecialchars($row['student_id']); ?></td>
                                    <td>
                                        <span class="rating-badge rating-<?= $row['rating']; ?>">
                                            <?= htmlspecialchars($row['rating']); ?>/5
                                        </span>
                                    </td>
                                    <td>
                                        <span class="rating-badge rating-<?= $row['venue_rating']; ?>">
                                            <?= htmlspecialchars($row['venue_rating']); ?>/5
                                        </span>
                                    </td>
                                    <td>
                                        <span class="rating-badge rating-<?= $row['coordination_rating']; ?>">
                                            <?= htmlspecialchars($row['coordination_rating']); ?>/5
                                        </span>
                                    </td>
                                    <td>
                                        <span class="rating-badge rating-<?= $row['technical_rating']; ?>">
                                            <?= htmlspecialchars($row['technical_rating']); ?>/5
                                        </span>
                                    </td>
                                    <td>
                                        <span class="rating-badge rating-<?= $row['hospitality_rating']; ?>">
                                            <?= htmlspecialchars($row['hospitality_rating']); ?>/5
                                        </span>
                                    </td>
                                    <td class="comments-cell" title="<?= htmlspecialchars($row['comments']); ?>">
                                        <?= htmlspecialchars($row['comments']); ?>
                                    </td>
                                    <td class="date-cell">
                                        <?= date("M d, Y", strtotime($row['submitted_on'])); ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" style="text-align: center; padding: 20px; color: #6c757d;">
                                    No feedback data available
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>