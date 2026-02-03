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
    <title>Styling Services | Closet Culture</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Times+New+Roman&display=swap" rel="stylesheet">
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
    main {
        padding: 20px;
    }


    .service-item {
        display: flex;
        margin-bottom: 30px;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 20px;
        background-color: #FCE4E4;
    }

    .service-image {
        flex: 1;
        margin-right: 20px;
    }

    .service-image img {
        width: 80%;
        height: 80%;
        border-radius: 8px;
    }

    .service-description {
        flex: 2;
    }

    .service-description h2 {
        font-size: 24px;
        color: #333;
    }

    .service-description ul {
        list-style: disc inside;
        margin: 10px 0;
    }

    .cta-btn {
        display: inline-block;
        background-color: #800707;
        color: white;
        padding: 10px 10px;
        text-decoration: none;
        font-weight: bold;
        border-radius: 5px;
        transition: background-color 0.3s;
    }

    .cta-btn:hover {
        background-color: #fff;
    }

     
</style>
</head>
<body>
<main>
   
    <!-- Virtual Styling and Fashion Consulting Section -->
    <section class="service-item">
        <div class="service-image">
            <img src="uploads/stylingpic.png" alt="Virtual Styling">
        </div>
        <div class="service-description">
            <h2>MarketPlace</h2>
            <p>Our marketplace connects buyers and sellers. Whether you’re looking to sell your creations and items or shopping for clothing, handmade accessories, our platform is here to support you.</p>
            <a href="marketplace.php" class="cta-btn">Visit</a>
        </div>
    </section>
    
    <!-- Brands Directory and Promotion Section -->
    <section class="service-item">
        <div class="service-image">
            <img src="uploads/brandtag.png" alt="Brands Directory">
        </div>
        <div class="service-description">
            <h2>Brands Directory & Promotion</h2>
            <p>Discover the best local Kenyan brands and get insights about their products through our curated Brands Directory.</p>
            <p><strong>What We Offer:</strong></p>
            <ul>
                <li>Brand profiles with website, logo, and social links</li>
                <li>Search and filter system for easy browsing</li>
                <li>Submit your brand to get listed in our directory</li>
            </ul>
         
            <a href="brands.php" class="cta-btn">Explore the Brands Directory</a>
        </div>
    </section>
    
    <!-- Educational Fashion Content Section -->
    <section class="service-item">
        <div class="service-image">
            <img src="uploads/postblog.png" alt="Educational Content">
        </div>
        <div class="service-description">
            <h2>Educational Fashion Content</h2>
            <p>Learn about fashion trends, styling tips, and identifying fake stores through our weekly blog posts and exclusive guides.</p>
            <p><strong>What We Offer:</strong></p>
            <ul>
                <li>Weekly blog posts on the latest fashion trends</li>
                <li>Style guides and fashion tips to enhance your look</li>
                <li>Educational content on sustainable fashion practices</li>
            </ul>
            <a href="blog.php" class="cta-btn">Visit the Blog</a>
        </div>
    </section>
</main>
</body>
<?php include 'footer.php'; ?>
</html>
