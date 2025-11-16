<?php
session_start();

$conn = new mysqli("localhost","root","","lumbini_fancy");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

// User must be logged in
if(!isset($_SESSION['cart_id'])){
    $current_page = urlencode($_SERVER['PHP_SELF']);
    header("Location: login.php?redirect=$current_page");
    exit();
}

// Check if cart is empty
if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
    echo "<p style='text-align:center;'>🛒 Your cart is empty. <a href='index.php'>Go to Shop</a></p>";
    exit();
}

// Fetch products in cart
$products = [];
$total_price = 0;
foreach($_SESSION['cart'] as $product_id => $qty){
    $stmt = $conn->prepare("SELECT * FROM products WHERE id=? AND status='active'");
    $stmt->bind_param("i",$product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if($row = $result->fetch_assoc()){
        $row['quantity'] = $qty;
        $row['subtotal'] = $row['price'] * $qty;
        $total_price += $row['subtotal'];
        $products[] = $row;
    }
    $stmt->close();
}

// Handle order placement
if(isset($_POST['place_order'])){
    $customer_name  = $conn->real_escape_string($_POST['customer_name']);
    $phone          = $conn->real_escape_string($_POST['phone']);
    $address        = $conn->real_escape_string($_POST['address']);
    $payment_method = $conn->real_escape_string($_POST['payment_method']);
    $order_status   = "Placed";

    // Insert into orders table
    $stmt = $conn->prepare("INSERT INTO orders 
        (customer_name, phone, address, total_price, payment_method, order_time, user_id, order_status, order_date) 
        VALUES (?, ?, ?, ?, ?, NOW(), ?, ?, NOW())");

    $stmt->bind_param("sssdsis", 
        $customer_name, 
        $phone, 
        $address, 
        $total_price, 
        $payment_method, 
        $_SESSION['cart_id'],   // user id from session
        $order_status
    );

    if($stmt->execute()){
        $order_id = $stmt->insert_id;
        $stmt->close();

        // Insert order items (with user_id)
        foreach($products as $product){
            $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, user_id) VALUES (?,?,?,?,?)");
            $stmt_item->bind_param("iiidi", $order_id, $product['id'], $product['quantity'], $product['price'], $_SESSION['cart_id']);
            $stmt_item->execute();
            $stmt_item->close();
        }

        // Clear cart
        unset($_SESSION['cart']);

        // Send email to admin
        $to_admin = "nabin9330@gmail.com";
        $subject_admin = "New Order Placed (#$order_id)";
        $message_admin = "A new order has been placed.\n\nOrder ID: $order_id\nCustomer: $customer_name\nPhone: $phone\nTotal: Rs. $total_price\nPayment: $payment_method";
        $headers_admin = "From: no-reply@lumbinifancy.com";
        @mail($to_admin, $subject_admin, $message_admin, $headers_admin);

        // Send email to user
        if(isset($_SESSION['user_email'])){
            $user_email = $_SESSION['user_email'];
            $subject_user = "Order Confirmation (#$order_id)";
            $message_user = "Thank you $customer_name for your order!\n\nOrder ID: $order_id\nTotal: Rs. $total_price\nPayment Method: $payment_method\nWe will notify you when your order is shipped.";
            $headers_user = "From: no-reply@lumbinifancy.com";
            @mail($user_email, $subject_user, $message_user, $headers_user);
        }

        $_SESSION['message'] = "✅ Order placed successfully! Admin has been notified.";
        header("Location: order_success.php?order_id=$order_id");
        exit();
    } else {
        echo "<p class='text-center text-danger'>❌ Failed to place order. Try again.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout - Lumbini Fancy Store</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* Same CSS as your previous version */
body { font-family: 'Segoe UI', sans-serif; background: #f5f6fa; padding: 20px; color: #333; }
.cart-summary, .checkout-form { background: #fff; padding: 25px; border-radius: 10px; max-width: 600px; margin: 20px auto; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
.cart-summary h4, .checkout-form h3 { text-align: center; margin-bottom: 20px; color: #2c3e50; }
.cart-summary table { width:100%; border-collapse: collapse; margin-bottom:10px; }
.cart-summary th, .cart-summary td { border-bottom: 1px solid #ddd; padding: 12px; text-align:left; }
.cart-summary th { background: #3498db; color:#fff; font-weight:600; }
.cart-summary tr:last-child td { font-weight:bold; color:#2c3e50; }
#backToShop { position: fixed; bottom: 20px; right: 20px; background:#3498db; color:white; padding:12px 18px; border-radius:50px; text-decoration:none; font-weight:600; box-shadow:0 4px 10px rgba(0,0,0,0.2); transition:all 0.3s ease; z-index:9999; }
#backToShop:hover { background:#2c80b4; transform: translateY(-2px); }
.checkout-form input, .checkout-form textarea, .checkout-form select { width:100%; padding:12px; margin-bottom:18px; border-radius:6px; border:1px solid #ccc; font-size:15px; }
.checkout-form button { width:100%; padding:12px; background:#28a745; color:white; border:none; border-radius:8px; font-size:16px; font-weight:600; cursor:pointer; transition:all 0.3s ease; }
.checkout-form button:hover { background:#218838; }
#qrSection { display:none; text-align:center; margin-top:20px; }
#qrSection img { max-width:250px; border-radius:8px; }
.back { text-align:center; margin-top:25px; }
.back a { text-decoration:none; color:#3498db; margin:0 10px; font-weight:500; }
.back a:hover { text-decoration:underline; }
@media (max-width: 768px) { .cart-summary, .checkout-form { width:90%; padding:20px; } }
</style>
</head>
<body>

<h2 class="text-center mb-4">🛒 Checkout</h2>
<a href="index.php" id="backToShop">⬅ Back to Shop</a>

<div class="cart-summary mb-4">
<h4>Order Summary:</h4>
<table class="table table-bordered">
<tr><th>Product</th><th>Qty</th><th>Subtotal</th></tr>
<?php foreach($products as $product): ?>
<tr>
<td><?= htmlspecialchars($product['name']) ?></td>
<td><?= $product['quantity'] ?></td>
<td>Rs. <?= number_format($product['subtotal'],2) ?></td>
</tr>
<?php endforeach; ?>
<tr>
<td colspan="2" class="text-end"><strong>Total:</strong></td>
<td>Rs. <?= number_format($total_price,2) ?></td>
</tr>
</table>
</div>

<form method="POST" class="checkout-form">
<h4>Customer Info:</h4>
<input type="text" name="customer_name" placeholder="Your Name" required pattern="[A-Za-z\s]+">
<input type="text" name="phone" placeholder="Phone (+977XXXXXXXXXX)" required pattern="\+977\d{10}">
<textarea name="address" placeholder="Delivery Address" required></textarea>

<div class="mb-3">
<label>Payment Method:</label>
<select name="payment_method" id="payment_method" class="form-control" required>
<option value="">-- Choose --</option>
<option value="COD">Cash on Delivery</option>
<option value="QR">Pay via QR</option>
</select>
</div>

<div class="text-center mt-3" id="qrSection">
<img src="images/qr.jpg" alt="QR Code">
</div>

<button type="submit" name="place_order" class="btn btn-success w-100">✅ Place Order</button>
</form>

<script>
document.getElementById("payment_method").addEventListener("change", function(){
    document.getElementById("qrSection").style.display = (this.value==="QR") ? "block" : "none";
});
</script>
</body>
</html>
