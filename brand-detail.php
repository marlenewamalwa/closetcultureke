<?php
// Start the session
session_start();
// Database connection
include 'db.php';
include 'header.php';

$brandFound = false;
$error_message = "";

// 1. Fetch brand details using Prepared Statements
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $brandId = intval($_GET['id']);
    
    // Prepare the statement
    $stmt = $conn->prepare("SELECT name, description, website, logo FROM brands WHERE id = ?");
    $stmt->bind_param("i", $brandId);
    $stmt->execute();
    $brandResult = $stmt->get_result();
    
    if ($brandResult->num_rows > 0) {
        $brand = $brandResult->fetch_assoc();
        $brandName = htmlspecialchars($brand['name']);
        $description = htmlspecialchars($brand['description']);
        $website = htmlspecialchars($brand['website']);
        $logo = "uploads/logos/" . htmlspecialchars($brand['logo']);
        $brandFound = true;

        // Fetch reviews using Prepared Statement
        $revStmt = $conn->prepare("SELECT rating, review FROM reviews WHERE brand_id = ? ORDER BY created_at DESC");
        $revStmt->bind_param("i", $brandId);
        $revStmt->execute();
        $reviewResult = $revStmt->get_result();
    } else {
        $error_message = "We couldn't find the brand you're looking for.";
    }
    $stmt->close();
} else {
    $error_message = "No brand selected. Please return to the shop.";
}

// 2. Handle review submission using Prepared Statements
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['brand_id'])) {
    $postBrandId = intval($_POST['brand_id']);
    $rating = intval($_POST['rating']);
    $reviewText = $_POST['review']; // No need for manual escaping with Prepared Statements

    $insertStmt = $conn->prepare("INSERT INTO reviews (brand_id, rating, review) VALUES (?, ?, ?)");
    $insertStmt->bind_param("iis", $postBrandId, $rating, $reviewText);
    
    if ($insertStmt->execute()) {
        $success_msg = "Review submitted successfully!";
    } else {
        $error_message = "Error submitting review: " . $conn->error;
    }
    $insertStmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $brandFound ? $brandName : "Brand Not Found"; ?> - Closet Culture</title>
     <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Times+New+Roman&display=swap" rel="stylesheet">
     <link href='https://fonts.googleapis.com/css?family=Agbalumo' rel='stylesheet'>
    <link rel="icon" type="image/png" href="images/favv.png">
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
        .brand-detail { display: flex; flex-direction: column; align-items: center; padding: 2rem; max-width: 1200px; margin: 20px auto; background-color: #f8f4f4; border-radius: 10px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); }
        .brand-detail img { max-width: 200px; max-height: 200px; object-fit: cover; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); }
        .brand-detail h3 { color: #800707; font-size: 2rem; margin-top: 20px; }
        .brand-detail p { font-size: 1.2rem; text-align: center; color: #555; max-width: 800px; }
        .btn-visit { color: #800707; text-decoration: none; font-weight: bold; background-color: #F8C000; padding: 10px 20px; border-radius: 5px; margin-top: 20px; }
        .btn-visit:hover { background-color: #e2af00; }
        .reviews { margin-top: 30px; width: 100%; text-align: center; }
        .reviews ul { list-style: none; padding: 0; }
        .reviews li { background: #fff; padding: 15px; margin-bottom: 15px; border-radius: 10px; text-align: left; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .review-form { width: 100%; margin-top: 40px; display: flex; flex-direction: column; align-items: center; }
        .review-form textarea, .review-form select, .review-form button { width: 80%; padding: 12px; margin: 5px 0; border-radius: 5px; border: 1px solid #ddd; }
        .review-form button { background-color: #800707; color: white; font-weight: bold; cursor: pointer; border: none; }
        .error-box { text-align: center; padding: 50px; }
    </style>
</head>
<body>

<div class="container">
    <?php if ($brandFound): ?>
        <div class="brand-detail">
            <img src="<?php echo $logo; ?>" alt="Brand Logo">
            <h3><?php echo $brandName; ?></h3>
            <p><?php echo $description; ?></p>
            <a href="<?php echo $website; ?>" target="_blank" class="btn-visit">Visit Shop</a>

            <?php if (isset($success_msg)) echo "<p style='color: green;'>$success_msg</p>"; ?>

            <div class="review-form">
                <h4>Leave a Review:</h4>
                <form method="POST" action="brand-detail.php?id=<?php echo $brandId; ?>">
                    <input type="hidden" name="brand_id" value="<?php echo $brandId; ?>">
                    <select name="rating" required>
                        <option value="">Select Rating</option>
                        <?php for ($i = 5; $i >= 1; $i--) echo "<option value='$i'>$i Stars</option>"; ?>
                    </select>
                    <textarea name="review" placeholder="Write your review..." required></textarea>
                    <button type="submit">Submit Review</button>
                </form>
            </div>

            <div class="reviews">
                <h4>Reviews:</h4>
                <?php if ($reviewResult->num_rows > 0): ?>
                    <ul>
                        <?php while ($rev = $reviewResult->fetch_assoc()): ?>
                            <li>
                                <strong>Rating: <?php echo $rev['rating']; ?>/5</strong><br>
                                <?php echo htmlspecialchars($rev['review']); ?>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <p>No reviews yet. Be the first!</p>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="error-box">
            <h2 style="color: #800707;">Oopsieee...</h2>
            <p><?php echo $error_message; ?></p>
            <a href="brands.php" class="btn-visit">Browse All Brands</a>
        </div>
    <?php endif; ?>
</div>

</body>
<?php include 'footer.php'; ?>
</html>
<?php $conn->close(); ?>