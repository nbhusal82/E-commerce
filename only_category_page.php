 <?php
// DB Connection
$conn = new mysqli("localhost", "root", "", "lumbini_fancy");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch Categories
$cat_sql = "SELECT * FROM category";
$cat_result = $conn->query($cat_sql);

// Handle category filter
$filter_cat_id = isset($_GET['cat_id']) ? intval($_GET['cat_id']) : 0;

$product_sql = $filter_cat_id ?
  "SELECT * FROM products WHERE cat_id = $filter_cat_id" :
  "SELECT * FROM products";

$product_result = $conn->query($product_sql);

?>

  <!-- Category Bar -->
  <div class="category-bar shadow-sm">
    <div class="container">
      <nav class="nav justify-content-center flex-wrap">
         
     
    
    <?php while($cat = $cat_result->fetch_assoc()): ?>
        <a class="nav-link" href="category_list.php?cat_id=<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></a>
        
        <?php endwhile; ?>
      </nav>
    </div>
  </div>
