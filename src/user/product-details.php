<?php if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>


<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include '../includes/connection.php';
include('header2.php');

if (!isset($_GET['id'])) {
    die('Product ID is missing.');
}

$id = (int) $_GET['id'];
$query = "SELECT * FROM products WHERE id = $id";
$result = $conn->query($query);

if ($result->num_rows == 0) {
    die('Product not found.');
}

$product = $result->fetch_assoc();

$folder = '';

if (strpos($product['name'], 'Bath Bomb') !== false) {
    $folder = 'bath-bomb-soap';
} elseif (strpos($product['name'], 'Facial Bar') !== false) {
    $folder = 'face-soap';
} elseif (strpos($product['name'], 'Body Soap') !== false) {
    $folder = 'body-soap';
} else {
    $folder = 'NewPicture'; 
}

// Count how many times the product has been purchased
$purchase_count = 0;

if (isset($_COOKIE['past_orders'])) {
    $past_orders = json_decode($_COOKIE['past_orders'], true);
    foreach ($past_orders as $order) {
        foreach ($order as $item) {
            if ($item['name'] === $product['name']) {
                $purchase_count += $item['quantity'];
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>BubblyBliss - Product Detail</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400..700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/‏‏‏‏StyleProduct+Search.css">
  <!-- Embedded Styles -->
  <style>
    /* field styling */
    .detail-field {
      text-align: left;
      font-size: 20px;
      font-family: 'DynaPuff', serif;
      margin: 10px 0;
    }
    /* Label is bold */
    .detail-label {
      font-weight: bold;
    }
    /* product-info to not be bold */
    .product-info {
      text-align: center;
      font-weight: normal;
      font-family: 'DynaPuff', serif;
    }
  </style>
</head>
<body class="body">

<main>
<section class="product-detail-section">
    <div class="container">

        <h1 id="product-title" style="font-family: 'DynaPuff', serif;"><?php echo htmlspecialchars($product['name']); ?></h1>
        <div class="product-detail-container" style="display: flex; flex-wrap: wrap; gap: 20px; margin-top: 20px;">

            <div class="product-image" style="flex: 1; min-width: 50px;">
                <div style="background-color: #fff; padding: 10px; border-radius: 5px; width: 70%; margin: 0 auto;">
                    <img src="../images/<?php echo $folder . '/' . htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; height: auto; border-radius: 5px;">
                </div>
            </div>

            <div class="product-info" style="flex: 1; min-width: 300px;">
                <p style="font-size: 18px;"><?php echo htmlspecialchars($product['description']); ?></p>

                <p class="detail-field"><span class="detail-label">Price: </span>$<?php echo htmlspecialchars($product['price']); ?></p>
                <p class="detail-field"><span class="detail-label">Collection: </span><?php echo htmlspecialchars($product['collection_name']); ?></p>
                <p class="detail-field"><span class="detail-label">Ingredients: </span><?php echo htmlspecialchars($product['ingredients']); ?></p>
                <p class="detail-field"><span class="detail-label">Weight: </span><?php echo htmlspecialchars($product['weight']); ?></p>
                <p class="detail-field"><span class="detail-label">Stock: </span><?php echo htmlspecialchars($product['stock']); ?></p>
                <p class="detail-field"><span class="detail-label">Times Purchased: </span><?php echo $purchase_count; ?></p>

                  <div style="margin-top: 20px;">
                    <form action="../includes/cart-handler.php" method="post" style="display: flex; align-items: center; gap: 10px;">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

                        <label for="quantity" style="font-weight: bold;">Quantity:</label>
                        <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" style="width: 60px; padding: 5px; border-radius: 5px;">

                        <button type="submit" style="background-color: #C4D9FF; color: #fff; padding: 8px 12px; border: none; border-radius: 8px; cursor: pointer;">
                            Add to Cart
                        </button>

                    </form>
                </div>     

                <div style="margin-top: 20px; display: flex; align-items: center; gap: 15px;">
                  <!-- Back to Products -->
                  <a href="products.php" class="back-button" style="font-family: 'DynaPuff', serif; background-color: #C4D9FF; font-size: 15px; color: #FFF; padding: 10px 16px; border-radius: 8px; text-decoration: none;">
                    ← Back to Products
                  </a>

                  <!-- Show Cart Button  -->
                  <a href="cart.php" class="show-cart-button" 
                     style="font-family: 'DynaPuff', serif; background-color: #C4D9FF; color: #FFF; padding: 12px 24px; border-radius: 8px; text-decoration: none; cursor: pointer; font-size: 15px; display: inline-block;"> 
                    Show Cart
                  </a>
         
                  <!-- Help Icon for FAQ -->
                  <img id="helpIcon" src="../images/help-icon.png" alt="Help" style="width: 30px; cursor: pointer;">
                </div>


                <!-- FAQ Popup -->
                <div id="faqPopup" class="faq-popup">
                  <div class="faq-content">
                    <button id="closeFaq" class="close-btn">&times;</button>
                    <h2>Frequently Asked Questions</h2>

                    <div class="faq-item">
                      <h3 class="faq-question">What is your return policy?</h3>
                      <div class="faq-answer">Our return policy lasts 30 days...</div>
                    </div>

                    <div class="faq-item">
                      <h3 class="faq-question">How can I contact support?</h3>
                      <div class="faq-answer">You can contact us via email at support@example.com.</div>
                    </div>
                  </div>
                </div>
            </div>
        </div>
    </div>
<script>
  document.addEventListener('DOMContentLoaded', function() {
      const helpIcon = document.getElementById('helpIcon');
      const faqPopup = document.getElementById('faqPopup');
      const closeFaqBtn = document.getElementById('closeFaq');
      const faqQuestions = document.querySelectorAll('.faq-question');

      helpIcon.addEventListener('click', function() {
          faqPopup.style.display = 'flex';
          document.body.style.overflow = 'hidden';
      });

      closeFaqBtn.addEventListener('click', function() {
          faqPopup.style.display = 'none';
          document.body.style.overflow = 'auto';
      });

      faqPopup.addEventListener('click', function(e) {
          if (e.target === faqPopup) {
              faqPopup.style.display = 'none';
              document.body.style.overflow = 'auto';
          }
      });

      faqQuestions.forEach(question => {
          question.addEventListener('click', function() {
              this.classList.toggle('active');
              const answer = this.nextElementSibling;
              answer.style.display = answer.style.display === 'block' ? 'none' : 'block';
          });
      });
  });
</script>

</section>
</main>

</body>
</html>
<?php include('footer.php'); ?>


