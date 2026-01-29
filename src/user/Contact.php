<?php include('header1.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BubblyBliss - Contact Us</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <main>
        
        <section class="hero section-home section-auth">
            <div class="container">
                <h1 class="contact-heading">Contact with us!</h1>
                <p class="contact-intro">Fill out the form below to get in touch with one of our team members. We will try to get back to you within 48 hours. If we do not reply within that time please feel free to use the form again.</p>
            </div>
            
            <section class="section-contact">
                <div class="container contact-container">
                    <!-- Contact Form -->
                    <div class="contact-form">
						<form method="get" action="thank-you-page.php" id="contactForm">
                            <div class="form-group">
                                <label for="firstname">First name*</label>
                                <input 
                                    type="text" 
                                    name="firstname" 
                                    id="firstname" 
                                    required 
                                    class="form-element"
                                    pattern="[A-Za-z\s]+"
                                    title="Please enter a valid name (letters only)"
                                    placeholder="Enter your first name" />
                            </div>
                            <div class="form-group">
                                <label for="lastname">Last name*</label>
                                <input 
                                    type="text" 
                                    name="lastname" 
                                    id="lastname" 
                                    required 
                                    class="form-element"
                                    pattern="[A-Za-z\s]+"
                                    title="Please enter a valid name (letters only)"
                                    placeholder="Enter your last name" />
                            </div>
                            <div class="form-group">
                                <label for="email">Email address*</label>
                                <input 
                                    type="email" 
                                    name="email" 
                                    id="email" 
                                    required 
                                    class="form-element"
                                    placeholder="anything@example.com" />
                            </div>
                            <div class="form-group">
                                <label for="company">Company</label>
                                <input type="text" name="company" id="company" class="form-element" placeholder="Company Name" />
                            </div>
                            <div class="form-group full">
                                <label for="message">What are you looking for?</label>
                                <textarea name="message" id="message" class="form-element" required placeholder="Write your problem/suggestion"></textarea>
                            </div>
                            <div class="submit-group">
                                <input type="submit" value="SEND MESSAGE" />
                            </div>
                        </form>
                    </div>
                    
                    <!-- Map -->
                    <div class="contact-map">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d228791.7317672436!2d49.992540180581884!3d26.36304025059799!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e49ef85c961edaf%3A0x7b2db98f2941c78c!2sImam%20Abdulrahman%20Bin%20Faisal%20University!5e0!3m2!1sen!2ssa!4v1672229820933!5m2!1sen!2ssa"
                            width="100%" height="400" allowfullscreen="" loading="lazy" class="map-iframe"></iframe>
                    </div>
                </div>
            </section>
        </section>

        <!-- Help Icon -->
<div id="helpIcon" class="help-icon">
    <img src="../images/help-icon.png" alt="Help">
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

        <!-- Add more FAQ items as needed -->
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
</script>
  
</body>
</html>
<?php include('footer.php'); ?>
