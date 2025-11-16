
<?php
include 'header.php';
include 'only_category_page.php';
$conn = new mysqli("localhost", "root", "", "lumbini_fancy");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$cat_id = isset($_GET['cat_id']) ? intval($_GET['cat_id']) : 0;

// Get category name
$cat_query = $conn->query("SELECT name FROM category WHERE id=$cat_id");
$cat_name = ($cat_query->num_rows > 0) ? $cat_query->fetch_assoc()['name'] : 'Unknown Category';

// Get products under this category
$product_query = $conn->query("SELECT * FROM products WHERE cat_id=$cat_id AND status='active'");
?>
<?php




// Connect to database
$conn = new mysqli("localhost", "root", "", "lumbini_fancy");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize cart in session if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}


?>

  <div class="container my-5">
    <h2 class="text-center mb-4"><?= htmlspecialchars($cat_name) ?> Products</h2>
    
    <div class="row">
      <?php if ($product_query->num_rows > 0): ?>
        <?php while($product = $product_query->fetch_assoc()): ?>
          <div class="col-md-3 mb-4">
            <a class='nav-link' href="product_details_page.php?id=<?= $product['id'] ?>">
              <div class="card h-100">
              <img src="admin/images/<?= htmlspecialchars($product['image']) ?>" class="card-img-top" style="height:250px;object-fit:cover;">
              <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                <p class="card-text">Rs. <?= $product['price'] ?></p>
       <form method="POST" action="add_to_cart.php">
        <input type="hidden" name="product_id" value="<?= intval($product['id']) ?>" />
        <button type="submit" class="btn btn-primary">Add to Cart</button>
      </form>


              </div>
            </a>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="text-center">No products available in this category.</p>
      <?php endif; ?>
    </div>
  </div>

<?php include 'footer.php'; ?>
