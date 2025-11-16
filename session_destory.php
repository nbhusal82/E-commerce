<?php
session_start();
unset($_SESSION['cart']);  // Destroy only cart
header("Location: cart.php");  // Redirect back to cart
exit();
?>