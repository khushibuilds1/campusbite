<?php
session_start();
require "dbconn.php";

// Check if user is logged in
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$result = $conn->query("SELECT * FROM menutbl");
if (!$result) {
    die("SQL Error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Cart | CampusBite</title>
  <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Roboto&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="homepage.css">
  <link rel="stylesheet" href="toast.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Roboto', sans-serif;
      background: #f5f5f5;
      color: #333;
    }
    
    
    .nav-links a:hover {
      color: orange;
    }
    
    .cart-container {
      max-width: 1200px;
      margin: 40px auto;
      padding: 0 20px;
    }
    
    .cart-header {
      text-align: center;
      margin-bottom: 40px;
    }
    
    .cart-header h1 {
      font-family: 'Marcellus', serif;
      font-size: 40px;
      color: orange;
      margin-bottom: 10px;
    }
    
    .cart-content {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 30px;
    }
    
    .cart-items-section {
      background: white;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .cart-item {
      display: flex;
      align-items: center;
      padding: 20px;
      border-bottom: 1px solid #e0e0e0;
      gap: 20px;
    }
    
    .cart-item:last-child {
      border-bottom: none;
    }
    
    .item-image {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 10px;
    }
    
    .item-details {
      flex: 1;
    }
    
    .item-name {
      font-size: 20px;
      font-weight: 600;
      margin-bottom: 8px;
      color: #333;
    }
    
    .item-price {
      font-size: 18px;
      color: #666;
      margin-bottom: 10px;
    }
    
    .quantity-controls {
      display: flex;
      align-items: center;
      gap: 15px;
    }
    
    .qty-btn {
      width: 35px;
      height: 35px;
      border: 1px solid #ddd;
      background: white;
      border-radius: 5px;
      cursor: pointer;
      font-size: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s;
    }
    
    .qty-btn:hover {
      background: #f0f0f0;
      border-color: #ff7f50;
    }
    
    .qty-input {
      width: 60px;
      height: 35px;
      text-align: center;
      border: 1px solid #ddd;
      border-radius: 5px;
      font-size: 16px;
    }
    
    .remove-btn {
      background: #f44336;
      color: white;
      border: none;
      padding: 8px 15px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
      transition: all 0.3s;
    }
    
    .remove-btn:hover {
      background: #d32f2f;
    }
    
    .item-total {
      font-size: 22px;
      font-weight: 600;
      color: #4caf50;
      min-width: 100px;
      text-align: right;
    }
    
    .cart-summary {
      background: white;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      height: fit-content;
      position: sticky;
      top: 80px;
    }
    
    .summary-title {
      font-family: 'Marcellus', serif;
      font-size: 24px;
      margin-bottom: 20px;
      color: #333;
    }
    
    .summary-row {
      display: flex;
      justify-content: space-between;
      padding: 15px 0;
      border-bottom: 1px solid #e0e0e0;
    }
    
    .summary-row:last-of-type {
      border-bottom: 2px solid #333;
      margin-bottom: 20px;
    }
    
    .summary-label {
      font-size: 16px;
      color: #666;
    }
    
    .summary-value {
      font-size: 16px;
      font-weight: 600;
      color: #333;
    }
    
    .total-row {
      font-size: 24px;
      font-weight: bold;
      color: #4caf50;
    }
    
    .checkout-btn {
      width: 100%;
      padding: 15px;
      background: #ff7f50;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 18px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
      margin-top: 20px;
    }
    
    .checkout-btn:hover {
      background: #ff4c1e;
      transform: translateY(-2px);
    }
    
    .checkout-btn:disabled {
      background: #ccc;
      cursor: not-allowed;
      transform: none;
    }
    
    .empty-cart {
      text-align: center;
      padding: 60px 20px;
      background: white;
      border-radius: 15px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .empty-cart-icon {
      font-size: 80px;
      margin-bottom: 20px;
      opacity: 0.5;
    }
    
    .empty-cart h2 {
      font-family: 'Marcellus', serif;
      font-size: 28px;
      margin-bottom: 10px;
      color: #666;
    }
    
    .empty-cart p {
      font-size: 16px;
      color: #999;
      margin-bottom: 30px;
    }
    
    .continue-shopping {
      display: inline-block;
      padding: 12px 30px;
      background: #ff7f50;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      font-weight: 600;
      transition: all 0.3s;
    }
    
    .continue-shopping:hover {
      background: #ff4c1e;
      transform: translateY(-2px);
    }
    
    @media (max-width: 768px) {
      .cart-content {
        grid-template-columns: 1fr;
      }
      
      .cart-item {
        flex-direction: column;
        text-align: center;
      }
      
      .item-total {
        text-align: center;
      }
    }
  </style>
</head>
<body>
  <?php include 'navbar.php'; ?>

  <div class="cart-container">
    <div class="cart-header">
      <h1>Your Cart</h1>
    </div>
    
    <div id="cart-content">
      <!-- Cart will be populated by JavaScript -->
      <div class="empty-cart">
        <div class="empty-cart-icon">🛒</div>
        <h2>Your cart is empty</h2>
        <p>Add some delicious items to get started!</p>
        <a href="menu.php" class="continue-shopping">Continue Shopping</a>
      </div>
    </div>
  </div>

  <script src="toast.js"></script>
  <script>
    // Load cart from localStorage
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    // Function to update cart count (can be called from other pages)
    function updateCartCount() {
      const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
      // Update localStorage
      localStorage.setItem('cart', JSON.stringify(cart));
    }
    
    // Get menu items from server (we'll need to fetch this)
    const menuItems = {};
    <?php 
    $result->data_seek(0); // Reset pointer
    while($row = $result->fetch_assoc()): 
    ?>
      menuItems[<?= $row['productid'] ?>] = {
        id: <?= $row['productid'] ?>,
        name: <?= json_encode($row['name']) ?>,
        price: <?= $row['price'] ?>,
        image: <?= json_encode($row['image']) ?>
      };
    <?php endwhile; ?>
    
    function renderCart() {
      const cartContent = document.getElementById('cart-content');
      
      if (cart.length === 0) {
        cartContent.innerHTML = `
          <div class="empty-cart">
            <div class="empty-cart-icon">🛒</div>
            <h2>Your cart is empty</h2>
            <p>Add some delicious items to get started!</p>
            <a href="menu.php" class="continue-shopping">Continue Shopping</a>
          </div>
        `;
        return;
      }
      
      let itemsHTML = '<div class="cart-content">';
      itemsHTML += '<div class="cart-items-section">';
      
      let subtotal = 0;
      
      cart.forEach((item, index) => {
        const menuItem = menuItems[item.id];
        if (!menuItem) return;
        
        const itemTotal = menuItem.price * item.qty;
        subtotal += itemTotal;
        
        itemsHTML += `
          <div class="cart-item" data-index="${index}">
            <img src="${menuItem.image}" alt="${menuItem.name}" class="item-image">
            <div class="item-details">
              <div class="item-name">${menuItem.name}</div>
              <div class="item-price">₹${menuItem.price.toFixed(2)} each</div>
              <div class="quantity-controls">
                <button class="qty-btn" onclick="updateQuantity(${index}, -1)">-</button>
                <input type="number" class="qty-input" value="${item.qty}" min="1" 
                       onchange="updateQuantity(${index}, 0, this.value)">
                <button class="qty-btn" onclick="updateQuantity(${index}, 1)">+</button>
                <button class="remove-btn" onclick="removeItem(${index})">Remove</button>
              </div>
            </div>
            <div class="item-total">₹${itemTotal.toFixed(2)}</div>
          </div>
        `;
      });
      
      itemsHTML += '</div>';
      
      const tax = subtotal * 0.05; // 5% tax
      const total = subtotal + tax;
      
      itemsHTML += `
        <div class="cart-summary">
          <h2 class="summary-title">Order Summary</h2>
          <div class="summary-row">
            <span class="summary-label">Subtotal</span>
            <span class="summary-value">₹${subtotal.toFixed(2)}</span>
          </div>
          <div class="summary-row">
            <span class="summary-label">Tax (5%)</span>
            <span class="summary-value">₹${tax.toFixed(2)}</span>
          </div>
          <div class="summary-row total-row">
            <span>Total</span>
            <span>₹${total.toFixed(2)}</span>
          </div>
          <button class="checkout-btn" onclick="checkout()">Proceed to Checkout</button>
        </div>
      `;
      
      itemsHTML += '</div>';
      cartContent.innerHTML = itemsHTML;
    }
    
    function updateQuantity(index, change, newValue = null) {
      if (newValue !== null) {
        cart[index].qty = Math.max(1, parseInt(newValue) || 1);
      } else {
        cart[index].qty = Math.max(1, cart[index].qty + change);
      }
      saveCart();
      renderCart();
    }
    
    function removeItem(index) {
      if (confirm('Remove this item from cart?')) {
        cart.splice(index, 1);
        saveCart();
        renderCart();
        showToast('Item removed from cart', 'info');
      }
    }
    
    function saveCart() {
      localStorage.setItem('cart', JSON.stringify(cart));
      // Update cart count on menu page if it exists
      if (window.parent && window.parent.updateCartCount) {
        window.parent.updateCartCount();
      }
    }
    
    function checkout() {
      if (cart.length === 0) {
        showToast('Your cart is empty!', 'warning');
        return;
      }
      
      // Check if user is logged in
      <?php if (!isset($_SESSION['id'])): ?>
        showToast('Please login first!', 'error');
        setTimeout(() => {
          window.location.href = 'login.php';
        }, 1500);
        return;
      <?php endif; ?>
      
      const subtotal = cart.reduce((sum, item) => {
        const menuItem = menuItems[item.id];
        return sum + (menuItem.price * item.qty);
      }, 0);
      const tax = subtotal * 0.05;
      const total = subtotal + tax;
      
      fetch("place_order.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          cart: cart,
          total_amount: total
        })
      })
      .then(res => res.json())
      .then(data => {
        if (data.status === 'success') {
          // Clear cart
          cart = [];
          localStorage.removeItem('cart');
          // Redirect to success page
          window.location.href = `order_success.php?order_id=${data.order_id}`;
        } else {
          showToast(data.message || 'Error placing order', 'error');
        }
      })
      .catch(err => {
        showToast('Error placing order. Please try again.', 'error');
        console.error(err);
      });
    }
    
    // Initial render
    renderCart();
  </script>
</body>
</html>

