<?php
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get the user's ID (the logged-in buyer)
$user_id = $_SESSION['user_id'];

// Establish database connection
$mysqli = new mysqli("localhost", "root", "", "closetculture");

// Check if connection was successful
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Fetch sent messages (messages where sender_id = $user_id)
$query = "SELECT * FROM messages WHERE sender_id = '$user_id' ORDER BY timestamp DESC";
$result = $mysqli->query($query);
$sent_messages = $result->fetch_all(MYSQLI_ASSOC);
?>

<h2>Your Sent Messages</h2>

<ul>
    <?php if (count($sent_messages) > 0): ?>
        <?php foreach ($sent_messages as $message): ?>
            <li style="margin-bottom: 20px; border: 1px solid #ddd; padding: 10px;">
                <strong>To Seller <?php echo $message['receiver_id']; ?></strong>
                <p><strong>Message:</strong> <?php echo substr($message['message'], 0, 50); ?>...</p>
                
                <a href="view_sent_message.php?id=<?php echo $message['id']; ?>">Read full message</a>
                
                <!-- Optionally include a Reply option if you want to respond directly -->
                <a href="view_sent_message.php?id=<?php echo $message['id']; ?>">Continue Conversation</a>
            </li>
        <?php endforeach; ?>
    <?php else: ?>
        <p>You have not sent any messages yet.</p>
    <?php endif; ?>
</ul>
