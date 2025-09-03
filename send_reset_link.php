<?php
// Simulated response
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];

    echo "<h2 style='text-align:center; margin-top:40px;'>If your email <b>$email</b> is registered, you'll receive a reset link shortly.</h2>";
    echo "<p style='text-align:center;'><a href='admin_login.php'>Back to Login</a></p>";
}
?>
