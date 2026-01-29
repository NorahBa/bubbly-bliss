<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// calculate cart count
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

    <!-- Main Navigation -->
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="index.php#about-section" id="about-link">About</a></li>
            <li><a href="products.php">Products</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li>
                <a href="cart.php" class="basket-link">
                    <img src="https://cdn-icons-png.flaticon.com/512/263/263142.png" width="30" alt="Cart">
                    <?php if ($cart_count > 0): ?>
                        <span id="basket-count"><?= $cart_count ?></span>
                    <?php endif; ?>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Topbar (outside nav) -->
    <div class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow" style="margin-left: auto;">
        <ul class="navbar-nav ml-auto">
            <div class="topbar-divider d-none d-sm-block"></div>
            <li class="nav-item dropdown no-arrow">
                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                   data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img class="img-profile rounded-circle"
                         src="../admin/img/undraw_profile.svg"
                         alt="User profile"
                         style="width: 40px; height: 40px;">
                </a>
                <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                     aria-labelledby="userDropdown">
                    <a class="dropdown-item" href="../admin/admin-login.php">
                        <span style="font-size: 14px;">Admin Login</span>
                    </a>
                </div>
            </li>
        </ul>
    </div>
</header>
