<?php
require_once 'config/database.php';

$hostel_id = $_GET['id'] ?? 0;

// Fetch hostel details
$stmt = $pdo->prepare("SELECT * FROM hostels WHERE id = ?");
$stmt->execute([$hostel_id]);
$hostel = $stmt->fetch();

if (!$hostel) {
    die("<div class='container mt-5'><h1>Hostel not found</h1><a href='index.php'>Back to search</a></div>");
}

// Fetch rooms for this hostel
$stmt = $pdo->prepare("SELECT * FROM rooms WHERE hostel_id = ?");
$stmt->execute([$hostel_id]);
$rooms = $stmt->fetchAll();

// Fetch facilities
$stmt = $pdo->prepare("SELECT facility_name FROM facilities WHERE hostel_id = ?");
$stmt->execute([$hostel_id]);
$facilities = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Fetch images
$stmt = $pdo->prepare("SELECT image_url FROM hostel_images WHERE hostel_id = ?");
$stmt->execute([$hostel_id]);
$images = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Fetch approved reviews
$stmt = $pdo->prepare("SELECT * FROM reviews WHERE hostel_id = ? AND is_approved = 1 ORDER BY created_at DESC");
$stmt->execute([$hostel_id]);
$reviews = $stmt->fetchAll();

// Calculate average rating
$stmt = $pdo->prepare("SELECT AVG(rating) as avg_rating FROM reviews WHERE hostel_id = ? AND is_approved = 1");
$stmt->execute([$hostel_id]);
$avg_rating = round($stmt->fetch()['avg_rating'] ?? 0, 1);

$room_labels = [
    'single' => 'Single Room (1 person)',
    'double' => '2-in-1 Room (2 persons)',
    'triple' => '3-in-1 Room (3 persons)',
    'quad' => '4-in-1 Room (4 persons)'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($hostel['name']) ?> - Property Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/dark2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f5f5f5;
        }
        .hostel-image {
            height: 400px;
            object-fit: cover;
            cursor: pointer;
        }
        .rating-star {
            color: #ffc107;
        }
        .facility-badge {
            background: #e9ecef;
            padding: 8px 15px;
            border-radius: 20px;
            margin: 5px;
            display: inline-block;
        }
        .room-card {
            border-left: 4px solid #667eea;
            margin-bottom: 15px;
            background: white;
        }
        .btn-request {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
        }
        .btn-request:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46a0 100%);
            color: white;
        }
        .review-card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .sticky-card {
            position: sticky;
            top: 20px;
        }
        footer {
            background: #2d3748 !important;
            color: white;
            padding: 30px 0;
            margin-top: 50px;
        }
        .btn-outline-dark {
    background: #2d3748 !important;
    color: white !important;
    border: none !important;
}

.btn-outline-dark:hover {
    background: #1a202c !important;
    color: white !important;
}
        /* Gallery Styles */
        .gallery-item {
            position: relative;
            cursor: pointer;
            overflow: hidden;
            border-radius: 12px;
            transition: transform 0.3s ease;
        }
        .gallery-item:hover {
            transform: scale(1.02);
        }
        .gallery-thumb {
            width: 100%;
            height: 180px;
            object-fit: cover;
            transition: all 0.3s ease;
        }
        .gallery-item:hover .gallery-thumb {
            filter: brightness(0.7);
        }
        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            border-radius: 12px;
        }
        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }
        .gallery-overlay i {
            color: white;
            font-size: 2rem;
        }
        /* Full Screen Modal Navigation Buttons */
#prevImage, #nextImage {
    background: rgba(255,255,255,0.8) !important;
    border: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.3);
}

#prevImage:hover, #nextImage:hover {
    background: white !important;
    transform: scale(1.05);
}

/* Hide scrollbar on modal */
.modal-fullscreen {
    overflow: hidden;
}
/* Make Close Button More Visible */
.modal-header .btn-close {
    background-color: rgba(255,255,255,0.3) !important;
    border-radius: 50% !important;
    padding: 12px !important;
    opacity: 1 !important;
    filter: brightness(0) invert(1);
}

.modal-header .btn-close:hover {
    background-color: rgba(255,255,255,0.6) !important;
    transform: scale(1.1);
}
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-home"></i> ProperFinder
        </a>
        <a href="index.php" class="btn btn-outline-dark"> Back to Search</a>
    </div>
</nav>

<div class="container py-4">
    <!-- Hostel Title & Location -->
    <div class="mb-4">
        <h1><?= htmlspecialchars($hostel['name']) ?></h1>
        <p class="text-muted">
            <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($hostel['location']) ?>
        </p>
        <?php if($avg_rating > 0): ?>
            <div>
                <?php for($i = 1; $i <= 5; $i++): ?>
                    <i class="fas fa-star rating-star <?= $i <= $avg_rating ? '' : 'text-secondary' ?>"></i>
                <?php endfor; ?>
                <span class="ms-2"><?= $avg_rating ?> out of 5 (<?= count($reviews) ?> reviews)</span>
            </div>
        <?php endif; ?>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Image Gallery Carousel -->
            <div id="hostelCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php 
                    $allImages = array_merge([$hostel['cover_image']], $images);
                    $allImages = array_filter($allImages);
                    foreach($allImages as $index => $img): 
                    ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                            <img src="<?= htmlspecialchars($img) ?>" class="d-block w-100 hostel-image" alt="Hostel Image" onclick="openFullScreen('<?= htmlspecialchars($img) ?>')">
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#hostelCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon bg-dark rounded-circle p-3"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#hostelCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon bg-dark rounded-circle p-3"></span>
                </button>
            </div>

            <!-- Description -->
            <div class="card mb-4">
                <div class="card-body">
                    <h3><i class="fas fa-info-circle"></i> About This Property</h3>
                    <p><?= nl2br(htmlspecialchars($hostel['description'])) ?></p>
                </div>
            </div>
            
            <!-- Gallery Section -->
            <div class="card mb-4">
                <div class="card-body">
                    <h3><i class="fas fa-images"></i> Property Gallery</h3>
                    <p class="text-muted small">Click on any image to view</p>
                    
                    <div class="row">
                        <?php 
                        $galleryImages = array_merge([$hostel['cover_image']], $images);
                        $galleryImages = array_filter($galleryImages);
                        
                        if(count($galleryImages) > 0):
                            foreach($galleryImages as $img): 
                        ?>
                            <div class="col-6 col-md-4 col-lg-3 mb-3">
                                <div class="gallery-item" onclick="openFullScreen('<?= htmlspecialchars($img) ?>')">
                                    <img src="<?= htmlspecialchars($img) ?>" class="img-fluid rounded gallery-thumb" alt="Hostel Image">
                                    <div class="gallery-overlay">
                                        <i class="fas fa-search-plus"></i>
                                    </div>
                                </div>
                            </div>
                        <?php 
                            endforeach;
                        else:
                        ?>
                            <div class="col-12">
                                <p class="text-muted">No images available for this property.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Room Types & Prices -->
            <div class="card mb-4">
                <div class="card-body">
                    <h3><i class="fas fa-bed"></i> Room Types & Prices</h3>
                    <?php foreach($rooms as $room): ?>
                        <div class="room-card p-3 rounded">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?= $room_labels[$room['room_type']] ?></strong>
                                    <div class="text-muted small">Available: <?= $room['available_count'] ?> rooms</div>
                                    <div class="small text-muted mt-1">Last updated: <?= date('M j, Y', strtotime($room['updated_at'])) ?></div>
                                </div>
                                <div>
                                <span class="h5 text-primary">GHC<?= number_format($room['price_per_month'], 2) ?></span>
<span class="text-muted">/ <?= $room['price_period'] ?? 'semester' ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Facilities -->
            <div class="card mb-4">
                <div class="card-body">
                    <h3><i class="fas fa-concierge-bell"></i> Facilities & Amenities</h3>
                    <?php foreach($facilities as $facility): ?>
                        <span class="facility-badge">
                            <i class="fas fa-check-circle text-success"></i> <?= htmlspecialchars($facility) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="card mb-4">
                <div class="card-body">
                    <h3><i class="fas fa-star"></i> Student Reviews</h3>
                    
                    <!-- Review Form -->
                    <div class="bg-light p-3 rounded mb-4">
                        <h5>Leave a Review</h5>
                        <form id="reviewForm">
                            <input type="hidden" name="hostel_id" value="<?= $hostel_id ?>">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <input type="text" name="student_name" class="form-control" placeholder="Your Name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <select name="rating" class="form-select" required>
                                        <option value="">Rate this property</option>
                                        <option value="5">⭐⭐⭐⭐⭐ - Excellent</option>
                                        <option value="4">⭐⭐⭐⭐ - Good</option>
                                        <option value="3">⭐⭐⭐ - Average</option>
                                        <option value="2">⭐⭐ - Poor</option>
                                        <option value="1">⭐ - Terrible</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <textarea name="comment" class="form-control" rows="3" placeholder="Share your experience..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-success">Submit Review</button>
                        </form>
                        <div id="reviewMessage" class="mt-2"></div>
                    </div>

                    <!-- Existing Reviews -->
                    <?php if(count($reviews) > 0): ?>
                        <?php foreach($reviews as $review): ?>
                            <div class="review-card">
                                <div class="d-flex justify-content-between">
                                    <strong><?= htmlspecialchars($review['student_name']) ?></strong>
                                    <small class="text-muted"><?= date('M d, Y', strtotime($review['created_at'])) ?></small>
                                </div>
                                <div class="my-2">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star rating-star <?= $i <= $review['rating'] ? '' : 'text-secondary' ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <p class="mb-0"><?= nl2br(htmlspecialchars($review['comment'])) ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No reviews yet. Be the first to review this hostel!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Request Visit Card (Sticky) -->
            <div class="card shadow-sm sticky-card">
                <div class="card-body text-center">
                    <i class="fas fa-calendar-check fa-3x text-primary mb-3"></i>
                    <h4>Want to Visit?</h4>
                    <p class="text-muted">Request a visit to see this property in person.</p>
                    <button class="btn btn-request btn-lg w-100" data-bs-toggle="modal" data-bs-target="#requestModal">
                        Request Visit 
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Request Visit Modal (Popup) -->
<div class="modal fade" id="requestModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Request Property Visit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="requestForm">
                    <input type="hidden" name="hostel_id" value="<?= $hostel_id ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Your Name *</label>
                        <input type="text" name="student_name" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Contact (Phone/Email) *</label>
                        <input type="text" name="contact" class="form-control" placeholder="0912345678 or email@example.com" required>
                        <small class="text-muted">The admin will contact you using this info</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Property</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($hostel['name']) ?>" disabled>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Room Type Interested In</label>
                        <select name="room_type_requested" class="form-select">
                            <option value="">Any room type</option>
                            <?php foreach($rooms as $room): ?>
                                <option value="<?= $room['room_type'] ?>">
                                    <?= $room_labels[$room['room_type']] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
    <label class="form-label">Preferred Visit Date *</label>
    <input type="text" name="visit_date" class="form-control" placeholder="DD/MM/YYYY" id="visit_date" required>
    <small class="text-muted">Format: Day/Month/Year (e.g., 25/12/2024)</small>
</div>
                    
                    <!-- DISCLAIMER -->
                    <div class="d-flex align-items-start" style="background-color: #fff8e7; padding: 12px 15px; border-radius: 8px; margin-bottom: 15px;">
                        <i class="fas fa-info-circle" style="color: #856404; font-size: 18px; margin-right: 12px; margin-top: 2px;"></i>
                        <div style="font-size: 13px; color: #856404;">
                            <strong class="d-block mb-1">Important Note:</strong>
                            <ul class="mb-0" style="margin-left: 20px;">
                                <li>This is a <strong>visit request only</strong>, not a room reservation.</li>
                                <li>Rooms are on a <strong>first-come, first-served</strong> basis.</li>
                                <li>The admin will contact you within <strong>24 hours</strong> to confirm availability.</li>
                                
                               
                            </ul>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-request w-100">Submit Request</button>
                </form>
                <div id="requestMessage" class="mt-3"></div>
            </div>
        </div>
    </div>
</div>

<!-- Full Screen Image Modal with Navigation -->
<!-- Full Screen Image Modal with Navigation -->
<div class="modal fade" id="galleryModal" tabindex="-1" data-bs-backdrop="true" data-bs-keyboard="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content" style="background: rgba(0,0,0,0.95);">
            
            <div class="modal-body d-flex align-items-center justify-content-between" style="position: relative;">
                <!-- Previous Button -->
                <button id="prevImage" class="btn btn-light rounded-circle" style="width: 50px; height: 50px; font-size: 24px; position: absolute; left: 20px; z-index: 10; opacity: 0.7;">
                    <i class="fas fa-chevron-left"></i>
                </button>
                
                <!-- Current Image -->
                <div class="d-flex justify-content-center w-100">
                    <img id="fullScreenImage" src="" alt="Full size" style="max-width: 100%; max-height: 85vh; object-fit: contain;">
                </div>
                
                <!-- Next Button -->
                <button id="nextImage" class="btn btn-light rounded-circle" style="width: 50px; height: 50px; font-size: 24px; position: absolute; right: 20px; z-index: 10; opacity: 0.7;">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            
            <!-- Bottom Bar with Close Button -->
            <div style="background: rgba(0,0,0,0.8); padding: 15px; text-align: center; border-top: 1px solid rgba(255,255,255,0.2);">
                <div style="display: flex; justify-content: center; align-items: center; gap: 30px;">
                    <span style="color: white; font-size: 14px;" id="imageCounter">Image 1 of 1</span>
                    
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" style="padding: 8px 25px; font-size: 16px; border-radius: 30px;">
                        <i class="fas fa-times"></i> Close Full Screen
                    </button>
                    
                    
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<footer>
    <div class="container text-center">
        <p>&copy; <?= date('Y') ?> ProperFinder. Find your perfect home away from home.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Store all images for gallery navigation
let galleryImages = [];
let currentImageIndex = 0;

// Function to open full screen with navigation
function openFullScreen(imageUrl) {
    // Get all images from the page (both carousel and gallery)
    let allImageElements = document.querySelectorAll('.hostel-image, .gallery-thumb');
    
    // Extract src from each image element
    galleryImages = [];
    allImageElements.forEach(function(img) {
        let src = img.getAttribute('src');
        if (src && !galleryImages.includes(src)) {
            galleryImages.push(src);
        }
    });
    
    // Find the index of the clicked image
    currentImageIndex = galleryImages.indexOf(imageUrl);
    if (currentImageIndex === -1) currentImageIndex = 0;
    
    // Display the current image
    updateFullScreenImage();
    
    // Show the modal
    var modal = new bootstrap.Modal(document.getElementById('galleryModal'));
    modal.show();
}

// Update the full screen image based on current index
function updateFullScreenImage() {
    let fullScreenImg = document.getElementById('fullScreenImage');
    let counter = document.getElementById('imageCounter');
    
    if (galleryImages.length > 0 && currentImageIndex >= 0 && currentImageIndex < galleryImages.length) {
        fullScreenImg.src = galleryImages[currentImageIndex];
        counter.textContent = 'Image ' + (currentImageIndex + 1) + ' of ' + galleryImages.length;
    }
}

// Go to previous image
function prevImage() {
    if (galleryImages.length > 0) {
        currentImageIndex--;
        if (currentImageIndex < 0) {
            currentImageIndex = galleryImages.length - 1;
        }
        updateFullScreenImage();
    }
}

// Go to next image
function nextImage() {
    if (galleryImages.length > 0) {
        currentImageIndex++;
        if (currentImageIndex >= galleryImages.length) {
            currentImageIndex = 0;
        }
        updateFullScreenImage();
    }
}

// Keyboard navigation
document.addEventListener('keydown', function(e) {
    // Check if modal is open
    let modal = document.getElementById('galleryModal');
    if (modal.classList.contains('show')) {
        if (e.key === 'ArrowLeft') {
            prevImage();
        } else if (e.key === 'ArrowRight') {
            nextImage();
        } else if (e.key === 'Escape') {
            // Close modal - Bootstrap handles this automatically
        }
    }
});

// Set up event listeners when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Previous button click
    let prevBtn = document.getElementById('prevImage');
    if (prevBtn) {
        prevBtn.addEventListener('click', prevImage);
        prevBtn.addEventListener('mouseenter', function() { this.style.opacity = '1'; });
        prevBtn.addEventListener('mouseleave', function() { this.style.opacity = '0.7'; });
    }
    
    // Next button click
    let nextBtn = document.getElementById('nextImage');
    if (nextBtn) {
        nextBtn.addEventListener('click', nextImage);
        nextBtn.addEventListener('mouseenter', function() { this.style.opacity = '1'; });
        nextBtn.addEventListener('mouseleave', function() { this.style.opacity = '0.7'; });
    }
});

// Submit review via AJAX
document.getElementById('reviewForm')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    const response = await fetch('submit_review.php', { method: 'POST', body: formData });
    const result = await response.json();
    const msgDiv = document.getElementById('reviewMessage');
    if (result.success) {
        msgDiv.innerHTML = '<div class="alert alert-success">✅ Review submitted! Awaiting admin approval.</div>';
        e.target.reset();
        setTimeout(() => location.reload(), 2000);
    } else {
        msgDiv.innerHTML = '<div class="alert alert-danger">❌ ' + result.error + '</div>';
    }
});

// Submit visit request via AJAX
document.getElementById('requestForm')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    const response = await fetch('submit_request.php', { method: 'POST', body: formData });
    const result = await response.json();
    const msgDiv = document.getElementById('requestMessage');
    if (result.success) {
        msgDiv.innerHTML = '<div class="alert alert-success">✅ Request sent! The admin will contact you soon.</div>';
        e.target.reset();
        setTimeout(() => {
            const modal = bootstrap.Modal.getInstance(document.getElementById('requestModal'));
            modal.hide();
        }, 2000);
    } else {
        msgDiv.innerHTML = '<div class="alert alert-danger">❌ ' + result.error + '</div>';
    }
});
</script>

<script>
// Format date input for DD/MM/YYYY
document.getElementById('visit_date').addEventListener('input', function(e) {
    let value = this.value.replace(/\D/g, ''); // Remove non-digits
    if (value.length >= 2) {
        value = value.slice(0,2) + '/' + value.slice(2);
    }
    if (value.length >= 5) {
        value = value.slice(0,5) + '/' + value.slice(5);
    }
    this.value = value.slice(0,10); // Limit to DD/MM/YYYY
});

// Convert to YYYY-MM-DD before submitting
document.getElementById('requestForm').addEventListener('submit', function(e) {
    let dateInput = document.getElementById('visit_date');
    let parts = dateInput.value.split('/');
    if(parts.length === 3) {
        let formattedDate = parts[2] + '-' + parts[1] + '-' + parts[0];
        dateInput.value = formattedDate;
    }
});
</script>
</body>
</html>