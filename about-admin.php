<?php
require_once 'config/database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Admin - ProperFinder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/dark.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    
    body {
        background-image: url('uploads/back1.jpg');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        min-height: 100vh;
        padding: 40px 0;
        position: relative;
    }
    
    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.65);
        z-index: -1;
    }

    
        .about-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .profile-img {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #667eea;
            margin-bottom: 20px;
        }
        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #667eea;
            color: white;
            margin: 0 8px;
            transition: all 0.3s;
            text-decoration: none;
        }
        .social-icon:hover {
            transform: translateY(-3px);
            background: #764ba2;
            color: white;
        }
        .btn-back {
            background: #667eea;
            color: white;
            border-radius: 30px;
            padding: 10px 25px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-back:hover {
            background: #764ba2;
            color: white;
        }
        .info-box {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 15px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="about-card text-center">
                    <!-- Back Button -->
                    <a href="index.php" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Back to Home
                    </a>
                    
                    <!-- Profile Picture -->
                    <!-- Profile Picture -->
<div class="mt-4">
    <img src="uploads/akin.jpeg" alt="Admin Profile" 
         style="width: 200px; height: 200px; border-radius: 50%; object-fit: contain; background-color: #f0f0f0; border: 4px solid #667eea; padding: 2px;" 
         onerror="this.src='https://ui-avatars.com/api/?background=667eea&color=fff&name=Admin&size=150'">
</div>
                    
                    <!-- Admin Info -->
                    <h2 class="mt-3">Akiola Sobur-Isola</h2>
                    <p class="text-muted">System Administrator | ProperFinder</p>
                    
                    <div class="info-box">
                        <h4><i class="fas fa-info-circle"></i> About This System</h4>
                        <p class="text-muted">
                            ProperFinder is a platform designed to connect students with the best hostels at the location of their choice. 
                            Students can search for accomodations based on location and room type, view detailed information, 
                            submit visit requests, and leave reviews – all without needing to create an account.
                        </p>
                    </div>
                    
                    <div class="info-box">
                        <h4><i class="fas fa-user"></i> About the Admin</h4>
                        <p class="text-muted">
                            The admin manages all accommodation listings, reviews student requests, and ensures accurate availability 
                            information. As the middle agent, the admin contacts hostel owners on behalf of students to 
                            confirm room availability and schedule visits.
                        </p>
                    </div>
                    
                    <div class="mt-4">
                        <h4><i class="fas fa-link"></i> Connect With Me</h4>
                        <div class="mt-3">
                            <a href="https://facebook.com/" target="_blank" class="social-icon">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://twitter.com/" target="_blank" class="social-icon">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://instagram.com/" target="_blank" class="social-icon">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="https://linkedin.com/in/AKIOLA SOBUR-ISOLA" target="_blank" class="social-icon">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="mailto:akinishola202@gmail.com" class="social-icon">
                                <i class="fas fa-envelope"></i>
                            </a>
                        </div>
                        <p class="text-muted mt-3">
                            <i class="fas fa-envelope"></i> Email: akinishola202@gmail.com
                        </p>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div>
                        <h4><i class="fas fa-cogs"></i> System Features</h4>
                        <div class="row text-start mt-3">
                            <div class="col-md-6">
                                <ul>
                                    <li>Search accommodations by location</li>
                                    <li>Filter by room type</li>
                                    <li>View accommodation details & photos</li>
                                    <li>Submit visit requests</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul>
                                    <li>Leave reviews & ratings</li>
                                    <li>Admin dashboard for management</li>
                                    <li>Request tracking (pending/solved)</li>
                                    
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <small class="text-muted">
                            &copy; <?= date('Y') ?> ProperFinder. All rights reserved.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>