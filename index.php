<?php
require_once 'config/database.php';
// Get total hostel count for badge
$total_hostels_count = $pdo->query("SELECT COUNT(*) FROM hostels")->fetchColumn();

// Get unique locations for filter dropdown
$stmt = $pdo->query("SELECT DISTINCT location FROM hostels ORDER BY location");
$locations = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Build search query based on filters
$where = [];
$params = [];

if (!empty($_GET['location'])) {
    $where[] = "location LIKE :location";
    $params[':location'] = '%' . $_GET['location'] . '%';
}

if (!empty($_GET['room_type'])) {
    $where[] = "EXISTS (SELECT 1 FROM rooms WHERE rooms.hostel_id = hostels.id AND rooms.room_type = :room_type)";
    $params[':room_type'] = $_GET['room_type'];
}
if (!empty($_GET['property_type'])) {
    $where[] = "property_type = :property_type";
    $params[':property_type'] = $_GET['property_type'];
}

$whereClause = $where ? "WHERE " . implode(" AND ", $where) : "";
$stmt = $pdo->prepare("SELECT * FROM hostels $whereClause ORDER BY created_at DESC");
$stmt->execute($params);
$hostels = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProperFinder - Find Your Perfect Accommodations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f5f5;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
        }

        /* Student Portal Modern Styles */
        .hero-section {
            min-height: 450px;
            display: flex;
            align-items: center;
        }

        .hostel-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            height: 100%;
        }

        .hostel-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 30px -12px rgba(0,0,0,0.15);
        }

        .hostel-card img {
            height: 200px;
            width: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .hostel-card:hover img {
            transform: scale(1.05);
        }

        .btn-primary {
            background: #4361ee;
            border: none;
            padding: 10px 20px;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background: #3a56d4;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(67,97,238,0.3);
        }

        .search-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            padding: 25px;
            margin-top: -30px;
            position: relative;
            z-index: 3;
        }

        /* Animation on scroll */
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.5s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        footer {
    width: 100vw;
    position: relative;
    left: 50%;
    right: 50%;
    margin-left: -50vw;
    margin-right: -50vw;
    background: #2d3748;
    padding: 20px 0;
    margin-top: 40px;
}

/* Fix scrollbar issue */
body {
    overflow-x: hidden;
}

/* Ensure container doesn't restrict footer */
.container {
    max-width: 1200px;
    margin: 0 auto;
}

        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            color: white;
            margin: 0 5px;
            transition: all 0.3s;
            text-decoration: none;
        }

        .social-icon:hover {
            background: #4361ee;
            transform: translateY(-3px);
    
        }
        /* Active link highlighting */
.navbar-nav .nav-link.active {
    color: #4361ee !important;
    font-weight: 600;
}
    </style>
</head>
<body>
  <!-- Transparent Navigation Bar -->
<nav class="navbar navbar-expand-lg fixed-top" style="background: transparent; padding: 15px 0; transition: all 0.3s ease; z-index: 1000;">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand fw-bold text-white" href="index.php" style="font-size: 1.5rem;">
            <i class="fas fa-home"></i> ProperFinder
            <span class="badge bg-primary ms-2" style="font-size: 12px; vertical-align: middle;">
                <?= $total_hostels_count ?> Properties
            </span>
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
<div class="hero-section" style="background-image: url('uploads/ho.jpg'); background-size: cover; background-position: center; position: relative;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.5) 100%);"></div>
    
    <div class="container text-center" style="position: relative; z-index: 2; padding: 80px 0;">
    <h1 class="display-4 fw-bold text-white">Find A Perfect <span style="color: #4361ee;">Property</span></h1>
<p class="lead text-white" style="font-size: 1.2rem;">Discover the best properties near your university. Easy search, no login required!</p>
    </div>
</div>

<div class="container">
    <!-- Search Filters Card -->
    <div class="search-card">
        <form method="GET" action="" class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-bold">
                    <i class="fas fa-map-marker-alt text-primary"></i> Location
                </label>
                <select name="location" class="form-select form-select-lg">
                    <option value="">All Locations</option>
                    <?php foreach($locations as $loc): ?>
                        <option value="<?= htmlspecialchars($loc) ?>" <?= isset($_GET['location']) && $_GET['location'] == $loc ? 'selected' : '' ?>>
                            <?= htmlspecialchars($loc) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">
                    <i class="fas fa-bed text-primary"></i> Room Type
                </label>
                <select name="room_type" class="form-select form-select-lg">
                    <option value="">Any Room Type</option>
                    <option value="single" <?= isset($_GET['room_type']) && $_GET['room_type'] == 'single' ? 'selected' : '' ?>>Single Room (1 person)</option>
                    <option value="double" <?= isset($_GET['room_type']) && $_GET['room_type'] == 'double' ? 'selected' : '' ?>>2-in-1 Room (2 persons)</option>
                    <option value="triple" <?= isset($_GET['room_type']) && $_GET['room_type'] == 'triple' ? 'selected' : '' ?>>3-in-1 Room (3 persons)</option>
                    <option value="quad" <?= isset($_GET['room_type']) && $_GET['room_type'] == 'quad' ? 'selected' : '' ?>>4-in-1 Room (4 persons)</option>
                </select>
            </div>
            <div class="col-md-3">
    <label class="form-label fw-bold">
        <i class="fas fa-building text-primary"></i> Property Type
    </label>
    <select name="property_type" class="form-select form-select-lg">
        <option value="">All Properties</option>
        <option value="hostel" <?= isset($_GET['property_type']) && $_GET['property_type'] == 'hostel' ? 'selected' : '' ?>>Hostel</option>
        <option value="apartment" <?= isset($_GET['property_type']) && $_GET['property_type'] == 'apartment' ? 'selected' : '' ?>>Apartment</option>
    </select>
</div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>
        </form>
        
        <!-- Disclaimer -->
<div class="row mt-3">
    <div class="col-12">
        <div class="alert alert-warning small mb-0" id="disclaimerAlert">
            <i class="fas fa-info-circle"></i> 
            <strong>Note:</strong> Room availability is updated regularly. Submit a visit request and the admin will confirm current availability within 24 hours.
        </div>
    </div>
</div>

<script>
// Auto-hide disclaimer after 5 seconds
setTimeout(function() {
    let alert = document.getElementById('disclaimerAlert');
    if(alert) {
        alert.style.transition = 'opacity 0.5s ease';
        alert.style.opacity = '0';
        setTimeout(function() {
            alert.remove();
        }, 500);
    }
}, 5000); // 5000 milliseconds = 5 seconds
</script>

    <!-- Results Count -->
    <div class="mt-4 mb-3">
        <h5><i class="fas fa-building"></i> <?= count($hostels) ?> Property(ies) Found</h5>
    </div>

    <!-- Hostel Cards Grid -->
    <div class="row">
        <?php if(count($hostels) > 0): ?>
            <?php foreach($hostels as $hostel): ?>
                <div class="col-md-4 mb-4">
                    <div class="hostel-card fade-in">
                        <div class="position-relative">
                            <img src="<?= htmlspecialchars($hostel['cover_image'] ?? 'https://via.placeholder.com/600x400?text=No+Image') ?>" alt="<?= htmlspecialchars($hostel['name']) ?>">
                            <?php if($hostel['property_type'] == 'hostel'): ?>
    <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-2">
        <i class="fas fa-hotel"></i> Hostel
    </span>
<?php else: ?>
    <span class="badge bg-primary position-absolute top-0 start-0 m-2">
        <i class="fas fa-building"></i> Apartment
    </span>
<?php endif; ?>
                            <span class="position-absolute top-0 end-0 m-2 px-3 py-1 bg-white rounded-pill shadow-sm small fw-bold">
                                <i class="fas fa-bed text-primary"></i> Rooms Available
                            </span>
                        </div>
                        <div class="p-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title mb-0"><?= htmlspecialchars($hostel['name']) ?></h5>
                                <?php
                                // Get average rating for this hostel
                                $rating_stmt = $pdo->prepare("SELECT AVG(rating) as avg FROM reviews WHERE hostel_id = ? AND is_approved = 1");
                                $rating_stmt->execute([$hostel['id']]);
                                $rating = round($rating_stmt->fetch()['avg'] ?? 0, 1);
                                ?>
                                <?php if($rating > 0): ?>
                                    <div class="small">
                                        <i class="fas fa-star text-warning"></i>
                                        <span class="fw-bold"><?= $rating ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <p class="text-muted small mb-2">
                                <i class="fas fa-map-marker-alt text-primary"></i> <?= htmlspecialchars($hostel['location']) ?>
                            </p>
                            <p class="card-text small text-muted"><?= htmlspecialchars(substr($hostel['description'], 0, 80)) ?>...</p>
                            
                            <?php
// Get cheapest room price AND its period
$price_stmt = $pdo->prepare("SELECT price_per_month, price_period FROM rooms WHERE hostel_id = ? ORDER BY price_per_month ASC LIMIT 1");
$price_stmt->execute([$hostel['id']]);
$cheapest_room = $price_stmt->fetch();
$min_price = $cheapest_room['price_per_month'] ?? null;
$price_period = $cheapest_room['price_period'] ?? 'semester';
?>

<?php if($min_price): ?>
    <div class="mb-2">
        <span class="fw-bold text-primary">GHC <?= number_format($min_price, 2) ?></span>
        <span class="text-muted small">/ <?= $price_period ?></span>
    </div>
<?php endif; ?>
                            
                            <a href="hostel-details.php?id=<?= $hostel['id'] ?>" class="btn btn-primary w-100 rounded-pill">
                                View Details <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="fas fa-search fa-2x mb-2"></i>
                    <h5>No hostels found</h5>
                    <p>Try adjusting your search filters or check back later.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Footer - Full Width -->
<footer>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0 small text-white">&copy; <?= date('Y') ?> ProperFinder. Find your perfect home away from home.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <a href="about-admin.php" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-user-circle"></i> About Admin
                </a>
                <a href="https://facebook.com/yourusername" target="_blank" class="social-icon">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="https://twitter.com/yourusername" target="_blank" class="social-icon">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="https://instagram.com/yourusername" target="_blank" class="social-icon">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="mailto:akinishola202@gmail.com" class="social-icon">
                    <i class="fas fa-envelope"></i>
                </a>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-12 text-center">
                <small class="text-white">Email: akinishola202@gmail.com</small>
            </div>
        </div>
    </div>
</footer>

<script>
// Scroll animation
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if(entry.isIntersecting) {
            entry.target.classList.add('visible');
        }
    });
});

document.querySelectorAll('.hostel-card').forEach(card => {
    observer.observe(card);
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Highlight active nav link on scroll
window.addEventListener('scroll', function() {
    const sections = document.querySelectorAll('section, .hero-section');
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
    
    let current = '';
    sections.forEach(section => {
        const sectionTop = section.offsetTop - 150;
        const sectionHeight = section.offsetHeight;
        if (scrollY >= sectionTop && scrollY < sectionTop + sectionHeight) {
            current = section.getAttribute('id');
        }
    });
    
    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === '#' + current || 
            (current === '' && link.getAttribute('href') === 'index.php')) {
            link.classList.add('active');
        }
    });
});
</script>

<!-- Back to Top Button -->
<button onclick="topFunction()" id="backToTop" style="display: none; position: fixed; bottom: 30px; right: 30px; z-index: 99; border: none; outline: none; background: #4361ee; color: white; cursor: pointer; padding: 12px 16px; border-radius: 50%; font-size: 18px;">
    <i class="fas fa-arrow-up"></i>
</button>

<script>
// Back to top button
let backButton = document.getElementById("backToTop");
window.onscroll = function() {
    if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
        backButton.style.display = "block";
    } else {
        backButton.style.display = "none";
    }
};
function topFunction() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>
</body>
</html>