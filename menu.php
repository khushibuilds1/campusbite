<?php
session_start();
require "dbconn.php";
$result = $conn->query("SELECT * FROM menutbl");
if (!$result) {
    die("SQL Error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CampusBite | Menu</title>
  <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Roboto&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="toast.css">
  <link rel="stylesheet" href="homepage.css">
  <style>
    html, body {
      height: 100%;
      margin: 0;
    }
    body {
      display: flex;
      flex-direction: column;
      font-family: 'Roboto', sans-serif;
      background: #fff;
      color: #333;
      min-height: 100vh;
    }
    .menu-section {
      flex: 1;
      padding: 40px 20px;
      text-align: center;
    }
    .menu-section h1 {
      font-family: 'Marcellus', serif;
      font-size: 40px;
      margin-bottom: 10px;
      color: orange;
    }
    .menu-section .title {
      font-size: 18px;
      color: #666;
      margin-bottom: 40px;
    }
    .product-row {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      column-gap: 1px;
      row-gap: 30px;
      justify-items: center;
      margin-bottom: 40px;
    }
    .product-card {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 250px;
      overflow: hidden;
      transition: transform 0.3s, box-shadow 0.3s;
      text-align: center;
    }
    .product-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }
    .product-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-bottom: 3px solid orange;
    }
    .product-card h2 {
      font-family: 'Marcellus', serif;
      margin: 10px 0 5px;
    }
    .product-card p {
      margin: 5px 0 15px;
      font-weight: bold;
    }
    .cart-btn {
      background: #ff7f50;
      color: #fff;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      cursor: pointer;
      margin-bottom: 15px;
    }
    .cart-btn:hover {
      background: #ff4c1e;
    }
    .footer {
      background: #000;
      color: white;
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      column-gap: 10px;
      row-gap: 30px;
      padding: 30px 50px;
      text-align: center;
      margin-top: auto;
    }
    .footer-column h3,
    .footer-column h4 {
      margin-bottom: 10px;
      font-size: 18px;
    }
    .footer-column p {
      margin: 5px 0;
      font-size: 14px;
    }
  </style>
</head>
<body>

  <?php include 'navbar.php'; ?>

  <div class="menu-section">
    <h1>Hungry? Let’s Fix That!</h1>
    <p class="title">Enjoy Meals and Drinks...</p>

    <div class="product-row">
      <?php while($row = $result->fetch_assoc()): ?>
        <div class="product-card" data-id="<?= $row['productid'] ?>" data-name="<?= $row['name'] ?>" data-price="<?= $row['price'] ?>">
          <img src="<?= $row['image'] ?>" alt="<?= $row['name'] ?>">
          <h2><?= $row['name'] ?></h2>
          <p>Price: ₹<?= $row['price'] ?></p>
          <button type="button" class="cart-btn">Add to Cart</button>
        </div>
      <?php endwhile; ?>
    </div>
  </div>


  <footer class="footer">
    <div class="footer-column">
      <h3>CampusBite</h3>
      <p>&copy; 2025 CampusBite | All Rights Reserved</p>
    </div>
    <div class="footer-column">
      <h4>Contact Us</h4>
      <p>📞 +91 98765 43210</p>
      <p>📧 campusbite@gmail.com</p>
    </div>
    <div class="footer-column">
      <h4>Opening Hours</h4>
      <p>Mon - Fri: 9:00 AM - 9:00 PM</p>
      <p>Sat - Sun: 10:00 AM - 6:00 PM</p>
    </div>
  </footer>

  <script src="toast.js"></script>
  <script>
  // Load cart from localStorage
  let cart = JSON.parse(localStorage.getItem('cart')) || [];
  const cartBtn = document.querySelectorAll('.cart-btn');

  // Update cart count display in navbar
  function updateCartCount() {
    const cartCount = document.getElementById('cart-count');
    if (cartCount) {
      const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
      cartCount.textContent = totalItems;
      if (totalItems === 0) {
        cartCount.style.display = 'none';
      } else {
        cartCount.style.display = 'inline-block';
      }
    }
  }

  // Save cart to localStorage
  function saveCart() {
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
  }

  // Add item to cart when button clicked
  cartBtn.forEach(btn => {
    btn.addEventListener('click', (e) => {
      const card = e.target.closest('.product-card');
      const id = card.getAttribute('data-id');
      const name = card.getAttribute('data-name');
      const price = parseFloat(card.getAttribute('data-price'));

      const existingItem = cart.find(item => item.id === id);
      if (existingItem) {
        existingItem.qty += 1;
        showToast(`${name} quantity updated!`, 'info');
      } else {
        cart.push({ id, name, price, qty: 1 });
        showToast(`${name} added to cart!`, 'success');
      }

      saveCart();
    });
  });

  // Initial cart count update
  updateCartCount();
</script>
</body>
</html>
