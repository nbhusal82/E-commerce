<?php
session_start();

// Check if order_id is passed
if(!isset($_GET['order_id'])){
    header("Location: index.php");
    exit();
}

$order_id = intval($_GET['order_id']);

$conn = new mysqli("localhost","root","","lumbini_fancy");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

// Fetch order details
$stmt = $conn->prepare("SELECT * FROM orders WHERE id=?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
if($order = $result->fetch_assoc()){
    // Fetch order items
    $stmt_items = $conn->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id=?");
    $stmt_items->bind_param("i", $order_id);
    $stmt_items->execute();
    $items_result = $stmt_items->get_result();
    $order_items = $items_result->fetch_all(MYSQLI_ASSOC);
    $stmt_items->close();
} else {
    echo "<p class='text-center text-danger'>Order not found.</p>";
    exit();
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Confirmation - Lumbini Fancy Store</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family:'Segoe UI', sans-serif; background:#f5f6fa; padding:20px; color:#333; }
.confirmation-box { max-width:700px; margin:30px auto; background:#fff; padding:25px; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.1); }
.confirmation-box h2 { text-align:center; color:#28a745; margin-bottom:20px; }
.confirmation-box table { width:100%; border-collapse: collapse; margin-top:15px; }
.confirmation-box th, .confirmation-box td { border-bottom:1px solid #ddd; padding:12px; text-align:left; }
.confirmation-box th { background:#3498db; color:#fff; }
.total { text-align:right; font-weight:bold; }
.back { text-align:center; margin-top:25px; }
.back a { text-decoration:none; color:#3498db; font-weight:500; }
.back a:hover { text-decoration:underline; }
</style>
</head>
<body>

<div class="confirmation-box">
<h2>✅ Order Placed Successfully!</h2>
<p><strong>Order ID:</strong> <?= $order['id'] ?></p>
<p><strong>Customer:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
<p><strong>Phone:</strong> <?= htmlspecialchars($order['phone']) ?></p>
<p><strong>Address:</strong> <?= htmlspecialchars($order['address']) ?></p>
<p><strong>Payment Method:</strong> <?= htmlspecialchars($order['payment_method']) ?></p>
<p><strong>Order Status:</strong> <?= htmlspecialchars($order['order_status']) ?></p>

<h4>Order Items:</h4>
<table>
<tr>
<th>Product</th>
<th>Quantity</th>
<th>Price</th>
<th>Subtotal</th>
</tr>
<?php 
$total = 0;
foreach($order_items as $item): 
    $subtotal = $item['price'] * $item['quantity'];
    $total += $subtotal;
?>
<tr>
<td><?= htmlspecialchars($item['name']) ?></td>
<td><?= $item['quantity'] ?></td>
<td>Rs. <?= number_format($item['price'],2) ?></td>
<td>Rs. <?= number_format($subtotal,2) ?></td>
</tr>
<?php endforeach; ?>
<tr>
<td colspan="3" class="total">Total:</td>
<td>Rs. <?= number_format($total,2) ?></td>
</tr>
</table>

<div class="back">
<a href="index.php">⬅ Back to Shop</a>
</div>
</div>

</body>
</html>
