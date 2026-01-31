<?php 
session_start();
include 'db.php'; 

// 1. Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$seller_id = isset($_GET['seller_id']) ? intval($_GET['seller_id']) : null;

// 2. Clause: Handle missing or invalid seller
if (!$seller_id) {
    include 'header.php';
    echo "<div style='text-align:center; padding:50px;'>
            <h2 style='color:#800707;'>No seller selected.</h2>
            <p>Please select a product or seller to start a conversation.</p>
            <a href='index.php' style='color:#800707;'>Return to Shop</a>
          </div>";
    exit;
}

// 3. Fetch seller information
$query = "SELECT username FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $seller_id);
$stmt->execute();
$result = $stmt->get_result();
$seller = $result->fetch_assoc();

if (!$seller) {
    include 'header.php';
    echo "<div style='text-align:center; padding:50px;'><h2>Seller not found.</h2></div>";
    exit;
}

// 4. Prevent messaging yourself
if ($user_id === $seller_id) {
    header("Location: profile.php"); // Or show an error
    exit;
}

// 5. Handle the Message Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    $message_text = trim($_POST['message']);

    if (!empty($message_text)) {
        // Check if conversation exists
        $check_query = "SELECT id FROM conversations 
                        WHERE (user1_id = ? AND user2_id = ?) 
                        OR (user1_id = ? AND user2_id = ?)";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param('iiii', $user_id, $seller_id, $seller_id, $user_id);
        $stmt->execute();
        $conv_result = $stmt->get_result();
        $conversation = $conv_result->fetch_assoc();

        if ($conversation) {
            $conversation_id = $conversation['id'];
        } else {
            // Create new conversation
            $create_query = "INSERT INTO conversations (user1_id, user2_id) VALUES (?, ?)";
            $stmt = $conn->prepare($create_query);
            $stmt->bind_param('ii', $user_id, $seller_id);
            $stmt->execute();
            $conversation_id = $stmt->insert_id;
        }

        // Insert the actual message
        $msg_query = "INSERT INTO messages (conversation_id, sender_id, message_text) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($msg_query);
        $stmt->bind_param('iis', $conversation_id, $user_id, $message_text);
        
        if ($stmt->execute()) {
            header("Location: conversation.php?conversation_id=" . $conversation_id);
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact <?php echo htmlspecialchars($seller['username']); ?></title>
    <style>
        body { font-family: 'Times New Roman', Arial, sans-serif; background-color: #fce4e4; color: #333; padding: 20px; }
        .contact-form { background-color: #fff; border-radius: 8px; padding: 25px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); max-width: 500px; margin: 40px auto; }
        h2 { text-align: center; color: #800707; }
        label { font-size: 16px; margin-bottom: 10px; display: block; font-weight: bold; }
        textarea { width: 100%; height: 150px; padding: 12px; border-radius: 6px; border: 1px solid #ddd; font-size: 14px; margin-bottom: 16px; resize: none; box-sizing: border-box; }
        button { background-color: #800707; color: white; border: none; padding: 12px 20px; border-radius: 6px; cursor: pointer; font-size: 16px; width: 100%; transition: opacity 0.3s; }
        button:hover { opacity: 0.9; }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #555; text-decoration: none; }
    </style>
</head>
<body>

    <div class="contact-form">
        <h2>Message to <?php echo htmlspecialchars($seller['username']); ?></h2>
        
        <form method="POST">
            <label for="message">Your Message:</label>
            <textarea name="message" id="message" required placeholder="Hi! I'm interested in your item..."></textarea>
            <button type="submit">Send Initial Message</button>
        </form>
        
        <a href="index.php" class="back-link">← Cancel and return</a>
    </div>

</body>
</html>