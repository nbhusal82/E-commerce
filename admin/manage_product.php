<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost","root","","lumbini_fancy");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

// ✅ Update product status (active/inactive)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $product_id = intval($_POST['product_id']);
    $new_status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE products SET status=? WHERE id=?");
    $stmt->bind_param("si", $new_status, $product_id);
    if($stmt->execute()){
        $_SESSION['message'] = "✅ Status updated successfully!";
    } else {
        $_SESSION['message'] = "❌ Failed to update status!";
    }
}

// ✅ Delete product (only if not linked with orders)
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $linked = $conn->query("SELECT COUNT(*) AS total FROM order_items WHERE product_id=$id")->fetch_assoc()['total'];

    if($linked == 0){
        $conn->query("DELETE FROM products WHERE id=$id");
        $_SESSION['message'] = "✅ Product deleted successfully!";
    } else {
        // If linked, mark as inactive instead of deleting
        $conn->query("UPDATE products SET status='inactive' WHERE id=$id");
        $_SESSION['message'] = "⚠ Product linked with orders! Marked as inactive instead of deleting.";
    }
}

// ✅ Enhanced search logic
$search = "";
$where = "";
if(isset($_GET['search']) && !empty($_GET['search'])){
    $search = trim($conn->real_escape_string($_GET['search']));
    $words = explode(' ', $search);
    $conditions = [];
    foreach($words as $word){
        $word = trim($word);
        if($word !== ''){
            $conditions[] = "p.name LIKE '%$word%' OR c.name LIKE '%$word%'";
        }
    }
    if(count($conditions) > 0){
        $where = "WHERE " . implode(' OR ', $conditions);
    }
}

// ✅ Only show products for admin (all statuses)
$query = "
    SELECT p.*, c.name AS category_name
    FROM products p
    JOIN category c ON p.cat_id=c.id
    $where
    ORDER BY p.id DESC
";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Products</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
img { object-fit: cover; }
.card-hover:hover { transform: scale(1.03); transition: 0.2s; }
</style>
</head>
<body>
<div class="container mt-5">

<div class="d-flex justify-content-between align-items-center">
  <h2>Manage Products</h2>
  <!-- Floating Dashboard Button -->
<a href="index.php"
   class="btn btn-primary"
   style="
       position: fixed;
       bottom: 20px;         /* distance from bottom */
       left: 50%;            /* center horizontally */
       transform: translateX(-50%);
       padding: 12px 25px;
       border-radius: 8px;
       box-shadow: 0 4px 8px rgba(0,0,0,0.3);
       z-index: 9999;        /* stays on top of all content */
   ">
   ⬅ Dashboard
</a>

</div>

<!-- ✅ Search Form -->
<form method="GET" class="d-flex justify-content-center mb-3">
    <input type="text" name="search" class="form-control w-auto me-2" placeholder="Search products..." 
           value="<?= htmlspecialchars($search) ?>">
    <button type="submit" class="btn btn-primary">Search</button>
</form>


<!-- ✅ Messages -->
<?php if(isset($_SESSION['message'])): ?>
<div class="alert alert-info mt-3">
  <?= $_SESSION['message']; unset($_SESSION['message']); ?>
</div>
<?php endif; ?>

<table class="table table-bordered table-striped table-responsive mt-4 align-middle">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Category</th>
<th>Price</th>
<th>Featured</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php if($result && $result->num_rows > 0): ?>
<?php while($row=$result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><img src="images/<?= htmlspecialchars($row['image']) ?>" width="60" height="60"></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['category_name']) ?></td>
<td>Rs. <?= number_format($row['price'],2) ?></td>
<td><?= $row['featured']==1?'Yes':'No' ?></td>

<!-- 🔽 Status Dropdown -->
<td>
<form method="post" class="d-flex">
<input type="hidden" name="product_id" value="<?= $row['id'] ?>">
<select name="status" class="form-select form-select-sm me-2">
<option value="active" <?= $row['status']==='active'?'selected':'' ?>>Active</option>
<option value="inactive" <?= $row['status']==='inactive'?'selected':'' ?>>Inactive</option>
</select>
<button type="submit" name="update_status" class="btn btn-sm btn-primary">Update</button>
</form>
</td>

<!-- 🔽 Action Buttons -->
<td>
<a href="edit_product.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
<a href="manage_product.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this product?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="8" class="text-center">No products found.</td></tr>
<?php endif; ?>
</tbody>
</table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
