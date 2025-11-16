<?php
// manage_category.php
include '../db.php';
session_start();

// Delete category
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $del_sql = "DELETE FROM category WHERE id = $delete_id";
    if ($conn->query($del_sql)) {
        $_SESSION['message'] = "✅ Category deleted successfully!";
    } else {
        $_SESSION['message'] = "❌ Error deleting category: " . $conn->error;
    }
    header("Location: manage_category.php");
    exit;
}

// ✅ Enhanced Search logic (multi-word partial match)
$search = "";
$where = "";
if(isset($_GET['search']) && !empty($_GET['search'])){
    $search = $conn->real_escape_string(trim($_GET['search']));
    $words = explode(' ', $search);
    $conditions = [];
    foreach($words as $word){
        $word = trim($word);
        if($word !== ''){
            $conditions[] = "name LIKE '%$word%' OR description LIKE '%$word%'";
        }
    }
    if(count($conditions) > 0){
        $where = "WHERE " . implode(' OR ', $conditions);
    }
}

$sql = "SELECT * FROM category $where ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Categories - Admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
/* Floating Add Category Button (Bottom-Left) */
.floating-add {
    position: fixed;
    bottom: 20px;
    left: 20px;
    padding: 12px 20px;
    border-radius: 50px;
    z-index: 9999;
    box-shadow: 0 6px 12px rgba(0,0,0,0.3);
    transition: transform 0.2s;
}
.floating-add:hover {
    transform: scale(1.1);
}

/* Floating Dashboard Button (Bottom-Center) */
.floating-dashboard {
    position: fixed;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    padding: 12px 25px;
    border-radius: 50px;
    z-index: 9999;
    box-shadow: 0 6px 12px rgba(0,0,0,0.3);
    transition: transform 0.2s;
}
.floating-dashboard:hover {
    transform: translateX(-50%) scale(1.1);
}

/* Table Container */
.table-container {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}
</style>
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-3 text-center">Manage Categories</h2>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-info text-center">
            <?= $_SESSION['message']; unset($_SESSION['message']); ?>
        </div>
    <?php endif; ?>

    <!-- Search Form (Centered) -->
    <form method="GET" class="d-flex justify-content-center mb-4">
        <input type="text" name="search" class="form-control w-50 me-2" placeholder="Search categories..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <div class="table-container table-responsive mt-3">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th width="20%">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['description']) ?></td>
                        <td>
                            <a href="edit_category.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil-fill"></i> Edit
                            </a>
                            <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $row['id'] ?>">
                                <i class="bi bi-trash-fill"></i> Delete
                            </button>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal<?= $row['id'] ?>" tabindex="-1">
                              <div class="modal-dialog">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title">Confirm Delete</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                  </div>
                                  <div class="modal-body">
                                    Are you sure you want to delete <strong><?= htmlspecialchars($row['name']) ?></strong>?
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <a href="manage_category.php?delete=<?= $row['id'] ?>" class="btn btn-danger">Yes, Delete</a>
                                  </div>
                                </div>
                              </div>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4" class="text-center">No categories found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Floating Add Category Button -->
<a href="add_category.php" class="btn btn-success floating-add">
    + Add Category
</a>




</body>
</html>
