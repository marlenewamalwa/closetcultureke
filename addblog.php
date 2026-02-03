<?php
// Database connection
include 'db.php';
include 'header.php';
// Check if editing an existing post
$edit_mode = false;
$title = $excerpt = $content = $category = "";
$image_path = "";

if (isset($_GET['id'])) {
    $edit_mode = true;
    $id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM posts WHERE id = $id");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $title = $row['title'];
        $excerpt = $row['excerpt'];
        $content = $row['content'];
        $category = $row['category'];
        $image_path = $row['image'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $excerpt = mysqli_real_escape_string($conn, $_POST['excerpt']);
    $content = mysqli_real_escape_string($conn, $_POST['content_value']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $id = isset($_POST['id']) ? intval($_POST['id']) : null;

    // Handle cover image upload
    if (!empty($_FILES['image']['name'])) {
        $cover_image_name = $_FILES['image']['name']; 
        $cover_image_tmp = $_FILES['image']['tmp_name']; 
        $cover_image_ext = strtolower(pathinfo($cover_image_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif']; 

        if (in_array($cover_image_ext, $allowed_ext)) {
            $cover_image_new_name = uniqid('', true) . '.' . $cover_image_ext;
            $cover_image_upload_path = 'blogimages/' . $cover_image_new_name;
            move_uploaded_file($cover_image_tmp, $cover_image_upload_path);
            $image_path = $cover_image_new_name;
        } else {
            echo "Invalid cover image format. Only JPG, PNG, and GIF are allowed.";
            exit;
        }
    }

    if ($edit_mode && $id) {
        // Update existing post
        $sql = "UPDATE posts SET title='$title', excerpt='$excerpt', content='$content', category='$category'";
        if (!empty($image_path)) {
            $sql .= ", image='$image_path'";
        }
        $sql .= " WHERE id=$id";
    } else {
        // Insert new post
        $sql = "INSERT INTO posts (title, excerpt, content, image, category) VALUES ('$title', '$excerpt', '$content', '$image_path', '$category')";
    }

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Blog post saved successfully!');
                window.location.href = 'blog.php';
              </script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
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
    <title><?php echo $edit_mode ? 'Edit' : 'Add'; ?> Blog - Closet Culture</title>
    <style>
        /* Form Styling - Add Blog Form */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f2f2f2;
            color: #333;
        }

        .form-container {
            background-color: #fff;
            width: 100%;
            max-width: 1000px;
            margin: 2rem auto;
            padding: 2rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .form-container h2 {
            color: #800707;
            font-size: 2rem;
            margin-bottom: 2rem;
            text-align: center;
        }

        label {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            display: block;
        }

        input,
        textarea {
            width: 90%;
            padding: 1rem;
            margin-bottom: 1rem;
            border: 2px solid #800707;
            border-radius: 10px;
            background-color: #f9f9f9;
        }

        button {
            background-color: #800707;
            color: white;
            padding: 1rem;
            border: none;
            border-radius: 10px;
            font-size: 1.2rem;
            cursor: pointer;
            transition: background-color 0.3s;
            width: 100%;
        }

        button:hover {
            background-color: #650505;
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
    <script src="https://cdn.tiny.cloud/1/5drugt4m05mzt8knkoqdfsdvyzqcqjbajcd4d8wdqko06zz8/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
tinymce.init({
    selector: '#content', // Target the content textarea
    plugins: 'advlist autolink lists link image charmap anchor media', // Remove print plugin
    toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignjustify | bullist numlist outdent indent | link image media',
    height: 300,
    branding: false,
    images_upload_url: 'upload_image.php',  // Path to your image upload handler
    automatic_uploads: true,
    file_picker_types: 'image',
});

    </script>
</head>

<body>
    <div class="form-container">
        <h2><?php echo $edit_mode ? 'Edit' : 'New'; ?> Blog Post</h2>
        <form action="addblog.php<?php echo $edit_mode ? '?id='.$id : ''; ?>" method="POST" enctype="multipart/form-data" onsubmit="updateContent()">
            <input type="hidden" name="id" value="<?php echo $edit_mode ? $id : ''; ?>">
            <label for="title">Post Title:</label>
            <input type="text" name="title" id="title" value="<?php echo htmlspecialchars($title); ?>" required>

            <label for="excerpt">Excerpt:</label>
            <textarea name="excerpt" id="excerpt" required><?php echo htmlspecialchars($excerpt); ?></textarea>

            <label for="content">Content:</label>
            <textarea name="content" id="content"><?php echo htmlspecialchars($content); ?></textarea>
            <input type="hidden" name="content_value" id="content_value" required>

            <label for="image">Upload Image:</label>
            <input type="file" name="image" id="image" accept="image/*">
            <?php if ($edit_mode && $image_path): ?>
                <p>Current Image:</p>
                <img src="blogimages/<?php echo $image_path; ?>" width="100">
            <?php endif; ?>

            <label for="category">Category:</label>
            <select name="category">
                <option value="Post" <?php echo ($category == 'Post') ? 'selected' : ''; ?>>Post</option>
                <option value="Interview" <?php echo ($category == 'Interview') ? 'selected' : ''; ?>>Interview</option>
            </select>

            <button type="submit"><?php echo $edit_mode ? 'Update' : 'Submit'; ?> Post</button>
        </form>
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
