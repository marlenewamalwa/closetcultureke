<?php
// Database connection
$servername = "localhost";
$username = "root";    // Update this
$password = "";        // Update this
$dbname = "closetculture";  // Update with your DB name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect form data
$name = $_POST['name'];
$email = $_POST['email'];
$color = $_POST['color'];
$style = $_POST['style'];
$budget = $_POST['budget'];
$existing = $_POST['existing'];
$inspirations = $_POST['inspirations'];

// Insert data into database
$stmt = $conn->prepare("INSERT INTO stylingform (name, email, color, style, budget, existing, inspirations) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $name, $email, $color, $style, $budget, $existing, $inspirations);

if ($stmt->execute()) {
    // Successfully inserted, redirect or show a success message
    echo "Thank you for submitting your form! You will be redirected shortly.";
    // Redirect to thank you page or styling page
    header("Refresh: 2; url=thankyou.php");
    exit;
} else {
    // Insertion failed
    echo "Error: " . $stmt->error;
}

// Close statement and connection
$stmt->close();
$conn->close();
?>
