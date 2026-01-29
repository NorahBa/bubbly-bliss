<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$cart_count = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        if (is_array($item) && isset($item['quantity'])) {
            $cart_count += (int)$item['quantity'];
        }
    }
}
?>

<header>
    <div class="home-logo">
        <img src="../images/Logo.png" alt="Logo">
    </div>

    <!-- Navigation -->
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="index.php#about-section">About</a></li>
            <li><a href="products.php">Products</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </nav>

    <!-- Search Bar -->
    <div class="search-container">
        <input type="text" id="search" placeholder="Search products..." onkeyup="searchProducts()">
        <button onclick="searchProducts()">
            <img src="https://cdn-icons-png.flaticon.com/512/149/149852.png" width="20" alt="Search">
        </button>
    </div>

    <!-- Basket Icon -->
    <div class="basket-container">
        <a href="cart.php" class="basket-link">
            <img src="https://cdn-icons-png.flaticon.com/512/263/263142.png" width="30" alt="Basket">
            <?php if ($cart_count > 0): ?>
                <span id="basket-count"><?= $cart_count ?></span>
            <?php endif; ?>
        </a>
    </div>
</header>
