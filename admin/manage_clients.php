<?php
require_once '../includes/auth.php';
require_once '../config/db.php';
include_once '../includes/header.php';

$message = ''; $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_client'])) {
    $client_id   = !empty($_POST['client_id']) ? intval($_POST['client_id']) : null;
    $client_name = trim($_POST['client_name']);
    $national_id = trim($_POST['national_id']);
    $phone       = trim($_POST['phone']);
    $address     = trim($_POST['address']);

    if (empty($client_name) || empty($national_id) || empty($phone) || empty($address)) {
        $error = "All fields are required.";
    } elseif (strlen($national_id) !== 16 || !is_numeric($national_id)) {
        $error = "National ID must be exactly 16 numeric digits.";
    } else {
        try {
            if ($client_id) {
                $stmt = $pdo->prepare("UPDATE clients SET client_name=?,national_id=?,phone=?,address=? WHERE id=?");
                $stmt->execute([$client_name, $national_id, $phone, $address, $client_id]);
                $message = "Client updated successfully.";
            } else {
                $check = $pdo->prepare("SELECT id FROM clients WHERE national_id=?");
                $check->execute([$national_id]);
                if ($check->rowCount() > 0) { $error = "This National ID is already registered."; }
                else {
                    $stmt = $pdo->prepare("INSERT INTO clients (client_name,national_id,phone,address) VALUES (?,?,?,?)");
                    $stmt->execute([$client_name, $national_id, $phone, $address]);
                    $message = "Client added successfully.";
                }
            }
        } catch (PDOException $e) { $error = "Database error. Please try again."; }
    }
}

if (isset($_GET['delete'])) {
    try {
        $pdo->prepare("DELETE FROM clients WHERE id=?")->execute([intval($_GET['delete'])]);
        $message = "Client removed.";
    } catch (PDOException $e) { $error = "Cannot delete: client is linked to a vehicle."; }
}

$edit_client = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM clients WHERE id=?");
    $stmt->execute([intval($_GET['edit'])]);
    $edit_client = $stmt->fetch();
}

$clients = $pdo->query("SELECT * FROM clients ORDER BY id DESC")->fetchAll();
?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <p class="mb-1" style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--green-500)">Management</p>
    <h1 style="font-size:1.5rem;margin:0;">Clients</h1>
  </div>
  <a href="dashboard.php" class="btn-mg-secondary btn-sm" style="border-radius:var(--radius-sm);padding:.45rem .9rem;font-size:.8rem;">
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
      <p class="form-card-eyebrow"><?= $edit_client ? 'Editing' : 'New' ?> Client</p>
      <h5 class="fw-bold mb-3"><?= $edit_client ? 'Update profile' : 'Add client' ?></h5>

      <form action="manage_clients.php" method="POST">
        <input type="hidden" name="client_id" value="<?= $edit_client ? $edit_client['id'] : '' ?>">
        <div class="mb-3">
          <label class="mg-form-label">Full name</label>
          <input type="text" name="client_name" class="form-control"
                 value="<?= $edit_client ? htmlspecialchars($edit_client['client_name']) : '' ?>" required>
        </div>
        <div class="mb-3">
          <label class="mg-form-label">National ID <span style="font-size:.7rem;color:var(--slate-400)">(16 digits)</span></label>
          <input type="text" name="national_id" class="form-control" maxlength="16"
                 value="<?= $edit_client ? htmlspecialchars($edit_client['national_id']) : '' ?>" required>
        </div>
        <div class="mb-3">
          <label class="mg-form-label">Phone</label>
          <input type="text" name="phone" class="form-control"
                 value="<?= $edit_client ? htmlspecialchars($edit_client['phone']) : '' ?>" required>
        </div>
        <div class="mb-4">
          <label class="mg-form-label">Address</label>
          <textarea name="address" class="form-control" rows="2" required><?= $edit_client ? htmlspecialchars($edit_client['address']) : '' ?></textarea>
        </div>
        <button type="submit" name="save_client" class="btn-mg-primary w-100 justify-content-center" style="border-radius:var(--radius-sm);padding:.65rem 1rem;">
          <i class="fa-solid <?= $edit_client ? 'fa-floppy-disk' : 'fa-user-plus' ?>"></i>
          <?= $edit_client ? 'Save changes' : 'Add client' ?>
        </button>
        <?php if ($edit_client): ?>
          <a href="manage_clients.php" class="btn-mg-secondary w-100 justify-content-center mt-2" style="border-radius:var(--radius-sm);padding:.65rem 1rem;">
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
        <h6><i class="fa-solid fa-users"></i>All Clients <span style="color:var(--slate-400);font-weight:400;font-size:.8rem">(<?= count($clients) ?>)</span></h6>
      </div>
      <div class="table-responsive">
        <table class="mg-table">
          <thead>
            <tr>
              <th>Name</th>
              <th>National ID</th>
              <th>Phone</th>
              <th>Address</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($clients)): ?>
              <tr><td colspan="5">
                <div class="mg-empty">
                  <i class="fa-solid fa-users-slash"></i>
                  <p>No clients yet. Add one using the form.</p>
                </div>
              </td></tr>
            <?php else: foreach ($clients as $c): ?>
              <tr>
                <td class="td-name"><?= htmlspecialchars($c['client_name']) ?></td>
                <td><code><?= htmlspecialchars($c['national_id']) ?></code></td>
                <td><?= htmlspecialchars($c['phone']) ?></td>
                <td class="td-muted"><?= htmlspecialchars($c['address']) ?></td>
                <td class="text-end">
                  <div class="d-flex gap-1 justify-content-end">
                    <a href="manage_clients.php?edit=<?= $c['id'] ?>" class="btn-mg-secondary" style="border-radius:var(--radius-sm);padding:.35rem .75rem;font-size:.8rem;font-weight:600;text-decoration:none;border:1.5px solid var(--slate-200);color:var(--slate-700);">
                      <i class="fa-solid fa-pen-to-square"></i>
                    </a>
                    <a href="manage_clients.php?delete=<?= $c['id'] ?>" class="btn-mg-danger" style="border-radius:var(--radius-sm);padding:.35rem .75rem;font-size:.8rem;text-decoration:none;"
                       onclick="return confirm('Remove this client?')">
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
