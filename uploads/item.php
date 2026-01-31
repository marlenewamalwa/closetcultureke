<?php
// Start session and connect to database
session_start();
require 'db.php';

// Check if 'id' is set in URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Invalid product.";
    exit;
}

// Get product ID
$product_id = intval($_GET['id']);

// Fetch product details
$query = "SELECT p.id, p.name, p.description, p.price, p.image_path, p.seller_id, u.username 
          FROM products p 
          JOIN users u ON p.seller_id = u.id 
          WHERE p.id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Product not found.";
    exit;
}

$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> | Closet Culture</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            max-width: 800px;
            margin: auto;
        }
        .product-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        .product-image {
            width: 100%;
            max-width: 400px;
            border-radius: 8px;
        }
        .product-details {
            margin-top: 20px;
        }
        .contact-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 15px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="product-container">
    <img src="uploads/<?php echo htmlspecialchars($product['image_path']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
    
    <div class="product-details">
        <h2><?php echo htmlspecialchars($product['name']); ?></h2>
        <p><strong>Price:</strong> Ksh <?php echo number_format($product['price']); ?></p>
        <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
        <p><strong>Seller:</strong> <?php echo htmlspecialchars($product['username']); ?></p>
        <a href="contactseller.php?seller_id=<?php echo $product['seller_id']; ?>&product_id=<?php echo $product['id']; ?>" class="contact-btn">Contact Seller</a>
    </div>
</div>

</body>
</html>
