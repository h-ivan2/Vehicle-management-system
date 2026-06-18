<?php
require_once '../includes/auth.php';
require_once '../config/db.php';
include_once '../includes/header.php';

$message = ''; $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_vehicle'])) {
    $vehicle_id       = !empty($_POST['vehicle_id']) ? intval($_POST['vehicle_id']) : null;
    $chassis_number   = trim($_POST['chassis_number']);
    $manufacturer     = trim($_POST['manufacturer']);
    $manufacture_year = intval($_POST['manufacture_year']);
    $model_name       = trim($_POST['model_name']);
    $price            = floatval($_POST['price']);

    if (empty($chassis_number)||empty($manufacturer)||empty($manufacture_year)||empty($model_name)||empty($price)) {
        $error = "All fields are required.";
    } else {
        try {
            if ($vehicle_id) {
                $stmt = $pdo->prepare("UPDATE vehicles SET chassis_number=?,manufacturer=?,manufacture_year=?,model_name=?,price=? WHERE id=?");
                $stmt->execute([$chassis_number, $manufacturer, $manufacture_year, $model_name, $price, $vehicle_id]);
                $message = "Vehicle updated.";
            } else {
                $check = $pdo->prepare("SELECT id FROM vehicles WHERE chassis_number=?");
                $check->execute([$chassis_number]);
                if ($check->rowCount() > 0) { $error = "Chassis number already exists."; }
                else {
                    $stmt = $pdo->prepare("INSERT INTO vehicles (chassis_number,manufacturer,manufacture_year,model_name,price) VALUES (?,?,?,?,?)");
                    $stmt->execute([$chassis_number, $manufacturer, $manufacture_year, $model_name, $price]);
                    $message = "Vehicle added.";
                }
            }
        } catch (PDOException $e) { $error = "Database error. Please try again."; }
    }
}

if (isset($_GET['delete'])) {
    try {
        $pdo->prepare("DELETE FROM vehicles WHERE id=?")->execute([intval($_GET['delete'])]);
        $message = "Vehicle removed.";
    } catch (PDOException $e) { $error = "Cannot delete: vehicle is linked to a client."; }
}

$edit_vehicle = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM vehicles WHERE id=?");
    $stmt->execute([intval($_GET['edit'])]);
    $edit_vehicle = $stmt->fetch();
}

$vehicles = $pdo->query("SELECT * FROM vehicles ORDER BY id DESC")->fetchAll();
?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <p class="mb-1" style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--green-500)">Management</p>
    <h1 style="font-size:1.5rem;margin:0;">Vehicles</h1>
  </div>
  <a href="dashboard.php" class="btn-mg-secondary btn-sm" style="border-radius:var(--radius-sm);padding:.45rem .9rem;font-size:.8rem;text-decoration:none;border:1.5px solid var(--slate-200);color:var(--slate-700);font-weight:600;display:inline-flex;align-items:center;gap:.4rem;">
    <i class="fa-solid fa-arrow-left"></i>Dashboard
  </a>
</div>

<?php if ($message): ?>
  <div class="mg-alert mg-alert-success mb-3">
    <i class="fa-solid fa-circle-check"></i><?= htmlspecialchars($message) ?>
  </div>
<?php endif; ?>
<?php if ($error): ?>
  <div class="mg-alert mg-alert-danger mb-3">
    <i class="fa-solid fa-circle-exclamation"></i><?= htmlspecialchars($error) ?>
  </div>
<?php endif; ?>

<div class="row g-4 align-items-start">

  <!-- Form -->
  <div class="col-lg-4">
    <div class="mg-form-card">
      <p class="form-card-eyebrow"><?= $edit_vehicle ? 'Editing' : 'New' ?> Vehicle</p>
      <h5 class="fw-bold mb-3"><?= $edit_vehicle ? 'Update specs' : 'Add vehicle' ?></h5>

      <form action="manage_vehicles.php" method="POST">
        <input type="hidden" name="vehicle_id" value="<?= $edit_vehicle ? $edit_vehicle['id'] : '' ?>">
        <div class="mb-3">
          <label class="mg-form-label">Chassis number</label>
          <input type="text" name="chassis_number" class="form-control"
                 value="<?= $edit_vehicle ? htmlspecialchars($edit_vehicle['chassis_number']) : '' ?>" required>
        </div>
        <div class="mb-3">
          <label class="mg-form-label">Manufacturer</label>
          <input type="text" name="manufacturer" class="form-control"
                 value="<?= $edit_vehicle ? htmlspecialchars($edit_vehicle['manufacturer']) : '' ?>" required>
        </div>
        <div class="row g-2 mb-3">
          <div class="col-7">
            <label class="mg-form-label">Model</label>
            <input type="text" name="model_name" class="form-control"
                   value="<?= $edit_vehicle ? htmlspecialchars($edit_vehicle['model_name']) : '' ?>" required>
          </div>
          <div class="col-5">
            <label class="mg-form-label">Year</label>
            <input type="number" name="manufacture_year" class="form-control"
                   value="<?= $edit_vehicle ? intval($edit_vehicle['manufacture_year']) : date('Y') ?>" required>
          </div>
        </div>
        <div class="mb-4">
          <label class="mg-form-label">Declared value (USD)</label>
          <input type="number" step="0.01" name="price" class="form-control"
                 value="<?= $edit_vehicle ? htmlspecialchars($edit_vehicle['price']) : '' ?>" required>
        </div>
        <button type="submit" name="save_vehicle" class="btn-mg-primary w-100 justify-content-center" style="border-radius:var(--radius-sm);padding:.65rem 1rem;">
          <i class="fa-solid <?= $edit_vehicle ? 'fa-floppy-disk' : 'fa-truck' ?>"></i>
          <?= $edit_vehicle ? 'Save changes' : 'Add vehicle' ?>
        </button>
        <?php if ($edit_vehicle): ?>
          <a href="manage_vehicles.php" class="btn-mg-secondary w-100 justify-content-center mt-2" style="border-radius:var(--radius-sm);padding:.65rem 1rem;text-decoration:none;display:flex;align-items:center;gap:.4rem;justify-content:center;">
            <i class="fa-solid fa-xmark"></i>Cancel
          </a>
        <?php endif; ?>
      </form>
    </div>
  </div>

  <!-- Table -->
  <div class="col-lg-8">
    <div class="mg-table-wrap">
      <div class="table-header">
        <h6><i class="fa-solid fa-truck"></i>All Vehicles <span style="color:var(--slate-400);font-weight:400;font-size:.8rem">(<?= count($vehicles) ?>)</span></h6>
      </div>
      <div class="table-responsive">
        <table class="mg-table">
          <thead>
            <tr>
              <th>Chassis No.</th>
              <th>Make &amp; Model</th>
              <th>Year</th>
              <th>Value</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($vehicles)): ?>
              <tr><td colspan="5">
                <div class="mg-empty">
                  <i class="fa-solid fa-truck-ramp-box"></i>
                  <p>No vehicles logged yet. Add one using the form.</p>
                </div>
              </td></tr>
            <?php else: foreach ($vehicles as $v): ?>
              <tr>
                <td><code><?= htmlspecialchars($v['chassis_number']) ?></code></td>
                <td class="td-name"><?= htmlspecialchars($v['manufacturer'] . ' ' . $v['model_name']) ?></td>
                <td><?= intval($v['manufacture_year']) ?></td>
                <td style="font-weight:600;color:var(--green-700)">$<?= number_format($v['price'], 2) ?></td>
                <td class="text-end">
                  <div class="d-flex gap-1 justify-content-end">
                    <a href="manage_vehicles.php?edit=<?= $v['id'] ?>" style="border-radius:var(--radius-sm);padding:.35rem .75rem;font-size:.8rem;font-weight:600;text-decoration:none;border:1.5px solid var(--slate-200);color:var(--slate-700);background:var(--white);display:inline-flex;align-items:center;gap:.3rem;transition:all .15s;">
                      <i class="fa-solid fa-pen-to-square"></i>
                    </a>
                    <a href="manage_vehicles.php?delete=<?= $v['id'] ?>" class="btn-mg-danger" style="border-radius:var(--radius-sm);padding:.35rem .75rem;font-size:.8rem;text-decoration:none;"
                       onclick="return confirm('Remove this vehicle?')">
                      <i class="fa-solid fa-trash"></i>
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include_once '../includes/footer.php'; ?>
