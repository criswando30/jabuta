<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?><?php echo SITE_NAME; ?></title>
    <meta name="description" content="<?php echo SITE_DESCRIPTION; ?>">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">

    <style>
        :root {
            --gorga-red: #C41E3A;
            --gorga-black: #1a1a1a;
            --gorga-gold: #D4AF37;
            --gorga-white: #F5F5F5;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--gorga-white);
        }
        
        /* Navbar dengan motif Gorga */
        .navbar {
            background: linear-gradient(135deg, var(--gorga-black) 0%, #2d2d2d 100%);
            border-bottom: 3px solid var(--gorga-red);
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            z-index: 1030;
        }
        
        .navbar-brand {
            font-weight: bold;
            font-size: 1.8rem;
            color: var(--gorga-gold) !important;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
        }
        
        .navbar-brand img {
            height: 50px;
            margin-right: 10px;
            filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.5));
        }
        
        .navbar-nav .nav-link {
            color: var(--gorga-white) !important;
            margin: 0 10px;
            transition: all 0.3s;
            font-weight: 500;
            position: relative;
        }
        
        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: var(--gorga-gold) !important;
            transform: translateY(-2px);
        }
        
        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--gorga-gold);
            transition: all 0.3s;
            transform: translateX(-50%);
        }
        
        .navbar-nav .nav-link:hover::after,
        .navbar-nav .nav-link.active::after {
            width: 80%;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--gorga-red) 0%, #8B1428 100%);
            border: none;
            font-weight: 600;
            padding: 10px 25px;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(196, 30, 58, 0.4);
        }
        
        .btn-outline-light {
            border: 2px solid var(--gorga-gold);
            color: var(--gorga-gold);
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-outline-light:hover {
            background-color: var(--gorga-gold);
            color: var(--gorga-black);
            transform: translateY(-2px);
        }
        
        /* Decorative Gorga Pattern */
        .gorga-pattern {
            background-image: 
                repeating-linear-gradient(90deg, transparent, transparent 35px, var(--gorga-red) 35px, var(--gorga-red) 36px),
                repeating-linear-gradient(0deg, transparent, transparent 35px, var(--gorga-red) 35px, var(--gorga-red) 36px);
            opacity: 0.1;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
        }
        
        .dropdown-menu {
            background-color: var(--gorga-black);
            border: 1px solid var(--gorga-gold);
        }
        
        .dropdown-item {
            color: var(--gorga-white);
            transition: all 0.3s;
        }
        
        .dropdown-item:hover {
            background-color: var(--gorga-red);
            color: var(--gorga-white);
        }
        
        /* Alert dengan aksen Gorga */
        .alert-success {
            background-color: #d4edda;
            border-left: 4px solid var(--gorga-gold);
        }
        
        .alert-danger {
            background-color: #f8d7da;
            border-left: 4px solid var(--gorga-red);
        }
        
        .alert-info {
            background-color: #d1ecf1;
            border-left: 4px solid var(--gorga-gold);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?php echo SITE_URL; ?>/">
                <img src="<?php echo SITE_URL; ?>/assets/images/logo.png" alt="JABUTA Logo" onerror="this.style.display='none'">
                JABUTA
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/">
                            <i class="fas fa-home"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reservasi.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/reservasi.php">
                            <i class="fas fa-calendar-check"></i> Reservasi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'blog.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/blog.php">
                            <i class="fas fa-newspaper"></i> Blog
                        </a>
                    </li>
                    
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'checkin.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/checkin.php">
                                <i class="fas fa-check-circle"></i> Check-in
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> <?php echo sanitize($_SESSION['username']); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/profile.php">
                                    <i class="fas fa-user-circle"></i> Profil Saya
                                </a></li>
                                <?php if (isAdmin()): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/admin/dashboard.php">
                                        <i class="fas fa-tachometer-alt"></i> Dashboard Admin
                                    </a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/logout.php">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-light ms-2" href="<?php echo SITE_URL; ?>/login.php">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-primary ms-2 text-white" href="<?php echo SITE_URL; ?>/register.php">
                                <i class="fas fa-user-plus"></i> Register
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Alert Messages -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>