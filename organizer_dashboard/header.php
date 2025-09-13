<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
    <div class="overlay" id="overlay"></div>

    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h1>AdminPanel</h1>
        </div>
        <div class="sidebar-nav">
            <a href="index.php" class="nav-item">
                Dashboard
            </a>
            <a href="add_events.php" class="nav-item">
                Add Event
            </a>
            <a href="pending_events.php" class="nav-item">
                Pending Events
            </a>
            <a href="all_events.php" class="nav-item">
                All Events
            </a>
            <a href="participants.php" class="nav-item">
                All Participants
            </a>
            <a href="participants_request.php" class="nav-item">
                Participnts Requests
            </a>
            <a href="add_annoucements.php" class="nav-item">
                Add Annoucements
            </a>
            <a href="add_media.php" class="nav-item">
                Add Media
            </a>
            <a href="certificates.php" class="nav-item">
                Certificates
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        <!-- Header -->
        <header class="header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle">☰</button>
                <h1 class="header-title">Dashboard Overview</h1>
            </div>
            <div class="header-right">
                <div class="search-box">
                    <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.35-4.35"/>
                    </svg>
                    <input type="text" class="search-input" placeholder="Search...">
                </div>
                <a href="annoucements.php" class="notification-btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    <span class="notification-badge"></span>
                </a>
                
                <div class="profile-avatar"></div>
            </div>
        </header>

        