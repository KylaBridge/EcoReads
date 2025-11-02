<?php
// Prevent Clickjacking (X-Frame-Options)
header("X-Frame-Options: DENY");

// Prevent XSS attacks (Cross-Site Scripting)
header("X-XSS-Protection: 1; mode=block");

// Prevent MIME-type sniffing
header("X-Content-Type-Options: nosniff");

// Prevent caching of sensitive pages
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");

// Enforce HTTPS and HSTS (Strict Transport Security)
header("Strict-Transport-Security: max-age=31536000; includeSubDomains; preload");

// Prevent JavaScript Injection & Clickjacking with a Secure Content Security Policy (CSP)
header("Content-Security-Policy: default-src 'self'; ".
       "script-src 'self' https://cdn.jsdelivr.net; ".
       "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; ".
       "img-src 'self' data:; ".
       "font-src 'self' https://fonts.googleapis.com https://fonts.gstatic.com; ".
       "frame-ancestors 'none';");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoReads</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Custom Styles */
        body {
    background-image: url("Ecobg.gif"); /* Add the background image */
    background-attachment: fixed; /* Keep the background fixed */
    background-size: cover; /* Ensure the background covers the entire screen */
    background-position: center center; /* Center the background image */
    background-repeat: no-repeat; /* Prevent the background from repeating */
    margin: 0;
    padding: 0;
    color: #356635;
    font-family: Arial, sans-serif;
}

.container {
    width: 100%; /* Allow container to be 100% width */
    max-width: 1200px; /* Ensure container does not exceed 1200px */
    margin: 0 auto; /* Center container horizontally */
    padding: 20px; /* Add some padding around the container */
    position: relative;
    z-index: 2; /* Ensure container content appears above the background */
    background-color: rgba(56, 147, 56, 0.6); /* Semi-transparent green */
    border-radius: 10px; /* Rounded corners */
    backdrop-filter: blur(10px); /* Glass-like blur effect */
    -webkit-backdrop-filter: blur(10px); /* Safari compatibility */
}

.navbar {
    background-color: #356635;
}

.navbar-brand {
    font-weight: bold;
    color: #a8d5a8 !important;
}

.nav-link {
    color: #d4ecd4 !important;
}

.hero-section {
    text-align: center;
    padding: 100px 20px;
    color: white;
    position: relative;
    overflow: hidden;
}

.hero-section h1 {
    font-size: 4rem;
    font-weight: bold;
    text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7);
    z-index: 2;
    position: relative;
}

.hero-section p {
    font-size: 1.5rem;
    text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
    z-index: 2;
    position: relative;
}

.hero-section a {
    z-index: 2;
    position: relative;
}

.hero-section::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover; /* Ensure the background image covers the container */
    background-position: center center;
    background-repeat: no-repeat;
    background-color: rgba(0, 0, 0, 0.4); 
    opacity: 0.4;
    z-index: 1;
}

.feature-card {
    background-color: rgba(168, 213, 168, 0.6); /* Semi-transparent green */
    border: none;
    border-radius: 10px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    backdrop-filter: blur(10px); /* Glass-like blur effect */
    -webkit-backdrop-filter: blur(10px); /* Safari compatibility */
}

.feature-card:hover {
    transform: scale(1.05);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
}

.feature-card h3 {
    color: #356635;
}

.about-contact-section {
    padding: 40px 20px;
    background-color: rgba(124, 184, 124, 0.6); /* Semi-transparent green */
    border-radius: 10px;
    margin-top: 20px;
    backdrop-filter: blur(10px); /* Glass-like blur effect */
    -webkit-backdrop-filter: blur(10px); /* Safari compatibility */
}

.about-contact-section h2 {
    color: #356635;
}

.footer {
    background-color: #356635;
    color: #a8d5a8;
}

.footer a {
    color: #d4ecd4;
    text-decoration: none;
}


    </style>
</head>
<body>
    <!-- Header with Navigation -->
    <header>
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="#">EcoReads</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active" href="#">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Log In</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero-section">
        <h1>Welcome to EcoReads</h1>
        <p>Your source for green insights, sustainable stories, and eco-friendly inspiration. Discover, explore, and grow with us.</p>
    </section>

    <!-- Features Section -->
    <main class="container my-5">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card feature-card">
                    <div class="card-body">
                        <h3>Eco Insights</h3>
                        <p>Dive into well-researched articles on sustainability and green living.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card feature-card">
                    <div class="card-body">
                        <h3>Green Stories</h3>
                        <p>Read stories that inspire change and a love for the planet.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card feature-card">
                    <div class="card-body">
                        <h3>Community Focus</h3>
                        <p>Join a thriving community passionate about sustainability.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- About and Contact Section -->
    <section class="about-contact-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h2>About Us</h2>
                    <p>We are a team of passionate environmentalists dedicated to bringing you the best stories, ideas, and insights for a sustainable future. Join us on this journey toward greener living.</p>
                </div>
                <div class="col-md-6">
                    <h2>Contact Us</h2>
                    <p>Have questions or want to connect? Reach out to us at <a href="mailto:contact@ecoreads.com">contact@ecoreads.com</a>.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer text-center py-4">
        <p>&copy; 2025 EcoReads. All rights reserved.</p>
        <p><a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
