<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (isset($_SESSION['admin_id'])) {
    header("Location: admin/dashboard.php");
    exit();
} else {
   
    header("Location: admin/login.php");
    exit();
}
?>
