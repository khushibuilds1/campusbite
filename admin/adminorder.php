<?php
session_start();
require "../dbconn.php";

// Only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../homepage.php");
    exit;
}

// Update order status logic
if (isset($_GET['cancel'])) {
    $cancel_id = intval($_GET['cancel']);
    $stmt = $conn->prepare("UPDATE orderstbl SET status='Cancelled' WHERE orderid=?");
    $stmt->bind_param("i", $cancel_id);
    $stmt->execute();
    $stmt->close();
    header("Location: adminorder.php");
    exit;
}

if (isset($_GET['deliver'])) {
    $deliver_id = intval($_GET['deliver']);
    $stmt = $conn->prepare("UPDATE orderstbl SET status='Delivered' WHERE orderid=?");
    $stmt->bind_param("i", $deliver_id);
    $stmt->execute();
    $stmt->close();
    header("Location: adminorder.php");
    exit;
}

$orders = $conn->query("
    SELECT orderstbl.*, signuptbl.firstname 
    FROM orderstbl
    JOIN signuptbl ON orderstbl.id = signuptbl.id
    ORDER BY orderstbl.order_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin | Orders</title>
<style>
    body { font-family: 'Marcellus', serif; margin:0; background:#f4f4f4; }
    header { background:black; color:orange; padding:20px; text-align:center; font-size:28px; }
    .main { display:flex; }
    .sidebar { width:220px; background:black; min-height:100vh; }
    .sidebar a { color:white; display:block; padding:15px 20px; text-decoration:none; }
    .sidebar a.active, .sidebar a:hover { background:orange; color:black; }
    .content { flex:1; padding:20px; }
    h2 { color:#e65c00; }
    table { width:100%; border-collapse:collapse; margin-top:20px; background:#fff; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
    th, td { padding:12px; text-align:left; border-bottom:1px solid #ddd; }
    th { background:#ff6600; color:#fff; }
    .cancel-btn { background:#d9534f; color:white; padding:6px 10px; text-decoration:none; border-radius:4px; margin-right:5px; }
    .cancel-btn:hover { background:#c9302c; }
    .deliver-btn { background:#4caf50; color:white; padding:6px 10px; text-decoration:none; border-radius:4px; }
    .deliver-btn:hover { background:#45a049; }
    .status { font-weight:bold; }
    .status.Pending { color: #ff9800; }
    .status.Completed { color: #2196f3; }
    .status.Delivered { color: #4caf50; }
    .status.Cancelled { color: #f44336; }
</style>
</head>
<body>
<header>Admin Dashboard</header>
<div class="main">
  <div class="sidebar">
    <a href="adminuser.php">Users</a>
    <a href="adminmenu.php">Menu</a>
    <a href="adminorder.php" class="active">Orders</a>
    <a href="adminlogout.php">Logout</a>
  </div>

  <div class="content">
    <h2>All Orders</h2>
    <table>
      <tr>
        <th>Order ID</th>
        <th>User</th>
        <th>Total Amount</th>
        <th>Date</th>
        <th>Status</th>
        <th>Items</th>
        <th>Action</th>
      </tr>
      <?php while($order = $orders->fetch_assoc()): ?>
      <tr>
        <td>#<?= $order['orderid'] ?></td>
        <td><?= $order['firstname'] ?></td>
        <td>₹<?= $order['total_amount'] ?></td>
        <td><?= $order['order_date'] ?></td>
        <td class="status <?= $order['status'] ?>"><?= $order['status'] ?></td>
        <td>
          <?php
            $items = $conn->query("
              SELECT menutbl.name, order_itemstbl.quantity 
              FROM order_itemstbl 
              JOIN menutbl ON order_itemstbl.productid = menutbl.productid 
              WHERE order_itemstbl.orderid = ".$order['orderid']."
            ");
            while($item = $items->fetch_assoc()){
              echo htmlspecialchars($item['name'])." (x".$item['quantity'].")<br>";
            }
          ?>
        </td>
        <td>
          <?php if($order['status'] == 'Pending' || $order['status'] == 'Completed'): ?>
            <?php if($order['status'] == 'Pending'): ?>
              <a href="?cancel=<?= $order['orderid'] ?>" class="cancel-btn" onclick="return confirm('Cancel this order?')">Cancel</a>
            <?php endif; ?>
            <a href="?deliver=<?= $order['orderid'] ?>" class="deliver-btn" onclick="return confirm('Mark as delivered?')">Mark Delivered</a>
          <?php else: ?>
            —
          <?php endif; ?>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>
</body>
</html>
