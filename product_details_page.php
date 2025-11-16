<?php
session_start();
$conn = new mysqli("localhost", "root", "", "lumbini_fancy");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Get product ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    echo "<script>alert('Invalid product.'); window.history.back();</script>";
    exit;
}

// Fetch product details
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ? AND status='active'");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    echo "<script>alert('Product not found.'); window.history.back();</script>";
    exit;
}

$product = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($product['name']) ?> - Lumbini Fancy Store</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.product-img{ width:100%; max-width:400px; height:auto; object-fit:cover; }
</style>
</head>
<body>
<div class="container mt-4">
    <a href="javascript:history.back()" class="btn btn-secondary mb-3">← Back</a>
    <div class="row">
        <div class="col-md-6">
            <?php
            $images = explode(",", $product['image']);
            $folders = ["men","women","baby","old"];
            foreach($images as $img){
                $img = trim($img);
                foreach($folders as $folder){
                    $path = "images/$folder/$img";
                    if(file_exists($path)){
                        echo "<img src='$path' class='product-img mb-2'>";
                        break 2;
                    }
                }
            }
            ?>
        </div>
        <div class="col-md-6">
            <h2><?= htmlspecialchars($product['name']) ?></h2>
            <p><strong>Price:</strong> Rs. <?= number_format($product['price'],2) ?></p>
            <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($product['description'])) ?></p>
            <a href="cart.php?add=<?= $product['id'] ?>" class="btn btn-primary">Add to Cart</a>
        </div>
    </div>
</div>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
