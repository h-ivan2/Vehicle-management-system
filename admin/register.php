<?php
require_once '../config/db.php';
include_once '../includes/header.php';

$message = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name   = trim($_POST['full_name']);
    $email       = trim($_POST['email']);
    $phone       = trim($_POST['phone']);
    $national_id = trim($_POST['national_id']);
    $password    = $_POST['password'];

    if (empty($full_name) || empty($email) || empty($phone) || empty($national_id) || empty($password)) {
        $error = "All fields are required.";
    } elseif (strlen($national_id) !== 16 || !is_numeric($national_id)) {
        $error = "National ID must be exactly 16 digits.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id FROM admins WHERE email = ? OR national_id = ?");
            $stmt->execute([$email, $national_id]);
            if ($stmt->rowCount() > 0) {
                $error = "Email or National ID already registered.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                $insert = $pdo->prepare("INSERT INTO admins (full_name, email, phone, national_id, password) VALUES (?, ?, ?, ?, ?)");
                $insert->execute([$full_name, $email, $phone, $national_id, $hashed_password]);
                $message = "Account created! You can now sign in.";
            }
        } catch (PDOException $e) { $error = "Registration failed. Try again."; }
    }
}
?>

<div class="mg-auth-wrap">
  <div class="mg-auth-card" style="max-width:460px;">
    <div class="mg-auth-logo">MGW</div>
    <h4 class="text-center fw-bold mb-1">Create account</h4>
    <p class="text-center mb-4" style="font-size:.875rem;color:var(--slate-500)">Register a new admin profile</p>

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

    <form action="register.php" method="POST" autocomplete="off">
      <div class="mb-3">
        <label class="mg-form-label">Full name</label>
        <input type="text" name="full_name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="mg-form-label">Corporate email</label>
        <input type="email" name="email" class="form-control" placeholder="name@magerwa.rw" required>
      </div>
      <div class="row g-3 mb-3">
        <div class="col-6">
          <label class="mg-form-label">Phone</label>
          <input type="text" name="phone" class="form-control" placeholder="078..." required>
        </div>
        <div class="col-6">
          <label class="mg-form-label">National ID</label>
          <input type="text" name="national_id" class="form-control" maxlength="16" required>
        </div>
      </div>
      <div class="mb-4">
        <label class="mg-form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn-mg-primary w-100 justify-content-center" style="border-radius:var(--radius-sm);padding:.7rem 1.25rem;">
        <i class="fa-solid fa-user-plus"></i>Create account
      </button>
    </form>

    <div class="mg-divider"></div>
    <p class="text-center mb-0" style="font-size:.8rem;color:var(--slate-500)">
      Already have an account?
      <a href="login.php" style="color:var(--green-700);font-weight:600;text-decoration:none;">Sign in</a>
    </p>
  </div>
</div>

<?php include_once '../includes/footer.php'; ?>
