<?php if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include '../includes/connection.php';
include('header2.php');

$collectionFilter = isset($_GET['collection']) ? trim($_GET['collection']) : '';
if ($collectionFilter !== '') {
    $stmt = $conn->prepare("SELECT * FROM products WHERE collection_name = ?");
    $stmt->bind_param("s", $collectionFilter);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM products");
}

$bathBombs = [];
$faceSoaps = [];
$bodySoaps = [];
$newPictures = [];

while ($row = $result->fetch_assoc()) {
    if (strpos($row['name'], 'Bath Bomb') !== false) {
        $row['folder'] = 'bath-bomb-soap';
        $bathBombs[] = $row;
    } elseif (strpos($row['name'], 'Facial Bar') !== false) {
        $row['folder'] = 'face-soap';
        $faceSoaps[] = $row;
    } elseif (strpos($row['name'], 'Body Soap') !== false) {
        $row['folder'] = 'body-soap';
        $bodySoaps[] = $row;
    } else {
        $row['folder'] = 'NewPicture';
        $newPictures[] = $row;
    }
}

function displayProducts($products) {
    foreach ($products as $product) {
        $folder = $product['folder'] ?? 'default';
        echo '<div class="product-card">';
        echo '<img src="../images/' . $folder . '/' . htmlspecialchars($product['image']) . '" alt="' . htmlspecialchars($product['name']) . '">';
        echo '<p>' . htmlspecialchars($product['name']) . '</p>';
        echo '<div class="buttons">';
        echo '<form method="POST" action="../includes/cart-handler.php" style="display:inline;">';
        echo '<input type="hidden" name="product_id" value="' . $product['id'] . '">';
        echo '<input type="hidden" name="quantity" value="1">';
        echo '<button type="submit">Add to Cart</button>';
        echo '</form>';
        echo '<button onclick="location.href=\'product-details.php?id=' . $product['id'] . '\'">More Details</button>';
        echo '</div>';
        echo '</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BubblyBliss - Products</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/‏‏‏‏StyleProduct+Search.css">
</head>
<body class="body">
<main>
<section class="hero section-home section-auth">
    <div class="container">
        <h1 class="product-title">Our Soap Collection</h1>
        <div class="search-bar" style="text-align:center; margin: 20px 0;">
        </div>

        <?php if ($collectionFilter): ?>
        <div style="margin-bottom: 20px; text-align: center;">
            <span style="font-weight: bold;">Showing: <?php echo htmlspecialchars($collectionFilter); ?></span>
            <a href="products.php" style="margin-left: 10px; color: #b494dd; font-weight: bold; text-decoration: underline;">Clear Filter</a>
        </div>
        <?php endif; ?>

        <p id="noResultsMessage" class="product-description" style="display:none; text-align:center; font-weight:bold;">
            No Items found 
        </p>

        <p class="product-description">Explore our wide range of handmade soaps, crafted with natural ingredients.</p>  

        <?php if (!empty($newPictures)): ?>
            <details id="NewSoap">
                <summary class="summary left-aligned">What's New Soap</summary>
                <div class="product-grid">
                    <?php displayProducts($newPictures); ?>
                </div>
            </details>
        <?php endif; ?>

        <summary id="BathBombSoap" class="summary left-aligned">Bath Bomb Soap</summary>
        <div class="product-grid">
            <?php displayProducts($bathBombs); ?>
        </div>

        <summary id="FaceSoap" class="summary left-aligned">Face Soap</summary>
        <div class="product-grid">
            <?php displayProducts($faceSoaps); ?>
        </div>

        <summary id="BodySoap" class="summary left-aligned">Body Soap</summary>
        <div class="product-grid">
            <?php displayProducts($bodySoaps); ?>
        </div>
    </div>
</section>

<div id="helpIcon" class="help-icon">
    <img src="../images/help-icon.png" alt="Help">
</div>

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
</main>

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

//smoother scroll and temporary focus
    document.addEventListener("DOMContentLoaded", function() {
        const hash = window.location.hash;
        if (hash) {
            const target = document.querySelector(hash);
            if (target) {
                target.scrollIntoView({ behavior: "smooth", block: "center" });
                target.classList.add("highlight-focus");
                setTimeout(() => {
                    target.classList.remove("highlight-focus");
                }, 2000); // remove after 2 seconds
            }
        }
    });

function searchProducts() {
    const input = document.getElementById("search").value.toLowerCase();
    const cards = document.querySelectorAll(".product-card");
    let visibleCount = 0;

    cards.forEach(card => {
        const name = card.querySelector("p").textContent.toLowerCase();
        const match = name.includes(input);
        card.style.display = match ? "block" : "none";
        if (match) visibleCount++;
    });

    document.getElementById("noResultsMessage").style.display = (visibleCount === 0) ? "block" : "none";
}
</script>
</body>
</html>

<?php include('footer.php'); ?>
