<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';
include 'header.php';

$username = $_SESSION['username'];

// Get the brand ID from URL
$brand_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$brand_id) {
    echo "Invalid brand.";
    exit();
}

// Verify the brand belongs to the logged-in user
$ownerQuery = "SELECT b.* FROM brands b 
               INNER JOIN users u ON b.user_id = u.id 
               WHERE b.id = ? AND u.username = ?";
$ownerStmt = $conn->prepare($ownerQuery);
$ownerStmt->bind_param("is", $brand_id, $username);
$ownerStmt->execute();
$brandResult = $ownerStmt->get_result();

if ($brandResult->num_rows === 0) {
    echo "Brand not found or you don't have permission to edit it.";
    exit();
}

$brand = $brandResult->fetch_assoc();
$ownerStmt->close();

// Fetch all categories
$categoryQuery = "SELECT * FROM category";
$categoryResult = $conn->query($categoryQuery);

// Fetch the brand's currently selected categories
$selectedCats = [];
$catStmt = $conn->prepare("SELECT category_id FROM brand_category WHERE brand_id = ?");
$catStmt->bind_param("i", $brand_id);
$catStmt->execute();
$catResult = $catStmt->get_result();
while ($row = $catResult->fetch_assoc()) {
    $selectedCats[] = $row['category_id'];
}
$catStmt->close();

// ── HANDLE FORM SUBMISSION ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name          = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $description   = trim(mysqli_real_escape_string($conn, $_POST['description']));
    $website       = trim(mysqli_real_escape_string($conn, $_POST['website']));
    $location_type = in_array($_POST['location_type'], ['physical', 'hybrid', 'online']) ? $_POST['location_type'] : 'online';
    $stock_type    = in_array($_POST['stock_type'],    ['new', 'thrift', 'both'])         ? $_POST['stock_type']    : 'both';

    // Handle optional new logo upload
    $logo_new_name = $brand['logo']; // keep existing logo by default

    if (!empty($_FILES['logo']['name'])) {
        $logo_name = $_FILES['logo']['name'];
        $logo_tmp  = $_FILES['logo']['tmp_name'];
        $logo_ext  = strtolower(pathinfo($logo_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($logo_ext, $allowed_ext)) {
            $new_name    = uniqid('logo_', true) . '.' . $logo_ext;
            $target_dir  = __DIR__ . '/uploads/logos/';
            $upload_path = $target_dir . $new_name;

            if (!is_dir($target_dir)) {
                die("Error: Upload directory does not exist.");
            }

            if (move_uploaded_file($logo_tmp, $upload_path)) {
                // Delete old logo if it exists and is not the default
                if (!empty($brand['logo']) && file_exists($target_dir . $brand['logo'])) {
                    @unlink($target_dir . $brand['logo']);
                }
                $logo_new_name = $new_name;
            } else {
                echo "Upload Failed! Error Code: " . $_FILES['logo']['error'];
                exit();
            }
        } else {
            echo "Invalid logo format. Only JPG, PNG, and GIF are allowed.";
            exit();
        }
    }

    // Update brand record
    $updateSQL = "UPDATE brands SET name=?, description=?, website=?, logo=?, location_type=?, stock_type=? WHERE id=?";
    $updateStmt = $conn->prepare($updateSQL);
    $updateStmt->bind_param("ssssssi", $name, $description, $website, $logo_new_name, $location_type, $stock_type, $brand_id);

    if ($updateStmt->execute()) {
        $updateStmt->close();

        // Replace categories: delete old, insert new
        $conn->query("DELETE FROM brand_category WHERE brand_id = $brand_id");

        if (isset($_POST['categories']) && is_array($_POST['categories']) && count($_POST['categories']) > 0) {
            $insertCatSQL  = "INSERT INTO brand_category (brand_id, category_id) VALUES (?, ?)";
            $insertCatStmt = $conn->prepare($insertCatSQL);
            foreach ($_POST['categories'] as $cat_id) {
                $cat_id = (int)$cat_id;
                $insertCatStmt->bind_param("ii", $brand_id, $cat_id);
                $insertCatStmt->execute();
            }
            $insertCatStmt->close();
        }

        echo "<script>
            alert('Brand updated successfully!');
            window.location.href = 'profile.php';
        </script>";
        exit();
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Brand - Closet Culture</title>
    <link rel="icon" type="image/png" href="images/favv.png">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&family=DM+Sans:wght@400;500;700&display=swap');

        :root {
            --burgundy: #800707;
            --cream: #fef8f4;
            --charcoal: #2a2a2a;
        }

        body {
            font-family: 'Times New Roman', serif;
            background: var(--cream);
            color: var(--charcoal);
            overflow-x: hidden;
        }

        .form-container {
            background-color: #fce4e4;
            width: 100%;
            max-width: 600px;
            margin: 2rem auto;
            padding: 2rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border-radius: 10px;
        }

        .form-container h2 {
            color: #800707;
            text-align: center;
            margin-bottom: 2rem;
        }

        label { display: block; margin-bottom: 0.5rem; color: #800707; }

        input[type="text"],
        input[type="url"],
        input[type="file"],
        textarea {
            width: 80%;
            padding: 1rem;
            margin-bottom: 1rem;
            border: 2px solid #800707;
            border-radius: 10px;
            font-family: inherit;
            font-size: 1rem;
            background: white;
        }

        textarea { resize: vertical; min-height: 100px; }

        button {
            display: block;
            margin: 1.5rem auto;
            background-color: #800707;
            color: white;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-family: inherit;
        }
        button:hover { background-color: #a81212; }

        .category-container {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        .category-container label { font-size: 1rem; color: #333; }
        input[type="checkbox"] { margin-right: 5px; accent-color: #800707; }

        /* Radio pill group */
        .radio-group {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
            margin-bottom: 1.4rem;
        }
        .radio-group input[type="radio"] {
            display: none;
            width: auto;
            margin: 0;
            padding: 0;
            border: none;
        }
        .radio-group label {
            display: inline-block;
            padding: 0.45rem 1.1rem;
            border: 2px solid #800707;
            border-radius: 20px;
            color: #800707;
            cursor: pointer;
            font-size: 0.95rem;
            margin-bottom: 0;
            transition: background 0.2s, color 0.2s;
            background: white;
        }
        .radio-group input[type="radio"]:checked + label {
            background-color: #800707;
            color: white;
        }
        .radio-group label:hover { background-color: #f5c6c6; }

        .field-label {
            display: block;
            margin-bottom: 0.6rem;
            color: #800707;
            font-weight: bold;
        }

        /* Current logo preview */
        .logo-preview-wrap {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 1rem;
        }
        .logo-preview-wrap img {
            width: 72px;
            height: 72px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #800707;
        }
        .logo-preview-wrap span {
            font-size: 0.85rem;
            color: #666;
        }

        /* Back link */
        .back-link {
            display: block;
            text-align: center;
            margin-bottom: 1rem;
            color: #800707;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Edit Brand</h2>
    <a href="profile.php" class="back-link">← Back to Profile</a>

    <form action="editbrand.php?id=<?php echo $brand_id; ?>" method="POST" enctype="multipart/form-data">

        <label for="name">Brand Name:</label>
        <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($brand['name']); ?>" required>

        <label for="description">Description:</label>
        <textarea name="description" id="description" required><?php echo htmlspecialchars($brand['description']); ?></textarea>

        <label for="website">Website/Instagram:</label>
        <input type="url" name="website" id="website" value="<?php echo htmlspecialchars($brand['website']); ?>" required>

        <!-- Current Logo Preview -->
        <label>Current Logo:</label>
        <div class="logo-preview-wrap">
            <img src="uploads/logos/<?php echo htmlspecialchars($brand['logo']); ?>" alt="Current Logo" id="logoPreviewImg">
            <span>Upload a new image below to replace it, or leave blank to keep this one.</span>
        </div>

        <label for="logo">Upload New Logo (optional):</label>
        <input type="file" name="logo" id="logo" accept="image/*">

        <!-- Location Type -->
        <span class="field-label">Location:</span>
        <div class="radio-group">
            <input type="radio" name="location_type" id="loc_physical" value="physical"
                <?php echo $brand['location_type'] === 'physical' ? 'checked' : ''; ?>>
            <label for="loc_physical">Physical</label>

            <input type="radio" name="location_type" id="loc_hybrid" value="hybrid"
                <?php echo $brand['location_type'] === 'hybrid' ? 'checked' : ''; ?>>
            <label for="loc_hybrid">Hybrid</label>

            <input type="radio" name="location_type" id="loc_online" value="online"
                <?php echo $brand['location_type'] === 'online' ? 'checked' : ''; ?>>
            <label for="loc_online">Online Only</label>
        </div>

        <!-- Stock Type -->
        <span class="field-label">Stock Type:</span>
        <div class="radio-group">
            <input type="radio" name="stock_type" id="stock_new" value="new"
                <?php echo $brand['stock_type'] === 'new' ? 'checked' : ''; ?>>
            <label for="stock_new">New</label>

            <input type="radio" name="stock_type" id="stock_thrift" value="thrift"
                <?php echo $brand['stock_type'] === 'thrift' ? 'checked' : ''; ?>>
            <label for="stock_thrift">Thrift</label>

            <input type="radio" name="stock_type" id="stock_both" value="both"
                <?php echo $brand['stock_type'] === 'both' ? 'checked' : ''; ?>>
            <label for="stock_both">Both</label>
        </div>

        <!-- Categories (pre-checked) -->
        <label>Categories:</label>
        <div class="category-container">
            <?php
            $categoryResult->data_seek(0);
            while ($row = $categoryResult->fetch_assoc()):
                $checked = in_array($row['id'], $selectedCats) ? 'checked' : '';
            ?>
                <label>
                    <input type="checkbox" name="categories[]" value="<?php echo htmlspecialchars($row['id']); ?>" <?php echo $checked; ?>>
                    <?php echo htmlspecialchars($row['name']); ?>
                </label>
            <?php endwhile; ?>
        </div>

        <button type="submit">Save Changes</button>
    </form>
</div>

<script>
    // Live logo preview when user picks a new file
    document.getElementById('logo').addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('logoPreviewImg').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
</script>

</body>
<?php include 'footer.php'; ?>
</html>