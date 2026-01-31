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
    <title>Privacy Policy - Closet Culture</title>
    <style>
        /* General styles */
        body {
            font-family: Times New Roman;
            margin: 0;
            padding: 0;
            line-height: 1.6;
            color: #333;
            background-color: #fff;
        }

        h1, h2, h3 {
            color: #800707;
            text-align: center;

        }



        /* Sections */
        section {
            margin-top: 20px;
        }

        section p {
            margin: 10px 0;
        }

        /* Footer */
        footer {
    background-color: #800707;
    color: white;
    padding: 20px 0;
    text-align: center;
}

footer nav ul {
    display: flex;
    justify-content: center;
    gap: 30px;
}

footer nav ul li a {
    color: white;
    font-size: 14px;
}

footer p {
    margin-bottom: 10px;
}


    </style>
</head>
<body>
<main>
<div class="container">
    <section>
        <h2>Introduction</h2>
        <p>Welcome to Closet Culture. This privacy policy explains how we collect, use, and protect your personal information when you interact with our website.</p>
    </section>

    <section>
        <h2>Information We Collect</h2>
        <p>We may collect the following information from you:
            <ul>
                <li>Personal information (name, email address, etc.)</li>
                <li>Website usage data</li>
                <li>Any information you voluntarily provide via forms</li>
            </ul>
        </p>
    </section>

    <section>
        <h2>How We Use Your Information</h2>
        <p>We use your information to:
            <ul>
                <li>Improve your experience on our website</li>
                <li>Provide services and support</li>
                <li>Communicate updates and promotions</li>
            </ul>
        </p>
    </section>

    <section>
        <h2>Data Protection</h2>
        <p>We prioritize protecting your data by using secure servers and regularly updating our security protocols.</p>
    </section>

    <section>
        <h2>Third-Party Sharing</h2>
        <p>We do not sell or rent your information to third parties. However, we may share information with service providers necessary for running our business.</p>
    </section>

    <section>
        <h2>Your Rights</h2>
        <p>You have the right to access, correct, or delete your personal information. Contact us at support@closetculture.net for any data-related requests.</p>
    </section>

        </main>
    <footer>
        <p>&copy; 2025 Closet Culture. All rights reserved.</p>
        <nav>
            <ul>
                <li><a href="privacypolicy.php">Privacy Policy</a></li>
                <li><a href="terms.php">Terms & Conditions</a></li>
                <li><a href="contactus.php">Contact Us</a></li>
            </ul>
        </nav>
    </footer>
</div>
</body>
</html>
