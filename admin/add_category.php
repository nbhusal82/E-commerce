<?php
include 'header.php';
include '../db.php'; // DB connection file


if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $admin_id = $_SESSION['admin_id'];

    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO category (name, description, admin_id) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $name, $description, $admin_id);

        if ($stmt->execute()) {
            $message = "<div class='alert alert-success'>✅ Category added successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>❌ Error: " . $stmt->error . "</div>";
        }

        $stmt->close();
    } else {
        $message = "<div class='alert alert-warning'>⚠️ Category name required!</div>";
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Add New Category</h4>
                </div>
                <div class="card-body">
                    <?php echo $message; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Category Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter category name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Enter description"></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100">➕ Add Category</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
