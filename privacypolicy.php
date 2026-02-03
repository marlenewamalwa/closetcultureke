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
     <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Times+New+Roman&display=swap" rel="stylesheet">
     <link href='https://fonts.googleapis.com/css?family=Agbalumo' rel='stylesheet'>
    <link rel="icon" type="image/png" href="images/favv.png">
    <title>Privacy Policy - Closet Culture</title>
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&family=DM+Sans:wght@400;500;700&display=swap');
        
        :root {
            --burgundy: #800707;
            --burgundy-dark: #5a0505;
            --burgundy-light: #a30909;
            --cream: #fef8f4;
            --cream-dark: #fce4e4;
            --soft-pink: #ffd4d4;
            --charcoal: #2a2a2a;
            --shadow-soft: 0 4px 20px rgba(128, 7, 7, 0.08);
            --shadow-medium: 0 8px 30px rgba(128, 7, 7, 0.15);
            --shadow-hard: 0 12px 40px rgba(128, 7, 7, 0.25);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Times New Roman', serif;
            background: var(--cream);
            color: var(--charcoal);
            overflow-x: hidden;
        }

        h1, h2, h3 {
            color: #800707;
            text-align: center;

        }
        a {
            color: #800707;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        /* Container */
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #FCE4E4;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        /* Sections */
        section {
            margin-bottom: 20px;
        }

        section p {
            line-height: 1.6;
            margin-top: 10px;
        }
        section ul {
            list-style-type: disc;
            margin-left: 20px;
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
  
</div>
</body>
<?php include 'footer.php'; ?>
</html>
