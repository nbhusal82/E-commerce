<?php
include('header.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Database connection
$conn = new mysqli("localhost", "root", "", "lumbini_fancy");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// PHPMailer includes (top-level)
require '../PHPMailer/PHPMailer/src/Exception.php';
require '../PHPMailer/PHPMailer/src/PHPMailer.php';
require '../PHPMailer/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Validate order ID
if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger'>Invalid Order ID!</div>";
    exit;
}

$order_id = intval($_GET['id']);

// Fetch order info
$order_sql = "SELECT * FROM orders WHERE id = $order_id";
$order_result = $conn->query($order_sql);
if ($order_result->num_rows == 0) {
    echo "<div class='alert alert-danger'>Order not found!</div>";
    exit;
}
$order = $order_result->fetch_assoc();

// Handle Status Update
if (isset($_POST['update_status'])) {
    $new_status = $_POST['order_status'];
    $update_stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
    $update_stmt->bind_param("si", $new_status, $order_id);

    if ($update_stmt->execute()) {
        echo "<div class='alert alert-success'>✅ Order status updated to <strong>$new_status</strong>.</div>";
        echo "<meta http-equiv='refresh' content='1'>";

        // Fetch user email from users table
        $user_sql = $conn->prepare("SELECT email FROM users WHERE id = ?");
        $user_sql->bind_param("i", $order['user_id']);
        $user_sql->execute();
        $user_result = $user_sql->get_result();
        $user_data = $user_result->fetch_assoc();
        $to_email = $user_data['email'];
        $to_name  = $order['customer_name']; // from orders table

        // Send Email
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'nabin9330@gmail.com';   // Your Gmail
            $mail->Password   = 'fwwlogxxmdikqgml';      // App Password
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('nabin9330@gmail.com', 'Lumbini Fancy Store');
            $mail->addAddress($to_email, $to_name);

            $mail->isHTML(true);
            $mail->Subject = "Your Order #$order_id Status Updated";
            $mail->Body    = "Hello $to_name,<br>Your order #$order_id status has been updated to <b>$new_status</b>.<br>Thank you for shopping with us.";

            $mail->send();
        } catch (Exception $e) {
            echo "❌ Email could not be sent. Error: {$mail->ErrorInfo}";
        }
        $user_sql->close();
    } else {
        echo "<div class='alert alert-danger'>❌ Failed to update status.</div>";
    }
    $update_stmt->close();
}

// Fetch order items
$items_sql = "SELECT oi.*, p.name AS product_name 
              FROM order_items oi
              JOIN products p ON oi.product_id = p.id
              WHERE oi.order_id = $order_id";
$items_result = $conn->query($items_sql);
?>

<div class="container mt-4">
  <h2>Order Details (ID: <?= $order['id'] ?>)</h2>
  <hr>

  <!-- Customer Info -->
  <div class="card mb-4">
    <div class="card-body">
      <h5>Customer Info</h5>
      <p><strong>Name:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
      <p><strong>Phone:</strong> <?= htmlspecialchars($order['phone']) ?></p>
      <p><strong>Address:</strong> <?= htmlspecialchars($order['address']) ?></p>
      <p><strong>Total Price:</strong> Rs. <?= $order['total_price'] ?></p>
      <p><strong>Status:</strong> 
        <span class="badge bg-<?php 
          echo match($order['order_status']) {
              'Placed' => 'warning',
              'Shipped' => 'info',
              'Delivered' => 'success',
              'Canceled' => 'danger',
              default => 'secondary',
          };
        ?>">
          <?= $order['order_status'] ?>
        </span>
      </p>
      <p><strong>Payment Method:</strong> <?= htmlspecialchars($order['payment_method']) ?></p>
      <p><strong>Order Date:</strong> <?= $order['order_time'] ?></p>

      <!-- Update Status Form -->
      <form method="post" class="mt-3">
        <label for="order_status" class="form-label"><strong>Update Status:</strong></label>
        <select name="order_status" id="order_status" class="form-select w-auto d-inline-block">
          <?php 
          $statuses = ['Placed', 'Shipped', 'Delivered', 'Canceled'];
          foreach ($statuses as $status): ?>
            <option value="<?= $status ?>" <?= ($order['order_status'] == $status) ? 'selected' : '' ?>>
              <?= $status ?>
            </option>
          <?php endforeach; ?>
        </select>
        <button type="submit" name="update_status" class="btn btn-primary btn-sm">Update</button>
      </form>
    </div>
  </div>

  <!-- Order Items -->
  <h4>Ordered Items</h4>
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>Product</th>
        <th>Quantity</th>
        <th>Price (each)</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php while($item = $items_result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($item['product_name']) ?></td>
          <td><?= $item['quantity'] ?></td>
          <td>Rs. <?= $item['price'] ?></td>
          <td>Rs. <?= $item['quantity'] * $item['price'] ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <!-- Back Button -->
  <a href="admin_orders.php" class="btn btn-secondary back-btn">⬅ Back to Orders</a>

<style>
.back-btn {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 1000;
    border-radius: 50px;
    padding: 12px 20px;
    box-shadow: 0 5px 12px rgba(0,0,0,0.3);
    transition: transform 0.2s ease-in-out;
}
.back-btn:hover {
    transform: scale(1.1);
}
</style>
</div>

<?= include('footer.php'); ?>
