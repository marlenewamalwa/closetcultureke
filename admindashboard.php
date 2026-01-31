<?php


include 'db.php';


// Pagination settings
$limit = 5; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Fetch blog posts
$blogs_result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
$total_blogs = $conn->query("SELECT COUNT(*) AS total FROM posts")->fetch_assoc()['total'];
$total_blog_pages = ceil($total_blogs / $limit);

// Fetch brands
$brands_result = $conn->query("SELECT * FROM brands ORDER BY name ASC LIMIT $limit OFFSET $offset");
$total_brands = $conn->query("SELECT COUNT(*) AS total FROM brands")->fetch_assoc()['total'];
$total_brand_pages = ceil($total_brands / $limit);

// Fetch marketplace products
$products_result = $conn->query("SELECT * FROM products ORDER BY name ASC LIMIT $limit OFFSET $offset");
$total_products = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];
$total_product_pages = ceil($total_products / $limit);

// Fetch users
$users_result = $conn->query("SELECT * FROM users ORDER BY username ASC LIMIT $limit OFFSET $offset");
$total_users = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$total_user_pages = ceil($total_users / $limit);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4223257272637019"
     crossorigin="anonymous"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Closet Culture</title>
    <style>
        body 
        { font-family: Arial, sans-serif; 
        display: flex;
        margin: 0; 
        background-color: #f9f9f9; }
        
        .sidebar { width: 250px;
        background-color: #FCE4E4; 
        padding: 20px; }
        
        .sidebar h2 { color: #800707; }
        .sidebar a { display: block; color: #800707; padding: 10px; text-decoration: none; }
        .main-content { flex: 1; padding: 20px; background-color: white; }
        .card { background: #fff; padding: 20px; margin-bottom: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #800707; color: white; }
        .pagination { text-align: center; margin-top: 10px; }
        .pagination a { padding: 5px 10px; margin: 2px; text-decoration: none; background: #800707; color: white; border-radius: 5px; }
        .delete-button, .edit-button { padding: 5px 10px; cursor: pointer; border-radius: 5px; }
        .delete-button { background-color: red; color: white; border: none; }
        .edit-button { background-color: green; color: white; text-decoration: none; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Dashboard</h2>
        <a href="addblog.php">Add Blog</a>
        <a href="manage_brands.php">Manage Brands</a>
        <a href="manage_products.php">Manage Products</a>
        <a href="monitor_activity.php">Monitor Activity</a>
        <a href="manage_users.php">Manage Users</a>
        <a href="logout.php">Logout</a>
    </div>
    <div class="main-content">
        <h2>Welcome, Admin!</h2>

        <!-- Dashboard Overview -->
        <div class="card">
            <h3>Dashboard Overview</h3>
            <p>Total Blog Posts: <?php echo $total_blogs; ?></p>
            <p>Total Brands: <?php echo $total_brands; ?></p>
            <p>Total Marketplace Products: <?php echo $total_products; ?></p>
            <p>Total Users: <?php echo $total_users; ?></p>
        </div>

        <!-- Manage Blog -->
        <div class="card">
            <h3>Manage Blog</h3>
            <table>
                <tr><th>Title</th><th>Date</th><th>Actions</th></tr>
                <?php while ($blog = $blogs_result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($blog['title']); ?></td>
                        <td><?php echo $blog['created_at']; ?></td>
                        <td>
                            <a href="addblog.php?id=<?php echo $blog['id']; ?>" class="edit-button">Edit</a>
                            <a href="delete.php?id=<?php echo $blog['id']; ?>&type=blog" class="delete-button">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
            <div class="pagination">
                <?php for ($i = 1; $i <= $total_blog_pages; $i++) { ?>
                    <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                <?php } ?>
            </div>
        </div>

        <!-- Manage Brands -->
        <div class="card">
            <h3>Manage Brands</h3>
            <table>
                <tr><th>Name</th><th>Action</th></tr>
                <?php while ($brand = $brands_result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($brand['name']); ?></td>
                        <td><a href="delete.php?id=<?php echo $brand['id']; ?>&type=brand" class="delete-button">Delete</a></td>
                    </tr>
                <?php } ?>
            </table>
            <div class="pagination">
                <?php for ($i = 1; $i <= $total_brand_pages; $i++) { ?>
                    <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                <?php } ?>
            </div>
        </div>

        <!-- Manage Marketplace -->
        <div class="card">
            <h3>Manage Products</h3>
            <table>
                <tr><th>Product</th><th>Price</th><th>Action</th></tr>
                <?php while ($product = $products_result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td><?php echo $product['price']; ?></td>
                        <td><a href="delete.php?id=<?php echo $product['id']; ?>&type=product" class="delete-button">Delete</a></td>
                    </tr>
                <?php } ?>
            </table>
            <div class="pagination">
                <?php for ($i = 1; $i <= $total_product_pages; $i++) { ?>
                    <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                <?php } ?>
            </div>
        </div>

        <!-- Manage Users -->
  <div class="card">
    <h3>Manage Users</h3>
    <table>
        <tr><th>Username</th><th>Current Subscription</th><th>Actions</th></tr>
        <?php while ($user = $users_result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo htmlspecialchars($user['username']); ?></td>
                <td>
                    <?php echo $user['subscription'] == 'premium' ? 'Premium' : 'Free'; ?>
                </td>
                <td>
                    <?php if ($user['subscription'] == 'free') { ?>
                        <a href="upgrade.php?id=<?php echo $user['id']; ?>" class="edit-button">Upgrade to Premium</a>
                    <?php } else { ?>
                        <a href="downgrade.php?id=<?php echo $user['id']; ?>" class="edit-button">Downgrade to Free</a>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
    </table>
    <div class="pagination">
        <?php for ($i = 1; $i <= $total_user_pages; $i++) { ?>
            <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
        <?php } ?>
    </div>
</div>


    </div>
</body>
</html>
