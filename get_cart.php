<?php
session_start();

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Calculate total items and total price
$total_items = 0;
$total_price = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_items += $item['quantity'];
    $total_price += $item['price'] * $item['quantity'];
}

echo json_encode([
    'success' => true,
    'total_items' => $total_items,
    'total_price' => number_format($total_price, 2),
    'cart' => $_SESSION['cart']
]);
?>