<?php
session_start();
// Database connection
include 'db.php';
include 'header.php';

// Get blog post ID
if (!isset($_GET['id'])) {
    header('Location: blog.php');
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM posts WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    header('Location: blog.php');
    exit;
}

$post = $result->fetch_assoc();

// Get related posts from same category
$related_sql = "SELECT * FROM posts WHERE category = '" . mysqli_real_escape_string($conn, $post['category']) . "' AND id != $id ORDER BY created_at DESC LIMIT 3";
$related_result = $conn->query($related_sql);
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
    <title><?php echo htmlspecialchars($post['title']); ?> - Closet Culture</title>
    <meta name="description" content="<?php echo htmlspecialchars(substr($post['excerpt'], 0, 160)); ?>">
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

        /* Blog Post Header */
        .post-header {
            background: linear-gradient(135deg, #800707 0%, #650505 100%);
            color: white;
            padding: 3rem 2rem;
            text-align: center;
        }

        .post-category {
            display: inline-block;
            background-color: rgba(255, 255, 255, 0.2);
            padding: 0.5rem 1.5rem;
            border-radius: 20px;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            font-weight: bold;
        }

        .post-title {
            font-family: 'Times New Roman', serif;
            font-size: 2.5rem;
            margin: 1rem auto;
            max-width: 900px;
            font-weight: bold;
            line-height: 1.3;
        }

        .post-meta {
            font-size: 1rem;
            opacity: 0.9;
            margin-top: 1rem;
        }

        /* Post Content Container */
        .post-container {
            max-width: 900px;
            margin: -2rem auto 3rem;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .post-image {
            width: 100%;
            height: 500px;
            object-fit: cover;
        }

        .post-content {
            padding: 3rem;
        }

        .post-excerpt {
            font-size: 1.2rem;
            color: #666;
            font-style: italic;
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 2px solid #f0f0f0;
            line-height: 1.8;
        }

        .post-body {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #444;
        }

        .post-body p {
            margin-bottom: 1.5rem;
        }

        .post-body h2,
        .post-body h3 {
            color: #800707;
            margin-top: 2rem;
            margin-bottom: 1rem;
        }

        .post-body img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            margin: 2rem 0;
        }

        .post-body ul,
        .post-body ol {
            margin: 1.5rem 0;
            padding-left: 2rem;
        }

        .post-body li {
            margin-bottom: 0.5rem;
        }

        /* Share Section */
        .share-section {
            background-color: #f9f9f9;
            padding: 2rem;
            margin: 3rem 0;
            border-radius: 10px;
            text-align: center;
        }

        .share-section h3 {
            color: #800707;
            margin-bottom: 1rem;
        }

        .share-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .share-btn {
            padding: 0.8rem 1.5rem;
            background-color: #800707;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .share-btn:hover {
            background-color: #650505;
        }

        /* Related Posts */
        .related-posts {
            background-color: #f9f9f9;
            padding: 3rem 2rem;
            margin-top: 4rem;
        }

        .related-posts h2 {
            text-align: center;
            color: #800707;
            font-family: 'Times New Roman', serif;
            font-size: 2rem;
            margin-bottom: 2rem;
        }

        .related-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .related-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            cursor: pointer;
        }

        .related-card:hover {
            transform: translateY(-5px);
        }

        .related-card-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .related-card-content {
            padding: 1.5rem;
        }

        .related-card-title {
            color: #800707;
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .related-card-excerpt {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        /* Back Button */
        .back-button {
            display: inline-block;
            margin: 2rem 0;
            padding: 0.8rem 1.5rem;
            background-color: #800707;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .back-button:hover {
            background-color: #650505;
        }

        /* Footer */
        footer {
            background-color: #800707;
            color: #fff;
            padding: 30px 20px;
            text-align: center;
            font-family: 'Times New Roman', sans-serif;
            margin-top: 4rem;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .post-title {
                font-size: 2rem;
            }

            .post-content {
                padding: 2rem 1.5rem;
            }

            .post-image {
                height: 300px;
            }

            .footer-content {
                flex-direction: column;
                text-align: left;
            }
        }
    </style>
</head>

<body>
    <!-- Post Header -->
    <div class="post-header">
        <span class="post-category"><?php echo htmlspecialchars($post['category']); ?></span>
        <h1 class="post-title"><?php echo htmlspecialchars($post['title']); ?></h1>
        <div class="post-meta">
            Published on <?php echo date('F d, Y', strtotime($post['created_at'])); ?>
        </div>
    </div>

    <!-- Post Content -->
    <div class="post-container">
        <?php if ($post['image']): ?>
            <img src="blogimages/<?php echo htmlspecialchars($post['image']); ?>" 
                 alt="<?php echo htmlspecialchars($post['title']); ?>" 
                 class="post-image">
        <?php endif; ?>

        <div class="post-content">
            <a href="blog.php" class="back-button">← Back to Blog</a>

            <div class="post-excerpt">
                <?php echo htmlspecialchars($post['excerpt']); ?>
            </div>

            <div class="post-body">
                <?php echo $post['content']; ?>
            </div>

            <!-- Share Section -->
            <div class="share-section">
                <h3>Share This Post</h3>
                <div class="share-buttons">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" 
                       target="_blank" class="share-btn">Share on Facebook</a>
                    <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&text=<?php echo urlencode($post['title']); ?>" 
                       target="_blank" class="share-btn">Share on Twitter</a>
                    <a href="https://www.pinterest.com/pin/create/button/?url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&description=<?php echo urlencode($post['title']); ?>" 
                       target="_blank" class="share-btn">Share on Pinterest</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Posts -->
    <?php if ($related_result->num_rows > 0): ?>
        <div class="related-posts">
            <h2>Related Posts</h2>
            <div class="related-grid">
                <?php while ($related = $related_result->fetch_assoc()): ?>
                    <div class="related-card" onclick="window.location.href='view_blog.php?id=<?php echo $related['id']; ?>'">
                        <?php if ($related['image']): ?>
                            <img src="blogimages/<?php echo htmlspecialchars($related['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($related['title']); ?>" 
                                 class="related-card-image">
                        <?php else: ?>
                            <div class="related-card-image" style="background: linear-gradient(135deg, #800707 0%, #650505 100%);"></div>
                        <?php endif; ?>
                        <div class="related-card-content">
                            <h3 class="related-card-title"><?php echo htmlspecialchars($related['title']); ?></h3>
                            <p class="related-card-excerpt">
                                <?php echo htmlspecialchars(substr($related['excerpt'], 0, 100)) . '...'; ?>
                            </p>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    <?php endif; ?>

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

    <?php $conn->close(); ?>
</body>
</html>