<?php
// products.php
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Our Products - Palwatta Dairy</title>
  <link rel="stylesheet" href="style.css" />
  <script defer src="script.js"></script>
</head>
<body>

<?php include('header.php'); ?>


<section class="section products">
  <div class="container">
    <h2 class="section-title">Our Dairy Products</h2>
    <p class="section-subtitle">Experience the freshness and nutrition of farm-direct dairy products.</p>

    <div class="product-grid">
      <div class="product-card">
        <img src="image/milk.png" alt="Fresh Milk">
        <h3>Fresh Milk</h3>
        <p>Pure cow's milk — fresh, creamy and nutrient-rich.</p>
      </div>

      <div class="product-card">
        <img src="image/curd.png" alt="Curd">
        <h3>Curd</h3>
        <p>Traditional thick curd packed with calcium and taste.</p>
      </div>

      <div class="product-card">
        <img src="image/yogurt.png" alt="Yogurt">
        <h3>Yogurt</h3>
        <p>Smooth and creamy natural yogurt made with care.</p>
      </div>

      <div class="product-card">
        <img src="image/butter.png" alt="Butter">
        <h3>Butter</h3>
        <p>Soft, creamy butter — churned from rich dairy cream.</p>
      </div>

      <div class="product-card">
        <img src="image/cheese.png" alt="Cheese">
        <h3>Cheese</h3>
        <p>Delicious cheese perfect for meals and snacking.</p>
      </div>

      <div class="product-card">
        <img src="image/icecream.png" alt="Ice Cream">
        <h3>Ice Cream</h3>
        <p>Cool down with our delightful dairy-based ice cream.</p>
      </div>
    </div>
  </div>
</section>

<?php include('footer.php'); ?>

</body>
</html>
