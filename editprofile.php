<?php
require 'db.php';
session_start();

// Check if the user is logged in
$isLoggedIn = isset($_SESSION['user_id']);

if (!$isLoggedIn) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

// Fetch user data for pre-filling
$stmt = $conn->prepare("SELECT username, profile_picture, bio FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($username, $profilePicture, $bio);
$stmt->fetch();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and update bio
    $newBio = trim($_POST['bio']);
    $newBio = !empty($newBio) ? $newBio : 'No bio available.';

    // Handle profile picture upload
    $newProfilePicture = $profilePicture;
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $uploadDir = 'uploads/';
        $uploadFile = $uploadDir . basename($_FILES['profile_picture']['name']);
        if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $uploadFile)) {
            $newProfilePicture = $uploadFile;
        }
    }

    // Update user data in the database
    $stmt = $conn->prepare("UPDATE users SET bio = ?, profile_picture = ? WHERE id = ?");
    $stmt->bind_param("ssi", $newBio, $newProfilePicture, $userId);
    $stmt->execute();
    $stmt->close();

    // Redirect back to the profile page
    header("Location: profile.php");
    exit;
}
include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Times+New+Roman&display=swap" rel="stylesheet">
    <style>
        /* Add your styles here, similar to the profile page */
        
        .profile-container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
            background-color: #fce4e4;
            border-radius: 12px;
            box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.15);
            margin: 40px auto;
            text-align: center;
            
        }
        a {
            display: inline-block;
            margin-top: 10px;
            color: #800707;
            text-decoration: none;
        }

        .btn {
            background-color: #800707;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            transition: opacity 0.3s;
            margin-top: 10px;

        }

        .btn:hover {
            opacity: 0.9;
        }
    

    </style>
</head>
<body>

    <div class="profile-container">
        <h1>Edit Profile</h1>

        <form action="editprofile.php" method="POST" enctype="multipart/form-data">
            <label for="bio">Bio:</label><br>
            <textarea name="bio" id="bio" rows="4" cols="50"><?php echo htmlspecialchars($bio); ?></textarea><br><br>

            <label for="profile_picture">Profile Picture:</label><br>
            <input type="file" name="profile_picture" id="profile_picture"><br><br>

            <button type="submit" class="btn">Update Profile</button>
            <a href="profile.php">Cancel</a>
        </form>
    </div>
</body>
</html>
