<?php
include "db.php";
include('header.php');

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
  <title>All Events - EventSphere</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --primary-light: rgba(102, 126, 234, 0.1);
      --text-dark: #333;
      --text-light: #666;
      --text-lighter: #888;
      --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      --shadow-hover: 0 15px 35px rgba(0, 0, 0, 0.15);
      --radius: 16px;
      --transition: all 0.3s ease;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: #f8f9fa;
      margin: 0;
      padding: 0;
      color: var(--text-dark);
    }

    .page-header {
      text-align: center;
      padding: 40px 20px 20px;
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
      margin-bottom: 30px;
    }

    .page-header h1 {
      font-family: 'Montserrat', sans-serif;
      font-size: 2.5rem;
      margin: 0 0 10px;
      background: var(--primary-gradient);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      font-weight: 700;
    }

    .page-header p {
      color: var(--text-light);
      font-size: 1.1rem;
      max-width: 600px;
      margin: 0 auto;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto 60px;
      padding: 0 20px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
      gap: 30px;
    }

    .card {
      background: #fff;
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      overflow: hidden;
      transition: var(--transition);
      position: relative;
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: var(--shadow-hover);
    }

    .card-badge {
      position: absolute;
      top: 15px;
      right: 15px;
      background: var(--primary-gradient);
      color: white;
      padding: 5px 12px;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 600;
      z-index: 2;
    }

    .card-img-container {
      position: relative;
      overflow: hidden;
      height: 220px;
    }

    .card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: var(--transition);
    }

    .card:hover img {
      transform: scale(1.05);
    }

    .card-content {
      padding: 25px;
    }

    .card-content h3 {
      margin: 0 0 15px;
      color: var(--text-dark);
      font-size: 1.4rem;
      font-weight: 600;
      font-family: 'Montserrat', sans-serif;
    }

    .card-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      margin-bottom: 15px;
    }

    .meta-item {
      display: flex;
      align-items: center;
      color: var(--text-light);
      font-size: 0.9rem;
    }

    .meta-item svg {
      margin-right: 6px;
      width: 16px;
      height: 16px;
      fill: #667eea;
    }

    .card-content p {
      margin: 0 0 20px;
      color: var(--text-light);
      font-size: 0.95rem;
      line-height: 1.6;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 12px 24px;
      background: var(--primary-gradient);
      color: white;
      text-decoration: none;
      border-radius: 30px;
      font-weight: 600;
      transition: var(--transition);
      border: none;
      cursor: pointer;
      font-size: 0.95rem;
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
    }

    .btn svg {
      margin-left: 8px;
      width: 16px;
      height: 16px;
    }

    /* Modal */
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.7);
      justify-content: center;
      align-items: center;
      z-index: 1000;
      padding: 20px;
      backdrop-filter: blur(5px);
    }

    .modal-content {
      background: #fff;
      padding: 40px;
      border-radius: var(--radius);
      width: 90%;
      max-width: 800px;
      position: relative;
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
      overflow-y: auto;
      max-height: 90vh;
      animation: modalFadeIn 0.4s ease;
    }

    @keyframes modalFadeIn {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .modal-content img {
      width: 100%;
      max-height: 300px;
      object-fit: cover;
      border-radius: 12px;
      margin-bottom: 25px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .modal-content h2 {
      margin: 0 0 15px;
      color: var(--text-dark);
      font-family: 'Montserrat', sans-serif;
      font-size: 2rem;
      font-weight: 700;
    }

    .modal-content p {
      font-size: 1rem;
      color: var(--text-light);
      line-height: 1.7;
      margin-bottom: 25px;
    }

    .close {
      position: absolute;
      top: 20px;
      right: 25px;
      font-size: 28px;
      font-weight: bold;
      color: var(--text-light);
      cursor: pointer;
      transition: var(--transition);
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
    }

    .close:hover {
      color: #ff4757;
      background: rgba(255, 71, 87, 0.1);
    }

    .details-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 15px;
      margin: 25px 0;
    }

    .detail {
      background: #f8f9fa;
      padding: 15px 20px;
      border-radius: 12px;
      font-size: 1rem;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
      display: flex;
      align-items: center;
    }

    .detail-icon {
      margin-right: 12px;
      width: 20px;
      height: 20px;
      fill: #667eea;
    }

    .label {
      font-weight: 600;
      color: var(--text-dark);
      margin-right: 5px;
    }

    .modal-actions {
      text-align: right;
      margin-top: 25px;
    }

    .modal-actions .btn {
      background: var(--primary-gradient);
      padding: 14px 30px;
      font-size: 1rem;
    }

    .no-events {
      grid-column: 1 / -1;
      text-align: center;
      padding: 60px 20px;
      background: #fff;
      border-radius: var(--radius);
      box-shadow: var(--shadow);
    }

    .no-events p {
      font-size: 1.2rem;
      color: var(--text-light);
      margin: 0;
    }

    @media (max-width: 768px) {
      .container {
        grid-template-columns: 1fr;
        gap: 20px;
      }
      
      .page-header h1 {
        font-size: 2rem;
      }
      
      .modal-content {
        padding: 25px;
      }
      
      .details-grid {
        grid-template-columns: 1fr;
      }
      
      .modal-content h2 {
        font-size: 1.6rem;
      }
    }
  </style>
</head>
<body>

  <div class="page-header">
    <h1>Discover Events</h1>
    <p>Explore and participate in amazing events around you</p>
  </div>

  <div class="container">
    <?php if (mysqli_num_rows($result) > 0): ?>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="card">
          <div class="card-badge"><?= htmlspecialchars($row['category']); ?></div>
          <div class="card-img-container">
            <?php if (!empty($row['banner_image'])): ?>
              <img src="uploads/<?= htmlspecialchars($row['banner_image']); ?>" alt="Event Image">
            <?php else: ?>
              <img src="default-event.jpg" alt="Default Event">
            <?php endif; ?>
          </div>
          <div class="card-content">
            <h3><?= htmlspecialchars($row['title']); ?></h3>
            <div class="card-meta">
              <div class="meta-item">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2z"/></svg>
                <?= htmlspecialchars($row['event_date']); ?>
              </div>
              <div class="meta-item">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                <?= htmlspecialchars($row['venue']); ?>
              </div>
            </div>
            <p><?= substr(htmlspecialchars($row['description']), 0, 120) ?>...</p>
            <a href="javascript:void(0);" 
               class="btn viewDetails"
               data-id="<?= $row['event_id']; ?>"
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
               <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
            </a>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="no-events">
        <p>No approved events found at the moment. Check back later!</p>
      </div>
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
        <div class="detail">
          <svg class="detail-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2z"/></svg>
          <span class="label">Date:</span> <span id="modalDate"></span>
        </div>
        <div class="detail">
          <svg class="detail-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z"/><path d="M12.5 7H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
          <span class="label">Time:</span> <span id="modalTime"></span>
        </div>
        <div class="detail">
          <svg class="detail-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
          <span class="label">Venue:</span> <span id="modalVenue"></span>
        </div>
        <div class="detail">
          <svg class="detail-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M17.63 5.84C17.27 5.33 16.67 5 16 5L5 5.01C3.9 5.01 3 5.9 3 7v10c0 1.1.9 1.99 2 1.99L16 19c.67 0 1.27-.33 1.63-.84L22 12l-4.37-6.16z"/></svg>
          <span class="label">Category:</span> <span id="modalCategory"></span>
        </div>
        <div class="detail">
          <svg class="detail-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
          <span class="label">Organizer:</span> <span id="modalOrg"></span>
        </div>
        <div class="detail">
          <svg class="detail-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
          <span class="label">Max Participants:</span> <span id="modalMax"></span>
        </div>
        <div class="detail">
          <svg class="detail-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M9 16.2L4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4L9 16.2z"/></svg>
          <span class="label">Registered:</span> <span id="modalCurrent"></span>
        </div>
      </div>
      <div class="modal-actions">
        <a id="participateBtn" class="btn">
          Participate Now
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
        </a>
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

        participateBtn.href = "participate.php?id=" + btn.dataset.id;
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
      });
    });

    closeBtn.onclick = () => {
      modal.style.display = 'none';
      document.body.style.overflow = 'auto';
    }
    
    window.onclick = e => { 
      if (e.target === modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
      }
    }
  </script>

</body>
</html>