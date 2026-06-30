<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services - ProperFinder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f5f5f5; }
        h1, h2, h3 { font-family: 'Poppins', sans-serif; }
        
        /* Hero Section */
        .hero-section {
            min-height: 400px;
            display: flex;
            align-items: center;
            position: relative;
            background-size: cover;
            background-position: center;
            margin-top: 0;
            padding-top: 100px;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.5) 100%);
        }
        .hero-content { position: relative; z-index: 2; }
        
        /* Navbar */
        .navbar { background: transparent; padding: 20px 0; transition: all 0.3s ease; }
        .navbar.scrolled { background: rgba(0, 0, 0, 0.9) !important; padding: 12px 0 !important; backdrop-filter: blur(10px); }
        .navbar-brand, .nav-link { color: white !important; }
        .nav-link:hover { color: #4361ee !important; transform: translateY(-2px); }
        .nav-link.active { color: #4361ee !important; font-weight: 600; }
        
        /* Service Cards */
        .service-card { background: white; border-radius: 20px; padding: 40px 30px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.08); transition: all 0.3s ease; height: 100%; }
        .service-card:hover { transform: translateY(-10px); }
        .service-icon { font-size: 60px; color: #4361ee; margin-bottom: 20px; }
        
        /* Footer */
        footer { background: #2d3748; color: white; padding: 20px 0; margin-top: 40px; }
        
        /* Main content */
        .main-content { margin-top: 40px; }
    </style>
</head>
<body>

<!-- Transparent Navigation Bar -->
<nav class="navbar navbar-expand-lg fixed-top" style="background: transparent; padding: 15px 0; transition: all 0.3s ease; z-index: 1000;">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand fw-bold text-white" href="index.php" style="font-size: 1.5rem;">
            <i class="fas fa-home"></i> ProperFinder
           
        </a>
        
        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="border: 1px solid white;">
            <span class="navbar-toggler-icon" style="filter: brightness(0) invert(1);"></span>
        </button>
        
        <!-- Navbar Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link text-white fw-semibold <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>" href="index.php" style="padding: 8px 20px; margin: 0 5px; border-radius: 30px;">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-semibold <?= basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : '' ?>" href="about.php" style="padding: 8px 20px; margin: 0 5px; border-radius: 30px;">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-semibold <?= basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : '' ?>" href="services.php" style="padding: 8px 20px; margin: 0 5px; border-radius: 30px;">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white fw-semibold <?= basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : '' ?>" href="contact.php" style="padding: 8px 20px; margin: 0 5px; border-radius: 30px;">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Add this CSS for navbar transition on scroll -->
<style>
    .navbar {
        transition: all 0.3s ease;
    }
    .navbar.scrolled {
        background: rgba(0, 0, 0, 0.9) !important;
        padding: 10px 0 !important;
        backdrop-filter: blur(10px);
    }
    .navbar-nav .nav-link {
        position: relative;
        transition: all 0.3s ease;
    }
    .navbar-nav .nav-link:hover {
        background: rgba(255, 255, 255, 0.1);
        color: #4361ee !important;
        transform: translateY(-2px);
    }
    .navbar-nav .nav-link.active {
        background: rgba(67, 97, 238, 0.2);
        color: #4361ee !important;
        font-weight: 600;
    }
    /* Add spacing to hero to prevent navbar overlap */
    .hero-section {
        padding-top: 100px !important;
    }
    @media (max-width: 992px) {
        .navbar-collapse {
            background: rgba(0, 0, 0, 0.95);
            padding: 20px;
            border-radius: 15px;
            margin-top: 15px;
        }
        .navbar-nav .nav-link {
            text-align: center;
            padding: 10px !important;
        }
    }
</style>

<script>
// Change navbar background on scroll
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});
</script>

<!-- Hero Section -->
<div class="hero-section" style="background-image: url('uploads/ho.jpg'); background-size: cover; background-position: center;">
    <div class="container hero-content text-center">
        <h1 class="display-4 fw-bold text-white">Our <span style="color: #4361ee;">Services</span></h1>
        <p class="lead text-white">Everything we offer to make your hostel and apartment search easier</p>
    </div>
</div>

<!-- Main Content -->
<div class="container main-content">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="service-card">
                <i class="fas fa-search service-icon"></i>
                <h3>Easy Search</h3>
                <p>Search hostels/apartments by location and room type. Find your perfect match in seconds.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="service-card">
                <i class="fas fa-calendar-check service-icon"></i>
                <h3>Visit Requests</h3>
                <p>Schedule hostel/apartment visits directly through our platform. No phone calls needed.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="service-card">
                <i class="fas fa-star service-icon"></i>
                <h3>Student Reviews</h3>
                <p>Read authentic reviews from students who have stayed at these hostels/aprtments.</p>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-4 mb-4">
            <div class="service-card">
                <i class="fas fa-shield-alt service-icon"></i>
                <h3>Verified Listings</h3>
                <p>All hostels/apartments are verified by our admin team to ensure quality and safety.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="service-card">
                <i class="fas fa-headset service-icon"></i>
                <h3>24/7 Support</h3>
                <p>Our admin is always available to answer your questions and help with requests.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="service-card">
                <i class="fas fa-mobile-alt service-icon"></i>
                <h3>Mobile Friendly</h3>
                <p>Access our platform from any device - phone, tablet, or computer.</p>
            </div>
        </div>
    </div>
</div>

<footer>
    <div class="container text-center">
        <p>&copy; <?= date('Y') ?> ProperFinder. All rights reserved.</p>
    </div>
</footer>

<script>
// Change navbar background on scroll
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>