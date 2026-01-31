<?php
session_start();
require_once 'vendor/autoload.php'; // Load Google Library
require 'db.php'; // Database connection

// 1. Setup Google Client for the "Register with Google" button
$client = new Google_Client();
$client->setClientId('668830589177-tvnclaiada06nsjom44n6bmmeirsr150.apps.googleusercontent.com');
$client->setClientSecret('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');
$client->setRedirectUri('https://www.closetculture.co.ke/google-callback.php');
$client->addScope('email');
$client->addScope('profile');
$googleLoginUrl = $client->createAuthUrl();

// Redirect if a user is already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: profile.php');
    exit;
}

$error = ''; 

// Handle Manual Registration Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $bio = $_POST['bio'] ?? ''; 
    $profilePicture = 'uploads/icon.jpg';

    // Handle profile picture upload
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
                $error = "❌ Failed to upload profile picture.";
            }
        } else {
            $error = "❌ Invalid file format or size.";
        }
    }

    // Validation
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Please fill out all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (!preg_match('/^(?=.*[A-Z]).{8,}$/', $password)) {
        $error = 'Password must be at least 8 characters long and include one uppercase letter.';
    } else {
        // Check if username OR email already exists
        $stmt = $conn->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'Username or Email is already taken.';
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
    <title>Register - Closet Culture</title>
    <style>
        body { font-family: 'Helvetica Neue', Arial, sans-serif; background-color: #FAF3F3; margin: 0; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .container { width: 100%; max-width: 450px; padding: 30px; background-color: white; border-radius: 12px; box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.1); text-align: center; }
        h1 { color: #800707; margin-bottom: 20px; }
        label { font-size: 14px; color: #800707; font-weight: bold; display: block; text-align: left; margin-bottom: 5px; }
        input[type="text"], input[type="email"], input[type="password"], textarea { width: 100%; padding: 12px; margin-bottom: 15px; border-radius: 8px; border: 1px solid #ddd; box-sizing: border-box; outline: none; }
        input:focus { border-color: #800707; }
        button { width: 100%; background-color: #800707; color: white; padding: 14px; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; font-weight: 600; margin-bottom: 15px; }
        button:hover { background-color: #650505; }
        .error-msg { color: #b00000; font-weight: bold; margin-bottom: 15px; }
        .password-wrapper { position: relative; }
        .toggle-password { position: absolute; right: 10px; top: 12px; cursor: pointer; font-size: 12px; color: #800707; }
        .google-btn { display: block; background-color: #fff; color: #555; border: 1px solid #800707; padding: 12px; border-radius: 8px; text-decoration: none; font-weight: 600; margin-top: 10px; }
        .divider { margin: 20px 0; border-bottom: 1px solid #eee; position: relative; }
        .divider span { position: absolute; top: -10px; background: #fff; padding: 0 10px; left: 50%; transform: translateX(-50%); color: #aaa; font-size: 12px; }
    </style>
</head>
<body>

<div class="container">
    <h1>Create Account</h1>

    <?php if ($error): ?>
        <p class="error-msg"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form action="register.php" method="POST" enctype="multipart/form-data">
        <input type="text" name="username" placeholder="Username" value="<?= htmlspecialchars($username ?? '') ?>" required>
        <input type="email" name="email" placeholder="Email Address" value="<?= htmlspecialchars($email ?? '') ?>" required>

        <div class="password-wrapper">
            <input type="password" id="password" name="password" placeholder="Password (8+ chars, 1 Uppercase)" required>
            <span class="toggle-password" onclick="togglePassword()">Show</span>
        </div>

        <textarea name="bio" placeholder="Short bio..."></textarea>
        
        <label>Profile Picture</label>
        <input type="file" name="profile_picture" accept="image/*">

        <button type="submit">Create Account</button>
    </form>

    <div class="divider"><span>OR</span></div>

    <a href="<?= $googleLoginUrl ?>" class="google-btn">
        <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" width="15" style="margin-right:8px"> Register with Google
    </a>

    <p style="margin-top:20px;"><a href="login.php" style="color:#800707; text-decoration:none;">Already have an account? Log In</a></p>
</div>

<script>
function togglePassword() {
    const p = document.getElementById("password");
    p.type = p.type === "password" ? "text" : "password";
}
</script>
</body>
</html>