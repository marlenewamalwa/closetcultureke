<?php
// Start the session
session_start();
// Include the database connection
include 'db.php'; // Make sure to adjust the path if needed
// Fetch latest 4 active products
$product_sql = "SELECT 
            products.id, 
            products.name, 
            products.price, 
            products.image_path, 
            products.product_condition, 
            products.status, 
            users.username AS seller_name 
        FROM products 
        JOIN users ON products.seller_id = users.id 
        WHERE products.status = 'available' AND users.id != 1 
        ORDER BY products.id DESC 
        LIMIT 4";

$product_result = $conn->query($product_sql);
if (!$product_result) {
    die("Query failed: " . $conn->error);
}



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
            font-family: 'Roboto', sans-serif;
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
                linear-gradient(135deg, rgba(128, 7, 7, 0.88) 0%, rgba(90, 5, 5, 0.75) 100%),
                url('https://images.unsplash.com/photo-1512436991641-6745cdb1723f?fit=crop&w=1350&q=80') center center/cover no-repeat;
            color: #fff;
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
        
        @keyframes grain {
            0%, 100% { transform: translate(0, 0); }
            10% { transform: translate(-5%, -10%); }
            20% { transform: translate(-15%, 5%); }
            30% { transform: translate(7%, -25%); }
            40% { transform: translate(-5%, 25%); }
            50% { transform: translate(-15%, 10%); }
            60% { transform: translate(15%, 0%); }
            70% { transform: translate(0%, 15%); }
            80% { transform: translate(3%, 25%); }
            90% { transform: translate(-10%, 10%); }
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

        /* Category Section - Dynamic Card Grid */
        .shop-by-category {
            padding: 5rem 2rem;
            background: linear-gradient(180deg, var(--cream) 0%, white 100%);
            position: relative;
        }
        
        .shop-by-category h2 {
            font-family: 'Playfair Display', serif;
            text-align: center;
            margin-bottom: 3rem;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 700;
            color: var(--burgundy);
            letter-spacing: -0.02em;
            position: relative;
            display: inline-block;
            left: 50%;
            transform: translateX(-50%);
        }
        
        .shop-by-category h2::after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: var(--burgundy);
            border-radius: 2px;
        }
        
        .slider-container {
            position: relative;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .category-slider {
            display: flex;
            gap: 1.5rem;
            overflow-x: auto;
            scroll-behavior: smooth;
            padding: 1rem 0.5rem 2rem;
            scrollbar-width: thin;
            scrollbar-color: var(--burgundy) var(--cream-dark);
        }
        
        .category-slider::-webkit-scrollbar {
            height: 8px;
        }
        
        .category-slider::-webkit-scrollbar-track {
            background: var(--cream-dark);
            border-radius: 10px;
        }
        
        .category-slider::-webkit-scrollbar-thumb {
            background: var(--burgundy);
            border-radius: 10px;
        }
        
        .category-card {
            min-width: 220px;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-soft);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            color: var(--charcoal);
            position: relative;
        }
        
        .category-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(128, 7, 7, 0) 0%, rgba(128, 7, 7, 0.15) 100%);
            opacity: 0;
            transition: opacity 0.4s;
            z-index: 1;
        }
        
        .category-card:hover::before {
            opacity: 1;
        }
        
        .category-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: var(--shadow-hard);
        }
        
        .category-card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .category-card:hover img {
            transform: scale(1.1);
        }
        
        .category-card span {
            display: block;
            padding: 1.2rem;
            font-weight: 600;
            font-size: 1.05rem;
            text-align: center;
            position: relative;
            z-index: 2;
            transition: color 0.3s;
        }
        
        .category-card:hover span {
            color: var(--burgundy);
        }

        /* Latest Section - Masonry-inspired Grid */
        .latest-section {
            background: white;
            padding: 5rem 2rem;
            position: relative;
        }
        
        .latest-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--burgundy), transparent);
        }
        
        .latest-section h2 {
            font-family: 'Playfair Display', serif;
            text-align: center;
            margin-bottom: 3.5rem;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 700;
            color: var(--burgundy);
            letter-spacing: -0.02em;
        }
        
        .product-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-soft);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(128, 7, 7, 0.08);
            animation: fadeInScale 0.6s ease-out both;
        }
        
        .product-card:nth-child(1) { animation-delay: 0.1s; }
        .product-card:nth-child(2) { animation-delay: 0.2s; }
        .product-card:nth-child(3) { animation-delay: 0.3s; }
        .product-card:nth-child(4) { animation-delay: 0.4s; }
        
        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .product-card:hover {
            transform: translateY(-12px);
            box-shadow: var(--shadow-hard);
            border-color: var(--burgundy);
        }
        
        .product-card img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .product-card:hover img {
            transform: scale(1.08);
        }
        
        .product-card > div {
            padding: 1.8rem;
        }
        
        .product-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--charcoal);
        }
        
        .product-card p {
            margin: 0.5rem 0;
            color: #666;
            font-size: 0.95rem;
            line-height: 1.6;
        }
        
        .product-card p strong {
            color: var(--burgundy);
            font-weight: 600;
        }
        
        .product-btn {
            display: inline-block;
            background: var(--burgundy);
            color: white;
            text-align: center;
            padding: 0.9rem 1.8rem;
            border-radius: 50px;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 600;
            margin-top: 1.2rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .product-btn:hover {
            background: var(--burgundy-dark);
            transform: translateX(4px);
            box-shadow: -4px 4px 12px rgba(128, 7, 7, 0.3);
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
            padding: 3rem;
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
        <a href="/addproduct" class="btn">Discover Kenyan Brands</a>
        <a href="/sellguide" class="btn">Sell Items</a>
    </div>
</section>

<section class="shop-by-category">
  <h2>Shop by Category</h2>
  <div class="slider-container">
    
    <div class="category-slider" id="categorySlider">
    <?php
      require 'db.php'; // Include database connection

      // Fetch categories
      $category_sql = "SELECT * FROM product_categories";
$category_result = $conn->query($category_sql);

     if ($category_result && $category_result->num_rows > 0) {
          while ($row = $category_result->fetch_assoc()) {
              $image = !empty($row['image_path']) ? $row['image_path'] : 'uploads/icon.jpg';
              echo '<a href="marketplace.php?category=' . $row['id'] . '" class="category-card">';
              echo '<img src="' . htmlspecialchars($image) . '" alt="' . htmlspecialchars($row['name']) . '">';
              echo '<span>' . htmlspecialchars($row['name']) . '</span>';
              echo '</a>';
          }
      } else {
          echo "<p>No categories found.</p>";
      }
      $conn->close();
    ?>
    </div>
    
  </div>
   
</section>


<section class="latest-section">
    <h2>Latest on Closet Culture</h2>
    <div class="product-list">
        <?php if ($product_result && $product_result->num_rows > 0): ?>
    <?php while ($row = $product_result->fetch_assoc()): ?>

                <div class="product-card">
                    <img src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                    <div>
                        <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                        <p><strong>Condition:</strong> <?php echo htmlspecialchars($row['product_condition']); ?></p>
                        <p><strong>Price:</strong> Ksh<?php echo number_format($row['price']); ?></p>
                        <p><strong>Seller:</strong> <?php echo htmlspecialchars($row['seller_name']); ?></p>
                        <a href="viewproduct.php?id=<?php echo $row['id']; ?>" class="product-btn">View Product</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No recent products available.</p>
        <?php endif; ?>
    </div>
</section>


       <section>
<div class="cta-container">
        <div class="cta-heading">Put Your Closet in the Spotlight!</div>
        <div class="cta-text">Join Closet Culture's directory and showcase your closet to fashion lovers.</div>
        <a href="addbrand.php" class="cta-button">Add Your Closet</a>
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