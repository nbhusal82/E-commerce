<?php
session_start();

// DB connection
$conn = new mysqli("localhost", "root", "", "lumbini_fancy");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get search input
$searchQuery = isset($_GET['query']) ? trim($_GET['query']) : '';
if ($searchQuery === '') {
    echo "<script>alert('Please enter a search term.'); window.history.back();</script>";
    exit;
}

// Prepare statement
$stmt = $conn->prepare("
    SELECT p.*, c.name AS category_name
    FROM products p
    JOIN category c ON p.cat_id = c.id
    WHERE (p.name LIKE ? OR c.name LIKE ? OR c.description LIKE ?)  AND p.status='active'
");
$likeQuery = "%" . $searchQuery . "%";
$stmt->bind_param("sss", $likeQuery, $likeQuery, $likeQuery);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Search Results - Lumbini Fancy Store</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f8f9fa; }
.card { transition: transform 0.2s, box-shadow 0.2s; }
.card:hover { transform: translateY(-5px); box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
</style>
</head>
<body>
<div class="container my-5">
<h2 class="text-center mb-4">🔍 Search Results for: <span class="text-primary"><?php echo htmlspecialchars($searchQuery); ?></span></h2>

<div class="row">
<?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <?php
            $images = explode(",", $row['image']);
            $img = trim($images[0]);
            $folders = ["men","women","baby","old"];
            $found = false;
            foreach($folders as $folder){
                $path = "images/$folder/$img";
                if(file_exists($path)){ $imagePath = $path; $found = true; break; }
            }
            if(!$found){ $imagePath = file_exists($img) ? $img : "images/no-image.png"; }
            ?>
            <img src="<?php echo $imagePath; ?>" class="card-img-top" style="height:300px; object-fit:cover;" alt="<?php echo htmlspecialchars($row['name']); ?>">

            <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
                <p class="text-muted mb-1"><b>Category:</b> <?php echo htmlspecialchars($row['category_name']); ?></p>
                <p class="card-text small"><?php echo htmlspecialchars(substr($row['description'],0,80)).'...'; ?></p>
                <p class="fw-bold text-success">Rs. <?php echo number_format($row['price'],2); ?></p>
            </div>

            <div class="card-footer bg-white text-center">
                <form method="POST" action="add_to_cart.php">
                    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                    <button type="submit" class="btn btn-sm btn-primary">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
<?php else: ?>
    <div class="col-12 text-center">
        <div class="alert alert-warning">No results found for "<?php echo htmlspecialchars($searchQuery); ?>"</div>
    </div>
<?php endif; ?>
</div>
</div>
</body>
</html>
