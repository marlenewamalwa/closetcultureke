<?php
session_start();
require_once 'vendor/autoload.php';
require 'db.php';

$client = new Google_Client();
$client->setClientId('668830589177-tvnclaiada06nsjom44n6bmmeirsr150.apps.googleusercontent.com');
$client->setClientSecret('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');
$client->setRedirectUri('http://localhost/closetcultureke/google-callback.php');
$client->addScope('email');
$client->addScope('profile');
$googleLoginUrl = $client->createAuthUrl();

if (isset($_SESSION['user_id'])) {
    header('Location: profile.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $bio = $_POST['bio'] ?? '';
    $profilePicture = 'uploads/icon.jpg';

    if (!empty($_FILES['profile_picture']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) { mkdir($targetDir, 0777, true); }
        $fileName = time() . "_" . basename($_FILES['profile_picture']['name']);
        $targetFile = $targetDir . $fileName;
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        if (in_array($fileType, ['jpg', 'jpeg', 'png']) && $_FILES['profile_picture']['size'] <= 2000000) {
            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $targetFile)) {
                $profilePicture = $targetFile;
            } else {
                $error = "Failed to upload profile picture.";
            }
        } else {
            $error = "Invalid file format or size.";
        }
    }

    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Please fill out all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (!preg_match('/^(?=.*[A-Z]).{4,}$/', $password)) {
        $error = 'Password must be at least 4 characters and include one uppercase letter.';
    } else {
        $stmt = $conn->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = 'Username or email is already taken.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('INSERT INTO users (username, email, password, profile_picture, bio) VALUES (?, ?, ?, ?, ?)');
            $stmt->bind_param('sssss', $username, $email, $hashedPassword, $profilePicture, $bio);
            if ($stmt->execute()) {
                header('Location: login.php');
                exit;
            } else {
                $error = 'An error occurred. Please try again.';
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Closet Culture</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --cream: #F5EFE6;
            --deep: #1A1009;
            --wine: #6B1A1A;
            --gold: #C9A84C;
            --muted: #8A7B6E;
            --border: rgba(107, 26, 26, 0.15);
        }

        body {
            font-family: 'Jost', sans-serif;
            background-color: var(--cream);
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* ── LEFT PANEL ── */
        .panel-left {
            position: relative;
            overflow: hidden;
            background: var(--deep);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 60px;
        }

        .panel-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                linear-gradient(160deg, rgba(107,26,26,0.55) 0%, transparent 50%),
                linear-gradient(to top, rgba(26,16,9,0.92) 0%, transparent 55%);
            z-index: 1;
        }

        /* Background image */
        .wardrobe-scene {
            position: absolute;
            inset: 0;
            z-index: 0;
            background-image: url('images/register.jpg'); /* ← swap filename here */
            background-size: cover;
            background-position: center top;
        }

        .panel-left-content {
            position: relative;
            z-index: 2;
        }

        .brand-eyebrow {
            font-family: 'Jost', sans-serif;
            font-weight: 300;
            font-size: 11px;
            letter-spacing: 0.35em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 16px;
        }

        .brand-headline {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 300;
            font-size: clamp(36px, 4vw, 52px);
            line-height: 1.1;
            color: #fff;
            margin-bottom: 20px;
        }

        .brand-headline em {
            font-style: italic;
            color: var(--gold);
        }

        .brand-sub {
            font-size: 13px;
            font-weight: 300;
            color: rgba(255,255,255,0.55);
            letter-spacing: 0.04em;
            line-height: 1.7;
            max-width: 280px;
        }

        .decorative-line {
            width: 40px;
            height: 1px;
            background: var(--gold);
            margin-bottom: 24px;
            opacity: 0.7;
        }

        /* ── RIGHT PANEL ── */
        .panel-right {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 56px;
            background: var(--cream);
            overflow-y: auto;
        }

        .form-wrap {
            width: 100%;
            max-width: 400px;
        }

        .form-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 32px;
            font-weight: 400;
            color: var(--deep);
            margin-bottom: 6px;
        }

        .form-subtitle {
            font-size: 12px;
            font-weight: 300;
            letter-spacing: 0.08em;
            color: var(--muted);
            margin-bottom: 36px;
        }

        .error-box {
            background: rgba(107,26,26,0.07);
            border-left: 3px solid var(--wine);
            padding: 12px 16px;
            border-radius: 2px;
            font-size: 12.5px;
            color: var(--wine);
            margin-bottom: 24px;
            letter-spacing: 0.02em;
        }

        .field {
            margin-bottom: 18px;
        }

        .field label {
            display: block;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 7px;
        }

        .field input[type="text"],
        .field input[type="email"],
        .field input[type="password"],
        .field textarea {
            width: 100%;
            padding: 13px 16px;
            background: transparent;
            border: 1px solid var(--border);
            border-radius: 3px;
            font-family: 'Jost', sans-serif;
            font-size: 14px;
            font-weight: 300;
            color: var(--deep);
            outline: none;
            transition: border-color 0.25s, background 0.25s;
            -webkit-appearance: none;
        }

        .field input:focus,
        .field textarea:focus {
            border-color: var(--wine);
            background: rgba(107,26,26,0.03);
        }

        .field input::placeholder,
        .field textarea::placeholder {
            color: rgba(138,123,110,0.5);
            font-weight: 300;
        }

        .field textarea {
            resize: vertical;
            min-height: 80px;
        }

        .password-wrapper {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--muted);
            font-size: 11px;
            letter-spacing: 0.1em;
            font-weight: 400;
            text-transform: uppercase;
            user-select: none;
            transition: color 0.2s;
        }

        .toggle-password:hover { color: var(--wine); }

        /* File input styling */
        .file-label {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border: 1px dashed var(--border);
            border-radius: 3px;
            cursor: pointer;
            transition: border-color 0.25s;
            font-size: 13px;
            color: var(--muted);
            font-weight: 300;
        }

        .file-label:hover { border-color: var(--wine); color: var(--wine); }

        .file-label svg { flex-shrink: 0; }

        input[type="file"] { display: none; }

        .file-name {
            font-size: 11px;
            color: var(--muted);
            margin-top: 6px;
            padding-left: 4px;
        }

        /* CTA Button */
        .btn-primary {
            width: 100%;
            background: var(--wine);
            color: #fff;
            border: none;
            padding: 15px;
            border-radius: 3px;
            font-family: 'Jost', sans-serif;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            cursor: pointer;
            margin-top: 8px;
            margin-bottom: 24px;
            transition: background 0.25s, transform 0.15s;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(255,255,255,0);
            transition: background 0.2s;
        }

        .btn-primary:hover { background: #521212; }
        .btn-primary:active { transform: scale(0.99); }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 20px;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        .divider span {
            font-size: 10px;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--muted);
            font-weight: 400;
        }

        /* Google Button */
        .btn-google {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 13px;
            background: transparent;
            border: 1px solid var(--border);
            border-radius: 3px;
            color: var(--deep);
            text-decoration: none;
            font-family: 'Jost', sans-serif;
            font-size: 12px;
            font-weight: 400;
            letter-spacing: 0.08em;
            transition: border-color 0.25s, background 0.25s;
        }

        .btn-google:hover {
            border-color: var(--wine);
            background: rgba(107,26,26,0.04);
        }

        .login-link {
            text-align: center;
            margin-top: 28px;
            font-size: 12px;
            color: var(--muted);
            font-weight: 300;
        }

        .login-link a {
            color: var(--wine);
            text-decoration: none;
            font-weight: 400;
            letter-spacing: 0.03em;
            border-bottom: 1px solid transparent;
            transition: border-color 0.2s;
        }

        .login-link a:hover { border-color: var(--wine); }

        /* ── ANIMATIONS ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .form-wrap { animation: fadeUp 0.6s ease both; }
        .field:nth-child(1) { animation: fadeUp 0.6s 0.1s ease both; }
        .field:nth-child(2) { animation: fadeUp 0.6s 0.15s ease both; }
        .field:nth-child(3) { animation: fadeUp 0.6s 0.2s ease both; }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            body { grid-template-columns: 1fr; }
            .panel-left { display: none; }
            .panel-right { padding: 40px 28px; }
        }
    </style>
</head>
<body>

<!-- LEFT: Fashion Visual Panel -->
<div class="panel-left">
    <div class="wardrobe-scene"></div>

    <div class="panel-left-content">
        <div class="decorative-line"></div>
        <h2 class="brand-headline">Welcome to<br><em>Closet Culture</em></h2>
    </div>
</div>

<!-- RIGHT: Registration Form -->
<div class="panel-right">
    <div class="form-wrap">
        <h1 class="form-title">Create account</h1>
        <p class="form-subtitle">Join the culture</p>

        <?php if ($error): ?>
            <div class="error-box"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="register.php" method="POST" enctype="multipart/form-data">

            <div class="field">
                <label>Username</label>
                <input type="text" name="username" placeholder="Username" value="<?= htmlspecialchars($username ?? '') ?>" required>
            </div>

            <div class="field">
                <label>Email address</label>
                <input type="email" name="email" placeholder="you@example.com" value="<?= htmlspecialchars($email ?? '') ?>" required>
            </div>

            <div class="field">
                <label>Password</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" placeholder="Min. 4 chars, 1 uppercase" required>
                    <span class="toggle-password" onclick="togglePassword()" id="toggleLabel">Show</span>
                </div>
            </div>

            <div class="field">
                <label>Short bio <span style="font-weight:300;opacity:0.6;">(optional)</span></label>
                <textarea name="bio" placeholder="What's your style story?"></textarea>
            </div>

            <div class="field">
                <label>Profile picture <span style="font-weight:300;opacity:0.6;">(optional)</span></label>
                <label class="file-label" for="profile_picture">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M17 8l-5-5-5 5M12 3v12"/>
                    </svg>
                    <span id="fileName">Upload an image (JPG or PNG, max 2MB)</span>
                </label>
                <input type="file" name="profile_picture" id="profile_picture" accept="image/*" onchange="updateFileName(this)">
            </div>

            <button type="submit" class="btn-primary">Create Account</button>
        </form>

        <div class="divider"><span>or</span></div>

        <a href="<?= $googleLoginUrl ?>" class="btn-google">
            <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" width="16" alt="Google">
            Continue with Google
        </a>

        <p class="login-link">Already have an account? <a href="login.php">Sign in</a></p>
    </div>
</div>

<script>
function togglePassword() {
    const p = document.getElementById("password");
    const lbl = document.getElementById("toggleLabel");
    if (p.type === "password") {
        p.type = "text";
        lbl.textContent = "Hide";
    } else {
        p.type = "password";
        lbl.textContent = "Show";
    }
}

function updateFileName(input) {
    const label = document.getElementById("fileName");
    if (input.files && input.files[0]) {
        label.textContent = input.files[0].name;
    } else {
        label.textContent = "Upload an image (JPG or PNG, max 2MB)";
    }
}
</script>
</body>
</html>