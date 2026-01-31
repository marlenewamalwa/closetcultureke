<?php
include 'db.php'; // Your database connection file

if (isset($_POST['username'])) {
    $username = trim($_POST['username']);
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "<span style='color: red;'>Username taken ❌</span><br>";

        // Generate alternatives
        $suggestions = [];
        for ($i = 1; $i <= 3; $i++) {
            $newUsername = $username . rand(10, 99); // Append a random number
            $checkStmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
            $checkStmt->bind_param("s", $newUsername);
            $checkStmt->execute();
            $checkStmt->store_result();

            if ($checkStmt->num_rows == 0) {
                $suggestions[] = $newUsername;
            }
            $checkStmt->close();
        }

        if (!empty($suggestions)) {
            echo "Try: <strong>" . implode(", ", $suggestions) . "</strong>";
        }
    } else {
        echo "<span style='color: green;'>Username available ✅</span>";
    }

    $stmt->close();
    $conn->close();
}
?>
