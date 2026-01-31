<?php
// Handle image upload from TinyMCE
if ($_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = 'uploads/images/';
    $image_name = uniqid() . '.' . strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
    $upload_path = $upload_dir . $image_name;
    
    // Ensure upload directory exists
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    // Move the uploaded file to the desired location
    if (move_uploaded_file($_FILES['file']['tmp_name'], $upload_path)) {
        // Use relative URL for local development
        echo json_encode(['location' => $upload_path]);  // Local relative path
    } else {
        echo json_encode(['error' => 'Failed to upload image']);
    }
} else {
    echo json_encode(['error' => 'No file uploaded or invalid file']);
}

?>
