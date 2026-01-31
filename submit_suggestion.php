<?php
include 'db.php'; // Your database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $suggestion = trim($_POST['suggestion']);

    if (!empty($suggestion)) {
        $stmt = $conn->prepare("INSERT INTO suggestions (content) VALUES (?)");
        $stmt->bind_param("s", $suggestion);

        if ($stmt->execute()) {
            // Redirect with success message
            echo "<script>
                    alert('Your suggestion has been shared!');
                    window.location.href = 'index.php'; // Change to your homepage
                  </script>";
        } else {
            echo "<script>
                    alert('Error submitting suggestion. Please try again.');
                    window.location.href = 'index.php';
                  </script>";
        }

        $stmt->close();
    } else {
        echo "<script>
                alert('Please enter a suggestion.');
                window.history.back();
              </script>";
    }
}
?>
