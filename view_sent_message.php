<?php
session_start();
require 'db.php'; // Using your existing db file for consistency

// 1. Handle Guest Login
if (!isset($_SESSION['user_id'])) {
    // Redirect to login and remember where they wanted to go
    $_SESSION['redirect_to'] = $_SERVER['REQUEST_URI'];
    header("Location: login.php?error=please_login");
    exit;
}

$user_id = $_SESSION['user_id'];
$message_id = isset($_GET['id']) ? (int)$_GET['id'] : null;

$messageFound = false;
$messageData = null;

// 2. Handle Case where ID is missing or selected
if ($message_id) {
    // Use prepared statements to prevent SQL Injection (replacing your $mysqli->query)
    $stmt = $conn->prepare("SELECT m.*, u.username AS receiver_name 
                            FROM messages m 
                            JOIN users u ON m.receiver_id = u.id 
                            WHERE m.id = ? AND m.sender_id = ?");
    $stmt->bind_param("ii", $message_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $messageData = $result->fetch_assoc();
        $messageFound = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Message - Closet Culture</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f9f9f9; padding: 20px; }
        .message-container { 
            max-width: 600px; 
            margin: 40px auto; 
            background: white; 
            padding: 30px; 
            border-radius: 12px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
        }
        h2 { color: #800707; border-bottom: 2px solid #fce4e4; padding-bottom: 10px; }
        .meta { font-size: 0.9em; color: #666; margin-bottom: 20px; }
        .content-box { 
            background: #fdf2f2; 
            padding: 20px; 
            border-radius: 8px; 
            line-height: 1.6; 
            color: #333;
            min-height: 100px;
        }
        .btn { 
            display: inline-block; 
            margin-top: 20px; 
            padding: 10px 20px; 
            background: #800707; 
            color: white; 
            text-decoration: none; 
            border-radius: 5px; 
        }
        .error-state { text-align: center; padding: 40px; }
    </style>
</head>
<body>

<div class="message-container">
    <?php if ($messageFound): ?>
        <h2>Message to <?php echo htmlspecialchars($messageData['receiver_name']); ?></h2>
        
        <div class="meta">
            <strong>Sent on:</strong> <?php echo date('F j, Y, g:i a', strtotime($messageData['timestamp'])); ?>
        </div>

        <p><strong>Your Message:</strong></p>
        <div class="content-box">
            <?php echo nl2br(htmlspecialchars($messageData['message'])); ?>
        </div>

        <a href="sent_messages.php" class="btn">← Back to Sent Messages</a>

    <?php else: ?>
        <div class="error-state">
            <h2 style="color: #666;">Message Not Found</h2>
            <p>We couldn't find the message you're looking for. it may have been deleted or the ID is incorrect.</p>
            <a href="inbox.php" class="btn">View My Inbox</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>