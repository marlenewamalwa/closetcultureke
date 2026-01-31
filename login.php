<?php
session_start();
require_once 'vendor/autoload.php';
require 'db.php';

// Google Client Setup
$client = new Google_Client();
$client->setClientId('668830589177-tvnclaiada06nsjom44n6bmmeirsr150.apps.googleusercontent.com');
$client->setClientSecret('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');
$client->setRedirectUri('http://localhost/cck/google-callback.php');
$client->addScope('email');
$client->addScope('profile');
$googleLoginUrl = $client->createAuthUrl();

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        // Query by username OR email for better user experience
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
    <title>Login - Closet Culture</title>
    <style>
        body { font-family: 'Playfair Display', serif; background-color: #f2f2f2; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-container { background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); width: 100%; max-width: 400px; text-align: center; }
        h2 { color: #800707; margin-bottom: 1.5rem; }
        input { width: 100%; padding: 0.9rem; margin: 0.5rem 0; border: 2px solid #800707; border-radius: 10px; box-sizing: border-box; }
        button { width: 100%; background: #800707; color: white; padding: 1rem; border: none; border-radius: 10px; cursor: pointer; font-weight: 700; margin-top: 1rem; }
        .google-btn { display: block; border: 1px solid #800707; padding: 0.8rem; border-radius: 10px; text-decoration: none; color: #333; font-weight: 600; margin-top: 15px; }
        .error-message { color: #b00000; font-weight: 600; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
        <?php if ($error): ?><p class="error-message"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        
        <form action="login.php" method="POST">
            <input type="text" name="username" placeholder="Username or Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <a href="<?= $googleLoginUrl ?>" class="google-btn">
            <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" width="18" style="vertical-align:middle; margin-right:8px;">
            Login with Google
        </a>
        <br>
        <a href="register.php" style="color:#800707; text-decoration:none; font-size:14px;">Don't have an account? Sign up</a>
    </div>
</body>
</html>