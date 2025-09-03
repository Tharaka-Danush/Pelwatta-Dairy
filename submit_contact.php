<?php
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO contacts (name, email, message) VALUES ('$name', '$email', '$message')";

    if ($conn->query($sql)) {
        echo '<h2 style="text-align:center; margin-top:50px;">Message sent successfully!</h2>';
        echo '<p style="text-align:center;"><a href="index.php">Back to Home</a></p>';
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>
