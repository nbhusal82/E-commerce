<?php
// edit_category.php
include '../db.php';
session_start();

// Check if ID is passed
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid request.");
}

$category_id = intval($_GET['id']);

// Fetch category data
$sql = "SELECT * FROM category WHERE id = $category_id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Category not found.");
}

$category = $result->fetch_assoc();

// Update when form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);

    $update_sql = "UPDATE category SET name='$name', description='$description' WHERE id=$category_id";

    if ($conn->query($update_sql)) {
        $_SESSION['message'] = "Category updated successfully!";
        header("Location: manage_category.php");
        exit;
    } else {
        $error = "Error updating category: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Category</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Edit Category</h2>

    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($category['name']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($category['description']); ?></textarea>
        </div>

        <button type="submit" class="btn btn-success">Update Category</button>
        <a href="manage_category.php" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>
