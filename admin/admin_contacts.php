<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost","root","","lumbini_fancy");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

// Handle search
$search = $_GET['search'] ?? '';
if($search != ''){
    $stmt = $conn->prepare("SELECT * FROM contacts WHERE name LIKE ? OR email LIKE ? OR subject LIKE ? ORDER BY created_at DESC");
    $like = "%$search%";
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");
}

// Mark all unread messages as read
$conn->query("UPDATE contacts SET is_read = 1 WHERE is_read = 0");

// Fetch unread count for badge
$total_contacts = $conn->query("SELECT COUNT(*) AS total FROM contacts WHERE is_read = 0")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Messages - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f5f6fa; font-family: 'Poppins', sans-serif; }
        .container { margin-top: 50px; }
        .table thead { background-color: #343a50; color: white; }
        .table tbody tr:hover { background-color: #f1f1f1; }
        .search-box { max-width: 400px; margin-bottom: 20px; }
        .btn-back { position: fixed; bottom: 20px; right: 20px; z-index: 9999; }
    </style>
</head>
<body>
<div class="container">
    <h3 class="mb-4">Contact Messages</h3>

    <form method="GET" class="d-flex search-box">
        <input class="form-control me-2" type="search" name="search" placeholder="Search..." value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-primary" type="submit">Search</button>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if($result && $result->num_rows > 0):
                    while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['subject']) ?></td>
                            <td><?= htmlspecialchars($row['message']) ?></td>
                            <td><?= $row['created_at'] ?></td>
                        </tr>
                    <?php endwhile; 
                else: ?>
                    <tr><td colspan="6" class="text-center">No messages found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <a href="index.php" class="btn btn-secondary btn-back"><i class="bi bi-arrow-left me-1"></i> Back to Dashboard</a>
</div>
</body>
</html>
