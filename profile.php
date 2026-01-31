<?php
// Include database connection
include 'db.php';
session_start();

// Check if the user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userProducts = [];
$brandsResult = null; // Initialize to avoid errors
$subscription = '';

if ($isLoggedIn) {
    $userId = $_SESSION['user_id'];

    // 1. Fetch user data
    $stmt = $conn->prepare("SELECT username, profile_picture, bio, subscription FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $stmt->bind_result($username, $profilePicture, $bio, $subscription);
    $stmt->fetch();
    $stmt->close();

    // Default values for logged in user
    $bio = !empty($bio) ? $bio : 'No bio available.';
    $profilePicture = (!empty($profilePicture) && file_exists($profilePicture)) ? $profilePicture : 'uploads/icon.jpg';

    // 2. Fetch Brands (Closets)
    $brandQuery = "SELECT name, description, logo FROM brands WHERE user_id = ?";
    $brandStmt = $conn->prepare($brandQuery);
    $brandStmt->bind_param("i", $userId);
    $brandStmt->execute();
    $brandsResult = $brandStmt->get_result();

    // 3. Pagination & Products logic
    $productsPerPage = 2; 
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $productsPerPage;

    // Fetch total products count
    $countStmt = $conn->prepare("SELECT COUNT(*) FROM products WHERE seller_id = ?");
    $countStmt->bind_param("i", $userId);
    $countStmt->execute();
    $countStmt->bind_result($totalProducts);
    $countStmt->fetch();
    $countStmt->close();

    $totalPages = ceil($totalProducts / $productsPerPage);

    // Fetch products
    $prodStmt = $conn->prepare("SELECT id, name, product_condition, price, image_path, status FROM products WHERE seller_id = ? LIMIT ?, ?");
    $prodStmt->bind_param("iii", $userId, $offset, $productsPerPage);
    $prodStmt->execute();
    $prodStmt->bind_result($productId, $productName, $productCondition, $productPrice, $productImage, $productStatus);

    while ($prodStmt->fetch()) {
        $userProducts[] = [
            'id' => $productId,
            'name' => $productName,
            'product_condition' => $productCondition,
            'price' => $productPrice,
            'image' => !empty($productImage) ? $productImage : 'uploads/default-product.jpg',
            'status' => $productStatus
        ];
    }
    $prodStmt->close();

} else {
    // Guest User Defaults
    $username = 'Guest';
    $profilePicture = 'uploads/icon.jpg';
    $bio = 'Please log in to view or edit your profile.';
    $subscription = '';
    $userProducts = [];
    $brandsResult = null;
}

include 'header.php';   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <link href='https://fonts.googleapis.com/css?family=Agbalumo' rel='stylesheet'>
    <link rel="icon" type="image/png" href="images/favv.png">
    <title><?php echo htmlspecialchars($username); ?>'s Profile</title>
    <style>
        /* General Styles */
        body { font-family: 'Times New Roman', serif; color: #333; background-color: #f9f9f9; margin: 0; padding: 0; }
        .profile-container, .products-container {
            background-color: #fce4e4; border-radius: 15px; box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            padding: 30px; width: 90%; max-width: 800px; margin: 20px auto;
        }
        .profile-container img { width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 3px solid #800707; }
        .profile-container h1, .products-container h2 { color: #800707; text-align: center; }
        .product-card { display: flex; background: #fff; border-radius: 15px; box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1); align-items: center; margin-bottom: 20px; padding: 10px; }
        .product-card img { max-width: 100px; border-radius: 10px; }
        .product-info { flex-grow: 3; margin-left: 15px; }
        .btn { display: inline-block; background-color: #800707; color: white; text-decoration: none; padding: 10px 15px; border-radius: 8px; font-weight: bold; margin-top: 5px; cursor: pointer; border:none; }
        .btn:hover { background-color: #600505; transform: scale(1.02); }
        footer { background-color: #800707; color: #fff; padding: 30px 20px; text-align: center; margin-top: 50px; }
        .footer-content { display: flex; justify-content: space-around; flex-wrap: wrap; }
        .footer-section ul { list-style: none; padding: 0; }
        .footer-section a { color: white; text-decoration: none; }
    </style>
</head>
<body>

    <div class="profile-container" style="text-align: center;">
        <img src="<?php echo htmlspecialchars($profilePicture); ?>" alt="Profile Picture">
        <h1><?php echo htmlspecialchars($username); ?></h1>
        <p><?php echo htmlspecialchars($bio); ?></p>
        
        <?php if ($subscription === 'premium'): ?>
            <p style="color: gold; font-weight: bold;">⭐ Premium Subscriber</p>
        <?php endif; ?>

        <div class="btn-container">
            <?php if ($isLoggedIn): ?>
                <a href="/addbrand" class="btn">Add My Closet</a>
                <a href="editprofile.php" class="btn">Edit Profile</a>
                <a href="inbox.php" class="btn">View Inbox</a>
                <a href="logout.php" class="btn">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn">Login to Access Profile</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($isLoggedIn): ?>
        <div class="products-container">
            <h2>My Closets</h2>
            <?php if ($brandsResult && $brandsResult->num_rows > 0): ?>
                <?php while ($brand = $brandsResult->fetch_assoc()): ?>
                    <div style="border-bottom: 1px solid #ddd; padding: 10px 0; display: flex; align-items: center;">
                        <img src="uploads/logos/<?php echo htmlspecialchars($brand['logo']); ?>" alt="Logo" style="width: 60px; height: 60px; border-radius: 5px; margin-right: 15px;">
                        <div>
                            <strong><?php echo htmlspecialchars($brand['name']); ?></strong>
                            <p><?php echo htmlspecialchars($brand['description']); ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align: center;">You have not added any closets yet.</p>
            <?php endif; ?>
            <div style="text-align: center; margin-top: 15px;">
                <a href="/addbrand" class="btn">Add Closet</a>
            </div>
        </div>

        <div class="products-container">
            <h2>My Products</h2>
            <?php if (!empty($userProducts)): ?>
                <?php foreach ($userProducts as $product): ?>
                    <div class="product-card">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="Product">
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p><strong>Price:</strong> Ksh <?php echo number_format($product['price'], 2); ?></p>
                            <p><strong>Status:</strong> <?php echo ucfirst($product['status']); ?></p>
                            <a href="editproduct.php?id=<?php echo $product['id']; ?>" class="btn">Edit</a>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div style="text-align: center;">
                    <?php if ($page > 1): ?>
                        <a href="profile.php?page=<?php echo $page - 1; ?>" class="btn">Previous</a>
                    <?php endif; ?>
                    <?php if ($page < $totalPages): ?>
                        <a href="profile.php?page=<?php echo $page + 1; ?>" class="btn">Next</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <p style="text-align: center;">No products listed yet.</p>
            <?php endif; ?>
            
            <div style="text-align: center; margin-top: 15px;">
                <a href="/addproduct" class="btn">Add Product</a>
            </div>
        </div>
    <?php endif; ?>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h2>Closet Culture</h2>
                <p>Kenyan fashion discovery.</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="brands.php">Brands Directory</a></li>
                    <li><a href="contactus.php">Contact Us</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Closet Culture. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>