<?php require_once __DIR__ . '/config/language.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>EcoSodo | Smart Waste Management</title>

    <link rel="stylesheet" href="assets/style.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<!-- NAVIGATION BAR -->

<header class="header">

    <nav class="navbar">

        <a href="index.php" class="logo">
            <i class="fas fa-leaf"></i>
            Eco<span>Sodo</span>
        </a>

        <ul class="nav-links" id="navLinks">

            <li><a href="#home">Home</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#contact">Contact</a></li>
            <li class="mobile-auth-link"><a href="auth/login.php">Login</a></li>
            <li class="mobile-auth-link"><a href="auth/register.php">Get Started</a></li>

        </ul>

        <div class="nav-buttons">

            <a href="auth/login.php" class="login-btn">
                Login
            </a>

            <a href="auth/register.php" class="register-btn">
                Get Started
            </a>

        </div>

        <button class="menu-toggle" id="menuToggle"
        aria-label="Toggle navigation">

            <i class="fas fa-bars"></i>

        </button>

    </nav>

</header>


<!-- HERO SECTION -->

<section class="hero" id="home">

    <div class="hero-content">

        <div class="hero-badge">
            <i class="fas fa-seedling"></i>
            Building a Cleaner Wolaita Sodo
        </div>

        <h1>
            Together for a
            <span>Cleaner and Greener</span>
            Wolaita Sodo
        </h1>

        <p>
            Request waste collection, report illegal dumping,
            and help create a healthier environment for
            everyone in our community.
        </p>

        <div class="hero-buttons">

            <a href="auth/login.php?next=pickup_request" class="primary-btn">
                Request Waste Pickup
                <i class="fas fa-arrow-right"></i>
            </a>

            <a href="auth/login.php?next=report_dumping" class="secondary-btn">
                <i class="fas fa-exclamation-circle"></i>
                Report Illegal Dumping
            </a>

        </div>

        <div class="hero-info">

            <div>
                <i class="fas fa-check-circle"></i>
                Easy Reporting
            </div>

            <div>
                <i class="fas fa-map-marker-alt"></i>
                Location Tracking
            </div>

            <div>
                <i class="fas fa-users"></i>
                Community Driven
            </div>

        </div>

    </div>

    <div class="hero-image">

        <div class="image-overlay">

            <i class="fas fa-recycle"></i>

            <h3>Clean Environment</h3>

            <p>Small actions create a big difference.</p>

        </div>

    </div>

</section>


<!-- STATISTICS SECTION -->

<section class="statistics">

    <div class="stat-card">

        <i class="fas fa-users"></i>

        <h2>Community</h2>

        <p>Resident Participation</p>

    </div>

    <div class="stat-card">

        <i class="fas fa-truck"></i>

        <h2>Collection</h2>

        <p>Waste Pickup Services</p>

    </div>

    <div class="stat-card">

        <i class="fas fa-map-marked-alt"></i>

        <h2>Location</h2>

        <p>Map-Based Reporting</p>

    </div>

    <div class="stat-card">

        <i class="fas fa-leaf"></i>

        <h2>Eco Friendly</h2>

        <p>Cleaner Neighborhoods</p>

    </div>

</section>


<!-- SERVICES SECTION -->

<section class="services" id="services">

    <div class="section-heading">

        <span>OUR SERVICES</span>

        <h2>How Can We Help You?</h2>

        <p>
            Our platform makes waste management easier
            and more accessible for every resident.
        </p>

    </div>


    <div class="service-container">

        <div class="service-card">

            <div class="service-icon green">
                <i class="fas fa-trash-alt"></i>
            </div>

            <h3>Waste Pickup Request</h3>

            <p>
                Request waste collection services
                from your neighborhood.
            </p>

            <a href="auth/register.php">
                Request Pickup <i class="fas fa-arrow-right"></i>
            </a>

        </div>


        <div class="service-card">

            <div class="service-icon red">
                <i class="fas fa-exclamation-triangle"></i>
            </div>

            <h3>Report Illegal Dumping</h3>

            <p>
                Report illegal waste disposal and
                help protect your environment.
            </p>

            <a href="auth/register.php">
                Report Problem <i class="fas fa-arrow-right"></i>
            </a>

        </div>


        <div class="service-card">

            <div class="service-icon blue">
                <i class="fas fa-map-marked-alt"></i>
            </div>

            <h3>Track Waste Locations</h3>

            <p>
                Identify waste collection locations
                and monitor reported problems.
            </p>

            <a href="#location">
                Explore Locations <i class="fas fa-arrow-right"></i>
            </a>

        </div>

    </div>

</section>


<!-- ABOUT SECTION -->

<section class="about" id="about">

    <div class="about-content">

        <span>ABOUT ECOSODO</span>

        <h2>Technology for a Cleaner Community</h2>

        <p>
            EcoSodo is a web-based waste management platform
            designed to improve waste collection and illegal
            dumping reporting in Wolaita Sodo.
        </p>

        <p>
            By connecting residents, administrators and
            waste collection workers, the system promotes
            community participation and environmental
            responsibility.
        </p>

        <a href="auth/register.php" class="primary-btn">
            Join Our Community
        </a>

    </div>

    <div class="about-box">

        <i class="fas fa-recycle"></i>

        <h3>Our Mission</h3>

        <p>
            Making waste management smarter,
            easier and more accessible.
        </p>

    </div>

</section>


<!-- LOCATION SECTION -->

<section class="location" id="location">

    <div class="section-heading">

        <span>OUR LOCATION</span>

        <h2>Serving Wolaita Sodo</h2>

        <p>
            Our platform focuses on improving waste
            management across neighborhoods in Wolaita Sodo.
        </p>

    </div>

    <div class="map-container">
        <iframe
            class="location-map"
            title="Map showing Wolaita Sodo, Ethiopia"
            src="https://www.openstreetmap.org/export/embed.html?bbox=37.7079%2C6.8078%2C37.8079%2C6.9078&amp;layer=mapnik&amp;marker=6.8578%2C37.7579"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen>
        </iframe>
        <p class="map-attribution">
            Map data © <a href="https://www.openstreetmap.org/copyright">OpenStreetMap contributors</a>.
            <a href="https://www.openstreetmap.org/?mlat=6.8578&amp;mlon=37.7579#map=13/6.8578/37.7579" target="_blank" rel="noopener noreferrer">Open the map</a>
        </p>
    </div>

</section>


<!-- CALL TO ACTION -->

<section class="cta">

    <h2>Be Part of a Cleaner Wolaita Sodo!</h2>

    <p>
        Join our community and help improve waste management
        in your neighborhood.
    </p>

    <a href="auth/register.php" class="cta-btn">
        Get Started Today
        <i class="fas fa-arrow-right"></i>
    </a>

</section>


<!-- FOOTER -->

<footer id="contact">

    <div class="footer-content">

        <div>

            <a href="index.php" class="logo footer-logo">
                <i class="fas fa-leaf"></i>
                Eco<span>Sodo</span>
            </a>

            <p>
                Working together for a cleaner,
                healthier and greener Wolaita Sodo.
            </p>

        </div>

        <div>

            <h3>Quick Links</h3>

            <a href="#home">Home</a>
            <a href="#services">Services</a>
            <a href="#about">About Us</a>

        </div>

        <div>

            <h3>Contact</h3>

            <a href="https://t.me/haile321"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Contact us on Telegram">
    <i class="fab fa-telegram" aria-hidden="true"></i>
    Telegram
</a>
        <a href="haileslasie96@gmail.com" aria-label="Email us">
    <i class="fas fa-envelope" aria-hidden="true"></i>
    Email
</a>


        </div>

    </div>

    <div class="copyright">

        <p>
            &copy; <?php echo date("Y"); ?>
            EcoSodo. All Rights Reserved.
        </p>

    </div>

</footer>


<script src="assets/script.js"></script>

</body>
</html>
