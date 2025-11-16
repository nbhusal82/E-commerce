<?php include('header.php'); ?>
<h1 class="mb-3">Welcome, <?= htmlspecialchars($_SESSION['admin_name']) ?>!</h1>
<div class="row g-4 mb-4">
<div class="col-md-4">
<div class="card-dashboard bg-primary-gradient"><i class="bi bi-bag fs-1"></i><h5>Total Products</h5><h2><?= $total_products ?></h2></div>
</div>
<div class="col-md-4">
<div class="card-dashboard bg-success-gradient"><i class="bi bi-box-seam fs-1"></i><h5>Total Orders</h5><h2><?= $total_orders ?></h2></div>
</div>
<div class="col-md-4">
<div class="card-dashboard bg-warning-gradient"><i class="bi bi-people fs-1"></i><h5>Users</h5><h2><?= $total_users ?></h2></div>
</div>
</div>

<div class="card mb-4 p-3">
<h5>Orders Overview</h5>
<canvas id="ordersChart" height="150"></canvas>
</div>

<script>
const ctx = document.getElementById('ordersChart').getContext('2d');
const ordersChart = new Chart(ctx, {
    type:'bar',
    data:{
        labels:['Products','Orders','Users'],
        datasets:[{
            label:'Count',
            data:[<?= $total_products ?>, <?= $total_orders ?>, <?= $total_users ?>],
            backgroundColor:['#4e73df','#1cc88a','#f6c23e']
        }]
    },
    options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}}
});
</script>

<?php include('footer.php'); ?>
