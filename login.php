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

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        $query = "SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                if ($user['id'] == 1) {
                    header("Location: admindashboard.php");
                } else {
                    header("Location: profile.php");
                }
                exit;
            } else { $error = "Invalid credentials."; }
        } else { $error = "Invalid credentials."; }
    } else { $error = "Please fill in all fields."; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Closet Culture</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --cream: #F5EFE6;
            --deep: #1A1009;
            --wine: #6B1A1A;
            --gold: #C9A84C;
            --muted: #8A7B6E;
            --base: #fff;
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
        .fashion-scene {
            position: absolute;
            inset: 0;
            z-index: 0;
            background-image: url('images/signup.jpg'); 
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
            max-width: 380px;
            animation: fadeUp 0.6s ease both;
        }

        .form-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 36px;
            font-weight: 400;
            color: var(--deep);
            margin-bottom: 6px;
        }

        .form-subtitle {
            font-size: 12px;
            font-weight: 300;
            letter-spacing: 0.08em;
            color: var(--muted);
            margin-bottom: 40px;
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

        .field input {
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

        .field input:focus {
            border-color: var(--wine);
            background: rgba(107,26,26,0.03);
        }

        .field input::placeholder {
            color: rgba(138,123,110,0.5);
            font-weight: 300;
        }

        .password-wrapper { position: relative; }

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

        .forgot-link {
            display: block;
            text-align: right;
            font-size: 11px;
            color: var(--muted);
            text-decoration: none;
            letter-spacing: 0.04em;
            margin-top: -10px;
            margin-bottom: 28px;
            transition: color 0.2s;
        }

        .forgot-link:hover { color: var(--wine); }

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
            margin-bottom: 24px;
            transition: background 0.25s, transform 0.15s;
        }

        .btn-primary:hover { background: #521212; }
        .btn-primary:active { transform: scale(0.99); }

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
        }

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

        .signup-link {
            text-align: center;
            margin-top: 28px;
            font-size: 12px;
            color: var(--muted);
            font-weight: 300;
        }

        .signup-link a {
            color: var(--wine);
            text-decoration: none;
            font-weight: 400;
            letter-spacing: 0.03em;
            border-bottom: 1px solid transparent;
            transition: border-color 0.2s;
        }

        .signup-link a:hover { border-color: var(--wine); }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }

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
    <div class="fashion-scene"></div>

    <div class="panel-left-content">
        <h2 class="brand-headline">Welcome<br><em>back</em></h2>
    </div>
</div>

<!-- RIGHT: Login Form -->
<div class="panel-right">
    <div class="form-wrap">
        <h1 class="form-title">Sign in</h1>
        <p class="form-subtitle">Good to see you again</p>

        <?php if ($error): ?>
            <div class="error-box"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="field">
                <label>Username or email</label>
                <input type="text" name="username" placeholder="Username " required>
            </div>

            <div class="field">
                <label>Password</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" placeholder="Your password" required>
                    <span class="toggle-password" onclick="togglePassword()" id="toggleLabel">Show</span>
                </div>
            </div>

            <a href="forgot-password.php" class="forgot-link">Forgot password?</a>

            <button type="submit" class="btn-primary">Sign In</button>
        </form>

        <div class="divider"><span>or</span></div>

        <a href="<?= $googleLoginUrl ?>" class="btn-google">
            <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" width="16" alt="Google">
            Continue with Google
        </a>

        <p class="signup-link">Don't have an account? <a href="register.php">Create one</a></p>
    </div>
</div>

<script>
function togglePassword() {
    const p = document.getElementById("password");
    const lbl = document.getElementById("toggleLabel");
    p.type = p.type === "password" ? "text" : "password";
    lbl.textContent = p.type === "password" ? "Show" : "Hide";
}
</script>
</body>
</html>