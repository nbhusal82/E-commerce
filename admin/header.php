<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}
$conn = new mysqli("localhost","root","","lumbini_fancy");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$total_products = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];
$total_orders = $conn->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()['total'];
$total_users = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$total_contacts = $conn->query("SELECT COUNT(*) AS total FROM contacts WHERE is_read=0")->fetch_assoc()['total'];
$total_new_orders = $conn->query("SELECT COUNT(*) AS total FROM orders WHERE is_read=0")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel - Lumbini Fancy Store</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body{font-family:'Poppins',sans-serif;background:#f5f6fa;margin:0;}
.sidebar{height:100vh;width:250px;position:fixed;background:#1e1e2f;color:#fff;padding-top:20px;transition:0.3s;}
.sidebar a{color:#fff;text-decoration:none;display:block;padding:12px 25px;transition:0.2s;}
.sidebar a:hover{background:#343a50;border-radius:10px;}
.sidebar .badge{float:right;}
.content{margin-left:250px;padding:30px;transition:0.3s;}
.card-dashboard{border-radius:15px;color:#fff;padding:20px;text-align:center;transition:0.3s;}
.card-dashboard:hover{transform:translateY(-5px);box-shadow:0 10px 25px rgba(237, 237, 237, 0.2);}
.bg-primary-gradient{background:linear-gradient(135deg,#4e73df,#224abe);}
.bg-success-gradient{background:linear-gradient(135deg,#1cc88a,#17a673);}
.bg-warning-gradient{background:linear-gradient(135deg,#f6c23e,#dda20a);}
@media(max-width:768px){.sidebar{width:100%;position:relative;}.content{margin-left:0;padding:20px;}}
</style>
</head>
<body>
<div class="sidebar">
<h4 class="text-center mb-4">Lumbini Online Fancy</h4>
<a href="index.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
<div class="dropdown">
<a class="dropdown-toggle px-3 py-2 d-block" href="index.php" data-bs-toggle="dropdown"><i class="bi bi-bag me-2"></i> Products</a>
<ul class="dropdown-menu dropdown-menu-dark">
<li><a class="dropdown-item" href="add_product.php">Add New</a></li>
<li><a class="dropdown-item" href="manage_product.php">Manage</a></li>
</ul>
</div>
<div class="dropdown">
<a class="dropdown-toggle px-3 py-2 d-block" href="index.php" data-bs-toggle="dropdown"><i class="bi bi-tags me-2"></i> Category</a>
<ul class="dropdown-menu dropdown-menu-dark">
<li><a class="dropdown-item" href="add_category.php">Add New</a></li>
<li><a class="dropdown-item" href="manage_category.php">Manage</a></li>
</ul>
</div>
<a href="admin_contacts.php"><i class="bi bi-envelope me-2"></i> Contacts <?php if($total_contacts>0): ?><span class="badge bg-danger"><?= $total_contacts ?></span><?php endif;?></a>
<a href="admin_orders.php"><i class="bi bi-box-seam me-2"></i> Orders <?php if($total_new_orders>0): ?><span class="badge bg-danger"><?= $total_new_orders ?> new</span><?php endif;?></a>
<a href="manage_users.php"><i class="bi bi-people me-2"></i> Users</a>
<a href="logout.php"><i class="bi bi-door-open me-2"></i> Logout</a>
</div>
<div class="content">
