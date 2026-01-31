<?php
session_start();
require 'db.php'; // Using a central db connection file is safer

// 1. Strict Guest Protection
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message_id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : null;

// 2. Handle missing ID
if (!$message_id) {
    die("<div style='text-align:center; padding:50px; font-family:sans-serif;'>
            <h2>Invalid Request</h2>
            <p>Please select a valid message from your inbox.</p>
            <a href='inbox.php'>Go to Inbox</a>
         </div>");
}

// 3. Fetch Message with Prepared Statement
// This checks if the user is either the sender or the receiver (Authorization)
$stmt = $conn->prepare("SELECT m.*, u.username AS sender_name 
                        FROM messages m 
                        JOIN users u ON m.sender_id = u.id 
                        WHERE m.id = ? AND (m.sender_id = ? OR m.receiver_id = ?)");
$stmt->bind_param("iii", $message_id, $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Message not found or access denied.");
}

$message = $result->fetch_assoc();

// 4. Mark as Read (only if the logged-in user is the receiver)
if ($message['receiver_id'] == $user_id && $message['status'] == 'unread') {
    $update_stmt = $conn->prepare("UPDATE messages SET status = 'read' WHERE id = ?");
    $update_stmt->bind_param("i", $message_id);
    $update_stmt->execute();
}

// 5. Process Reply
$success_msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reply_message'])) {
    $reply_text = trim($_POST['reply_message']);
    
    if (!empty($reply_text)) {
        // Determine recipient (the person who sent the current message)
        $receiver_id = ($user_id == $message['sender_id']) ? $message['receiver_id'] : $message['sender_id'];

        $insert_stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, status) VALUES (?, ?, ?, 'unread')");
        $insert_stmt->bind_param("iis", $user_id, $receiver_id, $reply_text);
        
        if ($insert_stmt->execute()) {
            $success_msg = "Reply sent successfully!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversation Details</title>
    <style>
        /* Keeping your existing styles, adding a few refinements */
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #fce4e4; margin: 0; padding: 20px; color: #333; }
        .container { width: 90%; max-width: 700px; margin: 20px auto; background: white; border-radius: 12px; box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1); padding: 30px; border-top: 5px solid #800707; }
        h2, h3 { color: #800707; }
        .message-box { background-color: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 25px; border-left: 4px solid #800707; }
        .meta { font-size: 0.9em; color: #666; margin-bottom: 10px; }
        .success-banner { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
        textarea { width: 100%; height: 120px; padding: 12px; border: 1px solid #ddd; border-radius: 8px; margin-bottom: 15px; box-sizing: border-box; }
        button { background-color: #800707; color: white; border: none; padding: 12px 20px; border-radius: 8px; cursor: pointer; font-weight: bold; }
        button:hover { background-color: #b33c3c; }
        .back-link { display: inline-block; margin-top: 20px; color: #800707; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <?php if ($success_msg): ?>
        <div class="success-banner"><?php echo $success_msg; ?></div>
    <?php endif; ?>

    <h2>Conversation</h2>
    
    <div class="message-box">
        <div class="meta">
            <strong>From:</strong> <?php echo htmlspecialchars($message['sender_name']); ?><br>
            <strong>Sent:</strong> <?php echo date('M j, Y - g:i a', strtotime($message['timestamp'])); ?>
        </div>
        <p><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
    </div>

    <h3>Reply to this message</h3>
    <form method="POST">
        <textarea name="reply_message" placeholder="Type your reply here..." required></textarea>
        <button type="submit">Send Reply</button>
    </form>

    <a href="inbox.php" class="back-link">← Back to Inbox</a>
</div>

</body>
</html>