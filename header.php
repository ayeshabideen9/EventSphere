<!-- header.php -->
<style>
:root {
    --primary-gradient: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
    --hover-gradient: linear-gradient(135deg, #2575fc 0%, #6a11cb 100%);
    --text-light: #ffffff;
    --text-muted: rgba(255, 255, 255, 0.85);
    --transition-speed: 0.3s;
    --shadow-light: 0 4px 12px rgba(0, 0, 0, 0.1);
    --shadow-dark: 0 6px 15px rgba(0, 0, 0, 0.2);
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

        .nav-links a.active {
            border-bottom: 2px solid white;
        }
        
        .btn-custom {
        background: rgba(255,255,255,0.2);
        color: var(--text-light);
        border-radius: 6px;
        padding: 0.5rem 1rem;
        font-weight: 500;
        text-decoration: none;
        transition: all var(--transition-speed);
        }

        .btn-custom:hover {
            background: var(--hover-gradient);
            color: var(--text-light);
        }

@media (max-width: 991.98px) {
    .navbar-collapse {
        background: var(--primary-gradient);
        padding: 1rem;
        border-radius: 0 0 10px 10px;
        box-shadow: var(--shadow-dark);
        flex-direction: column;
    }

    .navbar-nav {
        justify-content: flex-start;
        flex-direction: column;
        width: 100%;
        margin: 1rem 0;
    }

    .navbar-buttons {
        justify-content: flex-start;
        margin-top: 0.5rem;
    }
}
</style>

    <!-- Header -->
    <header>
        <div class="container">
            <nav class="navbar">
                <div class="logo">
                    <i class="fas fa-globe"></i>
                    <span>Event Sphere</span>
                </div>
                <ul class="nav-links">
                    <li><a href="home.php">Home</a></li>
                    <li><a href="events.php">Events</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
                 <div class="navbar-buttons ms-auto">
                <a href="login.php" class="btn-custom">Login</a>
                <a href="register.php" class="btn-custom">Register</a>
            </div>
            </nav>
        </div>
    </header>
