<?php
// Include database connection
include 'db.php';
session_start();

// Check if the user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$username = 'Guest';
$profilePicture = 'uploads/logos/user.png';
$bio = '';
$brandsResult = null;

if ($isLoggedIn) {
    $userId = $_SESSION['user_id'];

    // 1. Fetch user data
    $stmt = $conn->prepare("SELECT username, profile_picture, bio FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $stmt->bind_result($username, $profilePicture, $bio);
    $stmt->fetch();
    $stmt->close();

    // 2. Fetch user's brands — including new fields
    $stmt = $conn->prepare("SELECT id, name, description, logo, location_type, stock_type FROM brands WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $brandsResult = $stmt->get_result();
}
include 'header.php';

$location_labels = [
    'physical' => ['label' => 'Physical',    'icon' => '📍'],
    'hybrid'   => ['label' => 'Hybrid',      'icon' => '🔀'],
    'online'   => ['label' => 'Online Only', 'icon' => '🌐'],
];
$stock_labels = [
    'new'    => ['label' => 'New',          'class' => 'badge-new'],
    'thrift' => ['label' => 'Thrift',       'class' => 'badge-thrift'],
    'both'   => ['label' => 'New & Thrift', 'class' => 'badge-both'],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="images/fav.png">
    <title><?php echo htmlspecialchars($username); ?>'s Profile</title>
    <style>
        :root {
            --crimson: #800707;
            --crimson-dark: #5a0404;
            --crimson-light: #fce8e8;
            --crimson-muted: rgba(128,7,7,0.08);
            --text-primary: #1a1a1a;
            --text-secondary: #6b6b6b;
            --text-muted: #a0a0a0;
            --surface: #ffffff;
            --surface-alt: #fafafa;
            --border: #f0eded;
            --border-hover: #e8d5d5;
            --shadow-sm: 0 1px 4px rgba(128,7,7,0.06);
            --shadow-md: 0 4px 20px rgba(128,7,7,0.1);
            --shadow-lg: 0 12px 40px rgba(128,7,7,0.14);
            --radius-sm: 10px;
            --radius-md: 16px;
            --radius-lg: 24px;
            --radius-xl: 32px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--text-primary);
            background: #f7f2f2;
            min-height: 100vh;
        }

        /* ── PAGE WRAPPER ── */
        .page-wrapper {
            max-width: 820px;
            margin: 0 auto;
            padding: 40px 20px 80px;
        }

        /* ── PROFILE CARD ── */
        .profile-card {
            background: var(--surface);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 24px;
            animation: slideUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .profile-banner {
            height: 110px;
            background: linear-gradient(135deg, #c42020 0%, #800707 40%, #4a0404 100%);
            position: relative;
        }
        .profile-banner::after {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Ccircle cx='30' cy='30' r='20'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .profile-body {
            padding: 0 36px 36px;
            text-align: center;
        }

        .avatar-wrap {
            display: inline-block;
            margin-top: -54px;
            position: relative;
            z-index: 2;
        }
        .avatar-wrap img {
            width: 108px;
            height: 108px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--surface);
            box-shadow: 0 4px 20px rgba(128,7,7,0.2);
            display: block;
            transition: transform 0.3s ease;
        }
        .avatar-wrap img:hover { transform: scale(1.04); }

        .profile-name {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 800;
            color: var(--crimson);
            margin: 16px 0 8px;
            letter-spacing: -0.5px;
        }

        .profile-bio {
            color: var(--text-secondary);
            font-size: 0.95rem;
            max-width: 500px;
            margin: 0 auto 28px;
            line-height: 1.75;
            font-weight: 400;
        }

        .btn-row {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            padding: 10px 22px;
            border-radius: var(--radius-sm);
            font-family: 'DM Sans', sans-serif;
            font-weight: 600;
            font-size: 0.88rem;
            cursor: pointer;
            border: none;
            transition: all 0.25s ease;
            letter-spacing: 0.01em;
        }
        .btn-primary {
            background: var(--crimson);
            color: white;
            box-shadow: 0 2px 10px rgba(128,7,7,0.25);
        }
        .btn-primary:hover {
            background: var(--crimson-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(128,7,7,0.3);
        }
        .btn-ghost {
            background: var(--crimson-muted);
            color: var(--crimson);
            border: 1px solid var(--border-hover);
        }
        .btn-ghost:hover {
            background: var(--crimson-light);
            transform: translateY(-2px);
        }
        .btn:active { transform: translateY(0) !important; }

        /* ── BRANDS SECTION ── */
        .brands-card {
            background: var(--surface);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-lg);
            padding: 36px;
            animation: slideUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) 0.1s both;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--crimson);
        }

        /* ── BRAND CARD ── */
        .brand-list { display: flex; flex-direction: column; gap: 14px; }

        .brand-card {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 18px 20px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border);
            background: var(--surface-alt);
            transition: all 0.25s ease;
            position: relative;
        }
        .brand-card:hover {
            background: var(--surface);
            border-color: var(--border-hover);
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .brand-logo {
            width: 66px;
            height: 66px;
            border-radius: var(--radius-sm);
            object-fit: cover;
            flex-shrink: 0;
            box-shadow: var(--shadow-sm);
        }

        .brand-info { flex: 1; min-width: 0; }
        .brand-name {
            font-weight: 700;
            font-size: 1rem;
            color: var(--text-primary);
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .brand-desc {
            font-size: 0.84rem;
            color: var(--text-secondary);
            line-height: 1.55;
            margin-bottom: 10px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* ── BADGES ── */
        .brand-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.02em;
        }
        .badge-location {
            background: var(--crimson-muted);
            color: var(--crimson);
            border: 1px solid rgba(128,7,7,0.15);
        }
        .badge-new    { background: rgba(22,120,22,0.09); color: #176017; border: 1px solid rgba(22,120,22,0.2); }
        .badge-thrift { background: rgba(160,90,10,0.09); color: #7a4a05; border: 1px solid rgba(160,90,10,0.2); }
        .badge-both   { background: var(--crimson-muted); color: var(--crimson); border: 1px solid rgba(128,7,7,0.15); }

        /* ── BRAND ACTIONS ── */
        .brand-actions {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex-shrink: 0;
        }
        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            width: 80px;
            padding: 7px 0;
            border-radius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .action-edit {
            background: #f0f0f0;
            color: #444;
        }
        .action-edit:hover {
            background: #e0e0e0;
            color: #111;
            transform: translateY(-1px);
        }
        .action-delete {
            background: rgba(200,30,30,0.08);
            color: #c01a1a;
            border: 1px solid rgba(200,30,30,0.15);
        }
        .action-delete:hover {
            background: rgba(200,30,30,0.16);
            transform: translateY(-1px);
        }

        /* ── DIVIDER ── */
        .divider {
            height: 1px;
            background: var(--border);
            margin: 28px 0 24px;
        }

        /* ── EMPTY STATE ── */
        .empty-state {
            text-align: center;
            padding: 52px 20px;
        }
        .empty-icon {
            font-size: 3rem;
            margin-bottom: 12px;
            opacity: 0.5;
        }
        .empty-state p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        /* ── DELETE CONFIRM MODAL ── */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            backdrop-filter: blur(4px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        .modal-overlay.active { display: flex; }
        .modal {
            background: white;
            border-radius: var(--radius-lg);
            padding: 36px;
            max-width: 380px;
            width: 90%;
            text-align: center;
            box-shadow: 0 24px 60px rgba(0,0,0,0.2);
            animation: popIn 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .modal-icon { font-size: 2.5rem; margin-bottom: 12px; }
        .modal h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 8px;
        }
        .modal p {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 24px;
            line-height: 1.6;
        }
        .modal-actions {
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        .btn-cancel {
            background: #f0f0f0;
            color: #555;
            padding: 10px 24px;
            border-radius: 9px;
            font-weight: 600;
            font-size: 0.88rem;
            cursor: pointer;
            border: none;
            font-family: 'DM Sans', sans-serif;
            transition: all 0.2s;
        }
        .btn-cancel:hover { background: #e3e3e3; }
        .btn-confirm-delete {
            background: #c01a1a;
            color: white;
            padding: 10px 24px;
            border-radius: 9px;
            font-weight: 600;
            font-size: 0.88rem;
            cursor: pointer;
            border: none;
            font-family: 'DM Sans', sans-serif;
            transition: all 0.2s;
            text-decoration: none;
        }
        .btn-confirm-delete:hover { background: #a01515; }

        /* ── ANIMATIONS ── */
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes popIn {
            from { opacity: 0; transform: scale(0.92); }
            to   { opacity: 1; transform: scale(1); }
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 640px) {
            .page-wrapper { padding: 24px 14px 60px; }
            .profile-body { padding: 0 20px 28px; }
            .brands-card { padding: 24px 18px; }
            .profile-name { font-size: 1.6rem; }
            .brand-card { flex-wrap: wrap; }
            .brand-logo { width: 52px; height: 52px; }
            .brand-actions { flex-direction: row; flex-wrap: wrap; width: 100%; }
            .action-btn { flex: 1; }
            .section-header { flex-direction: column; align-items: flex-start; gap: 14px; }
        }
    </style>
</head>
<body>

<div class="page-wrapper">

    <!-- ── PROFILE CARD ── -->
    <div class="profile-card">
        <div class="profile-banner"></div>
        <div class="profile-body">
            <div class="avatar-wrap">
                <img src="<?php echo htmlspecialchars($profilePicture ?: 'uploads/profiles/user.png'); ?>" alt="Profile Picture">
            </div>
            <h1 class="profile-name"><?php echo htmlspecialchars($username); ?></h1>
            <p class="profile-bio"><?php echo nl2br(htmlspecialchars($bio ?: 'No bio yet — add one to tell the world about yourself.')); ?></p>

            <div class="btn-row">
                <?php if ($isLoggedIn): ?>
                    <a href="editprofile.php" class="btn btn-primary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Edit Profile
                    </a>
                    <a href="logout.php" class="btn btn-ghost">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        Logout
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary">Login to Access Profile</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ── BRANDS CARD ── -->
    <?php if ($isLoggedIn): ?>
    <div class="brands-card">
        <div class="section-header">
            <h2 class="section-title">My Brands</h2>
            <a href="addbrand.php" class="btn btn-primary" style="padding: 9px 18px; font-size:0.84rem;">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Add Brand
            </a>
        </div>

        <?php if ($brandsResult && $brandsResult->num_rows > 0): ?>
        <div class="brand-list">
            <?php while ($brand = $brandsResult->fetch_assoc()): ?>
            <div class="brand-card">
                <img class="brand-logo" src="uploads/logos/<?php echo htmlspecialchars($brand['logo']); ?>" alt="Logo">

                <div class="brand-info">
                    <div class="brand-name"><?php echo htmlspecialchars($brand['name']); ?></div>
                    <div class="brand-desc"><?php echo htmlspecialchars($brand['description']); ?></div>
                    <div class="brand-badges">
                        <?php if (!empty($brand['location_type']) && isset($location_labels[$brand['location_type']])): ?>
                            <span class="badge badge-location">
                                <?php echo $location_labels[$brand['location_type']]['icon']; ?>
                                <?php echo $location_labels[$brand['location_type']]['label']; ?>
                            </span>
                        <?php endif; ?>
                        <?php if (!empty($brand['stock_type']) && isset($stock_labels[$brand['stock_type']])): ?>
                            <span class="badge <?php echo $stock_labels[$brand['stock_type']]['class']; ?>">
                                <?php echo $stock_labels[$brand['stock_type']]['label']; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="brand-actions">
                    <a href="editbrand.php?id=<?php echo $brand['id']; ?>" class="action-btn action-edit">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Edit
                    </a>
                    <button class="action-btn action-delete"
                        onclick="confirmDelete(<?php echo $brand['id']; ?>, '<?php echo htmlspecialchars(addslashes($brand['name'])); ?>')">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                        Delete
                    </button>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">🏪</div>
            <p>You haven't added any brands yet.</p>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

</div>

<!-- ── DELETE CONFIRM MODAL ── -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal">
        <div class="modal-icon">🗑️</div>
        <h3>Delete Brand?</h3>
        <p>Are you sure you want to delete <strong id="brandNameText"></strong>? This action cannot be undone.</p>
        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeModal()">Cancel</button>
            <a href="deletebrand.php" id="confirmDeleteLink" class="btn-confirm-delete">Delete</a>
        </div>
    </div>
</div>

<script>
    function confirmDelete(id, name) {
        document.getElementById('brandNameText').textContent = name;
        document.getElementById('confirmDeleteLink').href = 'deletebrand.php?id=' + id;
        document.getElementById('deleteModal').classList.add('active');
    }
    function closeModal() {
        document.getElementById('deleteModal').classList.remove('active');
    }
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });
</script>

</body>
<?php include 'footer.php'; ?>
</html>