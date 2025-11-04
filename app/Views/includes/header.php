<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'BloodLink - Blood Donation System' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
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
            background-color: #f8f9fa;
        }
        
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--dark-red) 0%, var(--primary-red) 100%);
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            z-index: 1000;
            transform: translateX(-100%);
            transition: transform 0.3s ease-in-out;
        }
        
        @media (min-width: 768px) {
            .sidebar {
                transform: translateX(0);
            }
        }
        
        .sidebar.show {
            transform: translateX(0);
        }
        
        .sidebar .nav-link {
            color: white;
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.2);
            transform: translateX(5px);
        }
        
        .sidebar .nav-link i {
            width: 25px;
        }
        
        .main-content {
            margin-left: 0;
            transition: all 0.3s;
        }
        
        @media (min-width: 768px) {
            .main-content {
                margin-left: 250px;
            }
        }
        
        .navbar-brand {
            font-weight: 700;
            color: var(--primary-red) !important;
        }
        
        .btn-blood {
            background-color: var(--primary-red);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 8px 20px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-blood:hover {
            background-color: var(--dark-red);
            color: white;
            transform: translateY(-2px);
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .stat-card {
            border-left: 4px solid var(--primary-red);
        }
        
        .blood-badge {
            background-color: var(--primary-red);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 600;
        }
        
        .urgent {
            border-left: 4px solid #dc3545;
        }
        
        .high-priority {
            border-left: 4px solid #fd7e14;
        }
        
        .medium-priority {
            border-left: 4px solid #ffc107;
        }
        
        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }
        
        .overlay.show {
            display: block;
        }
        
        @media (min-width: 768px) {
            .overlay {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <?php if (session()->get('logged_in')): ?>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block sidebar">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <h4 class="text-white"><i class="fas fa-tint me-2"></i>BloodLink</h4>
                        <p class="text-light small">Welcome, <?= session()->get('user_name') ?></p>
                    </div>
                    
                    <ul class="nav flex-column">
                        <!-- Dashboard -->
                        <li class="nav-item">
                            <a class="nav-link <?= current_url() == base_url('dashboard') ? 'active' : '' ?>" href="<?= base_url('dashboard') ?>">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        
                        <?php if (session()->get('user_role') != 'admin'): ?>
                        <!-- Regular User Menu Items -->
                        
                        <!-- Profile -->
                        <li class="nav-item">
                            <a class="nav-link <?= current_url() == base_url('profile') ? 'active' : '' ?>" href="<?= base_url('profile') ?>">
                                <i class="fas fa-user"></i> Profile
                            </a>
                        </li>
                        
                        <!-- Donations -->
                        <li class="nav-item">
                            <a class="nav-link <?= current_url() == base_url('donations') ? 'active' : '' ?>" href="<?= base_url('donations') ?>">
                                <i class="fas fa-hand-holding-heart"></i> Donations
                            </a>
                        </li>
                        
                        <!-- Requests -->
                        <li class="nav-item">
                            <a class="nav-link <?= current_url() == base_url('requests') ? 'active' : '' ?>" href="<?= base_url('requests') ?>">
                                <i class="fas fa-hand-holding-medical"></i> Requests
                            </a>
                        </li>
                        
                        <!-- Blood Request -->
                        <li class="nav-item">
                            <a class="nav-link <?= current_url() == base_url('blood_requests') ? 'active' : '' ?>" href="<?= base_url('blood_requests') ?>">
                                <i class="fas fa-plus-circle"></i> Blood Request
                            </a>
                        </li>
                        
                        <!-- Search Donors -->
                        <li class="nav-item">
                            <a class="nav-link <?= current_url() == base_url('search_donors') ? 'active' : '' ?>" href="<?= base_url('search_donors') ?>">
                                <i class="fas fa-search"></i> Search Donors
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if (session()->get('user_role') == 'admin'): ?>
                        <!-- Admin Menu Items -->
                        <li class="nav-item">
                            <a class="nav-link <?= current_url() == base_url('admin/users') ? 'active' : '' ?>" href="<?= base_url('admin/users') ?>">
                                <i class="fas fa-users"></i> Manage Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= current_url() == base_url('admin/requests') ? 'active' : '' ?>" href="<?= base_url('admin/requests') ?>">
                                <i class="fas fa-list"></i> All Requests
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= current_url() == base_url('admin/donations') ? 'active' : '' ?>" href="<?= base_url('admin/donations') ?>">
                                <i class="fas fa-chart-bar"></i> Donation Stats
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <!-- Logout -->
                        <li class="nav-item mt-4">
                            <a class="nav-link text-warning" href="<?= base_url('logout') ?>">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Overlay for mobile -->
            <div id="overlay" class="overlay"></div>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <!-- Top Navigation Bar -->
                <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
                    <div class="container-fluid">
                        <!-- Mobile sidebar toggle -->
                        <button id="sidebarToggle" class="btn btn-blood d-md-none" type="button">
                            <i class="fas fa-bars"></i>
                        </button>
                        
                        <!-- Page Title -->
                        <div class="navbar-brand">
                            <?= $page_title ?? 'BloodLink' ?>
                        </div>
                        
                        <!-- User Info -->
                        <div class="navbar-nav ms-auto">
                            <span class="navbar-text me-3">
                                <i class="fas fa-user-circle me-1"></i> <?= session()->get('user_name') ?>
                            </span>
                            <?php if (session()->get('user_role') == 'admin'): ?>
                                <span class="badge bg-danger">Admin</span>
                            <?php else: ?>
                                <span class="badge bg-primary">User</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </nav>
    <?php endif; ?>

    <!-- Your page content would go here -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar on mobile
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });
        
        // Close sidebar when clicking on overlay
        document.getElementById('overlay').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
        
        // Close sidebar when clicking on a link (on mobile)
        if (window.innerWidth < 768) {
            const navLinks = document.querySelectorAll('.sidebar .nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    const sidebar = document.getElementById('sidebar');
                    const overlay = document.getElementById('overlay');
                    
                    sidebar.classList.remove('show');
                    overlay.classList.remove('show');
                });
            });
        }
    </script>
</body>
</html>