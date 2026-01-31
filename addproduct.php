<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'db.php'; // Database connection
include 'header.php';
$sellerId = $_SESSION['user_id'];

// Get user subscription status
$userQuery = "SELECT subscription FROM users WHERE id = ?";
$stmtUser = $conn->prepare($userQuery);
$stmtUser->bind_param("i", $sellerId);
$stmtUser->execute();
$resultUser = $stmtUser->get_result();
$user = $resultUser->fetch_assoc();
$subscription = $user['subscription'];
$stmtUser->close();

// Count the number of products added by the user
$productCountQuery = "SELECT COUNT(*) AS product_count FROM products WHERE seller_id = ?";
$stmtCount = $conn->prepare($productCountQuery);
$stmtCount->bind_param("i", $sellerId);
$stmtCount->execute();
$resultCount = $stmtCount->get_result();
$countData = $resultCount->fetch_assoc();
$productCount = $countData['product_count'];
$stmtCount->close();

// Check if the user is on a free plan and has reached the limit
if ($subscription === "free" && $productCount >= 5) {
    echo "<script>
        alert('You have reached your limit of 5 products. Upgrade to premium to add more.');
        window.location.href = 'upgrade.php';
    </script>";
    exit();
}

// Query categories
$categoryQuery = "SELECT * FROM product_categories";
$categoryResult = $conn->query($categoryQuery);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $productName = $_POST['name'];
    $productPrice = $_POST['price'];
    $condition = $_POST['product_condition'];
    $productCategoryId = $_POST['category'];
       $size = $_POST['size'];
    $imagePath = '';
   

   // Handle image upload
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $allowedImageTypes = ['image/jpeg', 'image/png','image/jpg', 'image/gif', 'image/webp'];
    
    if (in_array($_FILES['image']['type'], $allowedImageTypes)) {
        $imagePath = 'uploads/' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
    } else {
        echo "<script>alert('Invalid image format. Only JPG, PNG, GIF, and WEBP are allowed.');</script>";
        exit();
    }
}



   $query = "INSERT INTO products (name, price, product_condition, product_category_id, image_path, seller_id, size) VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($query);
$stmt->bind_param("sdsssis", $productName, $productPrice, $condition, $productCategoryId, $imagePath, $sellerId, $size);


    if ($stmt->execute()) {
       echo "<script>
    alert('Product added successfully! Please check the Shop');
    window.location.href = 'addproduct.php';
</script>";
exit();

    } else {
        echo "<p class='error'>Error adding product: " . $stmt->error . "</p>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4223257272637019"
     crossorigin="anonymous"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
     <style>
     body {
            font-family: Times New Roman, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f8f8;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            background-color: #fce4e4;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        h1 {
            text-align: left;
            color: #333;
        }
        form {
            display: grid;
            gap: 15px;
        }
        label {
            font-size: 1rem;
            color: #555;
        }
        input[type="text"],
        input[type="number"],
        textarea,
        select,
        input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        textarea {
            resize: vertical;
            height: 100px;
        }
        button {
            background-color: #800707;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
        }
        button:hover {
            background-color: #0056b3;
        }
        .error {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Add a New Product</h1>
        <form method="POST" enctype="multipart/form-data">
            <label for="name">Product Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="price">Price:</label>
            <input type="number" id="price" name="price" required>

            <label for="product_condition">Product Condition:</label>
            <select name="product_condition" id="product_condition">
                <option value="New">New</option>
                <option value="Mint">Mint</option>
                <option value="Used">Used</option>
            </select>
            <label for="size">Size:</label>
<input type="text" id="size" name="size" required>


            <label for="category">Category:</label>
            <select name="category" required>
                <?php while ($category = $categoryResult->fetch_assoc()) : ?>
                    <option value="<?= $category['id']; ?>"><?= htmlspecialchars($category['name']); ?></option>
                <?php endwhile; ?>
            </select>

            <label for="image">Product Image:</label>
            <input type="file" id="image" name="image" required>

            <button type="submit">Add Product</button>
        </form>
    </div>
</body>
</html>

<?php $conn->close(); ?>
