<?php 
session_start();
include 'db.php';

// 1. Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// 2. Clause: Check if conversation_id is provided
$conversation_id = isset($_GET['conversation_id']) ? intval($_GET['conversation_id']) : null;

if (!$conversation_id) {
    include 'header.php'; // Optional: keep your site navigation
    echo "<div style='text-align:center; padding:50px;'>
            <h2>No conversation selected.</h2>
            <p>Please select a chat from your inbox.</p>
            <a href='inbox.php' style='color:#800707;'>Go to Inbox</a>
          </div>";
    exit;
}

// 3. Fetch conversation and verify user is part of it
$query = "SELECT user1_id, user2_id FROM conversations WHERE id = ? AND (user1_id = ? OR user2_id = ?)";
$stmt = $conn->prepare($query);
$stmt->bind_param('iii', $conversation_id, $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$conversation = $result->fetch_assoc();

if (!$conversation) {
    echo "<div style='text-align:center; padding:50px;'><h2>Conversation not found or access denied.</h2></div>";
    exit;
}

// Identify the other participant
$other_user_id = ($conversation['user1_id'] == $user_id) ? $conversation['user2_id'] : $conversation['user1_id'];

// Fetch the other user's username
$query = "SELECT username FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $other_user_id);
$stmt->execute();
$other_user = $stmt->get_result()->fetch_assoc();
$other_username = htmlspecialchars($other_user['username']);

// 4. Handle New Message Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $message = trim($_POST['message']);
    $image_path = null;

    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $image_dir = 'uploads/';
        if (!is_dir($image_dir)) mkdir($image_dir, 0777, true);
        
        $image_name = time() . "_" . basename($_FILES['image']['name']);
        $image_path = $image_dir . $image_name;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {
            $image_path = null;
        }
    }

    if (!empty($message) || $image_path) {
        $query = "INSERT INTO messages (sender_id, receiver_id, message, conversation_id, status, image_path) 
                  VALUES (?, ?, ?, ?, 'unread', ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('iisis', $user_id, $other_user_id, $message, $conversation_id, $image_path);
        $stmt->execute();
        
        header("Location: conversation.php?conversation_id=" . $conversation_id);
        exit;
    }
}

// Fetch all messages
$query = "SELECT * FROM messages WHERE conversation_id = ? ORDER BY timestamp ASC";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $conversation_id);
$stmt->execute();
$messages = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat with <?php echo $other_username; ?></title>
    <style>
        body { font-family: 'Times New Roman', serif; background-color: #f9f9f9; margin: 0; padding: 20px; }
        .chat-header { text-align: center; color: #800707; margin-bottom: 20px; }
        .conversation-container { max-width: 800px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); min-height: 400px; display: flex; flex-direction: column; }
        
        /* Message Bubbles */
        .message { margin-bottom: 15px; padding: 12px; border-radius: 10px; max-width: 70%; word-wrap: break-word; }
        .sent { align-self: flex-end; background-color: #800707; color: white; border-bottom-right-radius: 2px; }
        .received { align-self: flex-start; background-color: #f2f2f2; color: #333; border-bottom-left-radius: 2px; }
        
        .sender-name { font-size: 0.8rem; margin-bottom: 5px; font-weight: bold; display: block; }
        .message img { max-width: 100%; border-radius: 5px; margin-top: 10px; }

        .contact-form { max-width: 800px; margin: 20px auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        textarea { width: 100%; height: 80px; padding: 10px; border-radius: 5px; border: 1px solid #ddd; resize: none; box-sizing: border-box; }
        button { background-color: #800707; color: white; border: none; padding: 12px; border-radius: 5px; width: 100%; cursor: pointer; margin-top: 10px; font-weight: bold; }
        button:hover { background-color: #650505; }
    </style>
</head>
<body>

<h2 class="chat-header">Chat with <?php echo $other_username; ?></h2>

<div class="conversation-container">
    <?php while ($msg = $messages->fetch_assoc()): 
        $isMine = ($msg['sender_id'] == $user_id);
    ?>
        <div class="message <?php echo $isMine ? 'sent' : 'received'; ?>">
            <span class="sender-name"><?php echo $isMine ? 'You' : $other_username; ?></span>
            <div class="content"><?php echo nl2br(htmlspecialchars($msg['message'])); ?></div>
            <?php if ($msg['image_path']): ?>
                <img src="<?php echo htmlspecialchars($msg['image_path']); ?>" alt="Attachment">
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
</div>

<div class="contact-form">
    <form method="POST" enctype="multipart/form-data">
        <textarea name="message" placeholder="Type your message..." required></textarea>
        <div style="margin-top:10px;">
            <label style="font-size: 0.9rem;">Attach Image:</label>
            <input type="file" name="image" accept="image/*">
        </div>
        <button type="submit">Send Message</button>
    </form>
</div>

</body>
</html>