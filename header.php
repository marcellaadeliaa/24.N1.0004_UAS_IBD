<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Buku UAS | 24.N1.0004 - Marcella Adelia Putri</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* ============================================
           VARIABLES & ROOT STYLES - NEW COLOR PALETTE
           ============================================ */
        :root {
            /* Primary Colors */
            --marigold: #E59D2C;
            --buff: #F3D58D;
            --pearl: #EBDDC5;
            --police-blue: #2E4365;
            --citrine-brown: #8A3B08;
            
            /* Derived Colors */
            --marigold-light: #F2C77D;
            --marigold-dark: #B87A15;
            --buff-light: #F8E9C4;
            --police-blue-light: #3D567A;
            --police-blue-dark: #1E2C42;
            --citrine-light: #A85B1C;
            
            /* System Colors */
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
            
            /* Neutral Colors */
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --gray-light: #e9ecef;
            --gray-medium: #adb5bd;
            --gray-dark: #495057;
            --white: #ffffff;
            
            /* Shadows */
            --card-shadow: 0 4px 12px rgba(46, 67, 101, 0.08);
            --hover-shadow: 0 10px 25px rgba(46, 67, 101, 0.15);
            --nav-shadow: 0 2px 15px rgba(46, 67, 101, 0.1);
            --topbar-shadow: 0 2px 10px rgba(46, 67, 101, 0.1);
            
            /* Border Radius */
            --border-radius: 10px;
            --border-radius-sm: 6px;
            --border-radius-lg: 15px;
            --border-radius-xl: 20px;
            
            /* Transitions */
            --transition-speed: 0.3s;
            --transition-smooth: cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* ============================================
           BASE STYLES & TYPOGRAPHY
           ============================================ */
        * {
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f9f7f3 0%, #f5f2eb 100%);
            color: var(--police-blue-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-size: 15px;
            line-height: 1.6;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(235, 221, 197, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(229, 157, 44, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(46, 67, 101, 0.05) 0%, transparent 50%);
            z-index: -1;
            pointer-events: none;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', 'Segoe UI', system-ui, sans-serif;
            font-weight: 600;
            color: var(--police-blue-dark);
            letter-spacing: -0.01em;
        }

        h1 {
            font-weight: 700;
        }

        a {
            text-decoration: none;
            color: var(--police-blue);
            transition: all var(--transition-speed) var(--transition-smooth);
            position: relative;
        }

        a:hover {
            color: var(--marigold);
        }

        /* ============================================
           TOP BAR STYLES
           ============================================ */
        .top-bar {
            background: linear-gradient(90deg, var(--police-blue) 0%, var(--police-blue-dark) 100%);
            color: var(--pearl);
            padding: 10px 0;
            font-size: 14px;
            box-shadow: var(--topbar-shadow);
            position: relative;
            z-index: 1030;
            border-bottom: 2px solid var(--marigold);
        }

        .top-bar::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, var(--marigold), var(--buff));
        }

        .top-bar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .top-bar .student-info {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .top-bar .student-info span {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 4px 12px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(235, 221, 197, 0.2);
        }

        .top-bar .student-info i {
            color: var(--buff);
            font-size: 13px;
        }

        .top-bar .current-date {
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 5px 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(235, 221, 197, 0.2);
        }

        .top-bar .current-date i {
            color: var(--marigold);
        }

        /* ============================================
           NAVIGATION BAR STYLES
           ============================================ */
        .navbar-main {
            background: linear-gradient(135deg, var(--white) 0%, #fefdfb 100%) !important;
            box-shadow: var(--nav-shadow);
            padding: 0;
            transition: all var(--transition-speed) var(--transition-smooth);
            position: sticky;
            top: 0;
            z-index: 1020;
            border-bottom: 1px solid var(--pearl);
        }

        .navbar-main .container {
            padding: 0 15px;
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--police-blue-dark) !important;
            font-size: 1.7rem;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px 0;
            position: relative;
        }

        .navbar-brand i {
            color: var(--marigold);
            font-size: 2rem;
            background: linear-gradient(135deg, var(--marigold), var(--buff));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .navbar-brand::after {
            content: '';
            position: absolute;
            bottom: 15px;
            left: 0;
            width: 40px;
            height: 3px;
            background: linear-gradient(90deg, var(--marigold), var(--buff));
            border-radius: 3px;
        }

        .navbar-toggler {
            border: 1px solid var(--pearl);
            padding: 8px 12px;
            border-radius: var(--border-radius-sm);
            transition: all var(--transition-speed) var(--transition-smooth);
        }

        .navbar-toggler:hover {
            border-color: var(--marigold);
            background-color: rgba(229, 157, 44, 0.1);
        }

        .navbar-toggler i {
            color: var(--police-blue);
        }

        .navbar-nav {
            gap: 5px;
        }

        .navbar-nav .nav-link {
            color: var(--police-blue) !important;
            font-weight: 500;
            padding: 14px 20px !important;
            border-radius: var(--border-radius-sm);
            transition: all var(--transition-speed) var(--transition-smooth);
            margin: 0 2px;
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
        }

        .navbar-nav .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(229, 157, 44, 0.1), transparent);
            transition: left 0.6s var(--transition-smooth);
        }

        .navbar-nav .nav-link:hover::before {
            left: 100%;
        }

        .navbar-nav .nav-link i {
            font-size: 16px;
            width: 22px;
            text-align: center;
            color: var(--marigold);
        }

        .navbar-nav .nav-link:hover {
            color: var(--marigold) !important;
            background-color: rgba(229, 157, 44, 0.08);
            transform: translateY(-1px);
        }

        .navbar-nav .nav-link.active {
            color: var(--marigold) !important;
            background: linear-gradient(135deg, rgba(229, 157, 44, 0.1), rgba(243, 213, 141, 0.05));
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(229, 157, 44, 0.15);
            border-left: 3px solid var(--marigold);
        }

        .navbar-nav .nav-link.active i {
            color: var(--marigold);
        }

        /* Dropdown Styles */
        .dropdown-menu {
            border: none;
            box-shadow: var(--hover-shadow);
            border-radius: var(--border-radius);
            padding: 12px;
            min-width: 240px;
            margin-top: 10px !important;
            background: linear-gradient(135deg, var(--white) 0%, #fefdfb 100%);
            border: 1px solid var(--pearl);
            backdrop-filter: blur(10px);
        }

        .dropdown-item {
            padding: 12px 16px;
            border-radius: var(--border-radius-sm);
            transition: all 0.2s var(--transition-smooth);
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--police-blue);
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 4px;
            border-left: 3px solid transparent;
        }

        .dropdown-item:last-child {
            margin-bottom: 0;
        }

        .dropdown-item i {
            width: 20px;
            text-align: center;
            font-size: 15px;
            color: var(--marigold);
        }

        .dropdown-item:hover {
            background: linear-gradient(135deg, rgba(229, 157, 44, 0.1), rgba(243, 213, 141, 0.05));
            color: var(--marigold);
            transform: translateX(5px);
            border-left: 3px solid var(--marigold);
        }

        .dropdown-item:hover i {
            color: var(--marigold);
        }

        .dropdown-header {
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 8px 16px;
            color: var(--police-blue-dark) !important;
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            border-bottom: 1px solid var(--pearl);
            background: transparent;
        }

        .dropdown-header i {
            color: var(--marigold);
        }

        .dropdown-divider {
            margin: 8px 0;
            border-color: var(--pearl);
        }

        /* ============================================
           MAIN CONTENT AREA
           ============================================ */
        .main-container {
            flex: 1;
            padding-top: 30px;
            padding-bottom: 40px;
        }

        .page-title {
            color: var(--police-blue-dark);
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--pearl);
            display: flex;
            align-items: center;
            gap: 15px;
            position: relative;
        }

        .page-title::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 80px;
            height: 2px;
            background: linear-gradient(90deg, var(--marigold), var(--buff));
            border-radius: 2px;
        }

        .page-title i {
            color: var(--white);
            background: linear-gradient(135deg, var(--marigold), var(--buff));
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(229, 157, 44, 0.25);
            font-size: 22px;
        }

        /* ============================================
           RESPONSIVE STYLES
           ============================================ */
        @media (max-width: 768px) {
            .top-bar .container {
                flex-direction: column;
                text-align: center;
                gap: 10px;
                padding: 10px 15px;
            }
            
            .top-bar .student-info {
                justify-content: center;
                gap: 10px;
            }
            
            .top-bar .student-info span {
                padding: 3px 10px;
                font-size: 13px;
            }
            
            .navbar-nav {
                text-align: center;
                padding-top: 15px;
                gap: 5px;
            }
            
            .navbar-nav .nav-link {
                justify-content: center;
                padding: 12px 15px !important;
            }
            
            .dropdown-menu {
                text-align: left;
                position: static !important;
                float: none;
                width: 100%;
                margin: 10px 0 !important;
                box-shadow: none;
                border: 1px solid var(--pearl);
            }
            
            .page-title {
                flex-direction: column;
                text-align: center;
                gap: 15px;
                padding-bottom: 15px;
            }
            
            .page-title::after {
                left: 50%;
                transform: translateX(-50%);
                width: 60px;
            }
            
            .page-title i {
                width: 50px;
                height: 50px;
                font-size: 20px;
            }
            
            .main-container {
                padding-top: 20px;
                padding-bottom: 30px;
            }
        }

        .card-header h5, 
        .card-header h6, 
        .card-header h4,
        .card-header .card-title {
            color: white !important;
            font-weight: 700 !important;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
            margin-bottom: 0 !important;
        }

        .card-header i {
            color: var(--buff) !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        /* Untuk badge di dalam card header */
        .card-header .badge {
            background-color: rgba(255, 255, 255, 0.2) !important;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        @media (max-width: 576px) {
            .top-bar {
                font-size: 12px;
                padding: 8px 0;
            }
            
            .top-bar .student-info {
                gap: 8px;
            }
            
            .navbar-brand {
                font-size: 1.4rem;
                padding: 15px 0;
            }
            
            .navbar-brand i {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="student-info">
                <span><i class="fas fa-id-card"></i> NIM: 24.N1.0004</span>
                <span><i class="fas fa-user"></i> NAMA: Marcella Adelia Putri</span>
                <span><i class="fas fa-book"></i> UAS Implementasi Basis Data</span>
            </div>
            <div class="current-date">
                <i class="far fa-calendar-alt"></i> <?php echo date('d F Y'); ?>
            </div>
        </div>
    </div>
    
    <!-- Main Navigation -->
    <nav class="navbar navbar-expand-lg navbar-main sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-book-open"></i>
                <span>Toko Buku IBD</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">
                            <i class="fas fa-home me-1"></i> Dashboard
                        </a>
                    </li>
                    
                    <!-- Single Dropdown Menu for All Data & Transactions -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="allDataDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-bars me-1"></i> Menu Data
                        </a>
                        <ul class="dropdown-menu">
                            <!-- Master Data Section -->
                            <li><h6 class="dropdown-header text-primary"><i class="fas fa-database me-1"></i> Master Data</h6></li>
                            <li><a class="dropdown-item" href="kategoriN10004.php"><i class="fas fa-tags"></i> Kategori Buku</a></li>
                            <li><a class="dropdown-item" href="penerbitN10004.php"><i class="fas fa-building"></i> Penerbit</a></li>
                            <li><a class="dropdown-item" href="bukuN10004.php"><i class="fas fa-book"></i> Buku</a></li>
                            <li><a class="dropdown-item" href="pelangganN10004.php"><i class="fas fa-users"></i> Pelanggan</a></li>
                            
                            <li><hr class="dropdown-divider"></li>
                            
                            <!-- Transactions Section -->
                            <li><h6 class="dropdown-header text-success"><i class="fas fa-exchange-alt me-1"></i> Transaksi</h6></li>
                            <li><a class="dropdown-item" href="transaksiN10004.php"><i class="fas fa-shopping-cart"></i> Transaksi Penjualan</a></li>
                            <li><a class="dropdown-item" href="detail_transaksiN10004.php"><i class="fas fa-list-alt"></i> Detail Transaksi</a></li>
                        </ul>
                    </li>

                    <!-- Add this AFTER the "Menu Data" dropdown in your header.php -->
                    <!-- Line around 240-280 -->

                    <!-- Reports Dropdown Menu -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="reportsDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-chart-bar me-1"></i> Laporan
                        </a>
                        <ul class="dropdown-menu">
                            <li><h6 class="dropdown-header text-warning"><i class="fas fa-file-chart me-1"></i> Laporan Penjualan</h6></li>
                            <li><a class="dropdown-item" href="laporan_bukuN10004.php"><i class="fas fa-book text-info"></i> Laporan Per Buku</a></li>
                            <li><a class="dropdown-item" href="laporan_kategoriN10004.php"><i class="fas fa-tags text-success"></i> Laporan Per Kategori</a></li>
                            <li><a class="dropdown-item" href="laporan_pelangganN10004.php"><i class="fas fa-users text-primary"></i> Laporan Per Pelanggan</a></li>
                            <li><a class="dropdown-item" href="laporan_periodeN10004.php"><i class="fas fa-calendar-alt text-warning"></i> Laporan Per Periode</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Main Content Container -->
    <div class="container main-container">