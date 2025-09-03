<?php
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['customer_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $product = $conn->real_escape_string($_POST['product']);
    $quantity = (int)$_POST['quantity'];
    $notes = $conn->real_escape_string($_POST['notes']);

    $sql = "INSERT INTO orders (customer_name, email, product, quantity, notes)
            VALUES ('$name', '$email', '$product', $quantity, '$notes')";

    if ($conn->query($sql)) {
        echo '<h2 style="text-align:center; margin-top:50px;">Order placed successfully!</h2>';
        echo '<p style="text-align:center;"><a href="index.php">Back to Home</a></p>';
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>
