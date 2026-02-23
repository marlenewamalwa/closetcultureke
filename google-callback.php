<?php
session_start();
require_once 'vendor/autoload.php';
require 'db.php';

// Initialize Google Client
$client = new Google_Client();
$client->setClientId('668830589177-tvnclaiada06nsjom44n6bmmeirsr150.apps.googleusercontent.com');
$client->setClientSecret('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');
$client->setRedirectUri('http://localhost/closetcultureke/google-callback.php');

if (isset($_GET['code'])) {
    // 1. Exchange the authorization code for an access token
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

if (!isset($token['access_token'])) {
    die("Google token failed: " . json_encode($token));
}

$client->setAccessToken($token);


    // 2. Get user profile information from Google
    $google_service = new Google_Service_Oauth2($client);
    $google_user = $google_service->userinfo->get();
    $email = $google_user->email;
    $name = $google_user->name;
    $google_pic = $google_user->picture; 
$check = $conn->query("SHOW COLUMNS FROM users LIKE 'email'");
if ($check->num_rows == 0) {
    die("Database mismatch! Connected to: <b>" . $conn->query("SELECT DATABASE()")->fetch_row()[0] . "</b> which does NOT have the email column.");
}
    // 3. Check if this email already exists in your database
    $stmt = $conn->prepare("SELECT id, username FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // --- EXISTING USER ---
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
    } else {
        // --- NEW USER ---
        
        // Check if the name from Google is already used as a username by someone else
        $checkUser = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $checkUser->bind_param("s", $name);
        $checkUser->execute();
        $nameCheck = $checkUser->get_result();

        $finalUsername = $name;
        if ($nameCheck->num_rows > 0) {
            // Name is taken, add a random suffix (e.g., John Doe 123)
            $finalUsername = $name . rand(100, 999);
        }

        // Create a secure random password (they won't need it since they use Google)
        $hashedPassword = password_hash(bin2hex(random_bytes(10)), PASSWORD_DEFAULT);

        // Insert the new user into the database
        $insert = $conn->prepare("INSERT INTO users (username, email, password, profile_picture) VALUES (?, ?, ?, ?)");
        $insert->bind_param("ssss", $finalUsername, $email, $hashedPassword, $google_pic);
        
        if ($insert->execute()) {
            $_SESSION['user_id'] = $conn->insert_id;
            $_SESSION['username'] = $finalUsername;
        } else {
            die("Error creating account: " . $conn->error);
        }
    }

    // 4. Redirect Logic (Matches your manual login)
    if ($_SESSION['user_id'] == 1) {
        header("Location: admindashboard.php");
    } else {
        header("Location: profile.php");
    }
    exit();

} else {
    // If someone hits this page without a Google code, send them back to login
    header("Location: login.php");
    exit();
}
?>