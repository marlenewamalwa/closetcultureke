<?php
// Start the session
session_start();
// Database connection
include 'db.php';

// Authentication Check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];
$productFound = false;
$error_message = "";
$success_msg = "";

// 1. Fetch product details using Prepared Statements
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $productId = intval($_GET['id']);
    
    // Check if the product exists and belongs to the current user
    $stmt = $conn->prepare("SELECT name, product_condition, price, image_path, status FROM products WHERE id = ? AND seller_id = ?");
    $stmt->bind_param("ii", $productId, $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $name = $product['name'];
        $product_condition = $product['product_condition'];
        $price = $product['price'];
        $imagePath = $product['image_path'];
        $status = $product['status'];
        $productFound = true;
    } else {
        $error_message = "Product not found or you don't have permission to edit it.";
    }
    $stmt->close();
} else {
    $error_message = "No product selected.";
}

// 2. Handle product update logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $productFound) {
    $updatedName = $_POST['name'];
    $updatedCondition = $_POST['product_condition'];
    $updatedPrice = $_POST['price'];
    $updatedStatus = $_POST['status'];
    $newImagePath = $imagePath; // Keep old image by default

    // Handle image upload if a new file is provided
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetFilePath = $targetDir . $fileName;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath)) {
            $newImagePath = $targetFilePath;
        }
    }
    
    $updateStmt = $conn->prepare("UPDATE products SET name = ?, product_condition = ?, price = ?, image_path = ?, status = ? WHERE id = ? AND seller_id = ?");
    $updateStmt->bind_param("ssdssii", $updatedName, $updatedCondition, $updatedPrice, $newImagePath, $updatedStatus, $productId, $userId);
    
    if ($updateStmt->execute()) {
        $success_msg = "Product updated successfully!";
        // Refresh local variables to show updated data in form
        $name = $updatedName;
        $product_condition = $updatedCondition;
        $price = $updatedPrice;
        $imagePath = $newImagePath;
        $status = $updatedStatus;
    } else {
        $error_message = "Error updating product: " . $conn->error;
    }
    $updateStmt->close();
}
include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $productFound ? "Edit " . htmlspecialchars($name) : "Product Not Found"; ?> - Closet Culture</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Times+New+Roman&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Times New Roman', serif; background-color: #f8f8f8; color: #333; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 40px auto; padding: 20px; }
        .edit-card { background-color: #f8f4f4; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); text-align: center; }
        .edit-card h3 { color: #800707; font-size: 2rem; margin-top: 0; }
        .current-img { max-width: 150px; border-radius: 5px; margin: 10px 0; border: 1px solid #ddd; }
        
        form { display: flex; flex-direction: column; align-items: center; width: 100%; }
        label { margin-top: 15px; color: #800707; font-weight: bold; width: 80%; text-align: left; }
        input, select, textarea { width: 80%; padding: 12px; margin: 5px 0; border-radius: 5px; border: 1px solid #ddd; }
        
        .btn-save { background-color: #800707; color: white; font-weight: bold; cursor: pointer; border: none; padding: 12px; width: 80%; margin-top: 20px; border-radius: 5px; }
        .btn-save:hover { background-color: #600505; }
        .btn-back { display: inline-block; margin-top: 20px; color: #800707; text-decoration: none; font-weight: bold; }
        
        .error-box { text-align: center; padding: 50px; background-color: #f8f4f4; border-radius: 10px; }
        .msg-success { color: green; font-weight: bold; margin-bottom: 15px; }
        .msg-error { color: #800707; font-weight: bold; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="container">
    <?php if ($productFound): ?>
        <div class="edit-card">
            <h3>Edit Product</h3>
            
            <?php if ($success_msg) echo "<p class='msg-success'>$success_msg</p>"; ?>
            <?php if ($error_message && $_SERVER['REQUEST_METHOD'] === 'POST') echo "<p class='msg-error'>$error_message</p>"; ?>

            <form method="POST" enctype="multipart/form-data">
                <label>Product Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required>

                <label>Condition</label>
                <select name="product_condition" required>
                    <option value="New" <?php echo ($product_condition == 'New') ? 'selected' : ''; ?>>New</option>
                    <option value="Mint" <?php echo ($product_condition == 'Mint') ? 'selected' : ''; ?>>Mint</option>
                    <option value="Used" <?php echo ($product_condition == 'Used') ? 'selected' : ''; ?>>Used</option>
                </select>

                <label>Price ($)</label>
                <input type="number" name="price" value="<?php echo htmlspecialchars($price); ?>" step="0.01" required>

                <label>Current Image</label>
                <img src="<?php echo htmlspecialchars($imagePath); ?>" class="current-img" alt="Product">
                <input type="file" name="image" accept="image/*">

                <label>Status</label>
                <select name="status">
                    <option value="available" <?php echo ($status == 'available') ? 'selected' : ''; ?>>Available</option>
                    <option value="sold" <?php echo ($status == 'sold') ? 'selected' : ''; ?>>Sold</option>
                </select>

                <button type="submit" class="btn-save">Save Changes</button>
            </form>
            
            <a href="profile.php" class="btn-back">← Back to Profile</a>
        </div>
    <?php else: ?>
        <div class="error-box">
            <h2 style="color: #800707;">Product Not Found</h2>
            <p><?php echo $error_message; ?></p>
            <a href="profile.php" class="btn-save" style="text-decoration: none; display: inline-block;">Back to Profile</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
<?php $conn->close(); ?>