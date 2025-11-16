<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['cart_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['cart_id'];

// Connect to database
$conn = new mysqli("localhost", "root", "", "lumbini_fancy");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch logged-in user info
$user_sql = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$user_sql->bind_param("i", $user_id);
$user_sql->execute();
$user_result = $user_sql->get_result();
$user_data = $user_result->fetch_assoc();
$user_name = $user_data['name'];
$user_email = $user_data['email'];

// Fetch orders for logged-in user
$sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order History - Lumbini Fancy Store</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<style>
    body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; }
    .card { border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    .table thead th { background-color: #0d6efd; color: white; }
    .badge { font-size: 0.9em; }
    .no-orders { text-align: center; padding: 50px 0; font-size: 1.2em; color: #555; }
    @media (max-width: 767px) {
        .table-responsive { font-size: 0.9em; }
        .btn { padding: 4px 8px; font-size: 0.8em; }
    }
</style>
</head>
<body>
<div class="container my-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-primary">Your Order History</h2>
        <p class="text-muted"> Dear<strong> <?= htmlspecialchars($user_name) ?> </strong> ordered from Lumbini Online Fancy Store</p>
    </div>

    <!-- User Info Section -->
    <!-- <div class="mb-3 text-center">
        <h5>User Info:</h5>
        <p><strong>Name:</strong> <?= htmlspecialchars($user_name) ?> | 
           <strong>Email:</strong> <?= htmlspecialchars($user_email) ?></p>
    </div> -->

    <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive card p-3">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Products</th>
                        <th>Date</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Address</th>
                        <th>Payment</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $result->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= $order['id'] ?></td>
                            <td>
                                <?php
                                $order_id = $order['id'];
                                $product_sql = "SELECT p.name, oi.quantity 
                                                FROM order_items oi 
                                                JOIN products p ON oi.product_id = p.id 
                                                WHERE oi.order_id = ?";
                                $prod_stmt = $conn->prepare($product_sql);
                                $prod_stmt->bind_param("i", $order_id);
                                $prod_stmt->execute();
                                $prod_result = $prod_stmt->get_result();

                                $products = [];
                                while ($prod = $prod_result->fetch_assoc()) {
                                    $products[] = $prod['name'] . " (x" . $prod['quantity'] . ")";
                                }
                                echo htmlspecialchars(implode(", ", $products));
                                ?>
                            </td>
                            <td><?= date("d M Y, H:i", strtotime($order['order_date'])) ?></td>
                            <td>Rs. <?= number_format($order['total_price'], 2) ?></td>
                            <td>
                                <?php
                                    $status = strtolower($order['order_status']);
                                    $badgeClass = 'secondary';
                                    switch ($status) {
                                        case 'pending': $badgeClass='warning'; break;
                                        case 'processing': $badgeClass='info'; break;
                                        case 'completed': $badgeClass='success'; break;
                                        case 'cancelled': $badgeClass='danger'; break;
                                    }
                                ?>
                                <span class="badge bg-<?= $badgeClass ?>"><?= ucfirst($status) ?></span>
                            </td>
                            <td><?= htmlspecialchars($order['address']) ?></td>
                            <td><?= htmlspecialchars($order['payment_method']) ?></td>
                            <td>
                                <a href="order_detail.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-outline-primary">View</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="no-orders">
            <i class="fas fa-box-open fa-3x mb-3 text-primary"></i><br>
            You have no previous orders.
        </div>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="index.php" class="btn btn-primary btn-lg">Back to Shop</a>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
