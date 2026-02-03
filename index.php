<?php
// Start the session
session_start();
// Include the database connection
include 'db.php'; // Make sure to adjust the path if needed

//fetch brands by category 
$category_query = "SELECT * FROM brands ORDER BY id DESC LIMIT 6";
$brands = mysqli_query($conn, $category_query);
 
// Fetch Testimonials
$testimonial_query = "SELECT * FROM testimonials LIMIT 3";
$testimonials = mysqli_query($conn, $testimonial_query);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $suggestion = trim($_POST['suggestion']);

    if (!empty($suggestion)) {
        $stmt = $conn->prepare("INSERT INTO suggestions (content) VALUES (?)");
        $stmt->bind_param("s", $suggestion);

        if ($stmt->execute()) {
            echo "Suggestion submitted successfully!";
        } else {
            echo "Error submitting suggestion.";
        }

        $stmt->close();
    } else {
        echo "Please enter a suggestion.";
    }
}
include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4223257272637019"
     crossorigin="anonymous"></script>
    <meta name="p:domain_verify" content="ca7c6eeb7be6989a6315a2c99704c008"/>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Times+New+Roman&display=swap" rel="stylesheet">
     <link href='https://fonts.googleapis.com/css?family=Agbalumo' rel='stylesheet'>
    <link rel="icon" type="image/png" href="images/favv.png">
    <title>Closet Culture - Home</title>
    <script async defer src="https://assets.pinterest.com/js/pinit.js"></script>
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

        /* Hero Section - Editorial Magazine Style */
        .hero {
            position: relative;
            min-height: 92vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: 
                url('images/closet-hero.jpg') no-repeat center center/cover;
            text-align: center;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                repeating-linear-gradient(
                    0deg,
                    transparent,
                    transparent 2px,
                    rgba(255, 255, 255, 0.03) 2px,
                    rgba(255, 255, 255, 0.03) 4px
                );
            pointer-events: none;
            animation: grain 8s steps(10) infinite;
        }
        
        
        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 900px;
            margin: 0 auto;
            padding: 3rem;
            animation: fadeInUp 1s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .hero-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 900;
            letter-spacing: -0.02em;
            line-height: 1.1;
            margin-bottom: 2.5rem;
            color: white;
            text-shadow: 0 4px 30px rgba(0,0,0,0.5);
            animation: fadeInUp 1s ease-out 0.2s both;
        }
        
        .btn {
            display: inline-block;
            background: white;
            color: var(--burgundy);
            font-family: 'DM Sans', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            padding: 1.2rem 2.8rem;
            margin: 0.6rem;
            border-radius: 50px;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: var(--shadow-medium);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 1s ease-out 0.4s both;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        
        .btn:hover::before {
            left: 100%;
        }
        
        .btn:hover {
            background: var(--cream);
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 12px 35px rgba(0,0,0,0.3);
        }
 .popular-brands {
    text-align: center;
    padding: 4rem 2rem;
    background: linear-gradient(180deg, #fff5f5 0%, #fce4e4 100%);
    }
.popular-brands h2 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 700;
    color: var(--burgundy);
    margin-bottom: 1rem;
    letter-spacing: -0.02em;
}
/* The track that holds the slides */
.brands-list {
    display: flex;
    overflow-x: auto;         /* Allows horizontal scrolling */
    scroll-snap-type: x mandatory; /* Forces "snapping" effect */
    gap: 20px;                /* Space between slides */
    padding: 20px 0;
    scrollbar-width: none;    /* Hides scrollbar on Firefox */
}

.brands-list::-webkit-scrollbar {
    display: none;            /* Hides scrollbar on Chrome/Safari */
}

/* Individual Slide Styling */
.brand-item {
    flex: 0 0 200px;          /* This sets the "small" slide width */
    scroll-snap-align: center; /* Ensures the slide snaps to center */
    text-align: center;
    background: #f9f9f9;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.brand-item img {
    max-width: 100%;
    height: 200px;
    display: block;
    margin: 0 auto 10px;
}
.brandbtn {
    display: inline-block;
    margin-top: 20px;
    background-color: white;
    color: var(--burgundy);
    padding: 12px 24px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
    transition: background-color 0.3s, transform 0.3s;
}
.btn:hover {
            background: var(--cream);
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 12px 35px rgba(0,0,0,0.3);
        }
.view-all-btn {
    display: inline-block;
    margin-top: 20px;
    background-color: var(--burgundy);
    color: white;
    padding: 12px 24px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
    transition: background-color 0.3s, transform 0.3s;
}

        /* CTA Section - Bold Statement */
        .cta-container {
            background: linear-gradient(135deg, var(--burgundy) 0%, var(--burgundy-dark) 100%);
            padding: 5rem 3rem;
            border-radius: 30px;
            box-shadow: var(--shadow-hard);
            max-width: 900px;
            margin: 4rem auto;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .cta-container::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotateBg 20s linear infinite;
        }
        
        @keyframes rotateBg {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .cta-heading {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            font-weight: 700;
            margin-bottom: 1rem;
            color: #fff;
            position: relative;
            z-index: 1;
        }
        
        .cta-text {
            font-size: 1.15rem;
            color: rgba(255, 255, 255, 0.95);
            margin-bottom: 2.5rem;
            line-height: 1.6;
            position: relative;
            z-index: 1;
        }
        
        .cta-button {
            background: white;
            color: var(--burgundy);
            font-size: 1.1rem;
            font-weight: 700;
            padding: 1.2rem 3rem;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            z-index: 1;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        
        .cta-button:hover {
            background: var(--cream);
            transform: translateY(-4px) scale(1.05);
            box-shadow: 0 12px 35px rgba(0,0,0,0.3);
        }

        /* Lookbook Section - Gallery Feel */
        .lookbook-section {
            text-align: center;
            padding: 5rem 2rem;
            background: linear-gradient(180deg, white 0%, var(--cream) 100%);
        }
        
        .lookbook-section h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 700;
            color: var(--burgundy);
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
        }
        
        .lookbook-section p {
            font-size: 1.15rem;
            color: #666;
            max-width: 600px;
            margin: 0 auto 3rem;
            line-height: 1.7;
        }
        
        .pinterest-widget {
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            border-radius: 20px;
            box-shadow: var(--shadow-medium);
        }

        /* Suggestion Box - Friendly & Inviting */
        .suggestion-box {
            width: 90%;
            max-width: 700px;
            background: linear-gradient(135deg, var(--cream-dark) 0%, #fff5f5 100%);
            padding: 3rem 2rem;
            border-radius: 25px;
            box-shadow: var(--shadow-medium);
            margin: 4rem auto;
            text-align: center;
            border: 2px solid rgba(128, 7, 7, 0.1);
        }
        
        .suggestion-box h2 {
            font-family: 'Playfair Display', serif;
            color: var(--burgundy);
            margin-bottom: 1.5rem;
            font-size: 2rem;
            font-weight: 700;
        }
        
        .suggestion-box textarea {
            width: 100%;
            height: 120px;
            border: 2px solid var(--burgundy);
            border-radius: 15px;
            padding: 1.2rem;
            font-size: 1rem;
            font-family: 'DM Sans', sans-serif;
            transition: all 0.3s;
            resize: vertical;
        }
        
        .suggestion-box textarea:focus {
            outline: none;
            border-color: var(--burgundy-light);
            box-shadow: 0 0 0 4px rgba(128, 7, 7, 0.1);
        }
        
        .suggestion-box .btn {
            margin-top: 1.5rem;
            background-color: var(--burgundy);
            color: white;
            padding: 1.1rem 2.5rem;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 700;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            border: none;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .suggestion-box .btn:hover {
            background-color: var(--burgundy-dark);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(128, 7, 7, 0.3);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero {
                min-height: 80vh;
            }
            
            .hero-content {
                padding: 2rem 1.5rem;
            }
            
            .btn {
                padding: 1rem 2rem;
                font-size: 0.9rem;
                margin: 0.4rem;
            }
            
            .shop-by-category,
            .latest-section,
            .lookbook-section {
                padding: 3rem 1rem;
            }
            
            .category-card {
                min-width: 180px;
            }
            
            .product-list {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 1.5rem;
            }
            
            .cta-container {
                padding: 3rem 2rem;
                margin: 2rem 1rem;
                border-radius: 20px;
            }
            
            .suggestion-box {
                padding: 2rem 1.5rem;
                margin: 2rem 1rem;
            }
        }
        
        @media (max-width: 480px) {
            .category-card {
                min-width: 150px;
            }
            
            .category-card img {
                height: 120px;
            }
            
            .product-card img {
                height: 250px;
            }
        }
    </style>
</head>
<body>

    <section class="hero">
    <div class="hero-content">
        <h1>Connect Through Style</h1>
        <a href="brands.php" class="btn">Discover Kenyan Brands</a>
</section>
 <section class="popular-brands">
    <h2>Popular Brands</h2>
    <div class="brands-list">
        <?php while ($brand = $brands->fetch_assoc()): ?>
            <div class="brand-item">
                <?php echo "<img src='uploads/logos/" . htmlspecialchars($brand['logo']) . "' alt='Brand Logo'>"; ?>
                <h3><?php echo htmlspecialchars($brand['name']); ?></h3>
                <?php echo "<a href='brand-detail.php?id=" . htmlspecialchars($brand['id']) . "' class='brandbtn'>View Details</a>"; ?>
            </div>
        <?php endwhile; ?>
    </div>
    <div>
        <a href="brands.php" class="view-all-btn">View All Brands</a>
    </div>
</section>

       <section>
<div class="cta-container">
        <div class="cta-heading">Put Your Brand in the Spotlight!</div>
        <div class="cta-text">Join Closet Culture's directory and showcase your brand to fashion lovers.</div>
        <a href="addbrand.php" class="cta-button">Add Your Brand</a>
    </div>
       </section>
    

<section class="lookbook-section">
            <h1>Our Pinterest Lookbook</h1>
            <p>Explore our curated fashion inspirations directly from Pinterest. Stay inspired!</p>
            <div class="pinterest-widget">
                <a data-pin-do="embedBoard" data-pin-board-width="800" data-pin-scale-height="200"
                   data-pin-scale-width="80" href="https://www.pinterest.com/ClosetCulture/lookbook/">
                </a>
            </div>
        </section>

 <div class="suggestion-box">
    <h2>Have a Suggestion?</h2>
    <form action="submit_suggestion.php" method="POST">
        <textarea name="suggestion" placeholder="Write your suggestion or feedback here..." required></textarea>
        <button type="submit" class="btn">Submit</button>
    </form>
</div>
</body>
<?php include 'footer.php'; ?>
</html>