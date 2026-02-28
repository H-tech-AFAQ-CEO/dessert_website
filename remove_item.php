<?php
session_start();

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Get POST data
$product_id = $_POST['product_id'] ?? '';

if (empty($product_id)) {
    echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
    exit;
}

// Find and remove item
$found = false;
foreach ($_SESSION['cart'] as $index => $item) {
    if ($item['id'] == $product_id) {
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex array
        $found = true;
        break;
    }
}

if (!$found) {
    echo json_encode(['success' => false, 'message' => 'Item not found in cart']);
    exit;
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