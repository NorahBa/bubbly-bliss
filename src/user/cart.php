<?php
session_start();
include '../includes/connection.php';
include 'header1.php';

$purchase_success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        unset($_SESSION['cart'][$_POST['delete_id']]);
    }

    if (isset($_POST['update_id']) && isset($_POST['new_qty'])) {
        $id = $_POST['update_id'];
        $qty = max(1, (int)$_POST['new_qty']);
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] = $qty;
        }
    }

    if (isset($_POST['empty_cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_POST['buy_now']) && !empty($_SESSION['cart'])) {
        $errors = [];

        foreach ($_SESSION['cart'] as $product_id => $item) {
            $qty = (int)$item['quantity'];
            $stmt = $conn->prepare("SELECT stock, name FROM products WHERE id = ?");
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $product = $result->fetch_assoc();

            if (!$product || $qty > (int)$product['stock']) {
                $available = $product ? $product['stock'] : 0;
                $errors[] = "Not enough stock for <strong>{$item['name']}</strong>. Only $available left.";
            }
        }

        if (!empty($errors)) {
            $_SESSION['cart_error'] = implode("<br>", $errors);
            header("Location: cart.php");
            exit;
        }

        foreach ($_SESSION['cart'] as $product_id => $item) {
            $qty = (int)$item['quantity'];
            $stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt->bind_param("ii", $qty, $product_id);
            $stmt->execute();
        }

        $past_orders = isset($_COOKIE['past_orders']) ? json_decode($_COOKIE['past_orders'], true) : [];
        $past_orders[] = $_SESSION['cart'];
        setcookie('past_orders', json_encode($past_orders), time() + (86400 * 30), "/");

        $_SESSION['cart'] = [];
        $_SESSION['purchase_success'] = true;
        unset($_SESSION['cart_error']);
        header("Location: cart.php");
        exit;
    }

    header("Location: cart.php");
    exit;
}

if (isset($_SESSION['purchase_success'])) {
    $purchase_success = true;
    unset($_SESSION['purchase_success']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart - BubblyBliss</title>
    <link href="https://fonts.googleapis.com/css2?family=DynaPuff&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .cart-item { border: 1px solid #ccc; padding: 10px; margin-bottom: 15px; }
        .cart-actions { margin-top: 10px; }
        .order-summary { border-top: 2px solid #000; margin-top: 30px; padding-top: 15px; }
        .success-msg, .error-msg { font-weight: bold; text-align: center; }
        .success-msg { color: green; }
        .error-msg { color: red; }
        .cart-actions button,
        form button {
            background-color: #9169c2;
            color: white;
            border: none;
            padding: 8px 16px;
            margin-top: 5px;
            border-radius: 8px;
            cursor: pointer;
            font-family: 'DynaPuff', cursive;
            transition: background-color 0.3s ease;
        }
        .cart-actions button:hover,
        form button:hover {
            background-color: #b494dd;
        }
        .remove-btn {
            background-color: #9169c2;
            color: white;
            border: none;
            padding: 6px 10px;
            border-radius: 50%;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .remove-btn:hover {
            background-color: #b494dd;
        }
        .quantity { width: 60px; }
        .order-summary-buttons {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 20px;
        }
        .order-summary-buttons button {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            font-family: 'DynaPuff', cursive;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .order-summary-buttons button[name="empty_cart"],
        .order-summary-buttons button[name="buy_now"] {
            background-color: #9169c2;
            color: white;
        }
        .order-summary-buttons button:hover {
            background-color: #b494dd;
        }
    </style>
</head>
<body>

<section class="section-contact">
    <h2 class="title">Shopping Cart</h2>
    <p class="description">You can add, remove, or update products</p>

    <div class="container2">
        <?php if (isset($_SESSION['cart_error'])): ?>
            <p class="error-msg"><?= $_SESSION['cart_error'] ?></p>
            <?php unset($_SESSION['cart_error']); ?>
        <?php endif; ?>

        <?php if ($purchase_success): ?>
            <p class="success-msg">Purchase completed successfully!</p>
        <?php endif; ?>

        <?php if (!empty($_SESSION['cart'])): ?>
            <?php
            $total = 0;
            foreach ($_SESSION['cart'] as $id => $item):
                $name = htmlspecialchars($item['name']);
                $type = htmlspecialchars($item['type']);
                $price = (float)$item['price'];
                $qty = (int)$item['quantity'];
                $image = htmlspecialchars($item['image']);

                // جلب كمية المخزون المتوفرة من قاعدة البيانات
                $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $result = $stmt->get_result();
                $product = $result->fetch_assoc();
                $stock = $product ? (int)$product['stock'] : 0;

                $folder = '';
                if (strpos($name, 'Bath Bomb') !== false) $folder = 'bath-bomb-soap';
                elseif (strpos($name, 'Facial Bar') !== false) $folder = 'face-soap';
                elseif (strpos($name, 'Body Soap') !== false) $folder = 'body-soap';
                else $folder = 'NewPicture'; 

                $subtotal = $price * $qty;
                $total += $subtotal;
            ?>
            <div class="product cart-item">
                <img src="../images/<?php echo $folder . '/' . $image; ?>" alt="Product Image" width="150">
                <div class="product-info">
                    <a href="#"><?php echo $name; ?></a>
                    <div>Type: <?php echo $type; ?></div>
                </div>
                <form method="POST" class="cart-actions" style="display: inline-block;">
                    <input type="hidden" name="update_id" value="<?php echo $id; ?>">
                    <input type="number" name="new_qty" value="<?php echo $qty; ?>" min="1" max="<?php echo $stock; ?>" class="quantity">
                </form>
                <div class="price">$<?php echo number_format($price, 2); ?></div>
                <form method="POST" class="cart-actions" style="display: inline-block;">
                    <input type="hidden" name="delete_id" value="<?php echo $id; ?>">
                    <button type="submit" title="Remove Item" class="remove-btn">✕</button>
                </form>
            </div>
            <?php endforeach; ?>

            <div class="order-summary">
                <p><span>Subtotal:</span> <span>$<?php echo number_format($total, 2); ?></span></p>
                <p><span>Shipping:</span> <span>$20.00</span></p>
                <p class="total"><strong>Total:</strong> <strong>$<?php echo number_format($total + 20, 2); ?></strong></p>

                <form method="POST" class="order-summary-buttons">
                    <button name="empty_cart" type="submit">Delete All</button>
                    <button name="buy_now" type="submit">Checkout</button>
                </form>
            </div>

        <?php else: ?>
            <p>Your cart is empty.</p>
        <?php endif; ?>
    </div>
</section>

<section class="section-past-orders">
    <h2 class="title">Past Purchases</h2>
    <div class="container2">
        <?php
        if (isset($_COOKIE['past_orders'])):
            $past_orders = json_decode($_COOKIE['past_orders'], true);
            foreach ($past_orders as $order_index => $order):
        ?>
            <div class="order">
                <h3>Order #<?php echo $order_index + 1; ?></h3>
                <?php foreach ($order as $item): ?>
                    <div class="product">
                        <p><strong>Name:</strong> <?php echo htmlspecialchars($item['name']); ?></p>
                        <p><strong>Quantity:</strong> <?php echo (int)$item['quantity']; ?></p>
                        <p><strong>Price:</strong> $<?php echo number_format((float)$item['price'], 2); ?></p>
                    </div>
                <?php endforeach; ?>
                <hr>
            </div>
        <?php endforeach; else: ?>
            <p>No past purchases found.</p>
        <?php endif; ?>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll('input[name="new_qty"]').forEach(input => {
        input.addEventListener('change', function () {
            const formData = new FormData();
            formData.append("update_id", this.closest("form").querySelector('input[name="update_id"]').value);
            formData.append("new_qty", this.value);

            fetch("cart.php", {
                method: "POST",
                body: formData
            })
            .then(response => {
                if (!response.ok) throw new Error("Network error");
                return response.text();
            })
            .then(() => {
                location.reload();
            })
            .catch(error => {
                console.error("Error:", error);
            });
        });
    });
});
</script>

<?php include('footer.php'); ?>
</body>
</html>


