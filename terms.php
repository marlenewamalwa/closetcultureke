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
    <title>Terms and Conditions - Closet Culture</title>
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
            margin-top: 20px;
        }

        section p {
            margin: 10px 0;
        }
        ul {
            margin: 10px 20px;
        }
    </style>
</head>
<body>
<main>
<div class="container">
    <section>
        <h2>Introduction</h2>
        <p>Welcome to Closet Culture. These terms and conditions outline the rules and regulations for using our website. By accessing this site, you accept these terms in full. If you disagree, please do not use our website.</p>
    </section>

    <section>
        <h2>Use of Website</h2>
        <p>By using our website, you agree to:
            <ul>
                <li>Use the website only for lawful purposes.</li>
                <li>Not reproduce, duplicate, or copy material from our site without prior consent.</li>
                <li>Respect our intellectual property rights.</li>
            </ul>
        </p>
    </section>

    <section>
        <h2>Intellectual Property</h2>
        <p>All content on this website, including text, graphics, logos, and images, is the property of Closet Culture or its content suppliers. Unauthorized use or duplication is prohibited.</p>
    </section>

    <section>
        <h2>Limitations of Liability</h2>
        <p>Closet Culture will not be held liable for any damages arising out of your use of our website or inability to use the website. We do not guarantee the accuracy or completeness of the content provided.</p>
    </section>

    <section>
        <h2>Third-Party Links</h2>
        <p>Our website may contain links to third-party websites for your convenience. Closet Culture does not endorse or take responsibility for the content on these external sites.</p>
    </section>

    <section>
        <h2>Governing Law</h2>
        <p>These terms and conditions are governed by the laws of Kenya. Any disputes arising from the use of our website will be resolved under Kenyan jurisdiction.</p>
    </section>

    <section>
        <h2>Changes to Terms</h2>
        <p>We reserve the right to modify these terms and conditions at any time. Any updates will be posted on this page, and it is your responsibility to review the terms regularly.</p>
    </section>
    </main>
   
</div>

</body>
<?php include 'footer.php'; ?>
</html>
