<?php include('header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Contact Us - Palwatta Dairy</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

<section class="section">
  <div class="container">
    <div class="contact-wrapper">
      
      <div class="contact-info">
        <h2>Contact Us</h2>
        <p class="subtitle">Reach out to us for inquiries, feedback or orders.</p>

        <div class="info-box">
          <strong>Address:</strong><br>
          No. 123, Dairy Road,<br>
          Palwatta, Sri Lanka
        </div>

        <div class="info-box">
          <strong>Email:</strong><br>
          info@palwattadairy.com
        </div>

        <div class="info-box">
          <strong>Phone:</strong><br>
          +94 77 123 4567
        </div>
      </div>

      <div class="contact-form-area">
        <form action="submit_contact.php" method="post" class="contact-form">
          <input type="text" name="name" placeholder="Your Name" required />
          <input type="email" name="email" placeholder="Your Email" required />
          <textarea name="message" placeholder="Your Message" required></textarea>
          <button type="submit" class="btn btn-primary">Send Message</button>
        </form>
      </div>

    </div>
  </div>
</section>

<?php include('footer.php'); ?>
</body>
</html>
