<?php
session_start();
require 'dbconn.php';

// ✅ Check if user is logged in
if (!isset($_SESSION['id'])) {
    echo json_encode(["status" => "error", "message" => "Please login first"]);
    exit;
}

// ✅ Read JSON input
$data = json_decode(file_get_contents("php://input"), true);
if (!$data) {
    echo json_encode(["status" => "error", "message" => "Invalid data received"]);
    exit;
}

$user_id = $_SESSION['id'];
$total_amount = $data['total_amount'] ?? 0;
$cart_items = $data['cart'] ?? [];

if (empty($cart_items)) {
    echo json_encode(["status" => "error", "message" => "Cart is empty"]);
    exit;
}

// ✅ Insert order into orderstbl with status 'Completed' (payment successful)
$order_sql = "INSERT INTO orderstbl (id, total_amount, status, order_date) VALUES (?, ?, 'Completed', NOW())";
$stmt = $conn->prepare($order_sql);
$stmt->bind_param("id", $user_id, $total_amount);

if ($stmt->execute()) {
    $order_id = $stmt->insert_id;

    // ✅ Insert each item
    $item_stmt = $conn->prepare("INSERT INTO order_itemstbl (orderid, productid, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($cart_items as $item) {
        $pid = $item['id'];
        $qty = $item['qty'];
        $price = $item['price'];
        $item_stmt->bind_param("iiid", $order_id, $pid, $qty, $price);
        $item_stmt->execute();
    }
    $item_stmt->close();
    $stmt->close();

    echo json_encode([
        "status" => "success", 
        "message" => "Order placed successfully!",
        "order_id" => $order_id
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Database error: " . $conn->error]);
}
$conn->close();
?>
