<?php include('header1.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BubblyBliss</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/‏‏‏‏StyleProduct+Search.css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a384ff8c9b.js" crossorigin="anonymous"></script>
    <style>
        .product-cards a {
            text-decoration: none;
            color: inherit;
        }
    </style>
</head>

<body>
<main>
    <section class="hero section-home section-auth">
        <div class="container">
            <h1 class="main-title">Welcome to BubblyBliss!</h1>
            <p class="intro-text">BubblyBliss is a handmade, all-natural skincare soap brand crafted for a luxurious self-care experience!<br>At BubblyBliss, we believe that skincare should be pure, simple, and effective.</p>

            <div id="about-section">
                <h2>Handmade Soap Store "Bubbly Bliss"</h2>
                <p class="about-text">Welcome to Bubbly Bliss, your go-to destination for artisanal handmade soaps. Our marketplace is thoughtfully crafted to connect you with a wide variety of unique and high-quality soaps. We pride ourselves on providing a seamless and enjoyable shopping experience, featuring a range of categories and subcategories to help you find exactly what you're looking for. Our platform is designed to cater to the needs of both customers and administrators, ensuring that everyone enjoys efficient and personalized service.</p>
            </div>

            <div class="product-grid">
                <div class="product-card">
                    <div class="image-box">
                        <a href="products.php#FaceSoap">
                            <img src="../images/Face Soap.jpg" alt="Face Soap" class="product-img">
                            <img src="../images/bubbly.gif" alt="Bubbly Animation" class="hover-gif">
                        </a>
                    </div>
                </div>

                <div class="product-card">
                    <div class="image-box">
                        <a href="products.php#BodySoap">
                            <img src="../images/Body Soap.jpg" alt="Body Soap" class="product-img">
                            <img src="../images/bubbly.gif" alt="Bubbly Animation" class="hover-gif">
                        </a>
                    </div>
                </div>

                <div class="product-card">
                    <div class="image-box">
                        <a href="products.php#BathBombSoap">
                            <img src="../images/Bath Bomb Soap.jpg" alt="Bath Bomb Soap" class="product-img">
                            <img src="../images/bubbly.gif" alt="Bubbly Animation" class="hover-gif">
                        </a>
                    </div>
                </div>
            </div>

            <div class="product-gallery">
                <h2>Our Categories</h2>
                <div class="scroll-container">
                    <?php
                    $collections = ['Lavender', 'Honey & Oats', 'Green Tea', 'Rose', 'Pumpkin', 'Lemon & Curcuma'];
                    foreach ($collections as $collection) {
                        $imageName = str_replace(' & ', ' &amp; ', $collection);
                        $imagePath = '../images/' . $collection . '.jpg';
                        echo '<div class="product-cards">';
                        echo '  <a href="products.php?collection=' . urlencode($collection) . '">';
                        echo '    <div class="image-box">';
                        echo '      <img src="' . $imagePath . '" alt="' . htmlspecialchars($collection) . '" class="product-img">';
                        echo '      <p class="product-name">' . htmlspecialchars($collection) . '</p>';
                        echo '    </div>';
                        echo '  </a>';
                        echo '</div>';
                    }
                    ?>
                </div>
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
    document.getElementById('about-link')?.addEventListener('click', function(event) {
        event.preventDefault();
        const aboutSection = document.getElementById('about-section');
        aboutSection.style.display = (aboutSection.style.display === 'block') ? 'none' : 'block';
    });

    window.addEventListener('DOMContentLoaded', function () {
        if (window.location.hash === '#about-section') {
            const aboutSection = document.getElementById('about-section');
            if (aboutSection) {
                aboutSection.style.display = 'block';
                aboutSection.scrollIntoView({ behavior: 'smooth' });
            }
        }

        const helpIcon = document.getElementById('helpIcon');
        const faqPopup = document.getElementById('faqPopup');
        const closeFaqBtn = document.getElementById('closeFaq');
        const faqQuestions = document.querySelectorAll('.faq-question');

        helpIcon.addEventListener('click', () => {
            faqPopup.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        });

        closeFaqBtn.addEventListener('click', () => {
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
</body>
</html>
<?php include('footer.php'); ?>
