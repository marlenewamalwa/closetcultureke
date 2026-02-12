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

// Get featured post (latest post, only on page 1 with no filter)
$featured_post = null;
if ($page === 1 && !$category_filter) {
    $featured_sql = "SELECT * FROM posts ORDER BY created_at DESC LIMIT 1";
    $featured_result = $conn->query($featured_sql);
    if ($featured_result->num_rows > 0) {
        $featured_post = $featured_result->fetch_assoc();
    }
}

// Build query (exclude featured post from grid)
$exclude_clause = ($featured_post && $page === 1 && !$category_filter) ? "id != {$featured_post['id']}" : "";
$where_parts = [];
if ($category_filter) $where_parts[] = "category = '$category_filter'";
if ($exclude_clause) $where_parts[] = $exclude_clause;
$where_clause = count($where_parts) ? "WHERE " . implode(" AND ", $where_parts) : "";

$sql = "SELECT * FROM posts $where_clause ORDER BY created_at DESC LIMIT $posts_per_page OFFSET $offset";
$result = $conn->query($sql);

// Get total posts for pagination
$total_sql = "SELECT COUNT(*) as total FROM posts " . (count($where_parts) ? "WHERE " . implode(" AND ", $where_parts) : "");
$total_result = $conn->query($total_sql);
$total_posts = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_posts / $posts_per_page);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4223257272637019" crossorigin="anonymous"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400;1,600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Times+New+Roman&display=swap" rel="stylesheet">
     <link href='https://fonts.googleapis.com/css?family=Agbalumo' rel='stylesheet'>
    <link rel="icon" type="image/png" href="images/favv.png">
    <title>Blog — Closet Culture</title>
    <meta name="description" content="Discover the latest in Kenyan fashion, styling tips, brand interviews, and fashion trends on the Closet Culture blog.">
    <style>
        :root {
            --burgundy:       #800707;
            --burgundy-dark:  #5a0505;
            --burgundy-light: #a30909;
            --burgundy-mist:  rgba(128,7,7,0.07);
            --cream:          #fef8f4;
            --cream-dark:     #fce4e4;
            --soft-pink:      #ffd4d4;
            --charcoal:       #2a2a2a;
            --muted:          #7a6a6a;
            --white:          #ffffff;
            --card-radius:    18px;
            --transition:     all 0.35s cubic-bezier(0.4,0,0.2,1);
        }

        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--charcoal);
            overflow-x: hidden;
        }

        /* ─── DIVIDER RULE ─── */
        .rule {
            display: flex;
            align-items: center;
            gap: 1.2rem;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        .rule::before, .rule::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--burgundy), transparent);
            opacity: 0.25;
        }
        .rule span {
            font-family: 'Cormorant Garamond', serif;
            font-size: 0.75rem;
            letter-spacing: 0.35em;
            text-transform: uppercase;
            color: var(--burgundy);
            white-space: nowrap;
        }

        /* ─── FEATURED SECTION ─── */
        .featured-section {
            max-width: 1200px;
            margin: 2.5rem auto 0;
            padding: 0 2rem;
            animation: fadeUp 0.7s ease both;
        }

        .section-label {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }
        .section-label .dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--burgundy);
            flex-shrink: 0;
        }
        .section-label span {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.7rem;
            font-weight: 500;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--burgundy);
        }
        .section-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--burgundy);
            opacity: 0.2;
        }

        .featured-card {
            position: relative;
            border-radius: var(--card-radius);
            overflow: hidden;
            cursor: pointer;
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 480px;
            background: var(--charcoal);
            box-shadow: 0 20px 60px rgba(128,7,7,0.18);
            transition: var(--transition);
            text-decoration: none;
            color: inherit;
        }
        .featured-card:hover {
            box-shadow: 0 28px 80px rgba(128,7,7,0.28);
            transform: translateY(-3px);
        }

        .featured-image-wrap {
            position: relative;
            overflow: hidden;
        }
        .featured-image-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.7s cubic-bezier(0.4,0,0.2,1);
        }
        .featured-card:hover .featured-image-wrap img {
            transform: scale(1.04);
        }
        .featured-image-wrap::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(128,7,7,0.12) 0%, transparent 60%);
        }

        .featured-no-image {
            background: linear-gradient(135deg, var(--burgundy-dark) 0%, var(--burgundy) 50%, #c40b0b 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .featured-no-image::before {
            content: 'CC';
            font-family: 'Cormorant Garamond', serif;
            font-size: 6rem;
            font-weight: 700;
            color: rgba(255,255,255,0.1);
            letter-spacing: -0.05em;
        }

        .featured-content {
            padding: 3.5rem;
            background: var(--white);
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }
        .featured-content::before {
            content: '"';
            position: absolute;
            top: 1.5rem;
            right: 2rem;
            font-family: 'Cormorant Garamond', serif;
            font-size: 9rem;
            color: var(--burgundy);
            opacity: 0.06;
            line-height: 1;
        }

        .featured-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--burgundy);
            color: white;
            padding: 0.35rem 1rem;
            border-radius: 50px;
            font-size: 0.72rem;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            width: fit-content;
            margin-bottom: 1.5rem;
        }
        .featured-badge::before {
            content: '★';
            font-size: 0.6rem;
        }

        .featured-category-pill {
            display: inline-block;
            background: var(--cream-dark);
            color: var(--burgundy);
            padding: 0.25rem 0.9rem;
            border-radius: 50px;
            font-size: 0.72rem;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        .featured-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(1.8rem, 2.5vw, 2.6rem);
            font-weight: 700;
            color: var(--charcoal);
            line-height: 1.2;
            margin-bottom: 1.2rem;
        }

        .featured-excerpt {
            font-size: 0.97rem;
            color: var(--muted);
            line-height: 1.75;
            margin-bottom: 2rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .featured-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(128,7,7,0.1);
        }

        .featured-date {
            font-size: 0.82rem;
            color: var(--muted);
            letter-spacing: 0.05em;
        }

        .featured-read-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--burgundy);
            color: white;
            padding: 0.7rem 1.6rem;
            border-radius: 50px;
            font-size: 0.82rem;
            font-weight: 500;
            text-decoration: none;
            transition: var(--transition);
            letter-spacing: 0.05em;
        }
        .featured-read-btn:hover {
            background: var(--burgundy-dark);
            gap: 0.75rem;
        }
        .featured-read-btn svg {
            width: 14px; height: 14px;
            transition: transform 0.3s ease;
        }
        .featured-read-btn:hover svg {
            transform: translateX(3px);
        }

        /* ─── FILTER SECTION ─── */
        .filter-section {
            max-width: 1200px;
            margin: 3rem auto 0;
            padding: 0 2rem;
            animation: fadeUp 0.7s 0.1s ease both;
        }

        .filter-buttons {
            display: flex;
            gap: 0.6rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 0.6rem 1.4rem;
            background: transparent;
            color: var(--burgundy);
            border: 1.5px solid rgba(128,7,7,0.3);
            border-radius: 50px;
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 500;
            letter-spacing: 0.05em;
            transition: var(--transition);
            cursor: pointer;
        }
        .filter-btn:hover {
            border-color: var(--burgundy);
            background: var(--burgundy-mist);
        }
        .filter-btn.active {
            background: var(--burgundy);
            color: white;
            border-color: var(--burgundy);
        }

        /* ─── BLOG GRID ─── */
        .blog-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2.5rem 2rem;
        }

        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .blog-card {
            background: var(--white);
            border-radius: var(--card-radius);
            overflow: hidden;
            box-shadow: 0 2px 16px rgba(128,7,7,0.06);
            transition: var(--transition);
            cursor: pointer;
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(128,7,7,0.06);
            animation: fadeUp 0.6s ease both;
        }
        .blog-card:nth-child(1) { animation-delay: 0.05s; }
        .blog-card:nth-child(2) { animation-delay: 0.1s; }
        .blog-card:nth-child(3) { animation-delay: 0.15s; }
        .blog-card:nth-child(4) { animation-delay: 0.2s; }
        .blog-card:nth-child(5) { animation-delay: 0.25s; }
        .blog-card:nth-child(6) { animation-delay: 0.3s; }

        .blog-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(128,7,7,0.14);
            border-color: rgba(128,7,7,0.12);
        }

        .blog-card-image-wrap {
            position: relative;
            overflow: hidden;
            height: 240px;
            flex-shrink: 0;
        }
        .blog-card-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.6s cubic-bezier(0.4,0,0.2,1);
        }
        .blog-card:hover .blog-card-image {
            transform: scale(1.06);
        }

        .blog-card-image-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--burgundy-dark), var(--burgundy));
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .blog-card-image-placeholder span {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3.5rem;
            font-weight: 700;
            color: rgba(255,255,255,0.15);
        }

        .card-category-overlay {
            position: absolute;
            bottom: 0.9rem;
            left: 0.9rem;
        }
        .blog-category {
            display: inline-block;
            background: rgba(255,255,255,0.92);
            backdrop-filter: blur(8px);
            color: var(--burgundy);
            padding: 0.25rem 0.85rem;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .blog-card-content {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .blog-card-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.45rem;
            font-weight: 700;
            color: var(--charcoal);
            margin-bottom: 0.7rem;
            line-height: 1.3;
            transition: color 0.3s;
        }
        .blog-card:hover .blog-card-title {
            color: var(--burgundy);
        }

        .blog-card-excerpt {
            color: var(--muted);
            font-size: 0.88rem;
            line-height: 1.7;
            flex: 1;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .blog-card-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.25rem;
            padding-top: 1.1rem;
            border-top: 1px solid rgba(128,7,7,0.08);
        }

        .blog-date {
            font-size: 0.78rem;
            color: var(--muted);
            letter-spacing: 0.04em;
        }

        .read-more {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            color: var(--burgundy);
            font-size: 0.82rem;
            font-weight: 500;
            text-decoration: none;
            transition: gap 0.3s ease;
        }
        .read-more:hover { gap: 0.6rem; }
        .read-more::after { content: '→'; }

        /* ─── PAGINATION ─── */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.4rem;
            margin: 2.5rem 0 1rem;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            background: var(--white);
            color: var(--burgundy);
            border: 1.5px solid rgba(128,7,7,0.2);
            border-radius: 10px;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            transition: var(--transition);
        }
        .pagination a.prev-next, .pagination span.prev-next {
            width: auto;
            padding: 0 1.1rem;
            font-size: 0.8rem;
            letter-spacing: 0.05em;
        }
        .pagination a:hover {
            background: var(--burgundy);
            color: white;
            border-color: var(--burgundy);
        }
        .pagination .active {
            background: var(--burgundy);
            color: white;
            border-color: var(--burgundy);
        }
        .pagination .disabled {
            opacity: 0.3;
            cursor: not-allowed;
            pointer-events: none;
        }

        /* ─── EMPTY STATE ─── */
        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
        }
        .empty-state h2 {
            font-family: 'Cormorant Garamond', serif;
            color: var(--burgundy);
            font-size: 2.2rem;
            margin-bottom: 0.8rem;
        }
        .empty-state p {
            color: var(--muted);
            font-size: 1rem;
        }

        /* ─── FOOTER ─── */
        footer {
            background: var(--burgundy-dark);
            color: rgba(255,255,255,0.9);
            padding: 3.5rem 2rem 2rem;
            margin-top: 4rem;
        }
        .footer-content {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr;
            gap: 3rem;
            max-width: 1200px;
            margin: 0 auto 2.5rem;
        }
        .footer-section h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.8rem;
        }
        .footer-section h3 {
            font-size: 0.7rem;
            font-weight: 500;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.5);
            margin-bottom: 1.2rem;
        }
        .footer-section p {
            font-size: 0.9rem;
            line-height: 1.75;
            color: rgba(255,255,255,0.65);
        }
        .footer-section ul { list-style: none; display: flex; flex-direction: column; gap: 0.55rem; }
        .footer-section ul li a {
            text-decoration: none;
            color: rgba(255,255,255,0.65);
            font-size: 0.88rem;
            transition: color 0.25s;
        }
        .footer-section ul li a:hover { color: white; }
        .footer-divider {
            max-width: 1200px;
            margin: 0 auto 1.5rem;
            height: 1px;
            background: rgba(255,255,255,0.12);
        }
        .footer-bottom {
            text-align: center;
            font-size: 0.78rem;
            color: rgba(255,255,255,0.35);
            letter-spacing: 0.05em;
        }

        /* ─── ANIMATIONS ─── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(22px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 900px) {
            .featured-card { grid-template-columns: 1fr; min-height: unset; }
            .featured-image-wrap { height: 280px; }
            .featured-content { padding: 2rem; }
            .footer-content { grid-template-columns: 1fr 1fr; gap: 2rem; }
        }
        @media (max-width: 640px) {
            .blog-grid { grid-template-columns: 1fr; }
            .featured-title { font-size: 1.7rem; }
            .footer-content { grid-template-columns: 1fr; }
            .filter-buttons { gap: 0.4rem; }
        }
    </style>
</head>
<body>

    <!-- ─── FEATURED SECTION ─── -->
    <?php if ($featured_post): ?>
    <section class="featured-section">
        <div class="section-label">
            <span class="dot"></span>
            <span>Featured Story</span>
        </div>

        <a class="featured-card" href="view_blog.php?id=<?php echo $featured_post['id']; ?>">
            <div class="featured-image-wrap">
                <?php if ($featured_post['image']): ?>
                    <img src="blogimages/<?php echo htmlspecialchars($featured_post['image']); ?>"
                         alt="<?php echo htmlspecialchars($featured_post['title']); ?>">
                <?php else: ?>
                    <div class="featured-no-image"></div>
                <?php endif; ?>
            </div>
            <div class="featured-content">
                <span class="featured-badge">Featured</span>
                <span class="featured-category-pill"><?php echo htmlspecialchars($featured_post['category']); ?></span>
                <h2 class="featured-title"><?php echo htmlspecialchars($featured_post['title']); ?></h2>
                <p class="featured-excerpt">
                    <?php echo htmlspecialchars(substr($featured_post['excerpt'], 0, 200)) . (strlen($featured_post['excerpt']) > 200 ? '...' : ''); ?>
                </p>
                <div class="featured-meta">
                    <span class="featured-date"><?php echo date('F d, Y', strtotime($featured_post['created_at'])); ?></span>
                    <span class="featured-read-btn">
                        Read Story
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </span>
                </div>
            </div>
        </a>
    </section>
    <?php endif; ?>

    <!-- ─── FILTER SECTION ─── -->
    <div class="filter-section">
        <div class="filter-buttons">
            <a href="blog.php" class="filter-btn <?php echo !$category_filter ? 'active' : ''; ?>">All Posts</a>
            <a href="blog.php?category=Post" class="filter-btn <?php echo $category_filter === 'Post' ? 'active' : ''; ?>">Fashion Posts</a>
            <a href="blog.php?category=Interview" class="filter-btn <?php echo $category_filter === 'Interview' ? 'active' : ''; ?>">Interviews</a>
        </div>
    </div>

    <!-- ─── BLOG GRID ─── -->
    <div class="blog-container">

        <?php if ($result && $result->num_rows > 0): ?>
            <div class="section-label" style="margin-bottom:1.8rem;">
                <span class="dot"></span>
                <span><?php echo $category_filter ?: 'Latest'; ?> Articles</span>
            </div>

            <div class="blog-grid">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <article class="blog-card" onclick="window.location.href='view_blog.php?id=<?php echo $row['id']; ?>'">
                        <div class="blog-card-image-wrap">
                            <?php if ($row['image']): ?>
                                <img src="blogimages/<?php echo htmlspecialchars($row['image']); ?>"
                                     alt="<?php echo htmlspecialchars($row['title']); ?>"
                                     class="blog-card-image">
                            <?php else: ?>
                                <div class="blog-card-image-placeholder">
                                    <span>CC</span>
                                </div>
                            <?php endif; ?>
                            <div class="card-category-overlay">
                                <span class="blog-category"><?php echo htmlspecialchars($row['category']); ?></span>
                            </div>
                        </div>
                        <div class="blog-card-content">
                            <h2 class="blog-card-title"><?php echo htmlspecialchars($row['title']); ?></h2>
                            <p class="blog-card-excerpt">
                                <?php echo htmlspecialchars(substr($row['excerpt'], 0, 150)) . (strlen($row['excerpt']) > 150 ? '...' : ''); ?>
                            </p>
                            <div class="blog-card-meta">
                                <span class="blog-date"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></span>
                                <a href="view_blog.php?id=<?php echo $row['id']; ?>" class="read-more">Read More</a>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a class="prev-next" href="?page=<?php echo $page - 1; ?><?php echo $category_filter ? '&category=' . $category_filter : ''; ?>">← Prev</a>
                    <?php else: ?>
                        <span class="prev-next disabled">← Prev</span>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <?php if ($i == $page): ?>
                            <span class="active"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?page=<?php echo $i; ?><?php echo $category_filter ? '&category=' . $category_filter : ''; ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages): ?>
                        <a class="prev-next" href="?page=<?php echo $page + 1; ?><?php echo $category_filter ? '&category=' . $category_filter : ''; ?>">Next →</a>
                    <?php else: ?>
                        <span class="prev-next disabled">Next →</span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="empty-state">
                <h2>No Posts Yet</h2>
                <p>Check back soon for exciting fashion content, styling tips, and brand stories!</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- ─── FOOTER ─── -->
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
        <div class="footer-divider"></div>
        <p class="footer-bottom">&copy; 2025 Closet Culture. All rights reserved.</p>
    </footer>

    <?php $conn->close(); ?>
</body>
</html>