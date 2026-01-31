<?php
// Include your database connection file
include 'db.php'; 

// 1. Check if 'id' exists in the URL to handle "no user selected"
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "No user selected. Please go back to the <a href='/sellers'>Sellers page</a>.";
    exit;
}

$user_id = $_GET['id']; 

// Query to fetch user details based on the ID
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id); 
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// 2. If the user ID was provided but doesn't exist in the database
if (!$user) {
    echo "User not found.";
    exit;
}

// Query to fetch products listed by the user
$product_query = "SELECT * FROM products WHERE seller_id = ?";
$product_stmt = $conn->prepare($product_query);
$product_stmt->bind_param("i", $user_id);
$product_stmt->execute();
$product_result = $product_stmt->get_result();

// Query to fetch brands owned by the user
$brand_query = "SELECT * FROM brands WHERE user_id = ?";
$brand_stmt = $conn->prepare($brand_query);
$brand_stmt->bind_param("i", $user_id);
$brand_stmt->execute();
$brand_result = $brand_stmt->get_result();

include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4223257272637019" crossorigin="anonymous"></script>
    <meta charset="UTF-8">
    <link href='https://fonts.googleapis.com/css?family=Agbalumo' rel='stylesheet'>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="images/favv.png">
    <title><?php echo htmlspecialchars($user['username']); ?> - Profile</title>
    <style>
        body { font-family: "Times New Roman", sans-serif; margin: 0; padding: 0; background-color: #f8f8f8; }
        .container { width: 85%; max-width: 1200px; margin: 30px auto; padding: 20px; background: #fff; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.05); }
        .user-profile { text-align: center; padding: 30px 10px; background: #fce4e4; border-radius: 12px; margin-bottom: 40px; }
        .user-profile img { width: 140px; height: 140px; border-radius: 50%; object-fit: cover; border: 4px solid #fff; margin-bottom: 15px; }
        .user-products ul, .user-brands ul { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; list-style: none; padding: 0; }
        .user-products li, .user-brands li { background: #fafafa; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); transition: 0.3s; padding-bottom: 15px;}
        .user-products li:hover { transform: translateY(-5px); }
        .product-info { padding: 12px; text-align: center; }
        .view-btn { display: inline-block; margin-top: 10px; padding: 8px 16px; background: #800707; color: #fff; text-decoration: none; border-radius: 5px; }
        .empty-msg { text-align: center; color: #777; font-style: italic; grid-column: 1 / -1; }
    </style>
</head>
<body>

    <div class="container">
        <div class="user-profile">
            <h1><?php echo htmlspecialchars($user['username']); ?>'s Profile</h1>
            <?php 
                $profilePicture = !empty($user['profile_picture']) && $user['profile_picture'] !== 'default-profile.png' 
                    ? htmlspecialchars($user['profile_picture']) 
                    : 'uploads/icon.jpg'; 
            ?>
            <img src="<?php echo $profilePicture; ?>" alt="Profile Picture">
            <p><strong>Bio:</strong> <?php echo !empty($user['bio']) ? htmlspecialchars($user['bio']) : 'No bio available'; ?></p>
            <div class="social-links">
                <?php if (!empty($user['facebook'])) echo "<a href='".htmlspecialchars($user['facebook'])."'>Facebook</a> "; ?>
                <?php if (!empty($user['twitter'])) echo "<a href='".htmlspecialchars($user['twitter'])."'>Twitter</a> "; ?>
                <?php if (!empty($user['instagram'])) echo "<a href='".htmlspecialchars($user['instagram'])."'>Instagram</a>"; ?>
            </div>
        </div>

        <div class="user-products">
            <h2>Products Listed</h2>
            <ul>
                <?php if ($product_result->num_rows > 0): ?>
                    <?php while($product = $product_result->fetch_assoc()): ?>
                        <li>
                            <img src="<?php echo htmlspecialchars($product['image_path']); ?>" alt="Product" style="width:100%; height:180px; object-fit:cover;">
                            <div class="product-info">
                                <p><strong><?php echo htmlspecialchars($product['name']); ?></strong></p>
                                <p>Price: KSh <?php echo htmlspecialchars($product['price']); ?></p>
                                <a href="viewproduct.php?id=<?php echo $product['id']; ?>" class="view-btn">View</a>
                            </div>
                        </li>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="empty-msg">This user hasn't listed any products yet.</p>
                <?php endif; ?>
            </ul>
        </div>

        <div class="user-brands">
            <h2>Brands</h2>
            <ul>
                <?php if ($brand_result->num_rows > 0): ?>
                    <?php while($brand = $brand_result->fetch_assoc()): ?>
                        <li>
                            <div style="display:flex; padding: 15px; gap: 15px; align-items:center;">
                                <img src="<?php echo htmlspecialchars('uploads/logos/' . $brand['logo']); ?>" alt="Logo" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                                <div class="brand-info">
                                    <p><strong><?php echo htmlspecialchars($brand['name']); ?></strong></p>
                                    <p style="font-size: 0.9rem;"><?php echo htmlspecialchars($brand['description']); ?></p>
                                </div>
                            </div>
                        </li>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="empty-msg">No brands found for this user.</p>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <?php
    $stmt->close();
    $product_stmt->close();
    $brand_stmt->close();
    $conn->close();
    ?>

</body>
</html>