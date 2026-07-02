<?php
// 1. Start the session to know who is logged in
session_start();

// 2. Connect to the database
include 'includes/db.php';
/** @var mysqli $conn */

// SECURITY CHECK: User must be logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$message_color = "red";

// 3. CHECK IF THE SELLER CLICKED "POST ITEM"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Grab what they typed safely
    $title       = mysqli_real_escape_string($conn, $_POST['title']);
    $brand       = mysqli_real_escape_string($conn, $_POST['brand']);
    $size        = mysqli_real_escape_string($conn, $_POST['size']);
    $colour      = mysqli_real_escape_string($conn, $_POST['colour']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price       = mysqli_real_escape_string($conn, $_POST['price']);
    $seller_id   = $_SESSION['user_id'];
    $image_path  = 'uploads/default.svg';

    if (empty($title) || empty($description) || empty($price)) {
        $message = "Please fill in all the text boxes!";
    } else {
        // Handle image upload
        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['product_image']['tmp_name'];
            $file_name = $_FILES['product_image']['name'];
            $file_size = $_FILES['product_image']['size'];
            $file_type = mime_content_type($file_tmp);
            
            // Validate file type (only images)
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($file_type, $allowed_types)) {
                $message = "Please upload a valid image file (JPG, PNG, GIF, or WebP).";
            } elseif ($file_size > 5 * 1024 * 1024) { // 5MB limit
                $message = "Image file is too large. Maximum size is 5MB.";
            } else {
                // Create unique filename
                $upload_dir = 'uploads/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
                $unique_filename = 'product_' . $seller_id . '_' . time() . '.' . $file_ext;
                $file_path = $upload_dir . $unique_filename;
                
                // Move uploaded file
                if (move_uploaded_file($file_tmp, $file_path)) {
                    $image_path = $file_path;
                } else {
                    $message = "Error uploading image. Please try again.";
                }
            }
        }
        
        // Only insert if no image error occurred (or no image was uploaded)
        if (empty($message)) {
            // Save the new product into our products notebook table
            $sql = "INSERT INTO products (seller_id, title, brand, size, colour, description, price, image_path, status) 
                    VALUES ('$seller_id', '$title', '$brand', '$size', '$colour', '$description', '$price', '$image_path', 'available')";
            
            if (mysqli_query($conn, $sql)) {
                $message = "Success! Your item has been listed on the marketplace with image.";
                $message_color = "green";
            } else {
                $message = "Something went wrong: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List an Item - Second Charm Shop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #FDF9F0; --surface: #FFFFFF; --primary: #466447; --primary-dark: #3A523B; --secondary: #8E4E14; --ink: #1C1C17; --muted: #737970; --error: #BA1A1A; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); min-height: 100vh; padding: 120px 20px 40px; }
        .form-container { background: var(--surface); padding: 48px; border-radius: 24px; max-width: 560px; margin: 0 auto; border: 2px solid var(--ink); box-shadow: 6px 6px 0px 0px var(--ink); }
        h2 { font-family: 'Bricolage Grotesque', sans-serif; color: var(--ink); font-size: 26px; font-weight: 800; margin-bottom: 8px; }
        .subtitle { color: var(--muted); font-size: 14px; margin-bottom: 28px; }
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; margin-bottom: 6px; color: var(--ink); font-weight: 600; font-size: 13px; font-family: 'Space Grotesk', sans-serif; }
        .input-group input, .input-group textarea, .input-group select { width: 100%; padding: 14px 16px; border: 2px solid var(--ink); border-radius: 12px; font-family: inherit; font-size: 14px; background: var(--surface); transition: all 0.2s; }
        .input-group input:focus, .input-group textarea:focus { outline: none; background: #F9F7F2; }
        .input-group input[type="file"] { padding: 10px; cursor: pointer; }
        .input-group textarea { height: 120px; resize: vertical; }
        .message { padding: 12px 16px; border-radius: 12px; margin-bottom: 20px; font-weight: 500; border: 2px solid var(--ink); font-size: 13px; }
        .success { color: #155724; background-color: #D4EDDA; }
        .error { color: var(--error); background-color: #FFDAD6; }
        .btn { background: var(--secondary); color: #fff; padding: 14px 24px; width: 100%; border: 2px solid var(--ink); border-radius: 16px; cursor: pointer; font-family: 'Bricolage Grotesque', sans-serif; font-size: 16px; font-weight: 700; box-shadow: 4px 4px 0px 0px var(--ink); transition: all 0.15s; }
        .btn:active { transform: translate(2px, 2px); box-shadow: none; }
        .back-link { display: inline-block; margin-top: 20px; color: var(--primary); text-decoration: none; font-weight: 700; font-family: 'Space Grotesk', sans-serif; }
        .back-link:hover { text-decoration: underline; }
        small { display: block; margin-top: 4px; color: var(--muted); font-size: 12px; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>List a New Item</h2>
    <p class="subtitle">Share your pre-loved pieces with the community.</p>
    
    <?php if (!empty($message)): ?>
        <p class="message <?php echo $message_color === 'green' ? 'success' : 'error'; ?>"><?php echo $message; ?></p>
    <?php endif; ?>

    <form action="sell-item.php" method="POST" enctype="multipart/form-data">
        <div class="input-group">
            <label for="title">Item Title</label>
            <input type="text" name="title" id="title" placeholder="e.g., Vintage Denim Jacket" required>
        </div>

        <div class="input-group">
            <label for="brand">Brand Name</label>
            <input type="text" name="brand" id="brand" placeholder="e.g., Levi, Zara, Nike, H&M">
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div class="input-group">
                <label for="size">Size</label>
                <input type="text" name="size" id="size" placeholder="e.g., M, 32, UK 10">
            </div>
            <div class="input-group">
                <label for="colour">Colour</label>
                <input type="text" name="colour" id="colour" placeholder="e.g., Navy Blue">
            </div>
        </div>

        <div class="input-group">
            <label for="price">Price (ZAR / R)</label>
            <input type="number" name="price" id="price" step="0.01" min="0" placeholder="e.g., 450.00" required>
        </div>

        <div class="input-group">
            <label for="product_image">Product Image</label>
            <input type="file" name="product_image" id="product_image" accept="image/*" placeholder="Upload product photo">
            <small style="display: block; margin-top: 5px; color: #888;">Accepted formats: JPG, PNG, GIF, WebP (Max 5MB)</small>
        </div>

        <div class="input-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" placeholder="Describe the item's condition, brand, size, material, and why you loved it. Be honest about any wear and tear." required></textarea>
        </div>

        <button type="submit" class="btn">List Item Now</button>
    </form>

    <a href="index.php" class="back-link">← Back to Marketplace</a>
</div>

</body>
</html>