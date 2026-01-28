<?php
// Reusable Navbar Component
// Include this file in all pages for consistent navbar
?>
<style>
  .navbar {
    background-color: #000;
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 30px;
    position: sticky;
    top: 0;
    z-index: 1000;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
  }

  .navbar h1 {
    margin: 0;
    font-size: 1.8em;
    color: #ff9900;
    font-family: "Marcellus", serif;
  }

  .nav-links {
    display: flex;
    align-items: center;
    flex-wrap: nowrap;
    gap: 0;
  }

  .nav-links a {
    color: #fff;
    text-decoration: none;
    margin: 0 12px;
    font-size: 1em;
    white-space: nowrap;
    font-family: "Marcellus", serif;
  }

  .nav-links a:hover {
    text-decoration: underline;
  }

  .user-info {
    display: inline-flex;
    align-items: center;
    gap: 15px;
    margin-left: 12px;
    vertical-align: middle;
  }

  .user-name {
    color: #fff;
    font-weight: 500;
    white-space: nowrap;
    font-size: 1em;
    font-family: "Marcellus", serif;
  }

  .logout-btn {
    background: #ff7f50;
    color: white;
    padding: 8px 20px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
    white-space: nowrap;
    display: inline-block;
    font-family: "Marcellus", serif;
  }

  .logout-btn:hover {
    background: #ff4c1e;
    text-decoration: none;
  }

  #cart-count {
    background: orange;
    padding: 2px 6px;
    border-radius: 10px;
    font-size: 12px;
    margin-left: 5px;
  }

  @media (max-width: 768px) {
    .nav-links {
      flex-wrap: wrap;
    }
    .user-info {
      margin-left: 0;
      margin-top: 10px;
      width: 100%;
      justify-content: flex-end;
    }
  }
</style>

<div class="navbar">
  <h1>CampusBite</h1>
  <div class="nav-links">
    <a href="homepage.php">Home</a>
    <?php if (isset($_SESSION['id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'user'): ?>
      <!-- User is logged in -->
      <a href="menu.php">Menu</a>
      <a href="cart.php">Cart 🛒 <span id="cart-count" style="display: none;">0</span></a>
      <a href="contact.php">Contact Us</a>
      <div class="user-info">
        <span class="user-name">Hello, <?= htmlspecialchars($_SESSION['firstname']) ?>!</span>
        <a href="logout.php" class="logout-btn">Logout</a>
      </div>
    <?php else: ?>
      <!-- User is not logged in -->
      <a href="signup.php">Signup</a>
      <a href="login.php">Login</a>
      <a href="menu.php">Menu</a>
      <a href="contact.php">Contact Us</a>
    <?php endif; ?>
  </div>
</div>

<script>
  // Update cart count on all pages
  document.addEventListener('DOMContentLoaded', function() {
    const cartCount = document.getElementById('cart-count');
    if (cartCount) {
      const cart = JSON.parse(localStorage.getItem('cart')) || [];
      const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
      if (totalItems > 0) {
        cartCount.textContent = totalItems;
        cartCount.style.display = 'inline-block';
      } else {
        cartCount.style.display = 'none';
      }
    }
  });
</script>

