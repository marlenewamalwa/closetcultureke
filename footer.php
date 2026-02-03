<?php ?>
<style>
    /* Footer */
    footer {
        background-color: #800707;
        color: #fff;
        padding: 30px 20px;
        font-family: 'Times New Roman', sans-serif;
    }
    .footer-content {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
    }
    .footer-section {
        flex: 1;
        min-width: 200px;
    }
    .footer-section h2, .footer-section h3 {
        color: #fff;
    }
    .footer-section p {
        margin: 10px 0;
        line-height: 1.6;
    }
    .footer-section ul {
        list-style-type: none;
        padding: 0;
    }
    .footer-section ul li {
        margin: 5px 0;
    }
    .footer-section ul li a {
        text-decoration: none;
        color: #fff;
        transition: color 0.3s ease;
    }
    .footer-section ul li a:hover {
        color: #fff;
    }
    .footer-bottom {
        text-align: center;
        margin-top: 30px;
        font-size: 0.9em;
    }
</style>

<footer>
    <div class="footer-content">
        <div class="footer-section about">
            <h2>Closet Culture</h2>
            <p>Your ultimate destination for Kenyan fashion, styling, and brand discovery.</p>
        </div>
        <div class="footer-section links">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="services.php">Services</a></li>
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