<?php
include('db.php');
$result = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order List</title>
</head>
<body>
    <h2>Customer Orders</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>Name</th><th>Email</th><th>Product</th><th>Qty</th><th>Notes</th><th>Date</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['customer_name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['product'] ?></td>
            <td><?= $row['quantity'] ?></td>
            <td><?= $row['notes'] ?></td>
            <td><?= $row['created_at'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
