<?php
session_start();
$total_cart_items = 0;
if (isset($_SESSION['cart'])) {
    $total_cart_items = array_sum($_SESSION['cart']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Lumbini Fancy</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"/>
  <!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" 
      integrity="sha512-pap0iYK8TJrAdBJGi9MKz5Z3kEl4ObyYf7J8wD9o6j0ZtKfV5v0rNq1oMZ+U9QxkOekpY7Wx4FTtFfU9d3F8ug==" 
      crossorigin="anonymous" referrerpolicy="no-referrer" />

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
    }
    .navbar-brand-center {
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
    }
    .category-bar {
      background: #f8f9fa;
      padding: 10px 0;
    }
    .category-bar .nav-link {
      color: #333;
      font-weight: 500;
    }
    .category-bar .nav-link:hover {
      color: #0d6efd;
    }
    form .btn {
  padding: 4px 10px;   /* sano padding */
  font-size: 14px;     /* sano font */
  height: 38px;        /* input field ko height sanga match garna */
  margin-left: -5px;
  gap: 40px;   /* overlap huda adjust garna */
}

    
    @media (max-width: 767px) {
      .navbar-brand-center {
        position: static;
        transform: none;
      }
    }
  </style>
</head>
<body>
      <!-- Header Navigation -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container position-relative">
      <!-- Left Navigation -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Center Brand Name -->
      <a class="navbar-brand mx-auto navbar-brand-center fw-bold fs-4 text-primary" href="#">Lumbini Online Fancy Store</a>
      
       
   
    
      
      <!-- Right Side Cart Icon -->
      <div class="d-lg-none">
        <a href="cart.php" class="nav-link"><i class="bi bi-cart3 fs-4"><sup style="font-size:10px;margin-top:-10px;" class="badge bg-danger"><?= $total_cart_items ?></sup></i></a>
          </li>

        </a>
      </div>

      <!-- Main Menu -->
      <div class="collapse navbar-collapse justify-content-between" id="mainNavbar">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">My Account</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="order_history.php">Order</a></li>
              <!-- <li><a class="dropdown-item" href="#">Profile</a></li> -->
              <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            </ul>
          </li>
        </ul>
        <form class="d-flex ms-auto" role="search" style="max-width: 250px"; action="search.php">
    <input class="form-control form-control-sm me-2" 
           type="search" 
           name="query"
           placeholder="Search..." 
           aria-label="Search">
    <button class="btn btn-outline-success btn-sm" type="submit">
      <i class="bi bi-search"></i>
    </button>
  </form>

        

        <!-- Cart Icon (for larger screen) -->
        <ul class="navbar-nav d-none d-lg-flex">
          <li class="nav-item">
            <a href="cart.php" class="nav-link"><i class="bi bi-cart fs-5"><span class="badge bg-danger"><?= $total_cart_items ?></span></i></a>
          </li>
        </ul>
        
      </div>
    </div>
  </nav>
  

  
   