<?php
include('header.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
   
    exit;
}
$conn = new mysqli("localhost", "root", "", "lumbini_fancy");

// Optional: Check admin login
// if (!isset($_SESSION['is_admin'])) { header("Location: login.php"); exit(); }

// Handle form submission
$msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];
    $cat_id = $_POST['category'];
    $featured=$_POST['featured'];

    // Image upload
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    $upload_dir = "images/";
    move_uploaded_file($tmp, $upload_dir . $image);

    // Insert into DB
    $stmt = $conn->prepare("INSERT INTO products (name, price, description, image, cat_id,featured) VALUES (?,?, ?, ?, ?, ?)");
    $stmt->bind_param("sdssib", $name, $price, $desc, $image, $cat_id,$featured);
    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success'>✅ Product added successfully!</div>";
    } else {
        $msg = "<div class='alert alert-danger'>❌ Error adding product.</div>";
    }
}
?>


  <h2>Add New Product</h2>
  <?= $msg ?>

  <form method="post" enctype="multipart/form-data" class="mt-4">

    <div class="mb-3">
      <label for="name" class="form-label">Product Name</label>
      <input type="text" class="form-control" name="name" required>
    </div>

    <div class="mb-3">
      <label for="price" class="form-label">Price (Rs.)</label>
      <input type="number" step="0.01" class="form-control" name="price" required>
    </div>

    <div class="mb-3">
      <label for="category" class="form-label">Category</label>
      <select name="category" class="form-select" required>
        <option value="">-- Select Category --</option>
        <?php
        $cat_result = $conn->query("SELECT * FROM category");
        while ($cat = $cat_result->fetch_assoc()) {
            echo "<option value='{$cat['id']}'>{$cat['name']}</option>";
        }
        ?>
      </select>
    </div>

    <div class="mb-3">
      <label for="description" class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="4"></textarea>
    </div>
    <div class="mb-3">
      <label for="description" class="form-label">is Featured?</label>
      <select name="featured" class="form-control" id="">
      
      <option value="1">Yes</option>
       <option value="0">No</option>
      </select>
    </div>

    <div class="mb-3">
      <label for="image" class="form-label">Product Image</label>
      <input type="file" class="form-control" name="image" required>
    </div>

    <button type="submit" class="btn btn-primary">Add Product</button>
    <a href="manage_product.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>
</body>
</html>
