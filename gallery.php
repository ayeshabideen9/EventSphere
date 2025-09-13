<?php
session_start();
include('header.php');
include "db.php";
// Fetch all active media
$sql = "SELECT * FROM media_gallery WHERE status='active' ORDER BY uploaded_on DESC";
$res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Event Gallery</title>
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        --hover-gradient: linear-gradient(135deg, #2575fc 0%, #6a11cb 100%);
        --text-dark: #343a40;
        --text-muted: #6c757d;
        --transition-speed: 0.3s;
        --shadow-light: 0 4px 12px rgba(0, 0, 0, 0.1);
        --shadow-dark: 0 6px 15px rgba(0, 0, 0, 0.2);
    }
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f8f9fa;
        color: var(--text-dark);
        line-height: 1.6;
        overflow-x: hidden;
        min-height: 100vh;
    }

    /* Animated background with particles */
    .particles-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        overflow: hidden;
    }

    .particle {
        position: absolute;
        border-radius: 50%;
        background: rgba(106, 17, 203, 0.1);
        animation: floatParticle 15s infinite linear;
    }

    @keyframes floatParticle {
        0% {
            transform: translateY(0) translateX(0) rotate(0deg);
            opacity: 0;
        }
        10% {
            opacity: 1;
        }
        90% {
            opacity: 1;
        }
        100% {
            transform: translateY(-100vh) translateX(100vw) rotate(360deg);
            opacity: 0;
        }
    }

    h1 {
        text-align: center;
        margin: 40px 0 30px;
        color: var(--text-dark);
        font-size: 3rem;
        font-weight: 800;
        letter-spacing: 1px;
        position: relative;
    }

    h1::after {
        content: '';
        position: absolute;
        bottom: -15px;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 4px;
        background: var(--primary-gradient);
        border-radius: 2px;
        animation: underlineGlow 2s ease-in-out infinite;
    }

    @keyframes underlineGlow {
        0%, 100% { width: 100px; opacity: 0.7; }
        50% { width: 150px; opacity: 1; }
    }

    .container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
        position: relative;
        z-index: 2;
    }

    .gallery-controls {
        display: flex;
        justify-content: center;
        margin-bottom: 30px;
        gap: 15px;
    }

    .filter-btn {
        padding: 10px 20px;
        background: white;
        border: 1px solid #e0e0e0;
        color: var(--text-muted);
        border-radius: 30px;
        cursor: pointer;
        transition: all var(--transition-speed);
        box-shadow: var(--shadow-light);
    }

    .filter-btn:hover, .filter-btn.active {
        background: var(--primary-gradient);
        color: white;
        box-shadow: var(--shadow-dark);
        border-color: transparent;
    }

    .gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        grid-auto-rows: 250px;
        gap: 30px;
        padding: 20px 0 50px;
    }

    .gallery-item {
        position: relative;
        overflow: hidden;
        border-radius: 15px;
        background: white;
        box-shadow: var(--shadow-light);
        transition: all var(--transition-speed);
        cursor: pointer;
    }

    .gallery-item:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-dark);
    }

    .gallery-item img, .gallery-item video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: all 0.4s ease;
    }

    .gallery-item:hover img,
    .gallery-item:hover video {
        transform: scale(1.1);
    }

    .overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        background: linear-gradient(transparent, rgba(0,0,0,0.8));
        color: #fff;
        padding: 20px;
        opacity: 0;
        transform: translateY(100%);
        transition: all var(--transition-speed);
        z-index: 2;
    }

    .overlay p {
        margin: 0;
        font-size: 14px;
        line-height: 1.5;
        font-weight: 500;
    }

    .gallery-item:hover .overlay {
        opacity: 1;
        transform: translateY(0);
    }

    .gallery-item.large {
        grid-row: span 2;
        grid-column: span 2;
    }

    .gallery-item.large::after {
        content: '✨ Featured';
        position: absolute;
        top: 15px;
        right: 15px;
        font-size: 14px;
        font-weight: 600;
        padding: 5px 12px;
        background: var(--primary-gradient);
        border-radius: 20px;
        z-index: 3;
        color: white;
        box-shadow: var(--shadow-light);
    }

    /* Loading animation */
    .gallery-item img, .gallery-item video {
        opacity: 0;
        animation: fadeInUp 0.8s ease forwards;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Add staggered animation delays */
    .gallery-item:nth-child(1) img, .gallery-item:nth-child(1) video { animation-delay: 0.1s; }
    .gallery-item:nth-child(2) img, .gallery-item:nth-child(2) video { animation-delay: 0.2s; }
    .gallery-item:nth-child(3) img, .gallery-item:nth-child(3) video { animation-delay: 0.3s; }
    .gallery-item:nth-child(4) img, .gallery-item:nth-child(4) video { animation-delay: 0.4s; }
    .gallery-item:nth-child(5) img, .gallery-item:nth-child(5) video { animation-delay: 0.5s; }
    .gallery-item:nth-child(6) img, .gallery-item:nth-child(6) video { animation-delay: 0.6s; }

    /* Empty state styling */
    .empty-state {
        text-align: center;
        color: var(--text-muted);
        font-size: 1.2rem;
        margin: 60px 0;
        padding: 40px;
        background: white;
        border-radius: 15px;
        box-shadow: var(--shadow-light);
        grid-column: 1 / -1;
    }

    .empty-state i {
        font-size: 3rem;
        display: block;
        margin-bottom: 20px;
        opacity: 0.7;
        color: #6a11cb;
    }

    /* Responsive design */
    @media (max-width: 1100px) {
        .gallery {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            grid-auto-rows: 220px;
        }
    }

    @media (max-width: 768px) {
        h1 {
            font-size: 2.2rem;
            margin: 30px 0 20px;
        }
        
        .gallery {
            grid-template-columns: 1fr;
            grid-auto-rows: 250px;
            gap: 20px;
        }
        
        .gallery-item.large {
            grid-row: span 1;
            grid-column: span 1;
        }
        
        .container {
            padding: 0 15px;
        }
        
        .gallery-controls {
            flex-wrap: wrap;
        }
    }

    /* Video controls styling */
    .gallery-item video::-webkit-media-controls-panel {
        background: rgba(0,0,0,0.8);
        border-radius: 10px;
    }

    /* Scrollbar styling */
    ::-webkit-scrollbar {
        width: 10px;
    }

    ::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    ::-webkit-scrollbar-thumb {
        background: var(--primary-gradient);
        border-radius: 5px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: var(--hover-gradient);
    }

    /* Footer styling */
    .footer {
        text-align: center;
        padding: 30px 20px;
        margin-top: 20px;
        color: var(--text-muted);
        font-size: 0.9rem;
        border-top: 1px solid #e0e0e0;
        background: white;
    }

    /* Lightbox modal */
    .lightbox {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.9);
        z-index: 1000;
        justify-content: center;
        align-items: center;
        opacity: 0;
        transition: opacity var(--transition-speed);
    }

    .lightbox.active {
        display: flex;
        opacity: 1;
    }

    .lightbox-content {
        max-width: 90%;
        max-height: 90%;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 0 30px rgba(0,0,0,0.5);
    }

    .lightbox-close {
        position: absolute;
        top: 20px;
        right: 20px;
        color: white;
        font-size: 30px;
        cursor: pointer;
        background: rgba(0,0,0,0.5);
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: all var(--transition-speed);
    }

    .lightbox-close:hover {
        background: var(--primary-gradient);
        transform: rotate(90deg);
    }
</style>
</head>
<body>
<!-- Animated background particles -->
<div class="particles-container" id="particles"></div>

<h1>Our Event Gallery</h1>
<div class="container">
    <div class="gallery-controls">
        <button class="filter-btn active" data-filter="all">All Media</button>
        <button class="filter-btn" data-filter="image">Photos</button>
        <button class="filter-btn" data-filter="video">Videos</button>
    </div>
    
    <div class="gallery">
        <?php
        if (mysqli_num_rows($res) > 0) {
            $count = 0;
            while ($row = mysqli_fetch_assoc($res)) {
                $file_type = $row['file_type'];
                $file_url  = $row['file_url'];
                $caption   = $row['caption'];
                // Make every 4th item "large"
                $class = ($count % 4 == 0) ? "gallery-item large" : "gallery-item";
                echo "<div class='$class' data-type='$file_type'>";
                if ($file_type == 'image') {
                    echo "<img src='$file_url' alt='gallery image'>";
                } elseif ($file_type == 'video') {
                    echo "<video src='$file_url' controls></video>";
                }
                echo "<div class='overlay'><p>$caption</p></div>";
                echo "</div>";
                $count++;
            }
        } else {
            echo "<div class='empty-state'><i>📷</i>✨ No media uploaded yet. Your amazing moments will appear here! ✨</div>";
        }
        ?>
    </div>
</div>

<!-- Lightbox for media -->
<div class="lightbox" id="lightbox">
    <div class="lightbox-content" id="lightbox-content"></div>
    <div class="lightbox-close" id="lightbox-close">&times;</div>
</div>

<div class="footer">
    &copy; <?php echo date('Y'); ?> Event Gallery | All Rights Reserved
</div>

<script>
    // Create animated particles
    function createParticles() {
        const container = document.getElementById('particles');
        const particleCount = 20;
        
        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement('div');
            particle.classList.add('particle');
            
            // Random properties
            const size = Math.random() * 15 + 5;
            const posX = Math.random() * 100;
            const posY = Math.random() * 100;
            const delay = Math.random() * 15;
            const duration = Math.random() * 10 + 15;
            
            particle.style.width = `${size}px`;
            particle.style.height = `${size}px`;
            particle.style.left = `${posX}vw`;
            particle.style.top = `${posY}vh`;
            particle.style.animationDelay = `${delay}s`;
            particle.style.animationDuration = `${duration}s`;
            
            container.appendChild(particle);
        }
    }
    
    // Filter functionality
    document.querySelectorAll('.filter-btn').forEach(button => {
        button.addEventListener('click', function() {
            // Update active button
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            this.classList.add('active');
            
            const filter = this.getAttribute('data-filter');
            const items = document.querySelectorAll('.gallery-item');
            
            items.forEach(item => {
                if (filter === 'all' || item.getAttribute('data-type') === filter) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
    
    // Lightbox functionality
    const lightbox = document.getElementById('lightbox');
    const lightboxContent = document.getElementById('lightbox-content');
    const lightboxClose = document.getElementById('lightbox-close');
    
    document.querySelectorAll('.gallery-item img, .gallery-item video').forEach(media => {
        media.addEventListener('click', function() {
            const mediaType = this.tagName.toLowerCase();
            const mediaSrc = this.getAttribute('src');
            
            if (mediaType === 'img') {
                lightboxContent.innerHTML = `<img src="${mediaSrc}" style="width:100%;height:auto;">`;
            } else {
                lightboxContent.innerHTML = `<video src="${mediaSrc}" controls autoplay loop style="width:100%;height:auto;"></video>`;
            }
            
            lightbox.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    });
    
    lightboxClose.addEventListener('click', function() {
        lightbox.classList.remove('active');
        document.body.style.overflow = 'auto';
    });
    
    lightbox.addEventListener('click', function(e) {
        if (e.target === lightbox) {
            lightbox.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
    });
    
    // Initialize on page load
    window.addEventListener('load', function() {
        createParticles();
    });
</script>
</body>
</html>