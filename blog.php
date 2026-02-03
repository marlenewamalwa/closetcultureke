<?php
// Database connection
include 'db.php';
include 'header.php';

// Pagination setup
$posts_per_page = 6;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $posts_per_page;

// Get filter category
$category_filter = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';

// Build query
$where_clause = $category_filter ? "WHERE category = '$category_filter'" : "";
$sql = "SELECT * FROM posts $where_clause ORDER BY created_at DESC LIMIT $posts_per_page OFFSET $offset";
$result = $conn->query($sql);

// Get total posts for pagination
$total_sql = "SELECT COUNT(*) as total FROM posts $where_clause";
$total_result = $conn->query($total_sql);
$total_posts = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_posts / $posts_per_page);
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
    <title>Blog - Closet Culture</title>
    <meta name="description" content="Discover the latest in Kenyan fashion, styling tips, brand interviews, and fashion trends on the Closet Culture blog.">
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
        /* Filter Section */
        .filter-section {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
            text-align: center;
        }

        .filter-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 0.8rem 1.5rem;
            background-color: white;
            color: #800707;
            border: 2px solid #800707;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background-color: #800707;
            color: white;
        }

        /* Blog Grid */
        .blog-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .blog-card {
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }

        .blog-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(128, 7, 7, 0.2);
        }

        .blog-card-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            background-color: #f0f0f0;
        }

        .blog-card-content {
            padding: 1.5rem;
        }

        .blog-category {
            display: inline-block;
            background-color: #800707;
            color: white;
            padding: 0.3rem 1rem;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }

        .blog-card-title {
            font-family: 'Times New Roman', serif;
            font-size: 1.5rem;
            color: #800707;
            margin: 0.5rem 0;
            font-weight: bold;
            line-height: 1.4;
        }

        .blog-card-excerpt {
            color: #666;
            font-size: 1rem;
            line-height: 1.6;
            margin: 1rem 0;
        }

        .blog-card-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #eee;
        }

        .blog-date {
            color: #999;
            font-size: 0.9rem;
        }

        .read-more {
            color: #800707;
            font-weight: bold;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .read-more:hover {
            color: #650505;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin: 3rem 0;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            padding: 0.8rem 1.2rem;
            background-color: white;
            color: #800707;
            border: 2px solid #800707;
            border-radius: 5px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .pagination a:hover {
            background-color: #800707;
            color: white;
        }

        .pagination .active {
            background-color: #800707;
            color: white;
        }

        .pagination .disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-state h2 {
            color: #800707;
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .empty-state p {
            color: #666;
            font-size: 1.1rem;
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
            .blog-hero h1 {
                font-size: 2rem;
            }

            .blog-grid {
                grid-template-columns: 1fr;
            }

            .filter-buttons {
                flex-direction: column;
            }

            .footer-content {
                flex-direction: column;
                text-align: left;
            }
        }
    </style>
</head>

<body>
    <!-- Filter Section -->
    <div class="filter-section">
        <div class="filter-buttons">
            <a href="blog.php" class="filter-btn <?php echo !$category_filter ? 'active' : ''; ?>">All Posts</a>
            <a href="blog.php?category=Post" class="filter-btn <?php echo $category_filter === 'Post' ? 'active' : ''; ?>">Fashion Posts</a>
            <a href="blog.php?category=Interview" class="filter-btn <?php echo $category_filter === 'Interview' ? 'active' : ''; ?>">Interviews</a>
        </div>
    </div>

    <!-- Blog Grid -->
    <div class="blog-container">
        <?php if ($result->num_rows > 0): ?>
            <div class="blog-grid">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="blog-card" onclick="window.location.href='view_blog.php?id=<?php echo $row['id']; ?>'">
                        <?php if ($row['image']): ?>
                            <img src="blogimages/<?php echo htmlspecialchars($row['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($row['title']); ?>" 
                                 class="blog-card-image">
                        <?php else: ?>
                            <div class="blog-card-image" style="background: linear-gradient(135deg, #800707 0%, #650505 100%);"></div>
                        <?php endif; ?>
                        
                        <div class="blog-card-content">
                            <span class="blog-category"><?php echo htmlspecialchars($row['category']); ?></span>
                            <h2 class="blog-card-title"><?php echo htmlspecialchars($row['title']); ?></h2>
                            <p class="blog-card-excerpt">
                                <?php echo htmlspecialchars(substr($row['excerpt'], 0, 150)) . (strlen($row['excerpt']) > 150 ? '...' : ''); ?>
                            </p>
                            <div class="blog-card-meta">
                                <span class="blog-date">
                                    <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                                </span>
                                <a href="view_blog.php?id=<?php echo $row['id']; ?>" class="read-more">Read More →</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?><?php echo $category_filter ? '&category=' . $category_filter : ''; ?>">← Previous</a>
                    <?php else: ?>
                        <span class="disabled">← Previous</span>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <?php if ($i == $page): ?>
                            <span class="active"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?page=<?php echo $i; ?><?php echo $category_filter ? '&category=' . $category_filter : ''; ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?php echo $page + 1; ?><?php echo $category_filter ? '&category=' . $category_filter : ''; ?>">Next →</a>
                    <?php else: ?>
                        <span class="disabled">Next →</span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="empty-state">
                <h2>No Blog Posts Yet</h2>
                <p>Check back soon for exciting fashion content, styling tips, and brand stories!</p>
            </div>
        <?php endif; ?>
    </div>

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