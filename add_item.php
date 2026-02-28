<?php
session_start();

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Get POST data
$product_id = $_POST['product_id'] ?? '';
$product_name = $_POST['product_name'] ?? '';
$product_price = $_POST['product_price'] ?? 0;

if (empty($product_id) || empty($product_name) || !is_numeric($product_price)) {
    echo json_encode(['success' => false, 'message' => 'Invalid product data']);
    exit;
}

// Check if item already exists in cart
$existing_index = -1;
foreach ($_SESSION['cart'] as $index => $item) {
    if ($item['id'] == $product_id) {
        $existing_index = $index;
        break;
    }
}

if ($existing_index !== -1) {
    // Update quantity
    $_SESSION['cart'][$existing_index]['quantity'] += 1;
} else {
    // Add new item
    $_SESSION['cart'][] = [
        'id' => $product_id,
        'name' => $product_name,
        'price' => (float)$product_price,
        'quantity' => 1
    ];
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