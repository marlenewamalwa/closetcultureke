<?php 
// Start session
session_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php'; // Assuming $conn is set in db.php

// Fetch all categories
$categoryQuery = "SELECT * FROM category";
$categoryResult = $conn->query($categoryQuery);

// Fetch brands with category name
$whereClause = "WHERE 1"; // Default to show all brands

$sql = "SELECT brands.*, category.name AS category_name 
        FROM brands 
        JOIN category ON brands.category = category.id";

$conditions = [];
$params = [];
$types = "";

// Category Filter
if (isset($_GET['category']) && $_GET['category'] !== '') {
    $conditions[] = "brands.category = ?";
    $params[] = $_GET['category'];
    $types .= "i"; // Change to integer since category.id is an integer
}


// Search Filter
if (isset($_GET['search']) && $_GET['search'] !== '') {
    $conditions[] = "brands.name LIKE ?";
    $params[] = "%" . $_GET['search'] . "%";
    $types .= "s";
}

// Append conditions to SQL query
if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY brands.name";

$stmt = $conn->prepare($sql);

// Bind parameters dynamically if they exist
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$brandsResult = $stmt->get_result();

include 'header.php';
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
    <title>Brands - Closet Culture</title>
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
/* Filter Section */
.filter {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    background-color: #fff; /* Light background */
    padding: 10px;
    border-radius: 5px;
}

.filter form {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
}

.filter label {
    font-weight: bold;
    color: #800707;
    font-family: 'Playfair Display', serif;
}

.filter select,
.filter input[type="text"] {
    padding: 10px;
    border: 1px solid #800707;
    border-radius: 5px;
    font-size: 1rem;
    color: #333;
}

.filter button {
    background-color: #800707;
    color: white;
    padding: 8px 15px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1rem;
    transition: background-color 0.3s ease;
}

.filter button:hover {
    background-color: #5c0505;
}

/* Responsive Design */
@media (max-width: 768px) {
    .filter {
        flex-direction: column;
        align-items: stretch;
    }

    .filter form {
        flex-direction: column;
        width: 100%;
    }

    .filter select,
    .filter input[type="text"],
    .filter button {
        width: 80%;
    }
}


        .btn {
            display: inline-block;
            background-color: #800707;
            color: white;
            text-decoration: none;
            padding: 10px 10px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s ease;
            margin-left: 20px;
        }

        .btn:hover {
            background-color: #600505;
            transform: scale(1.05);
        }
       /* Brands List */
.brands-list {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    padding: 20px 1rem;
    justify-content: center;
}

/* Each brand item */
.brand-item {
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    background-color: #FCE4E4;
    transition: transform 0.3s, box-shadow 0.3s;
}

/* Brand hover effect */
.brand-item:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 8px rgba(233, 99, 128, 0.2);
}

/* Brand logo */
.brand-item img {
    max-width: 100%;
    max-height: 150px;
    margin-bottom: 15px;
    object-fit: cover;
    border-radius: 5px;
}

/* Brand title */
.brand-item h3 {
    font-size: 1.5rem;
    color: #800707;
    margin: 15px 0;
    font-family: 'Playfair Display', serif;
}

/* Brand description */
.brand-item p {
    font-size: 1rem;
    color: #555;
    margin-bottom: 15px;
}

/* Brand button */
.brand-item a {
    display: inline-block;
    padding: 10px 15px;
    background-color: #800707;
    color: #FCE4E4;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
    transition: background-color 0.3s;
}

.brand-item a:hover {
    background-color: #9b1c1c;
}

/* Responsive for two brands per row on smaller screens */
@media (max-width: 768px) {
    .brands-list {
        grid-template-columns: repeat(2, 1fr); /* Two brands per row */
    }
}

/* One brand per row for very small screens */
@media (max-width: 480px) {
    .brands-list {
        grid-template-columns: 1fr; /* One brand per row */
    }
}

    </style>
</head>
<body>
<div class="filter">
    <form method="GET" action="brands.php">
        <label for="category">Filter by Category:</label>
       <select name="category" id="category" onchange="this.form.submit()">
    <?php
    if ($categoryResult && $categoryResult->num_rows > 0) {
        while ($categoryRow = $categoryResult->fetch_assoc()) {
            $selected = (isset($_GET['category']) && $_GET['category'] == $categoryRow['id']) ? 'selected' : '';
            echo "<option value='" . htmlspecialchars($categoryRow['id']) . "' $selected>" . htmlspecialchars($categoryRow['name']) . "</option>";
        }
    }
    ?>
</select>


        <input type="text" name="search" id="search" placeholder="search..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" />

        <button type="submit">Search</button>
    </form>
</div>
<div>
    <a href="addbrand.php" class="btn">Add My Closet</a>
</div>

<div class="brands-list">
    <?php
    if ($brandsResult && $brandsResult->num_rows > 0) {
        while ($brandRow = $brandsResult->fetch_assoc()) {
            echo "<div class='brand-item'>";
            echo "<img src='uploads/logos/" . htmlspecialchars($brandRow['logo']) . "' alt='Brand Logo'>";
            echo "<h3>" . htmlspecialchars($brandRow['name']) . "</h3>";
            echo "<p><strong>Category:</strong> " . htmlspecialchars($brandRow['category_name']) . "</p>";
            echo "<a href='brand-detail.php?id=" . htmlspecialchars($brandRow['id']) . "'>View Details</a>";
            echo "</div>";
        }
    } else {
        echo "<p>No brands found.</p>";
    }
    ?>
</div>

</body>
<?php include 'footer.php'; ?>
</html>

<?php $conn->close(); ?>