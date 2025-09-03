<?php
// admin_dashboard.php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit;
}

include('db.php');
$result = $conn->query("SELECT * FROM orders ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard - Palwatta Dairy</title>
  <link rel="stylesheet" href="style.css">
  <script defer src="script.js"></script>
</head>
<body>
  <?php include('header.php'); ?>

  <section class="section">
    <div class="container">
      <h2 class="section-title">Order Details</h2>

      <?php if ($result && $result->num_rows): ?>
        <table class="orders-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Email</th>
              <th>Product</th>
              <th>Qty</th>
              <th>Notes</th>
              <th>Placed At</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['customer_name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['product']) ?></td>
                <td><?= htmlspecialchars($row['quantity']) ?></td>
                <td><?= htmlspecialchars($row['notes']) ?></td>
                <td><?= htmlspecialchars($row['created_at'] ?? $row['timestamp'] ?? '') ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p>No orders found.</p>
      <?php endif; ?>

      <p><a href="admin_logout.php" class="btn">Logout</a></p>
    </div>
  </section>

  <?php include('footer.php'); ?>
</body>
</html>
<?php $conn->close(); ?>
