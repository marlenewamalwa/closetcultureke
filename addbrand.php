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
    $category_id = isset($_POST['category']) ? (int)$_POST['category'] : 0;

    // Handle logo upload
    $logo_new_name = '';
    if (!empty($_FILES['logo']['name'])) {
        $logo_name = $_FILES['logo']['name'];
        $logo_tmp = $_FILES['logo']['tmp_name'];
        $logo_ext = strtolower(pathinfo($logo_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($logo_ext, $allowed_ext)) {
            $logo_new_name = uniqid('logo_', true) . '.' . $logo_ext;
            $logo_upload_path = 'uploads/logos/' . $logo_new_name;
            move_uploaded_file($logo_tmp, $logo_upload_path);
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

    // Insert brand with user_id
    $sql = "INSERT INTO brands (name, description, website, logo, status, user_id) VALUES (?, ?, ?, ?, 'pending', ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $name, $description, $website, $logo_new_name, $user_id);

    if ($stmt->execute()) {
        $brand_id = $stmt->insert_id;
        $stmt->close();

        // Insert categories
        if ($category_id > 0) {
            $update_sql = "UPDATE brands SET category = ? WHERE id = ?";
            $stmt = $conn->prepare($update_sql);
            $stmt->bind_param("ii", $category_id, $brand_id);
            $stmt->execute();
            $stmt->close();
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
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4223257272637019"
     crossorigin="anonymous"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Times+New+Roman&display=swap" rel="stylesheet">
     <link href='https://fonts.googleapis.com/css?family=Agbalumo' rel='stylesheet'>
    <link rel="icon" type="image/png" href="images/favv.png">
    <title>List Your Brand - Closet Culture</title>
      <style>

         @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&family=DM+Sans:wght@400;500;700&display=swap');
        
        :root {
            --burgundy: #800707;
            --burgundy-dark: #5a0505;
            --burgundy-light: #a30909;
            --cream: #fef8f4;
            --cream-dark: #fce4e4;
            --soft-pink: #ffd4d4;
            --charcoal: #2a2a2a;
            --shadow-soft: 0 4px 20px rgba(128, 7, 7, 0.08);
            --shadow-medium: 0 8px 30px rgba(128, 7, 7, 0.15);
            --shadow-hard: 0 12px 40px rgba(128, 7, 7, 0.25);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Times New Roman', serif;
            background: var(--cream);
            color: var(--charcoal);
            overflow-x: hidden;
        }
        /* Style the category section */
label[for="category"] {
    font-size: 1.2rem;
    margin-bottom: 0.5rem;
    display: block;
    color: #800707;
}

/* Style checkboxes */
input[type="checkbox"] {
    margin-right: 10px;
    accent-color: #800707;
}

/* Style checkboxes container to display horizontally */
.category-container {
    display: flex;
    flex-wrap: wrap;  /* Allows wrapping to next line when necessary */
    gap: 1rem;  /* Adds space between checkboxes */
    margin-bottom: 1rem;
}

/* Style labels beside the checkboxes */
.category-container label {
    font-size: 1rem;
    color: #333;
    margin-left: 5px; /* To provide space between checkbox and label */
}

/* Optional: Style checkboxes when hovered over for better interaction */
input[type="checkbox"]:hover {
    cursor: pointer;
}


        .form-container {
            background-color: #fce4e4;
            width: 100%;
            max-width: 600px;
            margin: 2rem auto;
            padding: 2rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .form-container h2 {
            color: #800707;
            font-size: 2rem;
            margin-bottom: 2rem;
            text-align: center;
        }

        label {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            display: block;
        }

        input,
        select,
        textarea {
            width: 80%;
            padding: 1rem;
            margin-bottom: 1rem;
            border: 2px solid #800707;
            border-radius: 10px;
            background-color: #f9f9f9;
        }

        button {
            display: block;
            margin: 1.5rem auto; /* Centers button */
            background-color: #800707;
            color: white;
            padding: 0.8rem 1.5rem;
            font-size: 1.2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #a81212;
        }
        a {
            display: inline-block;
            margin-top: 10px;
            color: #800707;
            text-decoration: none;
        }
        footer {
            text-align: center;
            background-color: #800707;
            color: white;
            padding: 1rem;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Add Your Brand</h2>
    <?php if (isset($_GET['status']) && $_GET['status'] === 'success') echo "<p class='success'>Brand submitted successfully!</p>"; ?>
    
    <form action="addbrand.php" method="POST" enctype="multipart/form-data">
        <label for="name">Brand Name:</label>
        <input type="text" name="name" id="name" required>

        <label for="description">Description:</label>
        <textarea name="description" id="description" required></textarea>

        <label for="website">Website/Instagram:</label>
        <input type="url" name="website" id="website" required>

        <label for="logo">Upload Logo:</label>
        <input type="file" name="logo" id="logo" accept="image/*" required>

        <label for="category">Category:</label>
        <select name="category" id="category" required>
            <option value="">Select a Category</option>
            <?php while ($row = $categoryResult->fetch_assoc()) {
                echo "<option value='" . htmlspecialchars($row['id']) . "'>" . htmlspecialchars($row['name']) . "</option>";
            } ?>
        </select>

        <button type="submit">Submit Brand</button>
    </form>
</div>
</body>
</html>
