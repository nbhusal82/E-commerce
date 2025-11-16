<?php
include('header.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "lumbini_fancy");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Delete user + related orders
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);

    if ($delete_id == $_SESSION['admin_id']) {
        $_SESSION['message'] = "❌ You cannot delete your own account!";
    } else {
        // Delete order_items first
        $conn->query("DELETE oi FROM order_items oi
                      JOIN orders o ON oi.order_id = o.id
                      WHERE o.user_id = $delete_id");

        // Delete orders
        $conn->query("DELETE FROM orders WHERE user_id = $delete_id");

        // Delete user
        if ($conn->query("DELETE FROM users WHERE id = $delete_id")) {
            $_SESSION['message'] = "✅ User and all related orders deleted successfully!";
        } else {
            $_SESSION['message'] = "❌ Failed to delete user!";
        }
    }

    header("Location: manage_users.php");
    exit;
}

// Search users
$search = "";
if (isset($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $sql = "SELECT * FROM users WHERE name LIKE '%$search%' OR email LIKE '%$search%' ORDER BY id DESC";
} else {
    $sql = "SELECT * FROM users ORDER BY id DESC";
}
$result = $conn->query($sql);
?>

<div class="container mt-4">
  <h2 class="mb-4 text-center">👥 Manage Users</h2>

  <!-- Search Bar -->
  <form method="GET" action="manage_users.php" class="d-flex justify-content-center mb-3">
    <input type="text" name="search" class="form-control w-50" placeholder="🔍 Search by name or email" value="<?= htmlspecialchars($search) ?>">
    <button type="submit" class="btn btn-primary ms-2">Search</button>
  </form>

  <?php if(isset($_SESSION['message'])): ?>
    <div class="alert alert-info text-center">
      <?= $_SESSION['message']; unset($_SESSION['message']); ?>
    </div>
  <?php endif; ?>

  <div class="table-responsive shadow rounded">
    <table class="table table-bordered table-hover align-middle">
      <thead class="table-dark">
        <tr>
          <th>#ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Created At</th>
          <!-- <th width="20%">Actions</th> -->
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td><?= $row['created_at'] ?></td>
              
          

               
              
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" class="text-center text-muted">No users found</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
