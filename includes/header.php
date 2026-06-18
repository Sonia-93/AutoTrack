<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: /majerwa/auth/login.php');
    exit;
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Magerwa | <?= $page_title ?? 'Dashboard' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="/majerwa/assets/style.css" rel="stylesheet">
</head>
<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">
            <i class="fa-solid fa-warehouse"></i>
        </div>
        <div class="brand-text">
            <span class="brand-name">MAGERWA</span>
            <span class="brand-sub">Bonded Warehouse</span>
        </div>
    </div>

       <nav class="sidebar-nav">
        <a href="/majerwa/dashboard.php" class="nav-link-item <?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-gauge-high"></i>
            <span>Dashboard</span>
        </a>

        <a href="/majerwa/clients/add.php" class="nav-link-item <?= $current_page === 'add.php' && strpos($_SERVER['REQUEST_URI'], 'clients') ? 'active' : '' ?>">
            <i class="fa-solid fa-user-plus"></i>
            <span>Add Client</span>
        </a>
        <a href="/majerwa/clients/list.php" class="nav-link-item <?= $current_page === 'list.php' && strpos($_SERVER['REQUEST_URI'], 'clients') ? 'active' : '' ?>">
            <i class="fa-solid fa-users"></i>
            <span>Clients</span>
        </a>
        <a href="/majerwa/vehicles/add.php" class="nav-link-item <?= $current_page === 'add.php' && strpos($_SERVER['REQUEST_URI'], 'vehicles') ? 'active' : '' ?>">
            <i class="fa-solid fa-circle-plus"></i>
            <span>Add Vehicle</span>
        </a>
        <a href="/majerwa/vehicles/list.php" class="nav-link-item <?= $current_page === 'list.php' && strpos($_SERVER['REQUEST_URI'], 'vehicles') ? 'active' : '' ?>">
            <i class="fa-solid fa-car"></i>
            <span>Vehicles</span>
        </a>

        <a href="/majerwa/linkage/link.php" class="nav-link-item <?= $current_page === 'link.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-link"></i>
            <span>Link Vehicle</span>
        </a>
        <a href="/majerwa/linkage/list.php" class="nav-link-item <?= $current_page === 'list.php' && strpos($_SERVER['REQUEST_URI'], 'linkage') ? 'active' : '' ?>">
            <i class="fa-solid fa-table-list"></i>
            <span>All Records</span>
        </a>
    </nav>
    <div class="sidebar-footer">
        <div class="admin-pill">
            <div class="admin-avatar"><?= strtoupper(substr($_SESSION['admin_name'], 0, 1)) ?></div>
            <div class="admin-info">
                <span class="admin-name"><?= htmlspecialchars($_SESSION['admin_name']) ?></span>
                <span class="admin-role">Administrator</span>
            </div>
            <a href="/majerwa/auth/logout.php" class="logout-btn" title="Logout">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
            </a>
        </div>
    </div>
</div>

<!-- Main Content Wrapper -->
<div class="main-wrapper">
    <!-- Top Bar -->
    <div class="topbar">
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="topbar-title"><?= $page_title ?? 'Dashboard' ?></div>
        <div class="topbar-right">
            <div class="topbar-date">
                <i class="fa-regular fa-calendar"></i>
                <span><?= date('D, d M Y') ?></span>
            </div>
        </div>
    </div>

    <!-- Page Content -->
    <div class="page-content">