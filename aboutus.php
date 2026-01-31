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
    <meta name="description" content="About Closet Culture - Celebrating Kenyan Fashion">
    <title>About Us | Closet Culture</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Times+New+Roman&display=swap" rel="stylesheet">
    <style>
         body {
            font-family: 'Times New Roman', serif;
            background-color: #fff;
            color: #333;
            margin: 0;
            padding: 0;
        }

/* Main Section Styles */
main {
    padding: 40px 20px;
}

h1 {
    font-size: 36px;
    color: #800707;
    text-align: center;
}

.about {
    background-color: #FCE4E4;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    max-width: 800px;
    margin: 0 auto;
}

strong {
    color: #800707;
}

h3 {
    font-size: 24px;
    margin-top: 20px;
    color: #800707;
}

ul {
    margin-top: 10px;
    list-style-type: disc;
    margin-left: 20px;
}

ul li {
    margin-bottom: 10px;
}
/* Footer */
footer {
    background-color: #800707;
    color: #fff;
    padding: 30px 20px;
    text-align: center;
    font-family: 'Times New Roman', sans-serif;
}

.footer-content {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
}

.footer-section h2, .footer-section h3 {
    color: #fff;
}

.footer-section p {
    line-height: 1.6;
}

.footer-section ul {
    list-style-type: none;
    padding: 0;
}

.footer-section ul li a {
    text-decoration: none;
    color: #fff;
    transition: color 0.3s ease;
}

.footer-section ul li a:hover {
    color: #ddd;
}

.footer-bottom {
    margin-top: 30px;
    font-size: 0.9em;
}

@media (max-width: 768px) {
    .product-card {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
}

    </style>
</head>
<body>

    <main>
        <section class="about">
            <div class="container">
                <h1>About Closet Culture</h1>
                <p><strong>Our Mission:</strong> Celebrating Kenya's vibrant fashion and bringing it to the world stage through curated, sustainable, and trendy fashion. We support local talent with personalized styling services and high-quality products.</p>

                <p><strong>Our Vision:</strong> Closet Culture champions African heritage, supporting sustainable fashion and empowering Kenya’s fashion scene globally.</p>

                <h3>Our Core Values</h3>
                <ul>
                    <li>Authenticity: Fashion with deep cultural roots.</li>
                    <li>Sustainability: Thrifted and curated fashion to reduce waste.</li>
                    <li>Inclusivity: Fashion for everyone, regardless of budget or size.</li>
                    <li>Supporting Local Talent: Amplifying Kenyan brands worldwide.</li>
                </ul>

                <h3>Our Services</h3>
                <ul>
                    <li><strong>Virtual Styling:</strong> Personalized fashion advice, tailored to your needs.</li>
                    <li><strong>Fashion Consulting:</strong> Helping brands align with trends and enhance their identity.</li>
                </ul>
            </div>
        </section>
    </main>
    
</body>
    <!-- Footer -->
    <footer>
  <div class="footer-content">
    <div class="footer-section about">
      <h2>Closet Culture</h2>
      <p>Your ultimate destination for Kenyan fashion, styling, and brand discovery.</p>
    </div>
    <div class="footer-section links">
      <h3>Quick Links</h3>
      <ul>
      <li><a href="addbrand.php">Submit Your Brand</a></li>
        <li><a href="brands.php">Brands Directory</a></li>
        <li><a href="contactus.php">Contact Us</a></li>
        <li><a href="aboutus.php">About Us</a></li>
        <li><a href="terms.php">Terms & Conditions</a></li>
        <li><a href="privacypolicy.php">Privacy Policy</a></li>
        <li><a href="faq.php">FAQs</a></li>

      </ul>
    </div>
    <div class="footer-section follow-us">
      <h3>Follow Us</h3>
      <ul>
        <li><a href="https://www.instagram.com/closetculturekenya/">Instagram</a></li>
        <li><a href="https://www.pinterest.com/ClosetCulture/">Pinterest</a></li>
        <li><a href="https://www.tiktok.com/@closetcultureke">TikTok</a></li>
    </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <p>&copy; 2025 Closet Culture. All rights reserved.</p>
  </div>
</footer>
</html>
