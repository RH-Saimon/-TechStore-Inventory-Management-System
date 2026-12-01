<?php
session_start();

include '../config/db.php';

// Cart initialize
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Check if request is AJAX
$is_ajax = isset($_POST['ajax']) && $_POST['ajax'] === '1';

// Get product ID
$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

if ($product_id <= 0) {
    if ($is_ajax) {
        echo json_encode(['success' => false, 'message' => 'Invalid product.']);
        exit();
    }
    header("Location: index.php");
    exit();
}

// Fetch product
$sql = "SELECT id, product_name, price, stock FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();

$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    if ($is_ajax) {
        echo json_encode(['success' => false, 'message' => 'Product not found.']);
        exit();
    }
    header("Location: index.php");
    exit();
}

// Check stock
if ($product['stock'] <= 0) {
    if ($is_ajax) {
        echo json_encode(['success' => false, 'message' => 'Product is out of stock.']);
        exit();
    }
    header("Location: index.php");
    exit();
}

// Add product to cart
if (isset($_SESSION['cart'][$product_id])) {

    if ($_SESSION['cart'][$product_id]['quantity'] < $product['stock']) {
        $_SESSION['cart'][$product_id]['quantity']++;
    } else {
        if ($is_ajax) {
            echo json_encode(['success' => false, 'message' => 'Maximum stock reached.']);
            exit();
        }
    }

} else {

    $_SESSION['cart'][$product_id] = [
        'product_name' => $product['product_name'],
        'price' => $product['price'],
        'quantity' => 1
    ];

}

// Calculate cart quantity
$cart_count = 0;

foreach ($_SESSION['cart'] as $item) {
    $cart_count += $item['quantity'];
}

// AJAX response
if ($is_ajax) {
    echo json_encode([
        'success' => true,
        'message' => $product['product_name'] . ' added to cart!',
        'cart_count' => $cart_count
    ]);
    exit();
}

// Normal request fallback
header("Location: index.php");
exit();
?>