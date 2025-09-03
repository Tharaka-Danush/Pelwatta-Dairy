<?php include('header.php'); ?>

<section class="section">
  <div class="container">
    <h2>Forgot Password</h2>
    <p style="max-width: 500px; margin: auto; text-align: center;">
      Please enter your registered email address. If matched, we’ll send a password reset link or contact you.
    </p>
    <form action="send_reset_link.php" method="post" class="contact-form" style="max-width: 500px; margin: auto;">
      <input type="email" name="email" placeholder="Your Email" required />
      <button type="submit" class="btn btn-primary">Send Reset Link</button>
    </form>
  </div>
</section>

<?php include('footer.php'); ?>
