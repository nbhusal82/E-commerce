<?php
include 'header.php';
include 'only_category_page.php';

// ✅ Fetch Featured Products
$featured_query = $conn->query("SELECT * FROM products WHERE featured=1 AND status='active' ORDER BY id DESC");

// ✅ Fetch Non-Featured Products
$non_featured_query = $conn->query("SELECT * FROM products WHERE (featured=0 OR featured IS NULL) AND status='active' ORDER BY id DESC");

// ✅ Function to detect image path
function getProductImage($imageString, $productName) {
    $images = explode(",", $imageString);
    $folders = ["men", "women", "baby", "old"];
    $defaultImage = "images/no-image.png";

    foreach ($images as $img) {
        $img = trim($img);
        foreach ($folders as $folder) {
            $path = "images/$folder/$img";
            if (file_exists($path)) {
                return $path; // return first valid image found
            }
        }
    }
    return $defaultImage; // fallback
}
?>

<div class="container my-5">
  <h2 class="text-center mb-4">Welcome to Lumbini Online Fancy Store</h2>
  <p class="text-center">Explore the latest fashion trends and styles at affordable prices.</p>

  <!-- Image Slider (Bootstrap Carousel) -->
  <div id="homeSlider" class="carousel slide mb-5" data-bs-ride="carousel" data-bs-interval="5000">
    <div class="carousel-inner rounded shadow">
      <div class="carousel-item active">
        <img src="images/pasal.jpg" class="d-block w-100" style="height:450px; object-fit:cover;" alt="Slide 1">
      </div>
      <div class="carousel-item">
        <img src="images/pasal.jpg" class="d-block w-100" style="height:450px; object-fit:cover;" alt="Slide 2">
      </div>
    </div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#homeSlider" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#homeSlider" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>
  <!-- End Slider -->

 
        
    

  <!-- ✅ Non-Featured Products Section -->
  <div class="non_featured_products mt-5">
    <h3 class="mb-4 text-secondary">🛍 Our Products</h3>
    <div class="row">
      <?php if ($non_featured_query->num_rows > 0): ?>
        <?php while($product = $non_featured_query->fetch_assoc()): ?>
          <?php $firstImagePath = getProductImage($product['image'], $product['name']); ?>
          <div class="col-md-4 mb-4">
            <a class="nav-link" href="product_details_page.php?id=<?= $product['id'] ?>">
              <div class="card h-100 shadow-sm card-hover">
                <img src="<?= htmlspecialchars($firstImagePath) ?>" class="card-img-top" style="width:100%; height:auto; max-height:300px; object-fit:contain; background:#fff;"
 alt="<?= htmlspecialchars($product['name']) ?>">
                <div class="card-body text-center">
                  <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                  <p class="card-text fw-bold text-success">Rs. <?= number_format($product['price'], 2) ?></p>
                  <form method="POST" action="add_to_cart.php">
                    <input type="hidden" name="product_id" value="<?= intval($product['id']) ?>" />
                    <button type="submit" class="btn btn-outline-primary w-100">Add to Cart</button>
                  </form>
                </div>
              </div>
            </a>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="text-center">No other products available.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Footer -->
<?= include('footer.php'); ?>
