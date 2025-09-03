<?php
// admin_auth.php
session_start();
include('db.php');

$username = $conn->real_escape_string($_POST['username'] ?? '');
$password = $conn->real_escape_string($_POST['password'] ?? '');

// For demo: hardcoded credentials. Replace with DB‐driven lookup if you wish.
$valid_user = 'admin';
$valid_pass = '1234';

if ($username === $valid_user && $password === $valid_pass) {
    $_SESSION['admin_logged_in'] = true;
    header('Location: admin_dashboard.php');
    exit;
} else {
    $_SESSION['error'] = 'Invalid username or password.';
    header('Location: admin_login.php');
    exit;
}
?>
