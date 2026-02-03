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
     <link href='https://fonts.googleapis.com/css?family=Agbalumo' rel='stylesheet'>
    <link rel="icon" type="image/png" href="images/favv.png">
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

/* Main Section Styles */
main {
    padding: 40px 20px;
}

h1 {
    font-size: 36px;
    color: #800707;
    text-align: center;
}

.about-us .container {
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

    </style>
</head>
<body>

    <main>
        <section class="about-us">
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
<?php include 'footer.php'; ?>
</html>
