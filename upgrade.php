<?php

session_start();
include 'db.php'; // Database connection
$sellerId = $_SESSION['user_id'];

// Fetch current subscription status
$userQuery = "SELECT subscription FROM users WHERE id = ?";
$stmtUser = $conn->prepare($userQuery);
$stmtUser->bind_param("i", $sellerId);
$stmtUser->execute();
$resultUser = $stmtUser->get_result();
$user = $resultUser->fetch_assoc();
$subscription = $user['subscription'];
$stmtUser->close();

// If already premium, redirect
if ($subscription === "premium") {
    header("Location: profile.php");
    exit();
}

// Handle payment confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<script>
        alert('Your payment is being confirmed. Your account will be upgraded as soon as possible.');
        window.location.href = 'profile.php';
    </script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4223257272637019"
     crossorigin="anonymous"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upgrade to Premium</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            max-width: 500px;
            background-color: #fce4e4;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            text-align: center;
        }
        h1 {
            color: #800707;
            font-family: 'Playfair Display', serif;
        }
        p {
            color: #333;
            font-size: 1.1rem;
            margin-bottom: 20px;
        }
        .instructions {
            background-color: #ffdddd;
            padding: 15px;
            border-radius: 5px;
            font-weight: bold;
            text-align: left;
        }
        button {
            background-color: #800707;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #a50a0a;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Upgrade to Premium</h2>
        <h2>KES300</h2>
        <p>With a premium subscription, you can enjoy:</p>
        <ul>
            <li>Unlimited product listings</li>
            <li>Priority support</li>
            <li>Advanced seller analytics</li>
        </ul>
        <div class="instructions">
            <p><strong>How to Pay with Lipa na Pochi:</strong></p>
            <ol>
                <li>Go to M-Pesa on your phone.</li>
                <li>Select Lipa na M-Pesa.</li>
                <li>Choose <strong>Buy Goods and Services</strong>.</li>
                <li>Enter the Till Number: <strong>3393634</strong></li>
                <li>Enter the amount: <strong>KES 300</strong></li>
                <li>Confirm and complete the payment.</li>
            </ol>
            <p>After payment, click the button below.</p>
        </div>
        <form method="POST">
            <button type="submit">I Have Paid</button>
        </form>
    </div>
</body>
</html>