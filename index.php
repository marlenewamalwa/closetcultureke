<?php
// Start the session
session_start();
// Include the database connection
include 'db.php';

$category_query = "SELECT * FROM brands ORDER BY id DESC LIMIT 6";
$brands = mysqli_query($conn, $category_query);
 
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
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4223257272637019" crossorigin="anonymous"></script>
    <meta name="p:domain_verify" content="ca7c6eeb7be6989a6315a2c99704c008"/>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="images/favv.png">
    <title>Closet Culture - Home</title>
    <script async defer src="https://assets.pinterest.com/js/pinit.js"></script>
    <style>
        :root {
            --burgundy: #800707;
            --burgundy-dark: #5a0505;
            --burgundy-light: #a30909;
            --cream: #fef8f4;
            --cream-dark: #fce4e4;
            --soft-pink: #ffd4d4;
            --charcoal: #1a1a1a;
            --mid-grey: #6b6b6b;
            --light-grey: #f2f2f2;
            --border: rgba(128, 7, 7, 0.12);
        }

        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--cream);
            color: var(--charcoal);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ── HERO ──────────────────────────────── */
        .hero {
            position: relative;
            height: 95vh;
            min-height: 600px;
            display: grid;
            place-items: center;
            overflow: hidden;
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            background: url('images/closet-hero.jpg') center center / cover no-repeat;
        }

        .hero-bg::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(
                160deg,
                rgba(10, 0, 0, 0.62) 0%,
                rgba(90, 5, 5, 0.45) 50%,
                rgba(10, 0, 0, 0.70) 100%
            );
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 2rem;
            max-width: 780px;
            animation: riseIn 1.1s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @keyframes riseIn {
            from { opacity: 0; transform: translateY(36px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .hero-eyebrow {
            display: inline-block;
            font-family: 'Outfit', sans-serif;
            font-size: 0.72rem;
            font-weight: 500;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.65);
            margin-bottom: 1.4rem;
            animation: riseIn 1.1s cubic-bezier(0.22, 1, 0.36, 1) 0.1s both;
        }

        .hero-content h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(3rem, 7.5vw, 5.5rem);
            font-weight: 300;
            line-height: 1.05;
            letter-spacing: -0.01em;
            color: #fff;
            margin-bottom: 2.4rem;
            animation: riseIn 1.1s cubic-bezier(0.22, 1, 0.36, 1) 0.2s both;
        }

        .hero-content h1 em {
            font-style: italic;
            font-weight: 300;
        }

        .hero-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            animation: riseIn 1.1s cubic-bezier(0.22, 1, 0.36, 1) 0.35s both;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: #fff;
            color: var(--burgundy);
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 0.82rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 0.95rem 2.2rem;
            border-radius: 2px;
            text-decoration: none;
            transition: background 0.25s, color 0.25s, transform 0.25s, box-shadow 0.25s;
            box-shadow: 0 2px 20px rgba(0,0,0,0.18);
        }

        .btn-primary:hover {
            background: var(--cream);
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.28);
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: transparent;
            color: #fff;
            font-family: 'Outfit', sans-serif;
            font-weight: 500;
            font-size: 0.82rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 0.95rem 2.2rem;
            border-radius: 2px;
            border: 1px solid rgba(255,255,255,0.45);
            text-decoration: none;
            transition: background 0.25s, border-color 0.25s, transform 0.25s;
        }

        .btn-outline:hover {
            background: rgba(255,255,255,0.12);
            border-color: rgba(255,255,255,0.8);
            transform: translateY(-2px);
        }

        /* Hero scroll indicator */
        .hero-scroll {
            position: absolute;
            bottom: 2.2rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            color: rgba(255,255,255,0.5);
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            font-family: 'Outfit', sans-serif;
            animation: riseIn 1s ease 0.8s both;
        }

        .scroll-line {
            width: 1px;
            height: 38px;
            background: rgba(255,255,255,0.3);
            position: relative;
            overflow: hidden;
        }

        .scroll-line::after {
            content: '';
            position: absolute;
            top: -100%;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.7);
            animation: scrollDrop 2s ease-in-out infinite;
        }

        @keyframes scrollDrop {
            0%   { top: -100%; }
            100% { top: 100%; }
        }

        /* ── SECTION SHARED ────────────────────── */
        .section-label {
            display: inline-block;
            font-size: 0.68rem;
            font-weight: 500;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            color: var(--burgundy);
            margin-bottom: 0.75rem;
        }

        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 400;
            color: var(--charcoal);
            line-height: 1.15;
            letter-spacing: -0.01em;
        }

        .section-title em {
            font-style: italic;
            color: var(--burgundy);
        }

        /* ── POPULAR BRANDS ────────────────────── */
        .popular-brands {
            padding: 6rem 0 5rem;
            background: linear-gradient(180deg, #fff5f5 0%, var(--cream-dark) 100%);
            overflow: hidden;
        }

        .popular-brands .section-header {
            text-align: center;
            padding: 0 2rem;
            margin-bottom: 3rem;
        }

        .brands-track-wrapper {
            position: relative;
        }

        .brands-track-wrapper::before,
        .brands-track-wrapper::after {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            width: 80px;
            z-index: 2;
            pointer-events: none;
        }

        .brands-track-wrapper::before {
            left: 0;
            background: linear-gradient(to right, #fff0f0, transparent);
        }

        .brands-track-wrapper::after {
            right: 0;
            background: linear-gradient(to left, #fce4e4, transparent);
        }

        .brands-list {
            display: flex;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            gap: 1.25rem;
            padding: 0.5rem 4rem 1.5rem;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .brands-list::-webkit-scrollbar { display: none; }

        .brand-item {
            flex: 0 0 210px;
            scroll-snap-align: start;
            background: #fff;
            border-radius: 4px;
            padding: 1.5rem 1rem 1.25rem;
            text-align: center;
            border: 1px solid var(--border);
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.3s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.3s;
            position: relative;
            overflow: hidden;
        }

        .brand-item::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--burgundy);
            transform: scaleX(0);
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .brand-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 40px rgba(128, 7, 7, 0.12);
            border-color: rgba(128, 7, 7, 0.2);
        }

        .brand-item:hover::before { transform: scaleX(1); }

        .brand-item img {
            width: 100%;
            height: 180px;
            object-fit: contain;
            display: block;
            margin: 0 auto 1rem;
            filter: grayscale(15%);
            transition: filter 0.3s;
        }

        .brand-item:hover img { filter: grayscale(0%); }

        .brand-item h3 {
            font-family: 'Outfit', sans-serif;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--charcoal);
            margin-bottom: 0.9rem;
            letter-spacing: 0.02em;
        }

        .brand-link {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--burgundy);
            text-decoration: none;
            border-bottom: 1px solid var(--burgundy);
            padding-bottom: 1px;
            transition: opacity 0.2s;
        }

        .brand-link:hover { opacity: 0.65; }

        .brands-footer {
            text-align: center;
            margin-top: 2.5rem;
        }

        .view-all-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            background: var(--burgundy);
            color: #fff;
            font-family: 'Outfit', sans-serif;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            padding: 0.9rem 2.2rem;
            border-radius: 2px;
            text-decoration: none;
            transition: background 0.25s, transform 0.25s, box-shadow 0.25s;
        }

        .view-all-btn:hover {
            background: var(--burgundy-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(128, 7, 7, 0.28);
        }

        .view-all-btn .arrow {
            font-size: 1rem;
            transition: transform 0.25s;
        }

        .view-all-btn:hover .arrow { transform: translateX(4px); }

        /* ── CTA BANNER ────────────────────────── */
        .cta-section {
            padding: 5rem 2rem;
        }

        .cta-container {
            max-width: 960px;
            margin: 0 auto;
            background: var(--burgundy-dark);
            border-radius: 6px;
            padding: 4.5rem 4rem;
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: center;
            gap: 3rem;
            position: relative;
            overflow: hidden;
        }

        .cta-container::before {
            content: 'CC';
            position: absolute;
            right: -0.5rem;
            top: 50%;
            transform: translateY(-50%);
            font-family: 'Cormorant Garamond', serif;
            font-size: 18rem;
            font-weight: 700;
            color: rgba(255,255,255,0.04);
            line-height: 1;
            pointer-events: none;
            user-select: none;
        }

        .cta-text-group { position: relative; z-index: 1; }

        .cta-eyebrow {
            font-size: 0.68rem;
            font-weight: 500;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            color: var(--soft-pink);
            display: block;
            margin-bottom: 0.75rem;
        }

        .cta-heading {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(1.8rem, 3.5vw, 2.6rem);
            font-weight: 300;
            line-height: 1.2;
            color: #fff;
            margin-bottom: 0.75rem;
        }

        .cta-body {
            font-size: 0.95rem;
            font-weight: 300;
            color: rgba(255, 255, 255, 0.75);
            line-height: 1.65;
            max-width: 460px;
        }

        .cta-btn {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            white-space: nowrap;
            background: #fff;
            color: var(--burgundy);
            font-family: 'Outfit', sans-serif;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            padding: 1rem 2.2rem;
            border-radius: 2px;
            text-decoration: none;
            transition: background 0.25s, transform 0.25s, box-shadow 0.25s;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }

        .cta-btn:hover {
            background: var(--cream);
            transform: translateY(-2px);
            box-shadow: 0 10px 32px rgba(0,0,0,0.3);
        }

        /* ── LOOKBOOK ──────────────────────────── */
        .lookbook-section {
            padding: 6rem 2rem;
            background: #fff;
        }

        .lookbook-inner {
            max-width: 880px;
            margin: 0 auto;
        }

        .lookbook-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 2.5rem;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .lookbook-header p {
            font-size: 0.95rem;
            font-weight: 300;
            color: var(--mid-grey);
            max-width: 340px;
            line-height: 1.65;
        }

        .pinterest-widget {
            border-radius: 4px;
            overflow: hidden;
            border: 1px solid var(--border);
        }

        /* ── SUGGESTION ────────────────────────── */
        .suggestion-section {
            padding: 5rem 2rem 6rem;
            background: linear-gradient(180deg, var(--cream) 0%, var(--cream-dark) 100%);
        }

        .suggestion-inner {
            max-width: 620px;
            margin: 0 auto;
        }

        .suggestion-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .suggestion-header p {
            margin-top: 0.75rem;
            font-size: 0.95rem;
            font-weight: 300;
            color: var(--mid-grey);
            line-height: 1.6;
        }

        .suggestion-card {
            background: #fff;
            border-radius: 4px;
            padding: 2.5rem;
            border: 1px solid var(--border);
            box-shadow: 0 4px 30px rgba(128, 7, 7, 0.06);
        }

        .suggestion-card textarea {
            width: 100%;
            height: 130px;
            border: 1px solid var(--border);
            border-radius: 3px;
            padding: 1rem 1.2rem;
            font-family: 'Outfit', sans-serif;
            font-size: 0.95rem;
            font-weight: 300;
            color: var(--charcoal);
            background: var(--cream);
            transition: border-color 0.25s, box-shadow 0.25s;
            resize: vertical;
            line-height: 1.6;
        }

        .suggestion-card textarea::placeholder { color: #aaa; }

        .suggestion-card textarea:focus {
            outline: none;
            border-color: var(--burgundy);
            box-shadow: 0 0 0 3px rgba(128, 7, 7, 0.08);
            background: #fff;
        }

        .suggestion-submit {
            display: flex;
            justify-content: flex-end;
            margin-top: 1.25rem;
        }

        .submit-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--burgundy);
            color: #fff;
            font-family: 'Outfit', sans-serif;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            padding: 0.9rem 2rem;
            border: none;
            border-radius: 2px;
            cursor: pointer;
            transition: background 0.25s, transform 0.25s, box-shadow 0.25s;
        }

        .submit-btn:hover {
            background: var(--burgundy-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(128, 7, 7, 0.28);
        }

        /* ── RESPONSIVE ────────────────────────── */
        @media (max-width: 768px) {
            .hero { height: 88vh; }

            .cta-container {
                grid-template-columns: 1fr;
                padding: 3rem 2rem;
                text-align: center;
                gap: 2rem;
            }

            .cta-body { max-width: 100%; }
            .cta-btn { width: 100%; justify-content: center; }

            .lookbook-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .lookbook-header p { max-width: 100%; }

            .suggestion-card { padding: 1.75rem 1.5rem; }
        }

        @media (max-width: 480px) {
            .brands-list { padding: 0.5rem 1.5rem 1.5rem; }
            .brand-item { flex: 0 0 170px; }
            .hero-actions { flex-direction: column; align-items: center; }
        }
    </style>
</head>
<body>

<!-- ── HERO ──────────────────────────────── -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-content">
        <span class="hero-eyebrow">Kenya's Fashion Community</span>
        <h1>Connect Through <em>Style</em></h1>
        <div class="hero-actions">
            <a href="brands.php" class="btn-primary">Discover Kenyan Brands</a>
            <a href="addbrand.php" class="btn-outline">Add Your Brand</a>
        </div>
    </div>
    <div class="hero-scroll">
        <div class="scroll-line"></div>
        <span>Scroll</span>
    </div>
</section>

<!-- ── POPULAR BRANDS ────────────────────── -->
<section class="popular-brands">
    <div class="section-header">
        <span class="section-label">Featured</span>
        <h2 class="section-title">Popular <em>Brands</em></h2>
    </div>
    <div class="brands-track-wrapper">
        <div class="brands-list">
            <?php while ($brand = $brands->fetch_assoc()): ?>
                <div class="brand-item">
                    <img src="uploads/logos/<?= htmlspecialchars($brand['logo']) ?>" alt="<?= htmlspecialchars($brand['name']) ?> logo">
                    <h3><?= htmlspecialchars($brand['name']) ?></h3>
                    <a href="brand-detail.php?id=<?= htmlspecialchars($brand['id']) ?>" class="brand-link">View Details</a>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    <div class="brands-footer">
        <a href="brands.php" class="view-all-btn">
            All Brands <span class="arrow">→</span>
        </a>
    </div>
</section>

<!-- ── CTA BANNER ────────────────────────── -->
<section class="cta-section">
    <div class="cta-container">
        <div class="cta-text-group">
            <span class="cta-eyebrow">Grow With Us</span>
            <h2 class="cta-heading">Put Your Brand in the Spotlight</h2>
            <p class="cta-body">Join Closet Culture's directory and showcase your brand to fashion lovers across Kenya.</p>
        </div>
        <a href="addbrand.php" class="cta-btn">
            Add Your Brand <span>→</span>
        </a>
    </div>
</section>

<!-- ── LOOKBOOK ──────────────────────────── -->
<section class="lookbook-section">
    <div class="lookbook-inner">
        <div class="lookbook-header">
            <div>
                <span class="section-label">Inspiration</span>
                <h2 class="section-title">Pinterest <em>Lookbook</em></h2>
            </div>
            <p>Curated fashion inspirations to keep your style fresh and inspired.</p>
        </div>
        <div class="pinterest-widget">
            <a data-pin-do="embedBoard" data-pin-board-width="800" data-pin-scale-height="200"
               data-pin-scale-width="80" href="https://www.pinterest.com/ClosetCulture/lookbook/">
            </a>
        </div>
    </div>
</section>

<!-- ── SUGGESTION ────────────────────────── -->
<section class="suggestion-section">
    <div class="suggestion-inner">
        <div class="suggestion-header">
            <span class="section-label">Your Voice</span>
            <h2 class="section-title">Have a <em>Suggestion?</em></h2>
            <p>We'd love to hear from you. Share your ideas and help shape Closet Culture.</p>
        </div>
        <div class="suggestion-card">
            <form action="submit_suggestion.php" method="POST">
                <textarea name="suggestion" placeholder="Share your thoughts or feedback…" required></textarea>
                <div class="suggestion-submit">
                    <button type="submit" class="submit-btn">Submit →</button>
                </div>
            </form>
        </div>
    </div>
</section>

</body>
<?php include 'footer.php'; ?>
</html>