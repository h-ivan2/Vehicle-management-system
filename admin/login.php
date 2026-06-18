<?php
require_once '../config/db.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (isset($_SESSION['admin_id'])) { header("Location: dashboard.php"); exit(); }
include_once '../includes/header.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    if (empty($email) || empty($password)) {
        $error = "Please enter your email and password.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
            $stmt->execute([$email]);
            $admin = $stmt->fetch();
            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_id']       = $admin['id'];
                $_SESSION['admin_username'] = $admin['full_name'];
                $_SESSION['admin_email']    = $admin['email'];
                $_SESSION['user_agent']     = $_SERVER['HTTP_USER_AGENT'] ?? '';
                header("Location: dashboard.php"); exit();
            } else {
                $error = "Invalid email or password.";
            }
        } catch (PDOException $e) { $error = "Connection error. Try again."; }
    }
}
?>

<div class="mg-auth-wrap">
  <div class="mg-auth-card">
    <div class="mg-auth-logo">MGW</div>
    <h4 class="text-center fw-bold mb-1">Welcome back</h4>
    <p class="text-center mb-4" style="font-size:.875rem;color:var(--slate-500)">Sign in to your admin account</p>

    <?php if ($error): ?>
      <div class="mg-alert mg-alert-danger mb-3">
        <i class="fa-solid fa-circle-exclamation"></i><?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form action="login.php" method="POST" autocomplete="off">
      <div class="mb-3">
        <label class="mg-form-label">Email address</label>
        <input type="email" name="email" class="form-control" placeholder="admin@magerwa.rw" required>
      </div>
      <div class="mb-4">
        <label class="mg-form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn-mg-primary w-100 justify-content-center" style="border-radius:var(--radius-sm);padding:.7rem 1.25rem;">
        <i class="fa-solid fa-right-to-bracket"></i>Sign in
      </button>
    </form>

    <div class="mg-divider"></div>
    <p class="text-center mb-0" style="font-size:.8rem;color:var(--slate-500)">
      Don't have an account?
      <a href="register.php" style="color:var(--green-700);font-weight:600;text-decoration:none;">Create one</a>
    </p>
  </div>
</div>

<?php include_once '../includes/footer.php'; ?>
