<?php
// Start the session
session_start();
// Database connection
include 'db.php';
include 'header.php';

$brandFound = false;
$error_message = "";

// 1. Fetch brand details using Prepared Statements
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $brandId = intval($_GET['id']);
    
    $stmt = $conn->prepare("SELECT name, description, website, logo FROM brands WHERE id = ?");
    $stmt->bind_param("i", $brandId);
    $stmt->execute();
    $brandResult = $stmt->get_result();
    
    if ($brandResult->num_rows > 0) {
        $brand = $brandResult->fetch_assoc();
        $brandName = htmlspecialchars($brand['name']);
        $description = htmlspecialchars($brand['description']);
        $website = htmlspecialchars($brand['website']);
        $logo = "uploads/logos/" . htmlspecialchars($brand['logo']);
        $brandFound = true;

        $revStmt = $conn->prepare("SELECT rating, review FROM reviews WHERE brand_id = ? ORDER BY created_at DESC");
        $revStmt->bind_param("i", $brandId);
        $revStmt->execute();
        $reviewResult = $revStmt->get_result();

        // Calculate average rating
        $avgStmt = $conn->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as total FROM reviews WHERE brand_id = ?");
        $avgStmt->bind_param("i", $brandId);
        $avgStmt->execute();
        $avgData = $avgStmt->get_result()->fetch_assoc();
        $avgRating = round($avgData['avg_rating'], 1);
        $totalReviews = $avgData['total'];
        $avgStmt->close();
    } else {
        $error_message = "We couldn't find the brand you're looking for.";
    }
    $stmt->close();
} else {
    $error_message = "No brand selected. Please return to the shop.";
}

// 2. Handle review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['brand_id'])) {
    $postBrandId = intval($_POST['brand_id']);
    $rating = intval($_POST['rating']);
    $reviewText = $_POST['review'];

    $insertStmt = $conn->prepare("INSERT INTO reviews (brand_id, rating, review) VALUES (?, ?, ?)");
    $insertStmt->bind_param("iis", $postBrandId, $rating, $reviewText);
    
    if ($insertStmt->execute()) {
        $success_msg = "Your review has been submitted!";
        // Refresh reviews
        $revStmt2 = $conn->prepare("SELECT rating, review FROM reviews WHERE brand_id = ? ORDER BY created_at DESC");
        $revStmt2->bind_param("i", $brandId);
        $revStmt2->execute();
        $reviewResult = $revStmt2->get_result();
    } else {
        $error_message = "Error submitting review: " . $conn->error;
    }
    $insertStmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $brandFound ? $brandName . ' — ' : ''; ?>Closet Culture</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="images/favv.png">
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

        /* ─── BREADCRUMB ─── */
        .breadcrumb {
            max-width: 1100px;
            margin: 2rem auto 0;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.78rem;
            color: var(--muted);
            animation: fadeUp 0.5s ease both;
        }
        .breadcrumb a {
            color: var(--muted);
            text-decoration: none;
            transition: color 0.25s;
        }
        .breadcrumb a:hover { color: var(--burgundy); }
        .breadcrumb .sep { opacity: 0.4; }
        .breadcrumb .current { color: var(--burgundy); }

        /* ─── BRAND HERO ─── */
        .brand-hero {
            max-width: 1100px;
            margin: 2rem auto 0;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 2.5rem;
            align-items: center;
            animation: fadeUp 0.6s 0.05s ease both;
        }

        .brand-logo-frame {
            width: 160px;
            height: 160px;
            border-radius: var(--card-radius);
            overflow: hidden;
            border: 1px solid rgba(128,7,7,0.1);
            box-shadow: 0 8px 28px rgba(128,7,7,0.1);
            background: var(--cream-dark);
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .brand-logo-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .brand-logo-initials {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3.5rem;
            font-weight: 700;
            color: rgba(128,7,7,0.22);
        }

        .brand-hero-info {}

        .section-label {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin-bottom: 0.8rem;
        }
        .section-label .dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: var(--burgundy);
        }
        .section-label span {
            font-size: 0.68rem;
            font-weight: 500;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--burgundy);
        }

        .brand-hero-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.2rem, 4vw, 3.2rem);
            font-weight: 700;
            color: var(--charcoal);
            line-height: 1.1;
            margin-bottom: 1rem;
        }

        .brand-hero-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn-visit {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.7rem 1.6rem;
            background: var(--burgundy);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 0.04em;
            transition: var(--transition);
        }
        .btn-visit:hover {
            background: var(--burgundy-dark);
            gap: 0.7rem;
        }
        .btn-visit svg { width: 13px; height: 13px; }

        .rating-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--white);
            border: 1px solid rgba(128,7,7,0.12);
            border-radius: 50px;
            padding: 0.5rem 1rem;
            font-size: 0.82rem;
        }
        .stars-display { color: var(--burgundy); letter-spacing: 0.05em; font-size: 0.9rem; }
        .rating-number { font-weight: 500; color: var(--charcoal); }
        .rating-count { color: var(--muted); font-size: 0.75rem; }

        /* ─── DIVIDER ─── */
        .divider {
            max-width: 1100px;
            margin: 2.5rem auto;
            padding: 0 2rem;
        }
        .divider hr {
            border: none;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(128,7,7,0.15), transparent);
        }

        /* ─── MAIN LAYOUT ─── */
        .brand-body {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 2rem 4rem;
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 3rem;
            align-items: start;
        }

        /* ─── ABOUT CARD ─── */
        .about-card {
            background: var(--white);
            border-radius: var(--card-radius);
            border: 1px solid rgba(128,7,7,0.07);
            box-shadow: 0 2px 16px rgba(128,7,7,0.05);
            overflow: hidden;
            animation: fadeUp 0.6s 0.1s ease both;
        }

        .card-header {
            padding: 1.4rem 1.8rem 1rem;
            border-bottom: 1px solid rgba(128,7,7,0.07);
        }
        .card-header h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--charcoal);
        }

        .card-body { padding: 1.6rem 1.8rem; }

        .brand-description {
            font-size: 0.96rem;
            line-height: 1.8;
            color: var(--muted);
        }

        /* ─── REVIEWS SECTION ─── */
        .reviews-section {
            animation: fadeUp 0.6s 0.15s ease both;
        }

        .reviews-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-top: 0;
        }

        .review-item {
            background: var(--white);
            border-radius: var(--card-radius);
            border: 1px solid rgba(128,7,7,0.07);
            padding: 1.3rem 1.5rem;
            box-shadow: 0 2px 10px rgba(128,7,7,0.04);
            transition: var(--transition);
        }
        .review-item:hover {
            border-color: rgba(128,7,7,0.13);
            box-shadow: 0 4px 18px rgba(128,7,7,0.08);
        }

        .review-stars {
            color: var(--burgundy);
            font-size: 0.9rem;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .review-text {
            font-size: 0.9rem;
            color: var(--charcoal);
            line-height: 1.7;
        }

        .no-reviews {
            text-align: center;
            padding: 2.5rem 1rem;
            background: var(--white);
            border-radius: var(--card-radius);
            border: 1px dashed rgba(128,7,7,0.15);
        }
        .no-reviews p { color: var(--muted); font-size: 0.9rem; }

        /* ─── REVIEW FORM CARD ─── */
        .form-card {
            background: var(--white);
            border-radius: var(--card-radius);
            border: 1px solid rgba(128,7,7,0.07);
            box-shadow: 0 2px 16px rgba(128,7,7,0.05);
            overflow: hidden;
            position: sticky;
            top: 1.5rem;
            animation: fadeUp 0.6s 0.12s ease both;
        }

        .form-card .card-body {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }
        .form-group label {
            font-size: 0.75rem;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .form-select,
        .form-textarea {
            width: 100%;
            padding: 0.7rem 1rem;
            border: 1.5px solid rgba(128,7,7,0.15);
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.88rem;
            color: var(--charcoal);
            background: var(--cream);
            outline: none;
            transition: var(--transition);
            -webkit-appearance: none;
            appearance: none;
        }
        .form-select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23800707' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.9rem center;
            padding-right: 2.2rem;
        }
        .form-textarea {
            resize: vertical;
            min-height: 110px;
            line-height: 1.6;
        }
        .form-select:focus,
        .form-textarea:focus {
            border-color: var(--burgundy);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(128,7,7,0.07);
        }
        .form-textarea::placeholder { color: #bbb; }

        .form-submit {
            width: 100%;
            padding: 0.8rem;
            background: var(--burgundy);
            color: white;
            border: none;
            border-radius: 50px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            letter-spacing: 0.04em;
            transition: var(--transition);
        }
        .form-submit:hover { background: var(--burgundy-dark); }

        /* ─── ALERTS ─── */
        .alert {
            padding: 0.8rem 1.1rem;
            border-radius: 10px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .alert-success {
            background: #f0faf4;
            color: #276749;
            border: 1px solid #b7e5c9;
        }
        .alert-error {
            background: #fff5f5;
            color: var(--burgundy);
            border: 1px solid rgba(128,7,7,0.2);
        }

        /* ─── ERROR BOX ─── */
        .error-box {
            max-width: 560px;
            margin: 6rem auto;
            padding: 3.5rem 2.5rem;
            text-align: center;
            background: var(--white);
            border-radius: var(--card-radius);
            border: 1px solid rgba(128,7,7,0.08);
            box-shadow: 0 4px 24px rgba(128,7,7,0.07);
            animation: fadeUp 0.6s ease both;
        }
        .error-box h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            color: var(--burgundy);
            margin-bottom: 0.7rem;
        }
        .error-box p {
            color: var(--muted);
            font-size: 0.95rem;
            margin-bottom: 1.8rem;
        }
        .error-box a {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.7rem 1.8rem;
            background: var(--burgundy);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 500;
            transition: var(--transition);
        }
        .error-box a:hover { background: var(--burgundy-dark); }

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
        @media (max-width: 860px) {
            .brand-hero { grid-template-columns: 1fr; text-align: center; }
            .brand-logo-frame { margin: 0 auto; }
            .brand-hero-actions { justify-content: center; }
            .section-label { justify-content: center; }
            .brand-body { grid-template-columns: 1fr; }
            .form-card { position: static; }
            .footer-content { grid-template-columns: 1fr 1fr; gap: 2rem; }
        }
        @media (max-width: 480px) {
            .footer-content { grid-template-columns: 1fr; }
            .brand-logo-frame { width: 120px; height: 120px; }
        }
    </style>
</head>
<body>

<?php if ($brandFound): ?>

    <!-- ─── BREADCRUMB ─── -->
    <nav class="breadcrumb">
        <a href="index.php">Home</a>
        <span class="sep">/</span>
        <a href="brands.php">Brands</a>
        <span class="sep">/</span>
        <span class="current"><?php echo $brandName; ?></span>
    </nav>

    <!-- ─── BRAND HERO ─── -->
    <div class="brand-hero">
        <div class="brand-logo-frame">
            <?php if (!empty($brand['logo'])): ?>
                <img src="<?php echo $logo; ?>" alt="<?php echo $brandName; ?> logo">
            <?php else: ?>
                <span class="brand-logo-initials"><?php echo strtoupper(substr($brandName, 0, 2)); ?></span>
            <?php endif; ?>
        </div>
        <div class="brand-hero-info">
            <div class="section-label">
                <span class="dot"></span>
                <span>Brand Profile</span>
            </div>
            <h1 class="brand-hero-name"><?php echo $brandName; ?></h1>
            <div class="brand-hero-actions">
                <?php if (!empty($website)): ?>
                <a href="<?php echo $website; ?>" target="_blank" rel="noopener noreferrer" class="btn-visit">
                    Visit Shop
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>
                    </svg>
                </a>
                <?php endif; ?>
                <?php if ($totalReviews > 0): ?>
                <div class="rating-badge">
                    <span class="stars-display">
                        <?php
                        $full = floor($avgRating);
                        $half = ($avgRating - $full) >= 0.5 ? 1 : 0;
                        echo str_repeat('★', $full) . ($half ? '½' : '') . str_repeat('☆', 5 - $full - $half);
                        ?>
                    </span>
                    <span class="rating-number"><?php echo $avgRating; ?></span>
                    <span class="rating-count">(<?php echo $totalReviews; ?> review<?php echo $totalReviews !== 1 ? 's' : ''; ?>)</span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="divider"><hr></div>

    <!-- ─── BODY: ABOUT + REVIEWS | FORM ─── -->
    <div class="brand-body">

        <!-- LEFT COLUMN -->
        <div>
            <!-- About -->
            <div class="about-card" style="margin-bottom: 2rem;">
                <div class="card-header">
                    <h2>About <?php echo $brandName; ?></h2>
                </div>
                <div class="card-body">
                    <p class="brand-description"><?php echo nl2br($description); ?></p>
                </div>
            </div>

            <!-- Reviews -->
            <div class="reviews-section">
                <div class="card-header" style="padding-left:0; padding-right:0; border-bottom: 1px solid rgba(128,7,7,0.08); margin-bottom: 1.2rem;">
                    <h2 style="font-family:'Cormorant Garamond',serif; font-size:1.4rem; font-weight:700; color:var(--charcoal);">
                        Customer Reviews
                        <?php if ($totalReviews > 0): ?>
                            <span style="font-family:'DM Sans',sans-serif; font-size:0.8rem; font-weight:400; color:var(--muted); margin-left:0.6rem;"><?php echo $totalReviews; ?> total</span>
                        <?php endif; ?>
                    </h2>
                </div>

                <?php if ($reviewResult->num_rows > 0): ?>
                    <div class="reviews-list">
                        <?php while ($rev = $reviewResult->fetch_assoc()): ?>
                            <div class="review-item">
                                <div class="review-stars">
                                    <?php echo str_repeat('★', $rev['rating']) . str_repeat('☆', 5 - $rev['rating']); ?>
                                    <span style="font-family:'DM Sans',sans-serif; font-size:0.75rem; color:var(--muted); margin-left:0.4rem;"><?php echo $rev['rating']; ?>/5</span>
                                </div>
                                <p class="review-text"><?php echo htmlspecialchars($rev['review']); ?></p>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="no-reviews">
                        <p>No reviews yet — be the first to share your experience!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- RIGHT COLUMN: sticky form -->
        <div>
            <div class="form-card">
                <div class="card-header">
                    <h2>Leave a Review</h2>
                </div>
                <div class="card-body">

                    <?php if (isset($success_msg)): ?>
                        <div class="alert alert-success">✓ <?php echo $success_msg; ?></div>
                    <?php endif; ?>
                    <?php if (!empty($error_message) && !$brandFound): ?>
                        <div class="alert alert-error">⚠ <?php echo $error_message; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="brand-detail.php?id=<?php echo $brandId; ?>">
                        <input type="hidden" name="brand_id" value="<?php echo $brandId; ?>">

                        <div class="form-group" style="margin-bottom:1rem;">
                            <label for="rating">Your Rating</label>
                            <select name="rating" id="rating" class="form-select" required>
                                <option value="">Select a rating</option>
                                <?php for ($i = 5; $i >= 1; $i--):?>
                                    <option value="<?php echo $i; ?>"><?php echo str_repeat('★', $i) . str_repeat('☆', 5 - $i); ?> — <?php echo $i; ?> Star<?php echo $i > 1 ? 's' : ''; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="form-group" style="margin-bottom:1.2rem;">
                            <label for="review">Your Review</label>
                            <textarea name="review" id="review" class="form-textarea" placeholder="Share your experience with this brand…" required></textarea>
                        </div>

                        <button type="submit" class="form-submit">Submit Review</button>
                    </form>
                </div>
            </div>
        </div>

    </div>

<?php else: ?>
    <!-- ─── ERROR STATE ─── -->
    <div class="error-box">
        <h2>Brand Not Found</h2>
        <p><?php echo $error_message; ?></p>
        <a href="brands.php">
            ← Browse All Brands
        </a>
    </div>
<?php endif; ?>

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