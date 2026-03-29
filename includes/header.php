<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}
?>
<?php
// Ambil data admin berdasarkan ID di session
$id_admin = $_SESSION['admin'];
$query_admin = mysqli_query($conn, "SELECT username FROM admin WHERE id_admin = '$id_admin'");
$data_admin = mysqli_fetch_assoc($query_admin);
$display_name = $data_admin['username']; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel - Sistem Aspirasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .navbar-custom { background: linear-gradient(45deg, #1e3c72, #2a5298); }
        .sidebar { min-height: 100vh; background: #ffffff; border-right: 1px solid #dee2e6; }
        .nav-link { color: #333; transition: 0.3s; padding: 12px 20px; border-radius: 8px; margin: 4px 10px; }
        .nav-link:hover, .nav-link.active { background: #e9ecef; color: #0d6efd; }
        .nav-link i { width: 25px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark navbar-custom px-4 sticky-top shadow-sm">
    <a class="navbar-brand fw-bold" href="dashboard.php">
        <i class="fas fa-user-shield me-2"></i> ADMIN PANEL
    </a>
    <div class="text-white d-flex align-items-center">
        <span class="me-3 d-none d-md-inline">Halo, <strong><?= $display_name; ?></strong></span>
        <a href="logout.php" class="btn btn-sm btn-outline-light rounded-pill px-3" onclick="return confirm('Yakin ingin logout?')">
            <i class="fas fa-sign-out-alt me-1"></i> Logout
        </a>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
