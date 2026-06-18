<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$is_subfolder = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false;
$base_path    = $is_subfolder ? '../' : './';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Magerwa Management System</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>
  <link rel="stylesheet" href="<?= $base_path ?>css/style.css"/>
</head>
<body>

<nav class="navbar navbar-expand-lg mg-nav">
  <div class="container">
    <a class="navbar-brand mg-nav" href="<?= $base_path ?>index.php" style="background:none;border:none;box-shadow:none;padding:0.75rem 0;">
      <span class="mg-brand-mark">MGW</span>
      <span class="mg-brand-text">Magerwa <span>System</span></span>
    </a>

    <?php if (isset($_SESSION['admin_id'])): ?>
      <button class="navbar-toggler border-0 shadow-none" type="button"
              data-bs-toggle="collapse" data-bs-target="#mainNav"
              aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav me-auto gap-1 py-2 py-lg-0">
          <li class="nav-item">
            <a class="nav-link <?= $current_page === 'dashboard.php' ? 'nav-active' : '' ?>"
               href="<?= $base_path ?>admin/dashboard.php">
              <i class="fa-solid fa-gauge-high"></i>Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $current_page === 'manage_clients.php' ? 'nav-active' : '' ?>"
               href="<?= $base_path ?>admin/manage_clients.php">
              <i class="fa-solid fa-users"></i>Clients
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $current_page === 'manage_vehicles.php' ? 'nav-active' : '' ?>"
               href="<?= $base_path ?>admin/manage_vehicles.php">
              <i class="fa-solid fa-truck"></i>Vehicles
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $current_page === 'link_vehicle.php' ? 'nav-active' : '' ?>"
               href="<?= $base_path ?>admin/link_vehicle.php">
              <i class="fa-solid fa-link"></i>Link Cargo
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $current_page === 'display_records.php' ? 'nav-active' : '' ?>"
               href="<?= $base_path ?>admin/display_records.php">
              <i class="fa-solid fa-file-lines"></i>Audit Logs
            </a>
          </li>
        </ul>

        <div class="mg-user-area d-flex align-items-center gap-2">
          <div class="mg-user-pill">
            <div class="mg-avatar"><?= strtoupper(substr($_SESSION['admin_username'], 0, 1)) ?></div>
            <span><?= htmlspecialchars($_SESSION['admin_username']) ?></span>
          </div>
          <a class="btn btn-mg-danger btn-sm" href="<?= $base_path ?>admin/logout.php">
            <i class="fa-solid fa-right-from-bracket"></i>Logout
          </a>
        </div>
      </div>
    <?php else: ?>
      <div class="ms-auto d-flex gap-2">
        <a class="btn btn-mg-secondary btn-sm px-3" href="<?= $base_path ?>admin/login.php">Login</a>
        <a class="btn btn-mint btn-sm px-3" href="<?= $base_path ?>admin/register.php">Sign Up</a>
      </div>
    <?php endif; ?>
  </div>
</nav>

<div class="mg-page">
<div class="container py-4">
