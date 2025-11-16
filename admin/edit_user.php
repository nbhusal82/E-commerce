<?php
include('header.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "lumbini_fancy");

if (!isset($_GET['id'])) {
    header("Location: manage_users.php");
    exit;
}

$user_id = intval($_GET['id']);

// Fetch user
$user_result = $conn->query("SELECT * FROM users WHERE id = $user_id");
if ($user_result->num_rows == 0) {
    echo "<div class='alert alert-danger'>User not found!</div>";
    exit;
}
$user = $user_result->fetch_assoc();

// Handle form submission
if (isset($_POST['update_user'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);

    if ($conn->query("UPDATE users SET name='$name', email='$email' WHERE id=$user_id")) {
        $_SESSION['message'] = "User updated successfully!";
        header("Location: manage_users.php");
        exit;
    } else {
        $error = "Update failed: " . $conn->error;
    }
}
?>

<div class="container mt-4">
    <h2>Edit User (ID: <?= $user['id'] ?>)</h2>
    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="post" class="mt-3">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>
        <button type="submit" name="update_user" class="btn btn-primary">Update User</button>
        <a href="manage_users.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
