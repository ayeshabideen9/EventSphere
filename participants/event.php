<?php
include("header.php");
include("sidebar.php");
include('../db.php');

// check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// query
$sql = "SELECT * FROM events WHERE status='approved' ORDER BY event_date ASC";
$result = mysqli_query($conn, $sql);

// check query error
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>All Events</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .card-content {
            padding: 20px;
        }

        .card-content h3 {
            margin: 0 0 10px;
            color: #333;
            font-size: 20px;
        }

        .card-content p {
            margin: 5px 0;
            color: #666;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 16px;
            background: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            transition: background 0.3s ease;
        }

        .btn:hover {
            background: #0056b3;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-content {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            width: 90%;
            max-width: 800px;
            position: relative;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
            overflow-y: auto;
            max-height: 90vh;
        }

        .modal-content img {
            width: 100%;
            max-height: 250px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .modal-content h2 {
            margin: 0 0 10px;
            color: #333;
        }

        .modal-content p {
            font-size: 15px;
            color: #555;
            line-height: 1.6;
        }

        .close {
            position: absolute;
            top: 12px;
            right: 16px;
            font-size: 26px;
            font-weight: bold;
            color: #333;
            cursor: pointer;
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px 20px;
            margin: 20px 0;
        }

        .detail {
            background: #f9f9f9;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 15px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
        }

        .label {
            font-weight: 600;
            color: #333;
            margin-right: 5px;
        }

        .modal-actions {
            text-align: right;
            margin-top: 15px;
        }

        .modal-actions .btn {
            background: #28a745;
        }

        .modal-actions .btn:hover {
            background: #218838;
        }
    </style>
</head>

<body>

    <div class="container">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="card">
                    <?php if (!empty($row['banner_image'])): ?>
                        <img src="../uploads/<?= htmlspecialchars($row['banner_image']); ?>" alt="Event Image">
                    <?php else: ?>
                        <img src="default-event.jpg" alt="Default Event">
                    <?php endif; ?>
                    <div class="card-content">
                        <h3><?= htmlspecialchars($row['title']); ?></h3>
                        <p><strong>Date:</strong> <?= htmlspecialchars($row['event_date']); ?></p>
                        <p><strong>Venue:</strong> <?= htmlspecialchars($row['venue']); ?></p>
                        <p><?= substr(htmlspecialchars($row['description']), 0, 100) ?>...</p>
                        <a href="javascript:void(0);" class="btn viewDetails" data-id="<?= $row['event_id']; ?>"
                            data-title="<?= htmlspecialchars($row['title']); ?>"
                            data-desc="<?= htmlspecialchars($row['description']); ?>"
                            data-date="<?= htmlspecialchars($row['event_date']); ?>"
                            data-time="<?= htmlspecialchars($row['event_time']); ?>"
                            data-venue="<?= htmlspecialchars($row['venue']); ?>"
                            data-category="<?= htmlspecialchars($row['category']); ?>"
                            data-org="<?= htmlspecialchars($row['organizer_id']); ?>"
                            data-max="<?= htmlspecialchars($row['max_participants']); ?>"
                            data-current="<?= htmlspecialchars($row['current_participants']); ?>"
                            data-img="uploads/<?= htmlspecialchars($row['banner_image']); ?>">
                            View Details
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center;color:red;font-size:18px;">No approved events found in the database.</p>
        <?php endif; ?>
    </div>

    <!-- Modal -->
    <div class="modal" id="eventModal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <img id="modalImg" src="" alt="Event Image">
            <h2 id="modalTitle"></h2>
            <p id="modalDesc"></p>
            <div class="details-grid">
                <div class="detail"><span class="label">📅 Date:</span> <span id="modalDate"></span></div>
                <div class="detail"><span class="label">⏰ Time:</span> <span id="modalTime"></span></div>
                <div class="detail"><span class="label">📍 Venue:</span> <span id="modalVenue"></span></div>
                <div class="detail"><span class="label">🏷 Category:</span> <span id="modalCategory"></span></div>
                <div class="detail"><span class="label">👤 Organizer:</span> <span id="modalOrg"></span></div>
                <div class="detail"><span class="label">👥 Max Participants:</span> <span id="modalMax"></span></div>
                <div class="detail"><span class="label">✅ Registered:</span> <span id="modalCurrent"></span></div>
            </div>
            <div class="modal-actions">
                <a id="participateBtn" class="btn">Participate</a>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('eventModal');
        const closeBtn = document.querySelector('.close');
        const participateBtn = document.getElementById('participateBtn');

        document.querySelectorAll('.viewDetails').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('modalImg').src = btn.dataset.img || 'default-event.jpg';
                document.getElementById('modalTitle').textContent = btn.dataset.title;
                document.getElementById('modalDesc').textContent = btn.dataset.desc;
                document.getElementById('modalDate').textContent = btn.dataset.date;
                document.getElementById('modalTime').textContent = btn.dataset.time;
                document.getElementById('modalVenue').textContent = btn.dataset.venue;
                document.getElementById('modalCategory').textContent = btn.dataset.category;
                document.getElementById('modalOrg').textContent = btn.dataset.org;
                document.getElementById('modalMax').textContent = btn.dataset.max;
                document.getElementById('modalCurrent').textContent = btn.dataset.current;

                participateBtn.href = "../participate.php?id=" + btn.dataset.id;
                modal.style.display = 'flex';
            });
        });

        closeBtn.onclick = () => modal.style.display = 'none';
        window.onclick = e => { if (e.target === modal) modal.style.display = 'none'; }
    </script>

</body>

</html>