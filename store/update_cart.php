<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$action = isset($_POST['action']) ? $_POST['action'] : '';

if (!isset($_SESSION['cart'][$product_id])) {
    header("Location: cart.php");
    exit();
}

if ($action === 'increase') {

    $_SESSION['cart'][$product_id]['quantity']++;

} elseif ($action === 'decrease') {

    $_SESSION['cart'][$product_id]['quantity']--;

    if ($_SESSION['cart'][$product_id]['quantity'] <= 0) {
        unset($_SESSION['cart'][$product_id]);
    }

} elseif ($action === 'remove') {

    unset($_SESSION['cart'][$product_id]);

}

header("Location: cart.php");
exit();
?>