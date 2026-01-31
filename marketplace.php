<?php
session_start();

// Include database connection
include 'db.php'; // Assuming $conn is set in db.php
// Check if there's a search query
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

// Fetch categories for the filter dropdown
$categoryQuery = "SELECT id, name FROM product_categories";
$categoryResult = $conn->query($categoryQuery);

// Modify query to filter by product name if search is provided
$query = "SELECT 
                products.id, 
                products.name, 
                products.price, 
                products.image_path, 
                products.product_condition,
                products.status,
                users.username AS seller_name, 
                users.id AS seller_id, 
                product_categories.name AS category_name 
          FROM 
                products 
          JOIN 
                users ON products.seller_id = users.id 
          LEFT JOIN 
                product_categories ON products.product_category_id = product_categories.id 
          WHERE 
                users.id != 1"; // Exclude admin (ID = 1)

// Filter by category if selected
if (isset($_GET['category']) && !empty($_GET['category'])) {
    $category_id = intval($_GET['category']);
    $query .= " AND products.product_category_id = $category_id";
}

$query .= " ORDER BY products.id DESC";

// Execute the query
$productResult = $conn->query($query);
// Check for errors
if (!$productResult) {
    die("Query failed: " . $conn->error);
}
 
include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4223257272637019"
     crossorigin="anonymous"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://fonts.googleapis.com/css?family=Agbalumo' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Times+New+Roman&display=swap" rel="stylesheet">
    <title>Marketplace</title>
      <style>
        body {
            font-family: Times New Roman, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f8f8;
        }
 
.search-form {
        text-align: center;
        margin: 20px;
    }
    .search-form input {
        padding: 8px;
        width: 200px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    .search-form button {
        padding: 8px 15px;
        background-color: #800707;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    .search-form button:hover {
        background-color: #b30000;
    }


.product-btn {
    display: block;
    background: #800707;
    color: white;
    text-align: center;
    padding: 6px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
    margin: 5px 3px;
    margin-top:5px ;
    width: 80%;
    max-width: 200px;
}

.product-btn:hover {
    background: #0056b3;
}
        
/* General styling */
.product-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 16px;
    padding: 16px;
}

/* Product card styling */
.product-card {
    background: #fce4e4;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    padding: 16px;
    display: flex;
    flex-direction: row;
    gap: 16px;
    align-items: flex-start;
    text-align: left;
}

.product-card img {
    width: 150px;
    height: 150px;
    flex-shrink: 0;
    border-radius: 8px;
    object-fit: cover;
}

.product-card > div {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.product-card h3 {
    margin: 0 0 10px 0;
    font-size: 18px;
    display: block;
}

.product-card p {
    font-size: 14px;
    margin: 4px 0;
}

.contact-btn {
    display: block;
    background: #800707;
    color: white;
    text-align: center;
    padding: 5px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
    margin-top: 10px;
    width: 100px;
}

.contact-btn:hover {
    background: #0056b3;
}

/* Responsive Design */
@media (max-width: 480px) {
    .product-list {
        grid-template-columns: 1fr;
    }

    .product-card {
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 12px;
    }

    .product-card img {
        width: 100%;
        max-width: 200px;
        height: auto;
    }

    .contact-btn {
        font-size: 13px;
        padding: 8px;
    }
}
/* Footer */
footer {
    background-color: #800707;
    color: #fff;
    padding: 30px 20px;
    text-align: center;
    font-family: 'Times New Roman', sans-serif;
}

.footer-content {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
}

.footer-section h2, .footer-section h3 {
    color: #fff;
}

.footer-section p {
    line-height: 1.6;
}

.footer-section ul {
    list-style-type: none;
    padding: 0;
}

.footer-section ul li a {
    text-decoration: none;
    color: #fff;
    transition: color 0.3s ease;
}

.footer-section ul li a:hover {
    color: #ddd;
}

.footer-bottom {
    margin-top: 30px;
    font-size: 0.9em;
}

@media (max-width: 768px) {
    .product-card {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
}
    </style>
</head>
<body>



<form method="GET" action="" class="search-form">
    <input type="text" name="search" placeholder="Search products..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
    <button type="submit">Search</button>
</form>
<form method="GET" action="marketplace.php" class="search-form">
    <label for="category">Filter by Category:</label>
    <select name="category" id="category">
        <option value="">All Categories</option>
        <?php while ($category = $categoryResult->fetch_assoc()): ?>
            <option value="<?php echo $category['id']; ?>" 
                <?php if (isset($_GET['category']) && $_GET['category'] == $category['id']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($category['name']); ?>
            </option>
        <?php endwhile; ?>
    </select>
    <button type="submit">Apply</button>
</form>

<div>
    <a href="/addproduct" class="product-btn">Add Product</a>
</div>

<div class="product-list">
    <?php if ($productResult->num_rows > 0): ?>
        <?php while ($row = $productResult->fetch_assoc()): ?>
            <div class="product-card">
                <img src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                <div>
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p><strong>Price:</strong> Ksh<?php echo htmlspecialchars($row['price']); ?></p>
                    <p><strong>Status:</strong> <?php echo htmlspecialchars($row['status']); ?> </p>
                    <a href="contact_seller.php?seller_id=<?php echo $row['seller_id']; ?>" class="contact-btn">Contact Seller</a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No products found.</p>
    <?php endif; ?>
</div>

</body>
    <!-- Footer -->
    <footer>
  <div class="footer-content">
    <div class="footer-section about">
      <h2>Closet Culture</h2>
      <p>Your ultimate destination for Kenyan fashion, styling, and brand discovery.</p>
    </div>
    <div class="footer-section links">
      <h3>Quick Links</h3>
      <ul>
      <li><a href="addbrand.php">Submit Your Brand</a></li>
        <li><a href="brands.php">Brands Directory</a></li>
        <li><a href="contactus.php">Contact Us</a></li>
        <li><a href="aboutus.php">About Us</a></li>
        <li><a href="terms.php">Terms & Conditions</a></li>
        <li><a href="privacypolicy.php">Privacy Policy</a></li>
        <li><a href="faq.php">FAQs</a></li>

      </ul>
    </div>
    <div class="footer-section follow-us">
      <h3>Follow Us</h3>
      <ul>
        <li><a href="https://www.instagram.com/closetculturekenya/">Instagram</a></li>
        <li><a href="https://www.pinterest.com/ClosetCulture/">Pinterest</a></li>
        <li><a href="https://www.tiktok.com/@closetcultureke">TikTok</a></li>
    </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <p>&copy; 2025 Closet Culture. All rights reserved.</p>
  </div>
</footer>

</html>

<?php
// Close the database connection
$conn->close();
?>