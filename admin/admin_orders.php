<?php
include('header.php');

$conn = new mysqli("localhost", "root", "", "lumbini_fancy");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// 1️⃣ Mark all unread orders as read when page loads
$conn->query("UPDATE orders SET is_read=1 WHERE is_read=0");

// 2️⃣ Handle search
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

$sql = "SELECT * FROM orders";
if ($search !== '') {
    $sql .= " WHERE customer_name LIKE '%$search%' OR phone LIKE '%$search%' OR address LIKE '%$search%'";
}
$sql .= " ORDER BY id DESC";

$result = $conn->query($sql);
?>

<div class="container mt-4">
  <h2 class="mb-4 text-center">📦 Manage All Orders</h2>

  <?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-info text-center">
      <?= $_SESSION['message']; unset($_SESSION['message']); ?>
    </div>
  <?php endif; ?>

  <!-- Search Form -->
  <form method="GET" class="d-flex justify-content-center mb-3">
    <input type="text" name="search" class="form-control w-auto me-2" placeholder="Search..." 
           value="<?= htmlspecialchars($search) ?>">
    <button type="submit" class="btn btn-primary">Search</button>
  </form>

  <div class="table-responsive shadow rounded">
    <table class="table table-bordered table-hover align-middle">
      <thead class="table-dark">
        <tr>
          <th>#ID</th>
          <th>Customer</th>
          <th>Phone</th>
          <th>Address</th>
          <th>Total Price</th>
          
          <th>Status</th>
          <th>Payment</th>
          <th>Order Date</th>
          <th width="15%">Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php if($result && $result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><span class="fw-bold">#<?= $row['id'] ?></span></td>
          <td><?= htmlspecialchars($row['customer_name']) ?></td>
          <td><?= htmlspecialchars($row['phone']) ?></td>
          <td><?= htmlspecialchars($row['address']) ?></td>
          <td><span class="badge bg-secondary">Rs. <?= number_format($row['total_price'],2) ?></span></td>
          <td>
            <?php
              $status = $row['order_status'];
              $color = match ($status) {
                'Placed' => 'warning',
                'Shipped' => 'info',
                'Delivered' => 'success',
                'Canceled' => 'danger',
                default => 'secondary',
              };
            ?>
            <span class="badge bg-<?= $color ?>"><?= $status ?></span>
          </td>
          <td><?= htmlspecialchars($row['payment_method']) ?></td>
          <td><?= date("M d, Y h:i A", strtotime($row['order_date'])) ?></td>
          <td>
            <a href="order_detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">
              <i class="bi bi-eye"></i> View
            </a>
            <a href="delete_order.php?id=<?= $row['id'] ?>" 
               onclick="return confirm('Are you sure you want to delete this order?');" 
               class="btn btn-sm btn-danger">
               <i class="bi bi-trash"></i>
            </a>
          </td>
        </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="8" class="text-center">No orders found.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
.table td, .table th {
    padding: 0.25rem 0.35rem;
    font-size: 0.8rem;
}
.table-hover tbody tr:hover {
    background-color: #f9f9f9;
}
.table-responsive {
    border-radius: 6px;
    overflow: hidden;
    box-shadow: 0 2px 5px rgba(0,0,0,0.07);
}
.badge {
    font-size: 0.7rem;
    padding: 0.25em 0.4em;
}
.btn-sm {
    padding: 0.2rem 0.35rem;
    font-size: 0.7rem;
}
</style>