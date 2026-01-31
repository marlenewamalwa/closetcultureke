<?php
// Start the session
session_start();
// Database connection
include 'db.php';
include 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4223257272637019"
     crossorigin="anonymous"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - Closet Culture</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Times+New+Roman&display=swap" rel="stylesheet">
    <style>
        * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Times New Roman;
}

body {
    background-color: #fff;
    color: #333;
}

.faq-section {
    margin: 40px auto;
    padding: 20px;
    max-width: 800px;
}

.faq-section h1 {
    text-align: center;
    margin-bottom: 20px;
    font-size: 2rem;
    color: #2d2d2d;
}

.faq {
    margin-bottom: 20px;
}

.faq .question h2 {
    background-color:#800707;
    color: white;
    padding: 15px;
    font-size: 1.2rem;
    cursor: pointer;
    border-radius: 5px;
}

.faq .answer {
    padding: 15px;
    background-color: #fff;
    border: 1px solid #eee;
    border-radius: 5px;
}

footer {
    text-align: center;
    padding: 15px;
    background-color: #800707;
    color: #fff;
}

    </style>
</head>
<body>
   <section class="faq-section">
        <h1>Frequently Asked Questions</h1>

        <div class="faq">
            <div class="question">
                <h2>1. What is Closet Culture?</h2>
            </div>
            <div class="answer">
                <p>Closet Culture is a fashion-focused platform dedicated to showcasing Kenyan brands, offering styling consultations, and providing valuable insights into the local and global fashion industry. We feature a blog with interviews, styling tips, and fashion trends.</p>
            </div>
        </div>

        <div class="faq">
            <div class="question">
                <h2>2. What services do you offer?</h2>
            </div>
            <div class="answer">
                <p>We offer virtual styling consultations, personalized style guides, and fashion consulting for brands. Our goal is to assist individuals and brands in making fashion choices that align with their personality, lifestyle, and preferences.</p>
            </div>
        </div>

        <div class="faq">
            <div class="question">
                <h2>3. How can I book a styling consultation?</h2>
            </div>
            <div class="answer">
                <p>You can book a consultation by visiting our <a href="styling.html">Styling Consultation</a> page. Choose the package that suits you and schedule an appointment.</p>
            </div>
        </div>

        <div class="faq">
            <div class="question">
                <h2>4. How can I showcase my brand on Closet Culture?</h2>
            </div>
            <div class="answer">
                <p>If you're a Kenyan brand and want to be featured on our platform, you can submit your brand details through our <a href="submit-brand.html">Submit Your Brand</a> page. Our team will review your application for inclusion in our Brands Directory.</p>
            </div>
        </div>

        <div class="faq">
            <div class="question">
                <h2>5. What brands are featured on Closet Culture?</h2>
            </div>
            <div class="answer">
                <p>We feature a variety of Kenyan brands in categories like clothing, accessories, and shoes. Explore the <a href="brands-directory.html">Brands Directory</a> for detailed information on each brand, including their website, social links, and products.</p>
            </div>
        </div>

        <div class="faq">
            <div class="question">
                <h2>6. Can I collaborate with Closet Culture?</h2>
            </div>
            <div class="answer">
                <p>We welcome collaboration inquiries from brands, stylists, and individuals interested in working with us. Feel free to reach out via our <a href="contact.html">Contact Us</a> page to discuss potential opportunities.</p>
            </div>
        </div>

        <div class="faq">
            <div class="question">
                <h2>7. How can I contact Closet Culture for more information?</h2>
            </div>
            <div class="answer">
                <p>You can contact us through our <a href="contact.html">Contact Us</a> page for any questions or further assistance. We also respond promptly to messages on our social media profiles.</p>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Closet Culture. All Rights Reserved.</p>
    </footer>
</body>
</html>
