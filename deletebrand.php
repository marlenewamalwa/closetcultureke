<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

$username = $_SESSION['username'];
$brand_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$brand_id) {
    header("Location: profile.php");
    exit();
}

// Verify the brand belongs to the logged-in user
$ownerQuery = "SELECT b.id, b.logo FROM brands b 
               INNER JOIN users u ON b.user_id = u.id 
               WHERE b.id = ? AND u.username = ?";
$ownerStmt = $conn->prepare($ownerQuery);
$ownerStmt->bind_param("is", $brand_id, $username);
$ownerStmt->execute();
$result = $ownerStmt->get_result();

if ($result->num_rows === 0) {
    // Brand not found or doesn't belong to this user
    header("Location: profile.php");
    exit();
}

$brand = $result->fetch_assoc();
$ownerStmt->close();

// Delete brand_category associations first (foreign key safety)
$conn->query("DELETE FROM brand_category WHERE brand_id = $brand_id");

// Delete the brand record
$deleteStmt = $conn->prepare("DELETE FROM brands WHERE id = ?");
$deleteStmt->bind_param("i", $brand_id);

if ($deleteStmt->execute()) {
    $deleteStmt->close();

    // Delete the logo file from the server if it exists
    if (!empty($brand['logo'])) {
        $logo_path = __DIR__ . '/uploads/logos/' . $brand['logo'];
        if (file_exists($logo_path)) {
            @unlink($logo_path);
        }
    }

    echo "<script>
        alert('Brand deleted successfully.');
        window.location.href = 'profile.php';
    </script>";
} else {
    echo "<script>
        alert('Error deleting brand. Please try again.');
        window.location.href = 'profile.php';
    </script>";
}

$conn->close();
?>