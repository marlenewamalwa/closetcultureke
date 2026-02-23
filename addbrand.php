<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'db.php'; // Database connection
include 'header.php';

// Fetch categories
$categoryQuery = "SELECT * FROM category";
$categoryResult = $conn->query($categoryQuery);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $description = trim(mysqli_real_escape_string($conn, $_POST['description']));
    $website = trim(mysqli_real_escape_string($conn, $_POST['website']));
    $location_type = in_array($_POST['location_type'], ['physical', 'hybrid', 'online']) ? $_POST['location_type'] : 'online';
    $stock_type = in_array($_POST['stock_type'], ['new', 'thrift', 'both']) ? $_POST['stock_type'] : 'both';

  // Handle logo upload
    $logo_new_name = '';
    if (!empty($_FILES['logo']['name'])) {
        $logo_name = $_FILES['logo']['name'];
        $logo_tmp = $_FILES['logo']['tmp_name'];
        $logo_ext = strtolower(pathinfo($logo_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($logo_ext, $allowed_ext)) {
            $logo_new_name = uniqid('logo_', true) . '.' . $logo_ext;
            
            // USE ABSOLUTE PATHS TO BE SAFE
            $target_dir = __DIR__ . '/uploads/logos/'; 
            $logo_upload_path = $target_dir . $logo_new_name;

            // CHECK IF DIRECTORY EXISTS
            if (!is_dir($target_dir)) {
                die("Error: The directory $target_dir does not exist.");
            }

            // ONLY CALL THIS ONCE
            if (move_uploaded_file($logo_tmp, $logo_upload_path)) {
                // Success - file is moved
            } else {
                // DEBUG SNIPPET HERE
                echo "Upload Failed! <br>";
                echo "Error Code: " . $_FILES['logo']['error'] . "<br>";
                echo "Target Path: " . $logo_upload_path . "<br>";
                $last_error = error_get_last();
                echo "Server Error: " . $last_error['message'];
                exit();
            }
        } else {
            echo "Invalid logo format. Only JPG, PNG, and GIF are allowed.";
            exit();
        }
    }
    
    // Fetch user ID from session
    $username = $_SESSION['username'];
    $userQuery = "SELECT id FROM users WHERE username = ?";
    $userStmt = $conn->prepare($userQuery);
    $userStmt->bind_param("s", $username);
    $userStmt->execute();
    $userStmt->bind_result($user_id);
    $userStmt->fetch();
    $userStmt->close();

    if (!$user_id) {
        echo "Error: User not found.";
        exit();
    }

    // Insert brand with user_id, location_type, stock_type
    $sql = "INSERT INTO brands (name, description, website, logo, user_id, location_type, stock_type) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssiss", $name, $description, $website, $logo_new_name, $user_id, $location_type, $stock_type);

    if ($stmt->execute()) {
        $brand_id = $stmt->insert_id;
        $stmt->close();

        // Insert multiple categories into brand_category
        if (isset($_POST['categories']) && is_array($_POST['categories']) && count($_POST['categories']) > 0) {
            $insertCategorySQL = "INSERT INTO brand_category (brand_id, category_id) VALUES (?, ?)";
            $stmtCategory = $conn->prepare($insertCategorySQL);

            foreach ($_POST['categories'] as $cat_id) {
                $cat_id = (int)$cat_id; // sanitize
                $stmtCategory->bind_param("ii", $brand_id, $cat_id);
                $stmtCategory->execute();
            }

            $stmtCategory->close();
        }

        echo "<script>
            alert('Brand added successfully! Please check the Brands page.');
            window.location.href = 'addbrand.php';
        </script>";
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Your Brand - Closet Culture</title>
    <link rel="icon" type="image/png" href="images/favv.png">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&family=DM+Sans:wght@400;500;700&display=swap');
        
        :root {
            --burgundy: #800707;
            --cream: #fef8f4;
            --charcoal: #2a2a2a;
        }
        body {
            font-family: 'Times New Roman', serif;
            background: var(--cream);
            color: var(--charcoal);
            overflow-x: hidden;
        }
        .form-container {
            background-color: #fce4e4;
            width: 100%;
            max-width: 600px;
            margin: 2rem auto;
            padding: 2rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        .form-container h2 {
            color: #800707;
            text-align: center;
            margin-bottom: 2rem;
        }
        label { display: block; margin-bottom: 0.5rem; color: #800707; }
        input, textarea { width: 80%; padding: 1rem; margin-bottom: 1rem; border: 2px solid #800707; border-radius: 10px; }
        button { display: block; margin: 1.5rem auto; background-color: #800707; color: white; padding: 0.8rem 1.5rem; border: none; border-radius: 8px; cursor: pointer; }
        button:hover { background-color: #a81212; }
        .category-container { display: flex; flex-wrap: wrap; gap: 1rem; margin-bottom: 1rem; }
        .category-container label { font-size: 1rem; color: #333; }
        input[type="checkbox"] { margin-right: 5px; accent-color: #800707; }

        /* Radio pill group */
        .radio-group {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
            margin-bottom: 1.4rem;
        }
        .radio-group input[type="radio"] {
            display: none;
            width: auto;
            margin: 0;
            padding: 0;
            border: none;
        }
        .radio-group label {
            display: inline-block;
            padding: 0.45rem 1.1rem;
            border: 2px solid #800707;
            border-radius: 20px;
            color: #800707;
            cursor: pointer;
            font-size: 0.95rem;
            margin-bottom: 0;
            transition: background 0.2s, color 0.2s;
            background: white;
        }
        .radio-group input[type="radio"]:checked + label {
            background-color: #800707;
            color: white;
        }
        .radio-group label:hover {
            background-color: #f5c6c6;
        }
        .field-label {
            display: block;
            margin-bottom: 0.6rem;
            color: #800707;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Add Your Brand</h2>
    <form action="addbrand.php" method="POST" enctype="multipart/form-data">
        <label for="name">Brand Name:</label>
        <input type="text" name="name" id="name" required>

        <label for="description">Description:</label>
        <textarea name="description" id="description" required></textarea>

        <label for="website">Website/Instagram:</label>
        <input type="url" name="website" id="website" required>

        <label for="logo">Upload Logo:</label>
        <input type="file" name="logo" id="logo" accept="image/*" required>

        <!-- Location Type -->
        <span class="field-label">Location:</span>
        <div class="radio-group">
            <input type="radio" name="location_type" id="loc_physical" value="physical" required>
            <label for="loc_physical">Physical</label>

            <input type="radio" name="location_type" id="loc_hybrid" value="hybrid">
            <label for="loc_hybrid">Hybrid</label>

            <input type="radio" name="location_type" id="loc_online" value="online" checked>
            <label for="loc_online">Online Only</label>
        </div>

        <!-- Stock Type -->
        <span class="field-label">Stock Type:</span>
        <div class="radio-group">
            <input type="radio" name="stock_type" id="stock_new" value="new" required>
            <label for="stock_new">New</label>

            <input type="radio" name="stock_type" id="stock_thrift" value="thrift">
            <label for="stock_thrift">Thrift</label>

            <input type="radio" name="stock_type" id="stock_both" value="both" checked>
            <label for="stock_both">Both</label>
        </div>

        <label>Categories:</label>
        <div class="category-container">
            <?php
            // Reset pointer in case already fetched
            $categoryResult->data_seek(0); 
            while ($row = $categoryResult->fetch_assoc()) {
                echo '<label>';
                echo '<input type="checkbox" name="categories[]" value="' . htmlspecialchars($row['id']) . '"> ' . htmlspecialchars($row['name']);
                echo '</label>';
            }
            ?>
        </div>

        <button type="submit">Submit Brand</button>
    </form>
</div>
</body>
</html>