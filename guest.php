<?php
session_start();

// Redirect logged in users to homepage
if (isset($_SESSION['user']) || isset($_SESSION['admin'])) {
    header('Location: index.php');
    exit;
}
include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Guest | Closet Culture</title>
    <style>
        body {
            font-family: 'Helvetica Neue', sans-serif;
            margin: 0;
            padding: 0;
            background: #FAF3F3;
            color: #333;
            line-height: 1.6;
            text-align: center;
        }

        .container {
            max-width: 700px;
            margin: 80px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }

        h1 {
            color: #800707;
        }

        p {
            margin: 20px 0;
        }

        .cta-btn {
            display: inline-block;
            margin: 10px;
            padding: 12px 20px;
            background: #800707;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        .cta-btn:hover {
            background: #B31312;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Welcome to Closet Culture</h1>
        <p>Discover unique closets, exclusive fashion finds, and a vibrant community of style enthusiasts.</p>

        <p>To get the full experience, including adding your own brand, selling your own products, and connecting with other sellers:</p>

        <a href="register.php" class="cta-btn">Create an Account</a>
        <p>Or </p>
        <a href="marketplace.php" class="cta-btn">Explore Brands</a>
    </div>

</body>
</html>
