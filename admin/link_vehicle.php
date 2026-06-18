<?php
require_once '../includes/auth.php';
require_once '../config/db.php';
include_once '../includes/header.php';

$message = ''; $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['link_records'])) {
    $client_id  = intval($_POST['client_id']);
    $vehicle_id = intval($_POST['vehicle_id']);

    if (empty($client_id) || empty($vehicle_id)) {
        $error = "Please select both a client and a vehicle.";
    } else {
        try {
            $check = $pdo->prepare("SELECT id FROM client_vehicles WHERE client_id=? AND vehicle_id=?");
            $check->execute([$client_id, $vehicle_id]);
            if ($check->rowCount() > 0) {
                $error = "This client-vehicle link already exists.";
            } else {
                $tracking_number = "MGW-" . strtoupper(substr(md5(uniqid(rand(), true)), 0, 8)) . "-" . date('Y');
                $stmt = $pdo->prepare("INSERT INTO client_vehicles (tracking_number,client_id,vehicle_id) VALUES (?,?,?)");
                $stmt->execute([$tracking_number, $client_id, $vehicle_id]);
                $message = "Link created. Tracking code: <strong>$tracking_number</strong>";
            }
        } catch (PDOException $e) { $error = "Failed to create link. Try again."; }
    }
}

$clients  = $pdo->query("SELECT id,client_name,national_id FROM clients ORDER BY client_name ASC")->fetchAll();
$vehicles = $pdo->query("SELECT id,chassis_number,manufacturer,model_name FROM vehicles ORDER BY manufacturer ASC")->fetchAll();
?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <p class="mb-1" style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--green-500)">Assignment</p>
    <h1 style="font-size:1.5rem;margin:0;">Link Cargo</h1>
  </div>
  <a href="display_records.php" class="btn-mg-secondary btn-sm" style="border-radius:var(--radius-sm);padding:.45rem .9rem;font-size:.8rem;text-decoration:none;border:1.5px solid var(--slate-200);color:var(--slate-700);font-weight:600;display:inline-flex;align-items:center;gap:.4rem;">
    <i class="fa-solid fa-file-lines"></i>View records
  </a>
</div>

<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">

    <?php if ($message): ?>
      <div class="mg-alert mg-alert-success mb-3">
        <i class="fa-solid fa-circle-check"></i><span><?= $message ?></span>
      </div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="mg-alert mg-alert-danger mb-3">
        <i class="fa-solid fa-circle-exclamation"></i><?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <div class="mg-form-card">
      <p class="form-card-eyebrow">New linkage</p>
      <h5 class="fw-bold mb-4">Assign vehicle to client</h5>

      <form action="link_vehicle.php" method="POST">
        <div class="mb-3">
          <label class="mg-form-label">Client</label>
          <select name="client_id" class="form-select" required>
            <option value="">Select a client...</option>
            <?php foreach ($clients as $c): ?>
              <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['client_name']) ?> — <?= htmlspecialchars($c['national_id']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-4">
          <label class="mg-form-label">Vehicle</label>
          <select name="vehicle_id" class="form-select" required>
            <option value="">Select a vehicle...</option>
            <?php foreach ($vehicles as $v): ?>
              <option value="<?= $v['id'] ?>"><?= htmlspecialchars($v['manufacturer'] . ' ' . $v['model_name']) ?> [<?= htmlspecialchars($v['chassis_number']) ?>]</option>
            <?php endforeach; ?>
          </select>
        </div>
        <button type="submit" name="link_records" class="btn-mg-primary w-100 justify-content-center" style="border-radius:var(--radius-sm);padding:.7rem 1rem;">
          <i class="fa-solid fa-link"></i>Create link
        </button>
      </form>
    </div>

    <!-- Hint -->
    <p class="text-center mt-3" style="font-size:.8rem;color:var(--slate-400)">
      A unique tracking code (MGW-XXXXXXXX-YYYY) is generated automatically.
    </p>
  </div>
</div>

<?php include_once '../includes/footer.php'; ?>
