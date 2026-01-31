<?php
include 'db.php';

$today = date('Y-m-d');

// Check for subscriptions expiring in 3 days
$sql = "SELECT id, username FROM users WHERE subscription = 'premium' AND DATE(subscription_expires_at) = DATE_ADD(CURDATE(), INTERVAL 3 DAY)";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    $userId = $row['id'];
    $message = "Reminder: Your Premium subscription expires in 3 days. Renew now to continue enjoying premium features.";
    
    // Insert as an inbox message
    $conn->query("INSERT INTO messages (sender_id, receiver_id, message, created_at) 
                  VALUES (0, $userId, '$message', NOW())");
}

// Check for expired subscriptions
$sql = "SELECT id FROM users WHERE subscription = 'premium' AND DATE(subscription_expires_at) <= CURDATE()";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    $userId = $row['id'];
    $conn->query("UPDATE users SET subscription = 'free', subscription_expires_at = NULL WHERE id = $userId");

    $message = "Your Premium subscription has expired. Renew now to regain access to premium features.";
    
    // Insert expiry notice as an inbox message
    $conn->query("INSERT INTO messages (sender_id, receiver_id, message, created_at) 
                  VALUES (0, $userId, '$message', NOW())");
}

$conn->close();
?>
