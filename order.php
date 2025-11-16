<?php
include'header.php';
 $user_id=$_SESSION['cart_id'];

// Connect to DB
$conn = new mysqli("localhost", "root", "", "lumbini_fancy");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check cart
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<p style='text-align:center;'>❌ Your cart is empty. <a href='index.php'>Go to Shop</a></p>";
    exit();
}


    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['customer_name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $total_price = floatval($_POST['total_price']);
     $payment_method = $_POST['payment_method']; 
    $payment_status = "pending";

 

    if ($name && $phone && $address && $total_price > 0) {
        $order_status = 'cancelled';
         $stmt = $conn->prepare("INSERT INTO orders 
        (customer_name, phone, address, total_price, order_time, user_id, order_status, payment_method) 
        VALUES (?, ?, ?, ?, NOW(), ?, 'Pending', ?)");
         $stmt->bind_param("sssdis", $name, $phone, $address, $total_price, $user_id, $payment_method);
        if ($stmt->execute()) {
            $order_id = $stmt->insert_id;
            $stmt->close();
            // 2. Insert order items
           


            foreach ($_SESSION['cart'] as $product_id => $quantity) {
                $product_stmt = $conn->prepare("SELECT price FROM products WHERE id = ?");
                $product_stmt->bind_param("i", $product_id);
                $product_stmt->execute();
                $result = $product_stmt->get_result();
                if ($row = $result->fetch_assoc()) {
                    $price = $row['price'];

                    $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, user_id) VALUES (?, ?, ?, ?, ?)");
                    $item_stmt->bind_param("iiidi", $order_id, $product_id, $quantity, $price, $user_id);
                    $item_stmt->execute();
                    $item_stmt->close();
                }
                $product_stmt->close();
            }

            // 3. Clear cart
            unset($_SESSION['cart']);
            // Send Admin email
        $to = "nirajan12@gmail.com";
        $subject = "New Order Placed: #".$order_id;
        $message = "A new order has been placed.\nOrder ID: $order_id\nCustomer: $name\nTotal: Rs.$total\nCheck admin panel for details.";
        $headers = "From: no-reply@lumbinifancystore.com\r\n";
        mail($to,$subject,$message,$headers);

        // Send User email
        $subject_user = "Your Order #$order_id Placed Successfully";
        $msg_user = "Hello $name,\nYour order #$order_id has been placed successfully. We will notify you once it is shipped.\nThank you!";
        mail($email,$subject_user,$msg_user,$headers);


            // 4. Success message
            echo "<h2 style='text-align:center; color:green;'>✅ Order Placed Successfully!</h2>";
            echo "<p style='text-align:center;'>Thank you, <strong>" . htmlspecialchars($name) . "</strong>.<br>Your order ID is <strong>#{$order_id}</strong>.</p>";
            echo "<p style='text-align:center;'><a href='index.php'>← Back to Shop</a></p>";
        } else {
            echo "<p style='text-align:center; color:red;'>❌ Failed to save order. Try again.</p>";
        }
    } else {
        echo "<p style='text-align:center; color:red;'>❌ Please fill all details correctly.</p>";
    }
} else {
    header("Location: checkout.php");
    exit();
}
?>
<?= include('footer.php');?>