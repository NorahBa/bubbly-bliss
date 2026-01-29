<?php
session_start();
require 'connection.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = (int) $_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? max(1, (int) $_POST['quantity']) : 1;

    // get current stock and product info
    $stmt = $conn->prepare("SELECT stock, name, price, image, collection_name FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if (!$product) {
        $_SESSION['cart_error'] = "Product not found.";
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    }

    $stock = (int)$product['stock'];
    $existing_qty = isset($_SESSION['cart'][$product_id]['quantity']) ? (int)$_SESSION['cart'][$product_id]['quantity'] : 0;
    $total_requested = $existing_qty + $quantity;

    if ($total_requested > $stock) {
        $_SESSION['cart_error'] = "Only $stock left in stock for <strong>{$product['name']}</strong>. You already have $existing_qty in your cart.";
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    }

    // add to cart
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = [
            'quantity' => $quantity,
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image'],
            'type' => $product['collection_name']
        ];
    }

    unset($_SESSION['cart_error']);
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}
?>
