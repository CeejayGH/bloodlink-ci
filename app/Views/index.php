<?php $page_title = "BloodLink - Save Lives Through Blood Donation"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BloodLink - Save Lives Through Blood Donation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        :root {
            --primary-red: #d32f2f;
            --dark-red: #b71c1c;
            --light-red: #ff6659;
            --blood-red: #8b0000;
            --light-gray: #f8f9fa;
            --dark-gray: #343a40;
        }
        
        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--light-gray);
            overflow-x: hidden;
        }
        
        /* Enhanced Navigation */
        .navbar {
            padding: 15px 0;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar.scrolled {
            padding: 8px 0;
            background-color: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
        }
        
        .navbar-brand {
            font-weight: 700;
            color: var(--primary-red) !important;
            font-size: 1.8rem;
            display: flex;
            align-items: center;
        }
        
        .navbar-brand i {
            font-size: 1.5em;
            margin-right: 10px;
        }
        
        .nav-link {
            font-weight: 500;
            margin: 0 8px;
            position: relative;
            transition: color 0.3s;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--primary-red);
            transition: width 0.3s;
        }
        
        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }
        
        .nav-link:hover,
        .nav-link.active {
            color: var(--primary-red) !important;
        }
        
        .btn-blood {
            background-color: var(--primary-red);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 8px 20px;
            font-weight: 500;
            transition: all 0.3s;
            box-shadow: 0 4px 6px rgba(210, 47, 47, 0.2);
        }
        
        .btn-blood:hover {
            background-color: var(--dark-red);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(210, 47, 47, 0.3);
        }
        
        /* Enhanced Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--blood-red) 100%);
            color: white;
            padding: 150px 0 100px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,112C672,96,768,96,864,112C960,128,1056,160,1152,160C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            background-position: center bottom;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
        }
        
        .hero-btns .btn {
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
            margin: 5px;
            transition: all 0.3s;
        }
        
        .btn-light {
            background-color: white;
            color: var(--primary-red);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .btn-light:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(0,0,0,0.15);
        }
        
        .btn-outline-light:hover {
            background-color: rgba(255,255,255,0.1);
        }
        
        /* Enhanced Features Section */
        .section-title {
            position: relative;
            margin-bottom: 60px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            width: 80px;
            height: 4px;
            background: var(--primary-red);
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }
        
        .feature-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.4s;
            margin-bottom: 30px;
            overflow: hidden;
            background: white;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }
        
        .feature-icon {
            font-size: 3.5rem;
            color: var(--primary-red);
            margin-bottom: 20px;
            transition: all 0.3s;
        }
        
        .feature-card:hover .feature-icon {
            transform: scale(1.1);
        }
        
        /* Blood Type Compatibility Section */
        .compatibility-section {
            background-color: white;
            padding: 80px 0;
        }
        
        .blood-type-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        
        .blood-type-table th {
            background-color: var(--primary-red);
            color: white;
            padding: 15px;
            text-align: center;
            font-weight: 600;
        }
        
        .blood-type-table td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }
        
        .blood-type-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .blood-type-table tr:hover {
            background-color: #f1f1f1;
        }
        
        .blood-type-table .donor-type {
            font-weight: 600;
            color: var(--dark-red);
        }
        
        .compatible {
            color: #2e7d32;
            font-weight: 600;
        }
        
        .not-compatible {
            color: #c62828;
        }
        
        /* Enhanced Footer */
        footer {
            background: linear-gradient(135deg, var(--dark-gray) 0%, #2c3034 100%);
            color: white;
            padding: 60px 0 20px;
        }
        
        .footer-links a {
            color: #ddd;
            text-decoration: none;
            transition: color 0.3s;
            display: block;
            margin-bottom: 8px;
        }
        
        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }
        
        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: rgba(255,255,255,0.1);
            color: white;
            margin-right: 10px;
            transition: all 0.3s;
        }
        
        .social-icons a:hover {
            background-color: var(--primary-red);
            transform: translateY(-3px);
        }
        
        /* Animations */
        .animate-fade-in {
            animation: fadeIn 1s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .hero-section {
                padding: 120px 0 80px;
            }
            
            .hero-btns .btn {
                display: block;
                width: 100%;
                margin-bottom: 15px;
            }
            
            .navbar-brand {
                font-size: 1.5rem;
            }
            
            .blood-type-table {
                font-size: 0.9rem;
            }
            
            .blood-type-table th,
            .blood-type-table td {
                padding: 8px 10px;
            }
        }
        
        @media (max-width: 576px) {
            .blood-type-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <!-- Enhanced Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url() ?>">
                <i class="fas fa-tint"></i>BloodLink
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="<?= base_url() ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">How It Works</a></li>
                    <li class="nav-item"><a class="nav-link" href="#compatibility">Blood Compatibility</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('login') ?>">Login</a></li>
                    <li class="nav-item"><a class="btn btn-blood ms-2" href="<?= base_url('register') ?>">Register</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Enhanced Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content animate-fade-in">
                    <h1 class="display-4 fw-bold mb-4">Donate Blood, Save Lives</h1>
                    <p class="lead mb-5">BloodLink connects blood donors with recipients in need, making the donation process faster, simpler, and more efficient than ever before.</p>
                    <div class="hero-btns d-flex flex-wrap">
                        <a href="<?= base_url('register') ?>" class="btn btn-light btn-lg">Become a Donor</a>
                        <a href="<?= base_url('register') ?>" class="btn btn-outline-light btn-lg">Request Blood</a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="pulse">
                        <i class="fas fa-heartbeat" style="font-size: 20rem; opacity: 0.2;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Enhanced Features Section -->
    <section id="features" class="py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold section-title">How BloodLink Works</h2>
                <p class="text-muted">Our platform makes blood donation and requests simple and efficient</p>
            </div>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="card feature-card text-center p-4 h-100">
                        <div class="feature-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h4>Register</h4>
                        <p class="text-muted">Create an account as a donor or recipient and provide your details in our secure system.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card text-center p-4 h-100">
                        <div class="feature-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h4>Search & Connect</h4>
                        <p class="text-muted">Find compatible donors based on blood type, location, and availability with our smart matching system.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card text-center p-4 h-100">
                        <div class="feature-icon">
                            <i class="fas fa-hand-holding-heart"></i>
                        </div>
                        <h4>Save Lives</h4>
                        <p class="text-muted">Donate blood or receive the blood you need in emergencies, making a real difference in people's lives.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Blood Type Compatibility Section -->
    <section id="compatibility" class="compatibility-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold section-title">Blood Type Compatibility</h2>
                <p class="text-muted">Find out which blood types can donate to and receive from other types</p>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="table-responsive">
                        <table class="blood-type-table">
                            <thead>
                                <tr>
                                    <th>Blood Type</th>
                                    <th>Can Donate To</th>
                                    <th>Can Receive From</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="donor-type">A+</td>
                                    <td>A+, AB+</td>
                                    <td>A+, A-, O+, O-</td>
                                </tr>
                                <tr>
                                    <td class="donor-type">A-</td>
                                    <td>A+, A-, AB+, AB-</td>
                                    <td>A-, O-</td>
                                </tr>
                                <tr>
                                    <td class="donor-type">B+</td>
                                    <td>B+, AB+</td>
                                    <td>B+, B-, O+, O-</td>
                                </tr>
                                <tr>
                                    <td class="donor-type">B-</td>
                                    <td>B+, B-, AB+, AB-</td>
                                    <td>B-, O-</td>
                                </tr>
                                <tr>
                                    <td class="donor-type">AB+</td>
                                    <td>AB+</td>
                                    <td>All Blood Types</td>
                                </tr>
                                <tr>
                                    <td class="donor-type">AB-</td>
                                    <td>AB+, AB-</td>
                                    <td>AB-, A-, B-, O-</td>
                                </tr>
                                <tr>
                                    <td class="donor-type">O+</td>
                                    <td>O+, A+, B+, AB+</td>
                                    <td>O+, O-</td>
                                </tr>
                                <tr>
                                    <td class="donor-type">O-</td>
                                    <td>All Blood Types</td>
                                    <td>O-</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="row mt-5">
                        <div class="col-md-6">
                            <div class="card feature-card p-4 h-100">
                                <h4 class="text-center mb-3">Universal Donors</h4>
                                <p class="text-muted text-center">O- blood type is the universal donor and can donate to any blood type.</p>
                                <div class="text-center">
                                    <span class="badge bg-danger fs-6 p-2">O- Universal Donor</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card feature-card p-4 h-100">
                                <h4 class="text-center mb-3">Universal Recipients</h4>
                                <p class="text-muted text-center">AB+ blood type is the universal recipient and can receive from any blood type.</p>
                                <div class="text-center">
                                    <span class="badge bg-success fs-6 p-2">AB+ Universal Recipient</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Enhanced Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <h4 class="mb-3"><i class="fas fa-tint me-2"></i>BloodLink</h4>
                    <p>Connecting blood donors with recipients to save lives efficiently and effectively through our innovative platform.</p>
                    <div class="social-icons mt-4">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="mb-3">Quick Links</h5>
                    <div class="footer-links">
                        <a href="<?= base_url() ?>">Home</a>
                        <a href="#features">How It Works</a>
                        <a href="#compatibility">Blood Compatibility</a>
                        <a href="<?= base_url('login') ?>">Login</a>
                        <a href="<?= base_url('register') ?>">Register</a>
                    </div>
                </div>
                <div class="col-lg-3 mb-4">
                    <h5 class="mb-3">Contact</h5>
                    <div class="footer-links">
                        <p><i class="fas fa-envelope me-2"></i> info@bloodlink.com</p>
                        <p><i class="fas fa-phone me-2"></i> +1 (555) 123-4567</p>
                    </div>
                </div>
            </div>
            <hr class="bg-light">
            <div class="text-center pt-3">
                <p>&copy; 2023 BloodLink. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                document.querySelector('.navbar').classList.add('scrolled');
            } else {
                document.querySelector('.navbar').classList.remove('scrolled');
            }
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Animation on scroll
        function animateOnScroll() {
            const elements = document.querySelectorAll('.feature-card');
            
            elements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 150;
                
                if (elementTop < window.innerHeight - elementVisible) {
                    element.classList.add('animate__animated', 'animate__fadeInUp');
                }
            });
        }
        
        window.addEventListener('scroll', animateOnScroll);
        // Initial check
        animateOnScroll();
    </script>
</body>
</html>