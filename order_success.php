<?php
session_start();
require "dbconn.php";

// Check if user is logged in
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

// Get order ID from URL or session
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

if ($order_id > 0) {
    // Fetch order details (only for logged-in user)
    $order_query = $conn->prepare("SELECT o.*, s.firstname, s.lastname, s.email 
                                   FROM orderstbl o 
                                   JOIN signuptbl s ON o.id = s.id 
                                   WHERE o.orderid = ? AND o.id = ?");
    $order_query->bind_param("ii", $order_id, $_SESSION['id']);
    $order_query->execute();
    $order_result = $order_query->get_result();
    $order = $order_result->fetch_assoc();
    
    if ($order) {
        // Fetch order items
        $items_query = $conn->prepare("SELECT oi.*, m.name, m.image 
                                       FROM order_itemstbl oi 
                                       JOIN menutbl m ON oi.productid = m.productid 
                                       WHERE oi.orderid = ?");
        $items_query->bind_param("i", $order_id);
        $items_query->execute();
        $items_result = $items_query->get_result();
        $items = [];
        while ($row = $items_result->fetch_assoc()) {
            $items[] = $row;
        }
    } else {
        $order = null;
        $items = [];
    }
} else {
    $order = null;
    $items = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Success | CampusBite</title>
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
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      min-height: 100vh;
      padding: 20px;
    }
    
    .success-container {
      max-width: 800px;
      margin: 40px auto;
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
      overflow: hidden;
    }
    
    .success-header {
      background: linear-gradient(135deg, #4caf50 0%, #45a049 100%);
      color: white;
      padding: 40px;
      text-align: center;
    }
    
    .success-icon {
      font-size: 80px;
      margin-bottom: 20px;
      animation: scaleIn 0.5s ease;
    }
    
    @keyframes scaleIn {
      from {
        transform: scale(0);
      }
      to {
        transform: scale(1);
      }
    }
    
    .success-header h1 {
      font-family: 'Marcellus', serif;
      font-size: 36px;
      margin-bottom: 10px;
    }
    
    .success-header p {
      font-size: 18px;
      opacity: 0.9;
    }
    
    .order-details {
      padding: 40px;
    }
    
    .order-info {
      background: #f8f9fa;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 30px;
    }
    
    .info-row {
      display: flex;
      justify-content: space-between;
      padding: 10px 0;
      border-bottom: 1px solid #e0e0e0;
    }
    
    .info-row:last-child {
      border-bottom: none;
    }
    
    .info-label {
      font-weight: 600;
      color: #666;
    }
    
    .info-value {
      color: #333;
      font-weight: 500;
    }
    
    .order-items {
      margin-top: 30px;
    }
    
    .order-items h2 {
      font-family: 'Marcellus', serif;
      font-size: 24px;
      margin-bottom: 20px;
      color: #333;
    }
    
    .item-card {
      display: flex;
      align-items: center;
      padding: 15px;
      background: #f8f9fa;
      border-radius: 10px;
      margin-bottom: 15px;
    }
    
    .item-image {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 8px;
      margin-right: 15px;
    }
    
    .item-details {
      flex: 1;
    }
    
    .item-name {
      font-weight: 600;
      font-size: 16px;
      color: #333;
      margin-bottom: 5px;
    }
    
    .item-meta {
      font-size: 14px;
      color: #666;
    }
    
    .item-total {
      font-size: 18px;
      font-weight: 600;
      color: #4caf50;
    }
    
    .total-section {
      background: #4caf50;
      color: white;
      padding: 25px;
      text-align: center;
      margin-top: 30px;
      border-radius: 10px;
    }
    
    .total-section h3 {
      font-family: 'Marcellus', serif;
      font-size: 28px;
      margin-bottom: 10px;
    }
    
    .total-amount {
      font-size: 36px;
      font-weight: bold;
    }
    
    .action-buttons {
      display: flex;
      gap: 15px;
      margin-top: 30px;
      justify-content: center;
    }
    
    .btn {
      padding: 12px 30px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
      transition: all 0.3s;
    }
    
    .btn-primary {
      background: #ff7f50;
      color: white;
    }
    
    .btn-primary:hover {
      background: #ff4c1e;
      transform: translateY(-2px);
    }
    
    .btn-secondary {
      background: #6c757d;
      color: white;
    }
    
    .btn-secondary:hover {
      background: #5a6268;
      transform: translateY(-2px);
    }
    
  </style>
</head>
<body>
  <?php include 'navbar.php'; ?>

  <?php if ($order): ?>
    <div class="success-container">
      <div class="success-header">
        <div class="success-icon">✓</div>
        <h1>Order Placed Successfully!</h1>
        <p>Thank you for your order. We'll prepare it right away!</p>
      </div>
      
      <div class="order-details">
        <div class="order-info">
          <div class="info-row">
            <span class="info-label">Order ID:</span>
            <span class="info-value">#<?= $order['orderid'] ?></span>
          </div>
          <div class="info-row">
            <span class="info-label">Order Date:</span>
            <span class="info-value"><?= date('F j, Y g:i A', strtotime($order['order_date'])) ?></span>
          </div>
          <div class="info-row">
            <span class="info-label">Customer Name:</span>
            <span class="info-value"><?= htmlspecialchars($order['firstname'] . ' ' . $order['lastname']) ?></span>
          </div>
          <div class="info-row">
            <span class="info-label">Email:</span>
            <span class="info-value"><?= htmlspecialchars($order['email']) ?></span>
          </div>
          <div class="info-row">
            <span class="info-label">Status:</span>
            <span class="info-value" style="color: #4caf50; font-weight: bold;"><?= $order['status'] ?></span>
          </div>
        </div>
        
        <div class="order-items">
          <h2>Order Items</h2>
          <?php foreach ($items as $item): ?>
            <div class="item-card">
              <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="item-image">
              <div class="item-details">
                <div class="item-name"><?= htmlspecialchars($item['name']) ?></div>
                <div class="item-meta">Quantity: <?= $item['quantity'] ?> × ₹<?= number_format($item['price'], 2) ?></div>
              </div>
              <div class="item-total">₹<?= number_format($item['quantity'] * $item['price'], 2) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
        
        <div class="total-section">
          <h3>Total Amount</h3>
          <div class="total-amount">₹<?= number_format($order['total_amount'], 2) ?></div>
        </div>
        
        <div class="action-buttons">
          <a href="menu.php" class="btn btn-primary">Order More</a>
          <a href="homepage.php" class="btn btn-secondary">Back to Home</a>
        </div>
      </div>
    </div>
  <?php else: ?>
    <div class="success-container">
      <div class="success-header" style="background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%);">
        <div class="success-icon">✕</div>
        <h1>Order Not Found</h1>
        <p>We couldn't find the order details.</p>
      </div>
      <div class="order-details" style="text-align: center; padding: 40px;">
        <a href="menu.php" class="btn btn-primary">Go to Menu</a>
      </div>
    </div>
  <?php endif; ?>
</body>
</html>

