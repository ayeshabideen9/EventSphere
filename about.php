<?php
include('header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Event Sphere</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            color: var(--text-dark);
            line-height: 1.6;
            background-color: #f8f9fa;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header Styles */
        header {
            background: var(--primary-gradient);
            color: white;
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: var(--shadow-dark);
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
        }

        .logo i {
            margin-right: 10px;
        }

        .nav-links {
            display: flex;
            list-style: none;
        }

        .nav-links li {
            margin-left: 30px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all var(--transition-speed);
        }

        .nav-links a:hover {
            color: rgba(255, 255, 255, 0.8);
        }

        /* Hero Section */
        .hero {
            padding: 80px 0;
            text-align: center;
            background: var(--primary-gradient);
            color: white;
            border-radius: 0 0 30px 30px;
            margin-bottom: 60px;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto;
        }

        /* Section Styles */
        section {
            padding: 60px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-size: 2.5rem;
            margin-bottom: 15px;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .section-title p {
            color: var(--text-muted);
            max-width: 700px;
            margin: 0 auto;
        }

        /* About Content */
        .about-content {
            display: flex;
            align-items: center;
            gap: 40px;
            margin-bottom: 60px;
        }

        .about-text {
            flex: 1;
        }

        .about-text h3 {
            font-size: 1.8rem;
            margin-bottom: 20px;
        }

        .about-text p {
            margin-bottom: 15px;
            color: var(--text-muted);
        }

        .about-image {
            flex: 1;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: var(--shadow-dark);
        }

        .about-image img {
            width: 100%;
            height: auto;
            display: block;
            transition: transform var(--transition-speed);
        }

        .about-image img:hover {
            transform: scale(1.03);
        }

        /* Team Section */
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 30px;
        }

        .team-member {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: var(--shadow-light);
            transition: transform var(--transition-speed), box-shadow var(--transition-speed);
        }

        .team-member:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-dark);
        }

        .team-img {
            height: 250px;
            overflow: hidden;
        }

        .team-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform var(--transition-speed);
        }

        .team-member:hover .team-img img {
            transform: scale(1.1);
        }

        .team-info {
            padding: 20px;
            text-align: center;
        }

        .team-info h3 {
            margin-bottom: 5px;
        }

        .team-info p {
            color: var(--text-muted);
            margin-bottom: 15px;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .social-links a {
            color: var(--text-dark);
            transition: color var(--transition-speed);
        }

        .social-links a:hover {
            color: #6a11cb;
        }

        /* Stats Section */
        .stats {
            background: var(--primary-gradient);
            color: white;
            padding: 80px 0;
            border-radius: 30px;
            margin: 60px 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            text-align: center;
        }

        .stat-item h3 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .about-content {
                flex-direction: column;
            }
            
            .hero h1 {
                font-size: 2.2rem;
            }
            
            .nav-links {
                display: none;
            }
        }
    </style>
</head>
<body>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>About Event Sphere</h1>
            <p>Transforming college events through innovation, creativity, and seamless execution</p>
        </div>
    </section>

    <!-- About Section -->
    <section class="about">
        <div class="container">
            <div class="section-title">
                <h2>Who We Are</h2>
                <p>Learn about our mission, vision, and the passionate team behind Event Sphere</p>
            </div>

            <div class="about-content">
                <div class="about-text">
                    <h3>We Create Memorable College Events</h3>
                    <p>Event Sphere was founded in 2015 with a simple mission: to revolutionize how college events are planned and executed. We understand that college events are more than just gatherings—they're opportunities for learning, networking, and creating lasting memories.</p>
                    <p>Our team of student volunteers and professional event planners work together to create experiences that engage, inspire, and entertain. From academic conferences to cultural festivals, we handle every detail with precision and creativity.</p>
                    <p>What sets us apart is our commitment to sustainability, inclusivity, and innovation. We continuously explore new technologies and methodologies to make each event better than the last.</p>
                    <a href="#" class="btn">Our Events</a>
                </div>
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1169&q=80" alt="Event Sphere Team">
                </div>
            </div>

            <div class="about-content">
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80" alt="Event Planning">
                </div>
                <div class="about-text">
                    <h3>Our Approach</h3>
                    <p>At Event Sphere, we believe in a collaborative approach to event management. We work closely with student organizations, faculty, and administration to ensure that every event aligns with the college's values and meets the needs of the student body.</p>
                    <p>Our process begins with understanding your vision and objectives. We then develop a comprehensive plan that covers everything from venue selection and budgeting to marketing and execution.</p>
                    <p>We pride ourselves on our attention to detail, creative problem-solving, and ability to adapt to changing circumstances. Whether it's a small workshop or a large-scale festival, we treat every event with the same level of professionalism and enthusiasm.</p>
                    <a href="#" class="btn">Contact Us</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team">
        <div class="container">
            <div class="section-title">
                <h2>Our Team</h2>
                <p>The passionate individuals behind Event Sphere's success</p>
            </div>

            <div class="team-grid">
                <div class="team-member">
                    <div class="team-img">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=687&q=80" alt="Team Member">
                    </div>
                    <div class="team-info">
                        <h3>Sarah Johnson</h3>
                        <p>Founder & Director</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>

                <div class="team-member">
                    <div class="team-img">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=688&q=80" alt="Team Member">
                    </div>
                    <div class="team-info">
                        <h3>Michael Chen</h3>
                        <p>Technical Lead</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>

                <div class="team-member">
                    <div class="team-img">
                        <img src="https://images.unsplash.com/photo-1618073193730-8afc6b3b3781?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=687&q=80" alt="Team Member">
                    </div>
                    <div class="team-info">
                        <h3>Jessica Williams</h3>
                        <p>Creative Director</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>

                <div class="team-member">
                    <div class="team-img">
                        <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=687&q=80" alt="Team Member">
                    </div>
                    <div class="team-info">
                        <h3>David Martinez</h3>
                        <p>Operations Manager</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <h3>250+</h3>
                    <p>Events Organized</p>
                </div>
                <div class="stat-item">
                    <h3>50+</h3>
                    <p>College Partners</p>
                </div>
                <div class="stat-item">
                    <h3>98%</h3>
                    <p>Client Satisfaction</p>
                </div>
                <div class="stat-item">
                    <h3>12k+</h3>
                    <p>Students Engaged</p>
                </div>
            </div>
        </div>
    </section>

</body>
</html>
<?php
include('footer.php');
?>