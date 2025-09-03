<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login - Palwatta Dairy</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php include('header.php'); ?>

  <section class="section">
    <div class="container">
      <h2 class="section-title">Admin Login</h2>
      <form action="admin_auth.php" method="post" class="contact-form" style="max-width:500px; margin:auto;">
        <input type="text" name="username" placeholder="Username" required />
        <input type="password" name="password" placeholder="Password" required />
        <button type="submit" class="btn btn-primary">Login</button>
        <p style="text-align:right; margin-top:10px;">
          <a href="forgot_password.php" class="link-underline">Forgot Password?</a>
        </p>
      </form>
    </div>
  </section>

  <?php include('footer.php'); ?>
</body>
</html>
