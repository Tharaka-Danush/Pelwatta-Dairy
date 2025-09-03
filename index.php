<?php include('header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Palwatta Dairy</title>
  <link rel="stylesheet" href="style.css" />
  <script defer src="script.js"></script>
</head>
<body>

<!-- Hero Banner -->
<section class="hero">
  <div class="hero-content">
    <h1>Fresh & Healthy Dairy Products</h1>
    <p>Directly from our farms to your table.</p>
    <a href="order.php" class="btn btn-primary">Order Now</a>
  </div>
</section>

<!-- Our Products Section -->
<section class="section products">
  <div class="container">
    <h2 class="section-title">Our Products</h2>
    <p class="section-subtitle">
      Wholesome, delectable dairy goodness.<br>
      Indulge in our vast range of everyday-dairy products fused with natural freshness and nutrition.
    </p>

    <div class="product-grid">
      <div class="product-card">
        <img src="image/milk.png" alt="Fresh Milk">
        <h3>Fresh Milk</h3>
        <p>Pure and nutritious milk from healthy cows.</p>
      </div>
      <div class="product-card">
        <img src="image/curd.png" alt="Curd">
        <h3>Curd</h3>
        <p>Homemade curd with rich creamy texture.</p>
      </div>
      <div class="product-card">
        <img src="image/yogurt.png" alt="Yogurt">
        <h3>Yogurt</h3>
        <p>Delicious natural yogurt to keep you healthy.</p>
      </div>
      <!-- add more cards as needed -->
    </div>
  </div>
</section>


<!-- About Section -->
<section class="about section">
  <div class="container">
    <h2>About Palwatta Dairy</h2>
    <div class="about-content">
      <img src="image/farm2.png" alt="Our Farm">
      <p>
        Palwatta Dairy is committed to delivering fresh, high-quality dairy products directly from our farms.
        We use sustainable and humane farming practices to ensure the best taste and health benefits for our customers.
      </p>
    </div>
  </div>
</section>

<?php include('footer.php'); ?>
</body>
</html>
