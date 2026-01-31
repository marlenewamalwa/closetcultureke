<?php
require 'db.php'; 
session_start();

$isLoggedIn = isset($_SESSION['user_id']);

// 1. Handle missing or invalid Product ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    // Option A: Redirect to marketplace
    // header("Location: marketplace.php"); exit; 
    
    // Option B: Set a flag to show a "Product Not Found" view
    $productFound = false;
} else {
    $product_id = $_GET['id'];

    $stmt = $conn->prepare("SELECT p.*, u.username, c.name AS category_name 
                            FROM products p 
                            JOIN users u ON p.seller_id = u.id 
                            LEFT JOIN product_categories c ON p.product_category_id = c.id
                            WHERE p.id = ?");

    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $productFound = true;
    } else {
        $productFound = false;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $productFound ? htmlspecialchars($product['name']) : 'Product Not Found'; ?></title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f8f8f8; margin: 0; padding: 20px; color: #333; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); text-align: center; }
        h1 { color: #800707; }
        .product-image { max-width: 100%; height: auto; border-radius: 8px; margin-bottom: 20px; }
        .details { text-align: left; background: #fff5f5; padding: 15px; border-radius: 8px; }
        .btn { display: block; padding: 12px; text-decoration: none; border-radius: 5px; margin-top: 20px; font-weight: bold; }
        .contact-btn { background: #800707; color: #fff; }
        .error-container { padding: 40px 20px; }
        .back-link { display: inline-block; margin-top: 20px; color: #800707; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <?php if ($productFound): ?>
        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
        
        <img src="<?php echo htmlspecialchars($product['image_path']); ?>" class="product-image" alt="Product">
        
        <div class="details">
            <p><strong>Price:</strong> Ksh <?php echo number_format($product['price']); ?></p>
            <p><strong>Size:</strong> <?php echo htmlspecialchars($product['size']); ?></p>
            <p><strong>Seller:</strong> <?php echo htmlspecialchars($product['username']); ?></p>
        </div>

        <?php if ($isLoggedIn): ?>
            <a href="contact_seller.php?seller_id=<?php echo $product['seller_id']; ?>" class="btn contact-btn">Contact Seller</a>
        <?php else: ?>
            <a href="login.php" class="btn" style="background: #555; color: #fff;">Login to Contact Seller</a>
        <?php endif; ?>

    <?php else: ?>
        <div class="error-container">
            <h2 style="color: #800707;">Oops! Product Not Found</h2>
            <p>The item you are looking for might have been sold or removed.</p>
            <img src="images/not-found.png" alt="Not Found" style="width: 100px; opacity: 0.5;">
            <br>
            <a href="marketplace.php" class="btn contact-btn">Browse Other Products</a>
        </div>
    <?php endif; ?>

    <a href="marketplace.php" class="back-link">← Back to Marketplace</a>
</div>

</body>
</html>