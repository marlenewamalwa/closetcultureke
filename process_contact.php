<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Fetch form data
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    // Database credentials
    $servername = "localhost";
    $username = "root"; // Default username for XAMPP
    $password = ""; // Default empty password for XAMPP
    $dbname = "closetculture"; // Name of your database

    // Connect to the database
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check for connection errors
    if ($conn->connect_error) {
        die("<h1>Connection failed: " . $conn->connect_error . "</h1>");
    }

    // Insert data into the table
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);

    $feedback = "";
    if ($stmt->execute()) {
        $feedback = "Message sent successfully!";
    } else {
        $feedback = "Error: " . $stmt->error;
    }

    // Close connections
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4223257272637019"
     crossorigin="anonymous"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Submission</title>
    <style>
        body {
            font-family: Times New Roman;
            background-color: #FCE4E4;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .container {
            background: #fff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 500px;
            width: 90%;
        }

        h1 {
            font-size: 1.8rem;
            color: #800707;
            margin-bottom: 1.5rem;
        }

        p {
            font-size: 1.2rem;
            color: #333;
            margin-bottom: 2rem;
        }

        .button-container {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
        }

        a {
            text-decoration: none;
            font-size: 1rem;
            padding: 0.8rem 1.5rem;
            border-radius: 5px;
            background-color: #800707;
            color: #fff;
            transition: background-color 0.3s ease;
            text-align: center;
            flex: 1;
        }

        a:hover {
            background-color: #e20b0b;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><?php echo isset($feedback) ? htmlspecialchars($feedback) : "Submit a Message"; ?></h1>
        <p>Thank you for getting in touch! You can go back to the homepage or send another message.</p>
        <div class="button-container">
            <a href="index.php">Homepage</a>
            <a href="contactus.php">Leave Another Message</a>
        </div>
    </div>
</body>
</html>
