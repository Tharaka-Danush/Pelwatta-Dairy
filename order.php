<?php include('header.php'); ?>
<link rel="stylesheet" href="style.css" />
<section class="section">
  <div class="container">
    <h2>Place Your Order</h2>
    <form action="submit_order.php" method="post" class="contact-form">
      <input type="text" name="customer_name" placeholder="Your Name" required />
      <input type="email" name="email" placeholder="Your Email" required />
      <label>Choose Product:</label>
      <select name="product" required>
        <option value="">-- Select --</option>
        <option value="Fresh Milk">Fresh Milk</option>
        <option value="Curd">Curd</option>
        <option value="Yogurt">Yogurt</option>
        <option value="Butter">Butter</option>
        <option value="Cheese">Cheese</option>
      </select>
      <input type="number" name="quantity" placeholder="Quantity" required min="1" />
      <textarea name="notes" placeholder="Any special instructions?"></textarea>
      <button type="submit" class="btn btn-primary">Submit Order</button>
    </form>
  </div>
</section>

<?php include('footer.php'); ?>
