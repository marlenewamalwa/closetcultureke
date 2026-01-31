<?php
session_start();

// Include database connection
include 'db.php';

// Now you can use $conn for your database operations


// Fetch the latest message per sender and the corresponding conversation_id
$stmt = $conn->prepare("
    SELECT m1.*, users.username, c.id AS conversation_id
    FROM messages m1
    INNER JOIN users ON m1.sender_id = users.id
    INNER JOIN conversations c ON 
        (c.user1_id = m1.sender_id AND c.user2_id = m1.receiver_id) 
        OR 
        (c.user1_id = m1.receiver_id AND c.user2_id = m1.sender_id)
    WHERE m1.receiver_id = ?
    AND m1.timestamp = (
        SELECT MAX(m2.timestamp) 
        FROM messages m2 
        WHERE m2.sender_id = m1.sender_id 
        AND m2.receiver_id = ?
    )
    ORDER BY m1.timestamp DESC
");
$stmt->bind_param("ii", $seller_id, $seller_id);
$stmt->execute();
$result = $stmt->get_result();
$messages = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();
$conn->close();

include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4223257272637019"
     crossorigin="anonymous"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="images/favv.png">
    <link href='https://fonts.googleapis.com/css?family=Agbalumo' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Times+New+Roman&display=swap" rel="stylesheet">
    <title>Your Inbox</title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
    color: #333;
    background-color: #f9f9f9;
    margin: 0;
    padding: 0;
    overflow-x: hidden;
        }

        .container {
            max-width: 600px;
            margin-top:30px;
            margin-left:30px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .message {
            border-bottom: 1px solid #ddd;
            padding: 15px;
            background: #fff;
            margin-bottom: 10px;
            border-radius: 8px;
        }
        .message:last-child {
            border-bottom: none;
        }
        .message strong {
            display: block;
            color: #555;
        }
        .message p {
            color: #666;
            margin: 5px 0;
        }
        .actions {
            display: flex;
            justify-content: space-between;
        }
        .btn {
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 5px;
            color: white;
            font-size: 14px;
        }
        .btn-convo {
            background-color: #800707;
        }
        .empty-state {
            text-align: center;
            padding: 20px;
            color: #888;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Your Inbox</h2>

    <?php if (count($messages) > 0): ?>
        <?php foreach ($messages as $message): ?>
            <div class="message">
                <strong>From: <?php echo htmlspecialchars($message['username']); ?></strong>
                <p><?php echo htmlspecialchars(substr($message['message'], 0, 50)); ?>...</p>
                <div class="actions">
                    <a href="conversation.php?conversation_id=<?php echo $message['conversation_id']; ?>" class="btn btn-convo">View Conversation</a>

                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="empty-state">📭 No messages yet. Buyers will contact you here.</p>
    <?php endif; ?>
</div>
</body>
</html>
