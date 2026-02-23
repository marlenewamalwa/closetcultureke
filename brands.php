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

// Location Type Filter
$allowed_locations = ['physical', 'hybrid', 'online'];
if (isset($_GET['location_type']) && in_array($_GET['location_type'], $allowed_locations)) {
    $conditions[] = "b.location_type = ?";
    $params[] = $_GET['location_type'];
    $types .= "s";
}

// Stock Type Filter
$allowed_stocks = ['new', 'thrift', 'both'];
if (isset($_GET['stock_type']) && in_array($_GET['stock_type'], $allowed_stocks)) {
    $conditions[] = "b.stock_type = ?";
    $params[] = $_GET['stock_type'];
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

// Helper: label + color config for badges
$location_labels = [
    'physical' => ['label' => 'Physical',    'icon' => ''],
    'hybrid'   => ['label' => 'Hybrid',      'icon' => ''],
    'online'   => ['label' => 'Online Only', 'icon' => ''],
];
$stock_labels = [
    'new'    => ['label' => 'New',    'color' => 'badge-new'],
    'thrift' => ['label' => 'Thrift', 'color' => 'badge-thrift'],
    'both'   => ['label' => 'New & Thrift', 'color' => 'badge-both'],
];

$has_filters = !empty($_GET['search']) || !empty($_GET['category']) || !empty($_GET['location_type']) || !empty($_GET['stock_type']);

// Count active (non-search) filters for badge
$active_filter_count = 0;
if (!empty($_GET['category']))      $active_filter_count++;
if (!empty($_GET['location_type'])) $active_filter_count++;
if (!empty($_GET['stock_type']))    $active_filter_count++;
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
            max-width: 100%;
            margin: 2.2rem auto 0;
            padding: 0 2rem;
            animation: fadeUp 0.6s 0.08s ease both;
        }

        .filter-inner {
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
            background: var(--white);
            border: 1px solid rgba(128,7,7,0.1);
            border-radius: 14px;
            padding: 1.1rem 1.4rem;
            box-shadow: 0 2px 16px rgba(128,7,7,0.05);
        }

        .filter-inner form { display: contents; }

        /* Row 1: search + category + submit */
        .filter-row-1 {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        /* Row 2: pill toggles */
        .filter-row-2 {
            display: flex;
            align-items: center;
            gap: 1.2rem;
            flex-wrap: wrap;
        }

        .filter-pill-group {
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        .filter-pill-group .pill-label {
            font-size: 0.72rem;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--muted);
            margin-right: 0.15rem;
            white-space: nowrap;
        }

        /* hidden radio trick */
        .filter-pill-group input[type="radio"] { display: none; }
        .filter-pill-group label.pill {
            display: inline-block;
            padding: 0.3rem 0.85rem;
            border: 1.5px solid rgba(128,7,7,0.22);
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--muted);
            cursor: pointer;
            transition: var(--transition);
            background: var(--cream);
            user-select: none;
            white-space: nowrap;
        }
        .filter-pill-group input[type="radio"]:checked + label.pill {
            background: var(--burgundy);
            color: white;
            border-color: var(--burgundy);
        }
        .filter-pill-group label.pill:hover {
            border-color: var(--burgundy);
            color: var(--burgundy);
        }

        .filter-group {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            flex: 1;
            min-width: 160px;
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
        .filter-submit:hover { background: var(--burgundy-dark); }
        .filter-submit svg { width: 13px; height: 13px; }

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

        /* ─── MOBILE FILTER TOGGLE BUTTON (hidden on desktop) ─── */
        .mobile-filter-toggle {
            display: none;
        }

        /* ─── COLLAPSIBLE PANEL (mobile only) ─── */
        .filter-panel-body {
            /* visible by default on desktop */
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
            width: 100%;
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
        .brand-card:hover .brand-logo-wrap img { transform: scale(1.05); }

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

        /* ─── CARD META BADGES (top-right overlay) ─── */
        .card-badges {
            position: absolute;
            top: 0.6rem;
            right: 0.6rem;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 0.3rem;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.22rem 0.55rem;
            border-radius: 50px;
            font-size: 0.63rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            backdrop-filter: blur(6px);
            white-space: nowrap;
        }

        /* Location badge */
        .badge-location {
            background: rgba(255,255,255,0.88);
            color: var(--burgundy);
            border: 1px solid rgba(128,7,7,0.18);
        }

        /* Stock badges */
        .badge-new    { background: rgba(34,139,34,0.12);  color: #226b22; border: 1px solid rgba(34,139,34,0.25); }
        .badge-thrift { background: rgba(180,100,20,0.12); color: #8b5a00; border: 1px solid rgba(180,100,20,0.25); }
        .badge-both   { background: rgba(128,7,7,0.09);   color: var(--burgundy); border: 1px solid rgba(128,7,7,0.2); }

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
        .brand-card:hover .brand-name { color: var(--burgundy); }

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
        .empty-state p { color: var(--muted); font-size: 0.95rem; }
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
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ══════════════════════════════════════════
           RESPONSIVE — TABLET (≤ 1024px)
        ══════════════════════════════════════════ */
        @media (max-width: 1024px) {
            .brands-grid { grid-template-columns: repeat(3, 1fr); }
        }

        /* ══════════════════════════════════════════
           RESPONSIVE — MOBILE (≤ 768px)
        ══════════════════════════════════════════ */
        @media (max-width: 768px) {

            /* Page header tighter */
            .page-header {
                margin: 1.5rem auto 0;
                padding: 0 1.1rem;
            }

            /* ── FILTER BAR ── */
            .filter-bar {
                padding: 0 1.1rem;
                margin-top: 1.4rem;
            }

            .filter-inner {
                padding: 0;
                gap: 0;
                border-radius: 14px;
                overflow: hidden;
            }

            /* ── MOBILE TOGGLE ROW ── */
            .mobile-filter-header {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                padding: 0.85rem 1rem;
            }

            /* Search input always visible inside header */
            .mobile-search-wrap {
                display: flex;
                align-items: center;
                flex: 1;
                background: var(--cream);
                border: 1.5px solid rgba(128,7,7,0.2);
                border-radius: 50px;
                overflow: hidden;
                padding: 0 0.9rem;
                gap: 0.5rem;
                transition: var(--transition);
            }
            .mobile-search-wrap:focus-within {
                border-color: var(--burgundy);
                box-shadow: 0 0 0 3px rgba(128,7,7,0.07);
                background: var(--white);
            }
            .mobile-search-wrap svg {
                width: 14px;
                height: 14px;
                color: var(--muted);
                flex-shrink: 0;
            }
            .mobile-search-wrap input {
                flex: 1;
                border: none;
                background: transparent;
                font-family: 'DM Sans', sans-serif;
                font-size: 0.88rem;
                color: var(--charcoal);
                outline: none;
                padding: 0.6rem 0;
            }
            .mobile-search-wrap input::placeholder { color: #bbb; }

            /* Filter toggle button */
            .mobile-filter-toggle {
                display: inline-flex;
                align-items: center;
                gap: 0.35rem;
                padding: 0.6rem 1rem;
                background: var(--cream);
                color: var(--burgundy);
                border: 1.5px solid rgba(128,7,7,0.22);
                border-radius: 50px;
                font-family: 'DM Sans', sans-serif;
                font-size: 0.78rem;
                font-weight: 500;
                cursor: pointer;
                transition: var(--transition);
                white-space: nowrap;
                flex-shrink: 0;
            }
            .mobile-filter-toggle.active,
            .mobile-filter-toggle:hover {
                background: var(--burgundy);
                color: white;
                border-color: var(--burgundy);
            }
            .mobile-filter-toggle svg {
                width: 13px;
                height: 13px;
            }
            /* Filter count badge on toggle */
            .filter-badge {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 17px;
                height: 17px;
                background: white;
                color: var(--burgundy);
                border-radius: 50%;
                font-size: 0.65rem;
                font-weight: 700;
                line-height: 1;
            }
            .mobile-filter-toggle:not(.active) .filter-badge {
                background: var(--burgundy);
                color: white;
            }

            /* Submit button in header (icon-only on small) */
            .mobile-submit-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 38px;
                height: 38px;
                background: var(--burgundy);
                color: white;
                border: none;
                border-radius: 50%;
                cursor: pointer;
                flex-shrink: 0;
                transition: var(--transition);
            }
            .mobile-submit-btn:hover { background: var(--burgundy-dark); }
            .mobile-submit-btn svg { width: 15px; height: 15px; }

            /* ── COLLAPSIBLE PANEL ── */
            .filter-panel-body {
                display: none;
                border-top: 1px solid rgba(128,7,7,0.08);
                animation: slideDown 0.25s ease both;
            }
            .filter-panel-body.open {
                display: block;
            }

            .filter-panel-section {
                padding: 0.9rem 1rem;
                border-bottom: 1px solid rgba(128,7,7,0.06);
            }
            .filter-panel-section:last-child {
                border-bottom: none;
            }

            .filter-panel-label {
                font-size: 0.68rem;
                font-weight: 500;
                letter-spacing: 0.12em;
                text-transform: uppercase;
                color: var(--muted);
                display: block;
                margin-bottom: 0.6rem;
            }

            /* Category select – full width */
            .mobile-category-select {
                width: 100%;
                padding: 0.65rem 2.2rem 0.65rem 1rem;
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
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23800707' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
                background-repeat: no-repeat;
                background-position: right 0.9rem center;
            }
            .mobile-category-select:focus {
                border-color: var(--burgundy);
                background-color: var(--white);
                box-shadow: 0 0 0 3px rgba(128,7,7,0.07);
            }

            /* Pill scroll row */
            .pill-scroll-row {
                display: flex;
                gap: 0.4rem;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                padding-bottom: 2px; /* prevent clipping shadows */
                scrollbar-width: none;
            }
            .pill-scroll-row::-webkit-scrollbar { display: none; }

            .filter-pill-group {
                flex-wrap: nowrap;
                flex-shrink: 0;
            }
            .filter-pill-group .pill-label { display: none; }

            /* Clear + Apply row */
            .filter-panel-actions {
                display: flex;
                gap: 0.6rem;
                padding: 0.9rem 1rem;
            }
            .panel-apply-btn {
                flex: 1;
                padding: 0.72rem;
                background: var(--burgundy);
                color: white;
                border: none;
                border-radius: 50px;
                font-family: 'DM Sans', sans-serif;
                font-size: 0.85rem;
                font-weight: 500;
                cursor: pointer;
                transition: var(--transition);
            }
            .panel-apply-btn:hover { background: var(--burgundy-dark); }
            .panel-clear-btn {
                padding: 0.72rem 1.2rem;
                background: transparent;
                color: var(--muted);
                border: 1.5px solid rgba(128,7,7,0.18);
                border-radius: 50px;
                font-family: 'DM Sans', sans-serif;
                font-size: 0.85rem;
                font-weight: 500;
                text-decoration: none;
                transition: var(--transition);
                white-space: nowrap;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            .panel-clear-btn:hover {
                background: var(--burgundy-mist);
                color: var(--burgundy);
            }

            /* ── Hide desktop-only filter elements on mobile ── */
            .filter-row-1,
            .filter-row-2,
            .desktop-only { display: none !important; }

            /* ── GRID ── */
            .brands-grid { grid-template-columns: repeat(2, 1fr); gap: 1rem; }
            .brands-container { padding: 1.2rem 1.1rem 3.5rem; }

            /* Results meta */
            .results-meta { padding: 0 1.1rem; margin-top: 1.2rem; }

            /* Footer */
            .footer-content { grid-template-columns: 1fr 1fr; gap: 2rem; }
        }

        /* ══════════════════════════════════════════
           RESPONSIVE — SMALL PHONES (≤ 480px)
        ══════════════════════════════════════════ */
        @media (max-width: 480px) {
            .brands-grid { grid-template-columns: 1fr; }
            .footer-content { grid-template-columns: 1fr; }

            /* Slightly smaller header on tiny screens */
            .mobile-filter-header { padding: 0.75rem 0.9rem; gap: 0.5rem; }
            .filter-panel-section { padding: 0.8rem 0.9rem; }
            .filter-panel-actions { padding: 0.8rem 0.9rem; }
        }

        /* ── Keep desktop header hidden on mobile (it's rebuilt as mobile-filter-header) ── */
        @media (min-width: 769px) {
            .mobile-filter-header { display: none !important; }
            .filter-panel-body    { display: contents !important; }
            .filter-panel-section { display: contents !important; }
            .filter-panel-actions { display: none !important; }
            .mobile-search-wrap   { display: none !important; }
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
            <form method="GET" action="brands.php" id="filterForm">

                <!-- ════════════════════════════════
                     MOBILE HEADER (search + toggle)
                ════════════════════════════════ -->
                <div class="mobile-filter-header">
                    <!-- Search -->
                    <div class="mobile-search-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                        </svg>
                        <input
                            type="text"
                            name="search"
                            placeholder="Search brands…"
                            value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                        >
                    </div>

                    <!-- Filters toggle -->
                    <button type="button" class="mobile-filter-toggle <?php echo $active_filter_count > 0 ? 'active' : ''; ?>" id="filterToggle" aria-expanded="false" aria-controls="filterPanel">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="4" y1="6" x2="20" y2="6"/>
                            <line x1="8" y1="12" x2="20" y2="12"/>
                            <line x1="12" y1="18" x2="20" y2="18"/>
                        </svg>
                        Filters
                        <?php if ($active_filter_count > 0): ?>
                            <span class="filter-badge"><?php echo $active_filter_count; ?></span>
                        <?php endif; ?>
                    </button>

                    <!-- Search submit (icon-only circle) -->
                    <button type="submit" class="mobile-submit-btn" aria-label="Search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                        </svg>
                    </button>
                </div>

                <!-- ════════════════════════════════
                     COLLAPSIBLE PANEL (mobile)
                     / ALWAYS VISIBLE (desktop)
                ════════════════════════════════ -->
                <div class="filter-panel-body <?php echo $active_filter_count > 0 ? 'open' : ''; ?>" id="filterPanel">

                    <!-- MOBILE: Category -->
                    <div class="filter-panel-section">
                        <span class="filter-panel-label">Category</span>
                        <select name="category" class="mobile-category-select">
                            <option value="" <?php if (!isset($_GET['category']) || $_GET['category'] === '') echo 'selected'; ?>>All Categories</option>
                            <?php
                            // Re-query categories for mobile select (result may be exhausted)
                            $categoryResult2 = $conn->query("SELECT * FROM category");
                            if ($categoryResult2 && $categoryResult2->num_rows > 0) {
                                while ($row = $categoryResult2->fetch_assoc()) {
                                    $selected = (isset($_GET['category']) && $_GET['category'] == $row['id']) ? 'selected' : '';
                                    echo "<option value='" . htmlspecialchars($row['id']) . "' $selected>" . htmlspecialchars($row['name']) . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <!-- MOBILE: Location pills -->
                    <div class="filter-panel-section">
                        <span class="filter-panel-label">Location</span>
                        <div class="pill-scroll-row">
                            <div class="filter-pill-group">
                                <input type="radio" name="location_type" id="m_loc_all" value=""
                                    <?php echo (!isset($_GET['location_type']) || $_GET['location_type'] === '') ? 'checked' : ''; ?>>
                                <label class="pill" for="m_loc_all">All</label>

                                <input type="radio" name="location_type" id="m_loc_physical" value="physical"
                                    <?php echo (isset($_GET['location_type']) && $_GET['location_type'] === 'physical') ? 'checked' : ''; ?>>
                                <label class="pill" for="m_loc_physical">Physical</label>

                                <input type="radio" name="location_type" id="m_loc_hybrid" value="hybrid"
                                    <?php echo (isset($_GET['location_type']) && $_GET['location_type'] === 'hybrid') ? 'checked' : ''; ?>>
                                <label class="pill" for="m_loc_hybrid">Hybrid</label>

                                <input type="radio" name="location_type" id="m_loc_online" value="online"
                                    <?php echo (isset($_GET['location_type']) && $_GET['location_type'] === 'online') ? 'checked' : ''; ?>>
                                <label class="pill" for="m_loc_online">Online Only</label>
                            </div>
                        </div>
                    </div>

                    <!-- MOBILE: Stock pills -->
                    <div class="filter-panel-section">
                        <span class="filter-panel-label">Stock Type</span>
                        <div class="pill-scroll-row">
                            <div class="filter-pill-group">
                                <input type="radio" name="stock_type" id="m_stock_all" value=""
                                    <?php echo (!isset($_GET['stock_type']) || $_GET['stock_type'] === '') ? 'checked' : ''; ?>>
                                <label class="pill" for="m_stock_all">All</label>

                                <input type="radio" name="stock_type" id="m_stock_new" value="new"
                                    <?php echo (isset($_GET['stock_type']) && $_GET['stock_type'] === 'new') ? 'checked' : ''; ?>>
                                <label class="pill" for="m_stock_new">New</label>

                                <input type="radio" name="stock_type" id="m_stock_thrift" value="thrift"
                                    <?php echo (isset($_GET['stock_type']) && $_GET['stock_type'] === 'thrift') ? 'checked' : ''; ?>>
                                <label class="pill" for="m_stock_thrift">Thrift</label>

                                <input type="radio" name="stock_type" id="m_stock_both" value="both"
                                    <?php echo (isset($_GET['stock_type']) && $_GET['stock_type'] === 'both') ? 'checked' : ''; ?>>
                                <label class="pill" for="m_stock_both">New & Thrift</label>
                            </div>
                        </div>
                    </div>

                    <!-- MOBILE: Actions -->
                    <div class="filter-panel-actions">
                        <?php if ($has_filters): ?>
                            <a href="brands.php" class="panel-clear-btn">Clear ✕</a>
                        <?php endif; ?>
                        <button type="submit" class="panel-apply-btn">Apply Filters</button>
                    </div>

                </div><!-- /filter-panel-body -->

                <!-- ════════════════════════════════
                     DESKTOP ROWS (unchanged)
                ════════════════════════════════ -->

                <!-- Row 1: category + search + submit -->
                <div class="filter-row-1">
                    <div class="filter-group">
                        <label for="category">Category</label>
                        <select name="category" id="category" class="filter-select">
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

                    <?php if ($has_filters): ?>
                        <a href="brands.php" class="filter-clear">Clear ✕</a>
                    <?php endif; ?>
                </div>

                <!-- Row 2: Location + Stock pill toggles -->
                <div class="filter-row-2">
                    <!-- Location pills -->
                    <div class="filter-pill-group">
                        <span class="pill-label">Location:</span>

                        <input type="radio" name="location_type" id="loc_all" value=""
                            <?php echo (!isset($_GET['location_type']) || $_GET['location_type'] === '') ? 'checked' : ''; ?>>
                        <label class="pill" for="loc_all">All</label>

                        <input type="radio" name="location_type" id="loc_physical" value="physical"
                            <?php echo (isset($_GET['location_type']) && $_GET['location_type'] === 'physical') ? 'checked' : ''; ?>>
                        <label class="pill" for="loc_physical">📍 Physical</label>

                        <input type="radio" name="location_type" id="loc_hybrid" value="hybrid"
                            <?php echo (isset($_GET['location_type']) && $_GET['location_type'] === 'hybrid') ? 'checked' : ''; ?>>
                        <label class="pill" for="loc_hybrid">🔀 Hybrid</label>

                        <input type="radio" name="location_type" id="loc_online" value="online"
                            <?php echo (isset($_GET['location_type']) && $_GET['location_type'] === 'online') ? 'checked' : ''; ?>>
                        <label class="pill" for="loc_online">🌐 Online Only</label>
                    </div>

                    <div class="filter-divider"></div>

                    <!-- Stock pills -->
                    <div class="filter-pill-group">
                        <span class="pill-label">Stock:</span>

                        <input type="radio" name="stock_type" id="stock_all" value=""
                            <?php echo (!isset($_GET['stock_type']) || $_GET['stock_type'] === '') ? 'checked' : ''; ?>>
                        <label class="pill" for="stock_all">All</label>

                        <input type="radio" name="stock_type" id="stock_new" value="new"
                            <?php echo (isset($_GET['stock_type']) && $_GET['stock_type'] === 'new') ? 'checked' : ''; ?>>
                        <label class="pill" for="stock_new">New</label>

                        <input type="radio" name="stock_type" id="stock_thrift" value="thrift"
                            <?php echo (isset($_GET['stock_type']) && $_GET['stock_type'] === 'thrift') ? 'checked' : ''; ?>>
                        <label class="pill" for="stock_thrift">Thrift</label>

                        <input type="radio" name="stock_type" id="stock_both" value="both"
                            <?php echo (isset($_GET['stock_type']) && $_GET['stock_type'] === 'both') ? 'checked' : ''; ?>>
                        <label class="pill" for="stock_both">New & Thrift</label>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <!-- ─── RESULTS META ─── -->
    <?php
        $count = $brandsResult ? $brandsResult->num_rows : 0;
        $activeSearch = isset($_GET['search']) && $_GET['search'] !== '';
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

                            <!-- Overlay badges -->
                            <div class="card-badges">
                                <?php if (!empty($brand['location_type']) && isset($location_labels[$brand['location_type']])): ?>
                                    <span class="badge badge-location">
                                        <?php echo $location_labels[$brand['location_type']]['icon']; ?>
                                        <?php echo $location_labels[$brand['location_type']]['label']; ?>
                                    </span>
                                <?php endif; ?>

                                <?php if (!empty($brand['stock_type']) && isset($stock_labels[$brand['stock_type']])): ?>
                                    <span class="badge <?php echo $stock_labels[$brand['stock_type']]['color']; ?>">
                                        <?php echo $stock_labels[$brand['stock_type']]['label']; ?>
                                    </span>
                                <?php endif; ?>
                            </div>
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

    <script>
        // ── Desktop: Auto-submit on pill change ──
        document.querySelectorAll('.filter-row-2 .filter-pill-group input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', () => radio.closest('form').submit());
        });

        // ── Mobile: Toggle filter panel ──
        const toggleBtn  = document.getElementById('filterToggle');
        const filterPanel = document.getElementById('filterPanel');

        if (toggleBtn && filterPanel) {
            toggleBtn.addEventListener('click', () => {
                const isOpen = filterPanel.classList.toggle('open');
                toggleBtn.setAttribute('aria-expanded', isOpen);
                toggleBtn.classList.toggle('active', isOpen);
            });
        }

        // ── Mobile: Keep both sets of radio inputs in sync ──
        // (desktop radios: loc_all, loc_physical… | mobile radios: m_loc_all, m_loc_physical…)
        function syncRadios(changedInput) {
            const name = changedInput.name;
            const val  = changedInput.value;
            // Find the counterpart and check it
            document.querySelectorAll(`input[type="radio"][name="${name}"]`).forEach(r => {
                r.checked = (r.value === val);
            });
        }
        document.querySelectorAll('input[type="radio"]').forEach(r => {
            r.addEventListener('change', () => syncRadios(r));
        });
    </script>
</body>
</html>