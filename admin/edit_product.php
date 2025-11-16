<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost","root","", "lumbini_fancy");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

if(!isset($_GET['id'])){
    header("Location: manage_product.php");
    exit;
}

$id = intval($_GET['id']);
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

// Fetch categories
$categories = $conn->query("SELECT * FROM category ORDER BY name ASC");

// Handle form submission
if(isset($_POST['update'])){
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $cat_id = intval($_POST['cat_id']);
    $description = trim($_POST['description']);
    $featured = intval($_POST['featured']);
    $status = $_POST['status'];

    // Image handling
    $image = $product['image']; // default old image
    if(isset($_FILES['image']) && $_FILES['image']['name']!=""){
        $target_dir = "../images/"; // folder path
        $image = time().'_'.basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $target_dir.$image);
    }

    $stmt = $conn->prepare("UPDATE products SET name=?, price=?, cat_id=?, description=?, featured=?, status=?, image=? WHERE id=?");
    $stmt->bind_param("sdisisii", $name, $price, $cat_id, $description, $featured, $status, $image, $id);
    if($stmt->execute()){
        $_SESSION['message'] = "✅ Product updated successfully!";
        header("Location: manage_product.php");
        exit;
    } else {
        $error = "❌ Failed to update product!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Product</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
<h2>Edit Product (ID: <?= $product['id'] ?>)</h2>

<?php if(isset($error)): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="mt-4">
<div class="mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($product['name']) ?>">
</div>

<div class="mb-3">
<label>Price</label>
<input type="number" step="0.01" name="price" class="form-control" required value="<?= $product['price'] ?>">
</div>

<div class="mb-3">
<label>Category</label>
<select name="cat_id" class="form-select" required>
<?php while($cat = $categories->fetch_assoc()): ?>
<option value="<?= $cat['id'] ?>" <?= $product['cat_id']==$cat['id']?'selected':'' ?>><?= htmlspecialchars($cat['name']) ?></option>
<?php endwhile; ?>
</select>
</div>

<div class="mb-3">
<label>Description</label>
<textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($product['description']) ?></textarea>
</div>

<div class="mb-3">
<label>Featured</label>
<select name="featured" class="form-select">
<option value="1" <?= $product['featured']==1?'selected':'' ?>>Yes</option>
<option value="0" <?= $product['featured']==0?'selected':'' ?>>No</option>
</select>
</div>

<div class="mb-3">
<label>Status</label>
<select name="status" class="form-select">
<option value="active" <?= $product['status']=='active'?'selected':'' ?>>Active</option>
<option value="inactive" <?= $product['status']=='inactive'?'selected':'' ?>>Inactive</option>
</select>
</div>

<div class="mb-3">
<label>Image (optional)</label>
<input type="file" name="image" class="form-control">
<?php if($product['image']): ?>
<img src="../images/<?= $product['image'] ?>" width="80" class="mt-2">
<?php endif; ?>
</div>

<button type="submit" name="update" class="btn btn-primary">Update Product</button>
<a href="manage_product.php" class="btn btn-secondary">Back</a>
</form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
