<?php 
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php'; 
include 'header.php';

// Fetch all categories for filter
$categoryQuery = "SELECT * FROM category";
$categoryResult = $conn->query($categoryQuery);

// Base SQL to get brands and their categories
$sql = "
    SELECT b.*, GROUP_CONCAT(c.name SEPARATOR ', ') AS category_names
    FROM brands b
    LEFT JOIN brand_category bc ON b.id = bc.brand_id
    LEFT JOIN category c ON bc.category_id = c.id
";

// Conditions array
$conditions = [];
$params = [];
$types = "";

// Category Filter
if (isset($_GET['category']) && $_GET['category'] !== '') {
    $conditions[] = "b.id IN (
        SELECT brand_id FROM brand_category WHERE category_id = ?
    )";
    $params[] = $_GET['category'];
    $types .= "i";
}

// Search Filter
if (isset($_GET['search']) && $_GET['search'] !== '') {
    $conditions[] = "b.name LIKE ?";
    $params[] = "%" . $_GET['search'] . "%";
    $types .= "s";
}

// Append conditions
if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " GROUP BY b.id ORDER BY b.name";

$stmt = $conn->prepare($sql);

// Bind parameters dynamically
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$brandsResult = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="icon" type="image/png" href="/images/fav.png">
    <title>Brands — Closet Culture</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --burgundy:       #800707;
            --burgundy-dark:  #5a0505;
            --burgundy-light: #a30909;
            --burgundy-mist:  rgba(128,7,7,0.07);
            --cream:          #fef8f4;
            --cream-dark:     #fce4e4;
            --charcoal:       #2a2a2a;
            --muted:          #7a6a6a;
            --white:          #ffffff;
            --card-radius:    16px;
            --transition:     all 0.32s cubic-bezier(0.4,0,0.2,1);
        }

        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--charcoal);
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* ─── PAGE HEADER ─── */
        .page-header {
            max-width: 1200px;
            margin: 2.5rem auto 0;
            padding: 0 2rem;
            animation: fadeUp 0.6s ease both;
        }

        .section-label {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }
        .section-label .dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--burgundy);
            flex-shrink: 0;
        }
        .section-label span {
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

        .page-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.4rem, 4vw, 3.5rem);
            font-weight: 700;
            color: var(--charcoal);
            line-height: 1.1;
            margin-bottom: 0.5rem;
        }
        .page-subtitle {
            font-size: 0.95rem;
            color: var(--muted);
            line-height: 1.6;
        }

        /* ─── FILTER BAR ─── */
        .filter-bar {
            max-width: 1200px;
            margin: 2.2rem auto 0;
            padding: 0 2rem;
            animation: fadeUp 0.6s 0.08s ease both;
        }

        .filter-inner {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
            background: var(--white);
            border: 1px solid rgba(128,7,7,0.1);
            border-radius: 14px;
            padding: 1rem 1.4rem;
            box-shadow: 0 2px 16px rgba(128,7,7,0.05);
        }

        .filter-inner form {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
            width: 100%;
        }

        .filter-group {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            flex: 1;
            min-width: 180px;
        }

        .filter-group label {
            font-size: 0.75rem;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--muted);
            white-space: nowrap;
        }

        .filter-select,
        .filter-input {
            flex: 1;
            padding: 0.6rem 1rem;
            border: 1.5px solid rgba(128,7,7,0.2);
            border-radius: 50px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.85rem;
            color: var(--charcoal);
            background: var(--cream);
            outline: none;
            transition: var(--transition);
            -webkit-appearance: none;
            appearance: none;
        }
        .filter-select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23800707' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.9rem center;
            padding-right: 2.2rem;
        }
        .filter-select:focus,
        .filter-input:focus {
            border-color: var(--burgundy);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(128,7,7,0.07);
        }
        .filter-input::placeholder { color: #bbb; }

        .filter-divider {
            width: 1px;
            height: 28px;
            background: rgba(128,7,7,0.12);
            flex-shrink: 0;
        }

        .filter-submit {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.6rem 1.4rem;
            background: var(--burgundy);
            color: white;
            border: none;
            border-radius: 50px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.82rem;
            font-weight: 500;
            letter-spacing: 0.05em;
            cursor: pointer;
            transition: var(--transition);
            white-space: nowrap;
        }
        .filter-submit:hover {
            background: var(--burgundy-dark);
        }
        .filter-submit svg {
            width: 13px; height: 13px;
        }

        .filter-clear {
            font-size: 0.8rem;
            color: var(--muted);
            text-decoration: none;
            padding: 0.5rem 0.8rem;
            border-radius: 50px;
            transition: var(--transition);
            white-space: nowrap;
        }
        .filter-clear:hover {
            background: var(--burgundy-mist);
            color: var(--burgundy);
        }

        /* ─── RESULTS META ─── */
        .results-meta {
            max-width: 1200px;
            margin: 1.8rem auto 0;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .results-count {
            font-size: 0.82rem;
            color: var(--muted);
        }
        .results-count strong {
            color: var(--burgundy);
            font-weight: 500;
        }

        /* ─── BRANDS GRID ─── */
        .brands-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1.5rem 2rem 4rem;
        }

        .brands-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
        }

        /* ─── BRAND CARD ─── */
        .brand-card {
            background: var(--white);
            border-radius: var(--card-radius);
            overflow: hidden;
            border: 1px solid rgba(128,7,7,0.07);
            box-shadow: 0 2px 14px rgba(128,7,7,0.05);
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            animation: fadeUp 0.55s ease both;
        }
        .brand-card:nth-child(1) { animation-delay: 0.04s; }
        .brand-card:nth-child(2) { animation-delay: 0.08s; }
        .brand-card:nth-child(3) { animation-delay: 0.12s; }
        .brand-card:nth-child(4) { animation-delay: 0.16s; }
        .brand-card:nth-child(5) { animation-delay: 0.20s; }
        .brand-card:nth-child(6) { animation-delay: 0.24s; }
        .brand-card:nth-child(7) { animation-delay: 0.28s; }
        .brand-card:nth-child(8) { animation-delay: 0.32s; }

        .brand-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 36px rgba(128,7,7,0.13);
            border-color: rgba(128,7,7,0.14);
        }

        .brand-logo-wrap {
            height: 160px;
            overflow: hidden;
            background: var(--cream);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .brand-logo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.5s cubic-bezier(0.4,0,0.2,1);
        }
        .brand-card:hover .brand-logo-wrap img {
            transform: scale(1.05);
        }

        .brand-logo-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--cream-dark) 0%, var(--cream) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .brand-logo-placeholder span {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.8rem;
            font-weight: 700;
            color: rgba(128,7,7,0.18);
        }

        .brand-card-body {
            padding: 1.2rem 1.3rem 1.4rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .brand-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--charcoal);
            margin-bottom: 0.4rem;
            line-height: 1.2;
            transition: color 0.25s;
        }
        .brand-card:hover .brand-name {
            color: var(--burgundy);
        }

        .brand-categories {
            display: flex;
            flex-wrap: wrap;
            gap: 0.35rem;
            margin-bottom: 1.1rem;
            flex: 1;
        }
        .brand-cat-tag {
            display: inline-block;
            background: var(--burgundy-mist);
            color: var(--burgundy);
            padding: 0.18rem 0.65rem;
            border-radius: 50px;
            font-size: 0.68rem;
            font-weight: 500;
            letter-spacing: 0.06em;
        }

        .brand-view-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            width: 100%;
            padding: 0.65rem;
            background: transparent;
            color: var(--burgundy);
            border: 1.5px solid rgba(128,7,7,0.25);
            border-radius: 50px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.8rem;
            font-weight: 500;
            text-decoration: none;
            transition: var(--transition);
            letter-spacing: 0.04em;
        }
        .brand-view-btn:hover {
            background: var(--burgundy);
            color: white;
            border-color: var(--burgundy);
            gap: 0.6rem;
        }
        .brand-view-btn::after { content: '→'; }

        /* ─── EMPTY STATE ─── */
        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 5rem 2rem;
        }
        .empty-state h2 {
            font-family: 'Cormorant Garamond', serif;
            color: var(--burgundy);
            font-size: 2rem;
            margin-bottom: 0.7rem;
        }
        .empty-state p {
            color: var(--muted);
            font-size: 0.95rem;
        }
        .empty-state a {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 0.7rem 1.8rem;
            background: var(--burgundy);
            color: white;
            border-radius: 50px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: var(--transition);
        }
        .empty-state a:hover { background: var(--burgundy-dark); }

        /* ─── FOOTER ─── */
        footer {
            background: var(--burgundy-dark);
            color: rgba(255,255,255,0.9);
            padding: 3.5rem 2rem 2rem;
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
            color: rgba(255,255,255,0.45);
            margin-bottom: 1.2rem;
        }
        .footer-section p {
            font-size: 0.9rem;
            line-height: 1.75;
            color: rgba(255,255,255,0.6);
        }
        .footer-section ul { list-style: none; display: flex; flex-direction: column; gap: 0.55rem; }
        .footer-section ul li a {
            text-decoration: none;
            color: rgba(255,255,255,0.6);
            font-size: 0.88rem;
            transition: color 0.25s;
        }
        .footer-section ul li a:hover { color: white; }
        .footer-divider {
            max-width: 1200px;
            margin: 0 auto 1.5rem;
            height: 1px;
            background: rgba(255,255,255,0.1);
        }
        .footer-bottom {
            text-align: center;
            font-size: 0.78rem;
            color: rgba(255,255,255,0.3);
            letter-spacing: 0.05em;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* ─── ANIMATIONS ─── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 1024px) {
            .brands-grid { grid-template-columns: repeat(3, 1fr); }
        }
        @media (max-width: 768px) {
            .brands-grid { grid-template-columns: repeat(2, 1fr); }
            .filter-inner { padding: 0.9rem 1rem; }
            .filter-group { min-width: 140px; }
            .filter-divider { display: none; }
            .footer-content { grid-template-columns: 1fr 1fr; gap: 2rem; }
        }
        @media (max-width: 480px) {
            .brands-grid { grid-template-columns: 1fr; }
            .footer-content { grid-template-columns: 1fr; }
            .filter-group label { display: none; }
        }
    </style>
</head>
<body>

    <!-- ─── PAGE HEADER ─── -->
    <div class="page-header">
        <div class="section-label">
            <span class="dot"></span>
            <span>Discover</span>
        </div>
        <h1 class="page-title">Brand Directory</h1>
        <p class="page-subtitle">Explore Kenya's finest fashion brands, curated for you.</p>
    </div>

    <!-- ─── FILTER BAR ─── -->
    <div class="filter-bar">
        <div class="filter-inner">
            <form method="GET" action="brands.php">
                <div class="filter-group">
                    <label for="category">Category</label>
                    <select name="category" id="category" class="filter-select" onchange="this.form.submit()">
                        <option value="" <?php if (!isset($_GET['category']) || $_GET['category'] === '') echo 'selected'; ?>>All Categories</option>
                        <?php
                        if ($categoryResult && $categoryResult->num_rows > 0) {
                            while ($row = $categoryResult->fetch_assoc()) {
                                $selected = (isset($_GET['category']) && $_GET['category'] == $row['id']) ? 'selected' : '';
                                echo "<option value='" . htmlspecialchars($row['id']) . "' $selected>" . htmlspecialchars($row['name']) . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>

                <div class="filter-divider"></div>

                <div class="filter-group">
                    <label for="search">Search</label>
                    <input
                        type="text"
                        name="search"
                        id="search"
                        class="filter-input"
                        placeholder="Brand name…"
                        value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                    >
                </div>

                <button type="submit" class="filter-submit">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                    </svg>
                    Search
                </button>

                <?php if (!empty($_GET['search']) || !empty($_GET['category'])): ?>
                    <a href="brands.php" class="filter-clear">Clear ✕</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- ─── RESULTS META ─── -->
    <?php
        $count = $brandsResult ? $brandsResult->num_rows : 0;
        $activeSearch = isset($_GET['search']) && $_GET['search'] !== '';
        $activeCategory = isset($_GET['category']) && $_GET['category'] !== '';
    ?>
    <div class="results-meta">
        <span class="results-count">
            Showing <strong><?php echo $count; ?></strong> brand<?php echo $count !== 1 ? 's' : ''; ?>
            <?php if ($activeSearch): ?> matching "<strong><?php echo htmlspecialchars($_GET['search']); ?></strong>"<?php endif; ?>
        </span>
    </div>

    <!-- ─── BRANDS GRID ─── -->
    <div class="brands-container">
        <div class="brands-grid">
            <?php if ($brandsResult && $brandsResult->num_rows > 0): ?>
                <?php while ($brand = $brandsResult->fetch_assoc()): ?>
                    <div class="brand-card">
                        <div class="brand-logo-wrap">
                            <?php if (!empty($brand['logo'])): ?>
                                <img src="uploads/logos/<?php echo htmlspecialchars($brand['logo']); ?>"
                                     alt="<?php echo htmlspecialchars($brand['name']); ?> logo">
                            <?php else: ?>
                                <div class="brand-logo-placeholder">
                                    <span><?php echo strtoupper(substr($brand['name'], 0, 2)); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="brand-card-body">
                            <h3 class="brand-name"><?php echo htmlspecialchars($brand['name']); ?></h3>
                            <div class="brand-categories">
                                <?php
                                if (!empty($brand['category_names'])) {
                                    foreach (explode(', ', $brand['category_names']) as $cat) {
                                        echo '<span class="brand-cat-tag">' . htmlspecialchars(trim($cat)) . '</span>';
                                    }
                                }
                                ?>
                            </div>
                            <a href="brand-detail.php?id=<?php echo htmlspecialchars($brand['id']); ?>" class="brand-view-btn">
                                View Brand
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <h2>No Brands Found</h2>
                    <p>Try adjusting your filters or search term.</p>
                    <a href="brands.php">View All Brands</a>
                </div>
            <?php endif; ?>
        </div>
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