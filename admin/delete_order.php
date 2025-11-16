<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "lumbini_fancy");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // First delete child records (order_items)
    $conn->query("DELETE FROM order_items WHERE order_id = $id");

    // Then delete parent record (orders)
    $sql = "DELETE FROM orders WHERE id = $id";
    if ($conn->query($sql)) {
        $_SESSION['message'] = "✅ Order #$id deleted successfully!";
    } else {
        $_SESSION['message'] = "❌ Failed to delete order!";
    }
}

header("Location: admin_orders.php");
exit;
