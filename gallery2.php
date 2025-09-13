<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Gallery | Memory Lane</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6C63FF;
            --secondary: #4A44C6;
            --accent: #FF5E94;
            --dark: #1D2130;
            --light: #F8F9FC;
            --gray: #6C757D;
            --transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7ff 0%, #e3e6ff 100%);
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
            padding-bottom: 2rem;
        }
        
        /* Header Styles */
        .header {
            text-align: center;
            padding: 4rem 1rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            position: relative;
            overflow: hidden;
            margin-bottom: 3rem;
            box-shadow: 0 5px 25px rgba(0,0,0,0.15);
        }
        
        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%23ffffff' fill-opacity='0.1' d='M0,224L48,213.3C96,203,192,181,288,160C384,139,480,117,576,122.7C672,128,768,160,864,170.7C960,181,1056,171,1152,165.3C1248,160,1344,160,1392,160L1440,160L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'%3E%3C/path%3E%3C/svg%3E");
            background-size: cover;
            background-position: center;
        }
        
        .header h1 {
            font-size: 3.2rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            position: relative;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        
        .header p {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto;
            opacity: 0.9;
            position: relative;
            font-weight: 300;
        }
        
        /* Container */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }
        
        /* Search and Filter */
        .gallery-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
            flex-wrap: wrap;
            gap: 1rem;
            background: white;
            padding: 1.2rem 2rem;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .search-box {
            display: flex;
            align-items: center;
            background: var(--light);
            border-radius: 50px;
            padding: 0.5rem 1.2rem;
            flex: 1;
            max-width: 400px;
        }
        
        .search-box input {
            border: none;
            background: transparent;
            padding: 0.5rem;
            width: 100%;
            outline: none;
            font-family: 'Poppins', sans-serif;
        }
        
        .search-box i {
            color: var(--gray);
        }
        
        .filter-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            background: var(--light);
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 500;
            color: var(--dark);
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .filter-btn:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108, 99, 255, 0.3);
        }
        
        .filter-btn.active {
            background: var(--primary);
            color: white;
        }
        
        /* Gallery Grid */
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            grid-auto-rows: 240px;
            gap: 25px;
            margin-bottom: 4rem;
        }
        
        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: var(--transition);
            cursor: pointer;
        }
        
        .gallery-item:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }
        
        .gallery-item img, 
        .gallery-item video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }
        
        .gallery-item:hover img,
        .gallery-item:hover video {
            transform: scale(1.1);
        }
        
        .gallery-item::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0) 70%);
            opacity: 0;
            transition: var(--transition);
        }
        
        .gallery-item:hover::after {
            opacity: 1;
        }
        
        .item-content {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 20px;
            color: white;
            z-index: 2;
            transform: translateY(100%);
            transition: var(--transition);
        }
        
        .gallery-item:hover .item-content {
            transform: translateY(0);
        }
        
        .item-content h3 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        
        .item-content p {
            font-size: 0.9rem;
            opacity: 0.9;
            margin-bottom: 0.5rem;
        }
        
        .item-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 0.8rem;
        }
        
        .media-type {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.9);
            color: var(--dark);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 2;
            opacity: 0;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .gallery-item:hover .media-type {
            opacity: 1;
            top: 20px;
        }
        
        .gallery-item.large {
            grid-row: span 2;
            grid-column: span 2;
        }
        
        /* No Media State */
        .no-media {
            text-align: center;
            grid-column: 1 / -1;
            padding: 5rem;
            background: white;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .no-media i {
            font-size: 4rem;
            color: var(--gray);
            margin-bottom: 1.5rem;
            opacity: 0.5;
        }
        
        .no-media h3 {
            font-size: 1.8rem;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }
        
        .no-media p {
            color: var(--gray);
            margin-bottom: 2rem;
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-primary:hover {
            background: var(--secondary);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(108, 99, 255, 0.3);
        }
        
        /* Footer */
        .footer {
            text-align: center;
            padding: 2.5rem;
            background: white;
            margin-top: 5rem;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .footer p {
            color: var(--gray);
            margin-bottom: 1rem;
        }
        
        .social-links {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--light);
            color: var(--dark);
            transition: var(--transition);
        }
        
        .social-links a:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { 
                opacity: 0; 
                transform: translateY(20px) scale(0.95); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0) scale(1); 
            }
        }
        
        .gallery-item {
            animation: fadeIn 0.6s ease-out forwards;
            opacity: 0;
        }
        
        .gallery-item:nth-child(1) { animation-delay: 0.1s; }
        .gallery-item:nth-child(2) { animation-delay: 0.2s; }
        .gallery-item:nth-child(3) { animation-delay: 0.3s; }
        .gallery-item:nth-child(4) { animation-delay: 0.4s; }
        .gallery-item:nth-child(5) { animation-delay: 0.5s; }
        .gallery-item:nth-child(6) { animation-delay: 0.6s; }
        .gallery-item:nth-child(7) { animation-delay: 0.7s; }
        .gallery-item:nth-child(8) { animation-delay: 0.8s; }
        .gallery-item:nth-child(9) { animation-delay: 0.9s; }
        .gallery-item:nth-child(10) { animation-delay: 1.0s; }
        
        /* Lightbox Modal */
        .modal {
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
            transition: opacity 0.3s ease;
        }
        
        .modal.show {
            display: flex;
            opacity: 1;
        }
        
        .modal-content {
            max-width: 90%;
            max-height: 90%;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
        }
        
        .modal-content img,
        .modal-content video {
            width: 100%;
            height: auto;
            max-height: 80vh;
            object-fit: contain;
        }
        
        .modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            color: white;
            background: rgba(0,0,0,0.5);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.5rem;
            transition: var(--transition);
        }
        
        .modal-close:hover {
            background: rgba(0,0,0,0.8);
            transform: rotate(90deg);
        }
        
        /* Responsive adjustments */
        @media (max-width: 992px) {
            .gallery {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                grid-auto-rows: 220px;
                gap: 20px;
            }
            
            .header h1 {
                font-size: 2.8rem;
            }
        }
        
        @media (max-width: 768px) {
            .header h1 {
                font-size: 2.3rem;
            }
            
            .gallery {
                grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
                grid-auto-rows: 200px;
                gap: 15px;
            }
            
            .gallery-controls {
                flex-direction: column;
                align-items: stretch;
            }
            
            .search-box {
                max-width: 100%;
            }
            
            .filter-buttons {
                justify-content: center;
            }
            
            .gallery-item.large {
                grid-column: span 1;
            }
        }
        
        @media (max-width: 576px) {
            .gallery {
                grid-template-columns: 1fr;
                grid-auto-rows: 260px;
            }
            
            .header {
                padding: 3rem 1rem;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .filter-buttons {
                flex-direction: column;
            }
            
            .filter-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Our Event Gallery</h1>
    <p>Relive the unforgettable moments captured in our events</p>
</div>

<div class="container">
    <div class="gallery-controls">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search memories...">
        </div>
        
        <div class="filter-buttons">
            <button class="filter-btn active">
                <i class="fas fa-th"></i> All
            </button>
            <button class="filter-btn">
                <i class="fas fa-image"></i> Photos
            </button>
            <button class="filter-btn">
                <i class="fas fa-video"></i> Videos
            </button>
            <button class="filter-btn">
                <i class="fas fa-star"></i> Favorites
            </button>
        </div>
    </div>
    
    <div class="gallery">
        <?php
        // Sample data for demonstration - in real scenario, this would come from the database
        $sample_media = [
            [
                'file_type' => 'image',
                'file_url' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80',
                'caption' => 'Annual Conference 2023',
                'uploaded_on' => '2023-06-15 10:30:00'
            ],
            [
                'file_type' => 'image',
                'file_url' => 'https://images.unsplash.com/photo-1532634922-8fe0b757fb13?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1172&q=80',
                'caption' => 'Team Building Workshop',
                'uploaded_on' => '2023-05-22 14:45:00'
            ],
            [
                'file_type' => 'video',
                'file_url' => 'https://player.vimeo.com/external/370331493.sd.mp4?s=6e71f3c5bb2d5c6d1e6f789f5f5b8d1a5d3c6c6c&profile_id=139&oauth2_token_id=57447761',
                'caption' => 'Product Launch Event',
                'uploaded_on' => '2023-07-10 09:15:00'
            ],
            [
                'file_type' => 'image',
                'file_url' => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1169&q=80',
                'caption' => 'Company Anniversary Celebration',
                'uploaded_on' => '2023-04-05 18:30:00'
            ],
            [
                'file_type' => 'image',
                'file_url' => 'https://images.unsplash.com/photo-1552581234-26160f608093?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80',
                'caption' => 'Tech Summit Highlights',
                'uploaded_on' => '2023-08-18 11:20:00'
            ],
            [
                'file_type' => 'video',
                'file_url' => 'https://player.vimeo.com/external/328157841.sd.mp4?s=3432f9a4f399d7bcd554d97a35e4e157b35b4f5c&profile_id=139&oauth2_token_id=57447761',
                'caption' => 'Customer Appreciation Day',
                'uploaded_on' => '2023-03-12 16:40:00'
            ]
        ];
        
        // Use sample data for demonstration
        if (empty($res) || mysqli_num_rows($res) === 0) {
            $res = $sample_media;
        }
        
        if (is_array($res) && count($res) > 0) {
            $count = 0;
            foreach ($res as $row) {
                if (is_array($row)) {
                    $file_type = $row['file_type'];
                    $file_url  = $row['file_url'];
                    $caption   = $row['caption'];
                    
                    // Format the date
                    $upload_date = date("M j, Y", strtotime($row['uploaded_on']));
                    
                    // Make every 4th item "large"
                    $class = ($count % 4 == 0) ? "gallery-item large" : "gallery-item";

                    echo "<div class='$class'>";
                    if ($file_type == 'image') {
                        echo "<img src='$file_url' alt='Event image'>";
                        echo "<div class='media-type'><i class='fas fa-image'></i> Photo</div>";
                    } elseif ($file_type == 'video') {
                        echo "<video src='$file_url' muted></video>";
                        echo "<div class='media-type'><i class='fas fa-video'></i> Video</div>";
                    }
                    echo "<div class='item-content'>";
                    echo "<h3>Event Memory</h3>";
                    echo "<p>$caption</p>";
                    echo "<div class='item-meta'>";
                    echo "<small><i class='far fa-calendar'></i> $upload_date</small>";
                    echo "<i class='fas fa-share-alt'></i>";
                    echo "</div>";
                    echo "</div>";
                    echo "</div>";

                    $count++;
                }
            }
        } else {
            echo "<div class='no-media'>";
            echo "<i class='fas fa-camera'></i>";
            echo "<h3>No Media Yet</h3>";
            echo "<p>Check back soon for event photos and videos</p>";
            echo "<button class='btn-primary'><i class='fas fa-upload'></i> Upload Media</button>";
            echo "</div>";
        }
        ?>
    </div>
</div>

<div class="footer">
    <p>&copy; <?php echo date("Y"); ?> Event Gallery. All rights reserved.</p>
    <div class="social-links">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-linkedin-in"></i></a>
    </div>
</div>

<!-- Lightbox Modal -->
<div class="modal" id="lightbox">
    <div class="modal-content">
        <span class="modal-close" id="closeModal">&times;</span>
        <img id="modalImage" src="" alt="">
        <video id="modalVideo" src="" controls></video>
    </div>
</div>

<script>
    // Simple interaction for filter buttons
    document.querySelectorAll('.filter-btn').forEach(button => {
        button.addEventListener('click', function() {
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            this.classList.add('active');
            
            // In a real implementation, this would filter the gallery
            document.querySelector('.gallery').style.opacity = '0.7';
            setTimeout(() => {
                document.querySelector('.gallery').style.opacity = '1';
            }, 300);
        });
    });
    
    // Play videos on hover
    document.querySelectorAll('video').forEach(video => {
        video.addEventListener('mouseover', () => {
            video.play();
        });
        video.addEventListener('mouseout', () => {
            video.pause();
            video.currentTime = 0;
        });
    });
    
    // Lightbox functionality
    const modal = document.getElementById('lightbox');
    const modalImg = document.getElementById('modalImage');
    const modalVideo = document.getElementById('modalVideo');
    const closeModal = document.getElementById('closeModal');
    
    document.querySelectorAll('.gallery-item img, .gallery-item video').forEach(media => {
        media.addEventListener('click', () => {
            if (media.tagName === 'IMG') {
                modalImg.src = media.src;
                modalImg.style.display = 'block';
                modalVideo.style.display = 'none';
            } else {
                modalVideo.src = media.src;
                modalVideo.style.display = 'block';
                modalImg.style.display = 'none';
            }
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        });
    });
    
    closeModal.addEventListener('click', () => {
        modal.classList.remove('show');
        document.body.style.overflow = 'auto';
        modalVideo.pause();
    });
    
    // Close modal when clicking outside
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.classList.remove('show');
            document.body.style.overflow = 'auto';
            modalVideo.pause();
        }
    });
    
    // Search functionality
    const searchInput = document.querySelector('.search-box input');
    searchInput.addEventListener('keyup', () => {
        const searchTerm = searchInput.value.toLowerCase();
        document.querySelectorAll('.gallery-item').forEach(item => {
            const caption = item.querySelector('p').textContent.toLowerCase();
            if (caption.includes(searchTerm)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });
</script>

</body>
</html>