<?php
ob_start();
include 'header.php';


// Connect to database
$conn = new mysqli("localhost", "root", "", "lumbini_fancy");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize cart if not set
// Initialize cart
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// ADD FROM SEARCH BUTTON
if (isset($_GET['add'])) {
    $productId = intval($_GET['add']);
    if (!isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] = 1;
    } else {
        $_SESSION['cart'][$productId]++;
    }
    header("Location: cart.php");
    exit();
}

// Handle quantity update or remove
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_qty'])) {
        $product_id = intval($_POST['product_id']);
        $qty = max(1, intval($_POST['quantity']));
        $_SESSION['cart'][$product_id] = $qty;
    } elseif (isset($_POST['remove_item'])) {
        $product_id = intval($_POST['product_id']);
        unset($_SESSION['cart'][$product_id]);
    }
    header("Location: cart.php");
    exit();
}

// Fetch products in cart
$cart_items = [];
$total = 0;

if (!empty($_SESSION['cart'])) {
    $ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
    $result = $conn->query("SELECT * FROM products WHERE id IN ($ids)");

    while ($row = $result->fetch_assoc()) {
        $id = $row['id'];
        $qty = $_SESSION['cart'][$id];
        $row['quantity'] = $qty;
        $row['subtotal'] = $qty * $row['price'];
        $total += $row['subtotal'];
        $cart_items[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
<head>
    
    <title>Your Cart - Lumbini Fancy</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f9f9f9; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; background: white; }
        th, td { padding: 12px; border: 1px solid #ccc; text-align: center; }
        img { width: 80px; }
        h2 { text-align: center; }
        .total { text-align: right; font-weight: bold; margin-right: 20px; }
        .btn { padding: 6px 12px; border: none; border-radius: 5px; cursor: pointer; }
        .btn-update { background: #007bff; color: white; }
        .btn-remove { background: #dc3545; color: white; }
        .btn-back { background: #28a745; color: white; text-decoration: none; padding: 10px 20px; border-radius: 6px; display: inline-block; }
        /* Product Card */
.product-card {
  width: 200px;
  flex-direction: column;
}

/* Responsive layout for small screens */
@media (max-width: 600px) {
  body {
    padding: 10px;
  }
  .product-card {
    width: 100%; /* Full width on small screens */
  }
  .categories {
    flex-wrap: wrap;
  }
  .categories button {
    width: 48%;
    margin: 5px 1%;
  }
}

    </style>
</head>
<body>

<h2>🛍️ Your Shopping Cart</h2>

<?php if (empty($cart_items)): ?>
    <p style="text-align:center;">Your cart is empty.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Image</th>
            <th>Product</th>
            <th>Price (Rs)</th>
            <th>Quantity</th>
            <th>Subtotal (Rs)</th>
            <th>Action</th>
        </tr>
        <?php foreach ($cart_items as $item): ?>
            <tr>
                <td>
  <?php
$images = explode(",", $item['image']); // split by comma

foreach($images as $img) {
    $img = trim($img); // extra space हटाउन

    // possible folders
    $folders = ["men", "women", "baby", "old"];
    $found = false;

    foreach($folders as $folder) {
        $path = "images/$folder/$img";
        if (file_exists($path)) {
            $imagePath = $path;
            $found = true;
            break; // first match found
        }
    }

    if (!$found) {
        $imagePath = "images/no-image.png";
    }

    echo "<img src='$imagePath' alt='".htmlspecialchars($item['name'])."' width='50' style='margin:2px;'>";
}
?>

</td>

                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= number_format($item['price']) ?></td>
                <td>
                    <form method="POST" style="display:inline-block;">
                        <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                        <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" style="width:60px;">
                        <button type="submit" name="update_qty" class="btn btn-update">Update</button>
                    </form>
                </td>
                <td><?= number_format($item['subtotal']) ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                        <button type="submit" name="remove_item" class="btn btn-remove">Remove</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    
<?php endif; ?>

<br>
<div style="position: sticky; bottom: 0; background: #fff; padding: 15px 0; border-top: 1px solid #ccc; text-align: right; z-index: 1000;">
    <span class="fw-bold fs-5 me-3 text-danger">Total: Rs. <?= number_format($total) ?></span>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="checkout.php" class="btn btn-success">Checkout Now</a>
    <?php else: ?>
        <a href="login.php" class="btn btn-primary">Login to Checkout</a>
    <?php endif; ?>
</div>

<?= include 'footer.php'; ?>
