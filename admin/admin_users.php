<?php
include('header.php');
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "lumbini_fancy");

// Delete user (optional)
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE id = $delete_id");
    $_SESSION['message'] = "User deleted successfully!";
    header("Location: manage_users.php");
    exit;
}

// Fetch all users
$sql = "SELECT * FROM users ORDER BY id DESC";
$result = $conn->query($sql);
?>

<div class="container mt-4">
  <h2 class="mb-4 text-center">👥 All Users</h2>
  
  

  <?php if(isset($_SESSION['message'])): ?>
    <div class="alert alert-success text-center">
      <?= $_SESSION['message']; unset($_SESSION['message']); ?>
    </div>
  <?php endif; ?>

  <div class="table-responsive shadow rounded">
    <table class="table table-bordered table-hover align-middle">
      <thead class="table-dark">
        <tr>
          <th>#ID</th>
          <th>Username</th>
          <th>Email</th>
          
          <th>Created At</th>
          <th width="15%">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            
            <td><?= $row['created_at'] ?></td>
            <td>
              <!-- Example Edit/Delete buttons -->
              <a href="edit_user.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">
                <i class="bi bi-pencil"></i> Edit
              </a>
              <a href="manage_users.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?');" class="btn btn-sm btn-danger">
                <i class="bi bi-trash"></i> Delete
              </a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
