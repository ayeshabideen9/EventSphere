<?php
include('header.php');
?>
<?php
// mycode
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventSphere - Discover Events. Connect. Celebrate.</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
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
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
         
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
        }
        
        
        /* Hero Section */
        .hero {
            /* Updated background with a college event image */
            background: 
                linear-gradient(135deg, rgba(53, 18, 90, 0.85) 0%, rgba(64, 118, 212, 0.9) 100%),
                url('data:image/jpeg;base64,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');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            
            color: white;
            padding: 7rem 0 5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,128L48,117.3C96,107,192,85,288,112C384,139,480,213,576,218.7C672,224,768,160,864,138.7C960,117,1056,139,1152,149.3C1248,160,1344,160,1392,160L1440,160L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            background-position: center bottom;
            z-index: 0;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2.5rem;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .btn-hero {
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            margin: 0 0.5rem 1rem;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: white;
            color: #6a11cb;
            border: none;
        }
        
        .btn-primary:hover {
            background: #f8f9fa;
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }
        
        .btn-outline-light:hover {
            background: white;
            color: #6a11cb;
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }
        
        /* Section Styles */
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }
        
        .section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: var(--primary-gradient);
            margin: 15px auto;
            border-radius: 2px;
        }
        
        section {
            padding: 5rem 0;
        }
        
        .bg-light {
            background-color: #f8f9fa !important;
        }
        
        /* Event Cards */
        .event-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-light);
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-dark);
        }
        
        .event-img {
            height: 200px;
            object-fit: cover;
        }
        
        .event-date {
            position: absolute;
            top: 15px;
            left: 15px;
            background: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .event-category {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--primary-gradient);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .card-title {
            font-weight: 700;
            margin-bottom: 0.8rem;
        }
        
        .card-text {
            color: var(--text-muted);
            margin-bottom: 1.2rem;
        }
        
        .btn-event {
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-event:hover {
            background: var(--hover-gradient);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(106, 17, 203, 0.3);
        }
        
        /* Search Section */
        .search-section {
            background: white;
            padding: 3rem 0;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .search-card {
            background: var(--primary-gradient);
            color: white;
            border-radius: 15px;
            padding: 2.5rem;
            box-shadow: var(--shadow-dark);
        }
        
        .form-control {
            padding: 0.8rem 1.5rem;
            border-radius: 50px;
            border: 2px solid #e1e5eb;
            font-size: 1rem;
        }
        
        .form-control:focus {
            border-color: #6a11cb;
            box-shadow: 0 0 0 3px rgba(106, 17, 203, 0.2);
        }
        
        .btn-search {
            background: white;
            color: #6a11cb;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-search:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        
        /* Categories */
        .category-card {
            text-align: center;
            padding: 2rem 1.5rem;
            border-radius: 12px;
            background: white;
            box-shadow: var(--shadow-light);
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-dark);
        }
        
        .category-icon {
            font-size: 2.5rem;
            margin-bottom: 1.2rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        /* Testimonials */
        .testimonial-card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: var(--shadow-light);
            height: 100%;
        }
        
        .testimonial-text {
            position: relative;
            padding-left: 2rem;
            margin-bottom: 1.5rem;
        }
        
        .testimonial-text::before {
            content: "";
            position: absolute;
            left: 0;
            top: -1rem;
            font-size: 4rem;
            color: #e1e5eb;
            font-family: Arial, sans-serif;
        }
        
        .testimonial-author {
            display: flex;
            align-items: center;
        }
        
        .testimonial-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 1rem;
        }
        
        /* Newsletter */
        .newsletter {
            background: var(--primary-gradient);
            color: white;
            padding: 5rem 0;
        }
        
        .newsletter-form {
            max-width: 500px;
            margin: 0 auto;
        }
        
        .newsletter .form-control {
            border: none;
            padding: 1rem 1.5rem;
        }
        
        .btn-newsletter {
            background: white;
            color: #6a11cb;
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-newsletter:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        
        /* Footer */
        /* footer {
            background: #343a40;
            color: white;
            padding: 4rem 0 2rem;
        }
        
        .footer-title {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            font-weight: 700;
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 0.7rem;
        }
        
        .footer-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }
        
        .social-icons {
            margin-top: 1.5rem;
        }
        
        .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            color: white;
            margin-right: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .social-icons a:hover {
            background: var(--primary-gradient);
            transform: translateY(-3px);
        }
        
        .copyright {
            margin-top: 3rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            color: rgba(255, 255, 255, 0.6);
        } */
        
        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            section {
                padding: 3rem 0;
            }
            
            .btn-hero {
                display: block;
                width: 80%;
                margin: 0 auto 1rem;
            }
        }
    </style>
</head>
<body>
   

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Discover Events. Connect. Celebrate.</h1>
                <p>Find and register for the best events happening around you - from academic conferences to cultural festivals and everything in between.</p>
                <div class="hero-buttons">
                    <a href="events.php" class="btn btn-primary btn-hero">Explore Events</a>
                    <a href="register.php" class="btn btn-outline-light btn-hero">Register Now</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Upcoming Events Section -->
    <section class="bg-light">
        <div class="container">
            <h2 class="section-title">Upcoming Events</h2>
            <div class="row">
                <!-- Event 1 -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="event-card card">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="card-img-top event-img" alt="Science Fair">
                            <div class="event-date">Oct 12, 2025</div>
                            <div class="event-category">Academic</div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Annual Science Fair 2025</h5>
                            <p class="card-text">Showcase innovative science projects, research presentations, and interactive demonstrations.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted"><i class="fas fa-map-marker-alt me-2"></i>Science Block Atrium</span>
                                <a href="#" class="btn btn-event">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Event 2 -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="event-card card">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1549060279-7e168fce7090?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="card-img-top event-img" alt="Basketball Championship">
                            <div class="event-date">Sep 28, 2025</div>
                            <div class="event-category">Sports</div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Inter-College Basketball Championship</h5>
                            <p class="card-text">Competitive basketball tournament featuring teams from various colleges.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted"><i class="fas fa-map-marker-alt me-2"></i>Main Sports Complex</span>
                                <a href="#" class="btn btn-event">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Event 3 -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="event-card card">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1549451372-2d37e6f2f0e3?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="card-img-top event-img" alt="Cultural Night">
                            <div class="event-date">Nov 15, 2025</div>
                            <div class="event-category">Cultural</div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Cultural Night - Harmony 2025</h5>
                            <p class="card-text">A spectacular evening of music, dance, drama, and poetry performances.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted"><i class="fas fa-map-marker-alt me-2"></i>Main Auditorium</span>
                                <a href="#" class="btn btn-event">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="events.php" class="btn btn-primary btn-lg">View All Events</a>
            </div>
        </div>
    </section>

    <!-- Search & Filter Section -->
    <section class="search-section">
        <div class="container">
            <div class="search-card">
                <h3 class="text-center mb-4">Find Your Perfect Event</h3>
                <form>
                    <div class="row g-3">
                        <div class="col-md-5">
                            <input type="text" class="form-control" placeholder="Search events by name, keyword...">
                        </div>
                        <div class="col-md-3">
                            <select class="form-select">
                                <option selected>All Categories</option>
                                <option>Academic</option>
                                <option>Sports</option>
                                <option>Cultural</option>
                                <option>Technology</option>
                                <option>Workshop</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="date" class="form-control" placeholder="Date">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-search w-100">Search</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Event Categories -->
    <section>
        <div class="container">
            <h2 class="section-title">Browse By Category</h2>
            <div class="row">
                <div class="col-md-3 col-6 mb-4">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h5>Academic</h5>
                        <p class="text-muted">Conferences, seminars, and workshops</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-basketball-ball"></i>
                        </div>
                        <h5>Sports</h5>
                        <p class="text-muted">Tournaments, matches, and competitions</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-music"></i>
                        </div>
                        <h5>Cultural</h5>
                        <p class="text-muted">Music, dance, art, and performances</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <h5>Technology</h5>
                        <p class="text-muted">Hackathons, tech talks, and coding events</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Event Gallery -->
    <section class="bg-light">
        <div class="container">
            <h2 class="section-title">Event Gallery</h2>
            <div class="row">
                <div class="col-md-3 col-6 mb-4">
                    <div class="gallery-item">
                        <img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="img-fluid rounded" alt="Gallery Image 1">
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="gallery-item">
                        <img src="https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="img-fluid rounded" alt="Gallery Image 2">
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="gallery-item">
                        <img src="https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="img-fluid rounded" alt="Gallery Image 3">
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="gallery-item">
                        <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="img-fluid rounded" alt="Gallery Image 4">
                    </div>
                </div>
            </div>
            <div class="text-center mt-4">
                <a href="gallery.php" class="btn btn-outline-primary btn-lg">View Full Gallery</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="section-title text-start">Why Choose EventSphere?</h2>
                    <p class="lead">We're dedicated to making event discovery and management seamless for everyone.</p>
                    <p>EventSphere connects event organizers with attendees, providing a platform that simplifies the entire event lifecycle from discovery to registration and feedback.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> Wide variety of events across categories</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> Easy registration and ticketing process</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> Personalized event recommendations</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> Tools for organizers to manage events</li>
                    </ul>
                    <a href="about.php" class="btn btn-primary mt-3">Learn More About Us</a>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1587825140708-dfaf72ae4b04?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="img-fluid rounded" alt="About EventSphere">
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="bg-light">
        <div class="container">
            <h2 class="section-title">What People Say About Us</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card">
                        <div class="testimonial-text">
                            <p>EventSphere made it so easy to find and register for relevant tech conferences. The platform is intuitive and the process is seamless!</p>
                        </div>
                        <div class="testimonial-author">
                            <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="User" class="testimonial-avatar">
                            <div>
                                <h6 class="mb-0">Sarah Johnson</h6>
                                <small class="text-muted">Software Developer</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card">
                        <div class="testimonial-text">
                            <p>As an event organizer, EventSphere has simplified our registration process and increased attendance. The analytics tools are fantastic!</p>
                        </div>
                        <div class="testimonial-author">
                            <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="User" class="testimonial-avatar">
                            <div>
                                <h6 class="mb-0">Michael Chen</h6>
                                <small class="text-muted">Event Organizer</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card">
                        <div class="testimonial-text">
                            <p>I've discovered so many amazing cultural events through EventSphere that I wouldn't have known about otherwise. Highly recommend!</p>
                        </div>
                        <div class="testimonial-author">
                            <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="User" class="testimonial-avatar">
                            <div>
                                <h6 class="mb-0">Emma Rodriguez</h6>
                                <small class="text-muted">College Student</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="newsletter">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="mb-3">Stay Updated with Latest Events</h2>
                    <p class="mb-4">Subscribe to our newsletter and never miss an event update</p>
                    <form class="newsletter-form">
                        <div class="input-group mb-3">
                            <input type="email" class="form-control" placeholder="Your email address" aria-label="Your email address">
                            <button class="btn btn-newsletter" type="submit">Subscribe</button>
                        </div>
                        <small class="opacity-75">We respect your privacy and will never share your information</small>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="mb-4">Ready to Explore Events or Create Your Own?</h2>
                    <a href="events.php" class="btn btn-primary btn-lg me-3">Browse Events</a>
                    <a href="register.php" class="btn btn-outline-primary btn-lg">Create Event</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
include('footer.php');
?>