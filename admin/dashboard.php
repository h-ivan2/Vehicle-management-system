<?php
require_once '../includes/auth.php';
require_once '../config/db.php';
include_once '../includes/header.php';

$client_count = $pdo->query("SELECT COUNT(*) FROM clients")->fetchColumn();
$vehicle_count = $pdo->query("SELECT COUNT(*) FROM vehicles")->fetchColumn();
$link_count = $pdo->query("SELECT COUNT(*) FROM client_vehicles")->fetchColumn();
?>

<!-- Page Header -->
<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <p class="mb-1" style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--green-500)">
      Welcome back, <?= htmlspecialchars($_SESSION['admin_username']) ?>
    </p>
    <h1 style="font-size:1.5rem;margin:0;">Operational Overview</h1>
  </div>
  <div class="d-none d-md-block" style="font-size:.8rem;color:var(--slate-500)">
    <i class="fa-regular fa-clock me-1"></i><?= date('l, d M Y') ?>
  </div>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="mg-stat">
      <div class="mg-stat-label"><i class="fa-solid fa-users"></i>Registered Clients</div>
      <div class="mg-stat-num"><?= $client_count ?></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="mg-stat">
      <div class="mg-stat-label"><i class="fa-solid fa-truck"></i>Tracked Vehicles</div>
      <div class="mg-stat-num"><?= $vehicle_count ?></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="mg-stat">
      <div class="mg-stat-label"><i class="fa-solid fa-link"></i>Cargo Linkages</div>
      <div class="mg-stat-num"><?= $link_count ?></div>
    </div>
  </div>
</div>

<!-- Management Console -->
<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="mg-card">
      <div class="mg-card-header">
        <h5><i class="fa-solid fa-grid-2"></i>Management Console</h5>
      </div>
      <div class="mg-card-body">
        <a href="manage_clients.php" class="mg-menu-link">
          <div class="left">
            <div class="mg-menu-icon"><i class="fa-solid fa-users"></i></div>
            <span>Clients</span>
          </div>
          <i class="fa-solid fa-chevron-right mg-arrow"></i>
        </a>
        <a href="manage_vehicles.php" class="mg-menu-link">
          <div class="left">
            <div class="mg-menu-icon"><i class="fa-solid fa-truck"></i></div>
            <span>Vehicles</span>
          </div>
          <i class="fa-solid fa-chevron-right mg-arrow"></i>
        </a>
        <a href="link_vehicle.php" class="mg-menu-link">
          <div class="left">
            <div class="mg-menu-icon"><i class="fa-solid fa-link"></i></div>
            <span>Link Vehicle to Client</span>
          </div>
          <i class="fa-solid fa-chevron-right mg-arrow"></i>
        </a>
        <a href="display_records.php" class="mg-menu-link">
          <div class="left">
            <div class="mg-menu-icon"><i class="fa-solid fa-file-lines"></i></div>
            <span>Audit Records</span>
          </div>
          <i class="fa-solid fa-chevron-right mg-arrow"></i>
        </a>
      </div>
    </div>
  </div>
</div>

<?php include_once '../includes/footer.php'; ?>
