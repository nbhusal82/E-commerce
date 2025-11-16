<?php
session_start();
$conn = new mysqli("localhost", "root", "", "lumbini_fancy");



$order_id = $_GET['id'] ?? 0;
$user_id = $_SESSION['cart_id'];

// Fetch order
$orderStmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$orderStmt->bind_param("ii", $order_id, $user_id);
$orderStmt->execute();
$orderResult = $orderStmt->get_result();

if ($orderResult->num_rows === 0) {
    die("Order not found or you don't have permission to view it.");
}
$order = $orderResult->fetch_assoc();

// Fetch items
$itemsSql = "
    SELECT oi.*, p.name AS product_name, p.image
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
";

$itemsStmt = $conn->prepare($itemsSql);
$itemsStmt->bind_param("i", $order_id);
$itemsStmt->execute();
$items = $itemsStmt->get_result();


?>



<!DOCTYPE html>
<html>
<head>
    <title>Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Order #<?= $order['id'] ?> Details</h3>
    <p><strong>Date:</strong> <?= $order['order_date'] ?></p>
    <p><strong>Status:</strong> <?= ucfirst($order['order_status']) ?></p>
    <p><strong>Total:</strong> Rs. <?= number_format($order['total_price'], 2) ?></p>
    <p><strong>Address:</strong> <?= $order['address'] ?></p>
    <p><strong>Payment Method:</strong> <?= $order['payment_method'] ?></p>

    <h5 class="mt-4">Ordered Products:</h5>
    <table class="table table-striped">
        <thead class="table-light">
            <tr>
                <th>Product</th>
                <th>Image</th>
                <th>Quantity</th>
                <th>Price (each)</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($item = $items->fetch_assoc()): ?>
                <tr>
                    <td><?= $item['product_name'] ?></td>
                    <td><?php
$folders = ["men", "women", "baby", "old"];
$imagePath = "images/default.png"; // fallback image
foreach ($folders as $folder) {
    if (file_exists("images/$folder/" . $item['image'])) {
        $imagePath = "images/$folder/" . $item['image'];
        break;
    }
}
?>
<img src="<?= $imagePath ?>" width="60" height="60">
</td>
                    <td><?= $item['quantity'] ?></td>
                    <td>Rs. <?= number_format($item['price'], 2) ?></td>
                    <td>Rs. <?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

   <a href="order_history.php" class="btn btn-secondary" 
   style="position: fixed; bottom: 20px; right: 20px; z-index: 9999;">
   ← Back to Order History
</a>

</div>
</body>
</html>
