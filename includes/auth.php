<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$malicious_pattern = '/[\'"<>;`]|--|\\\\/';

foreach ($_POST as $key => $value) {
    if (is_string($value) && preg_match($malicious_pattern, $value)) {
        http_response_code(400);
        die("Security Validation Failure: Form submission contained unauthorized special characters.");
    }
}

foreach ($_GET as $key => $value) {
    if (is_string($value) && preg_match($malicious_pattern, $value)) {
        http_response_code(400);
        die("Security Validation Failure: URL string contained unauthorized special characters.");
    }
}


if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_email'])) {
    $_SESSION = array();
    session_destroy();
    header("Location: login.php");
    exit();
}


$current_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
if (!isset($_SESSION['user_agent'])) {
    $_SESSION['user_agent'] = $current_agent;
} elseif ($_SESSION['user_agent'] !== $current_agent) {
    $_SESSION = array();
    session_destroy();
    header("Location: login.php?error=compromised");
    exit();
}
?>
