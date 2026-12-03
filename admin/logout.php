<?php
// Nlithx — অ্যাডমিন লগআউট: সেশন শেষ করে লগইন পেজে পাঠায়।
if (session_status() === PHP_SESSION_NONE) session_start();
unset($_SESSION['nlithx_admin_id'], $_SESSION['nlithx_admin_demo'], $_SESSION['nlithx_admin_name'], $_SESSION['nlithx_admin_email'], $_SESSION['nlithx_admin_csrf']);
session_destroy();
header('Location: login.php');
exit;
