<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$message = '';
$message_type = '';

// Fetch item
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$product_id = mysqli_real_escape_string($conn, $_GET['id']);
$sql = "SELECT * FROM products WHERE product_id = '$product_id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) !== 1) {
    echo "Item not found.";
    exit();
}

$item = mysqli_fetch_assoc($result);

// Check ownership (only the seller or admin can edit)
if ($item['seller_id'] != $_SESSION['user_id'] && $_SESSION['role'] !== 'admin') {
    echo "You don't own this item.";
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $brand = mysqli_real_escape_string($conn, $_POST['brand']);
    $size = mysqli_real_escape_string($conn, $_POST['size']);
    $colour = mysqli_real_escape_string($conn, $_POST['colour']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $image_path = $item['image_path']; // Keep existing image by default

    // Handle new image upload
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['product_image']['tmp_name'];
        $file_name = $_FILES['product_image']['name'];
        $file_size = $_FILES['product_image']['size'];
        $file_type = mime_content_type($file_tmp);
        
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file_type, $allowed)) {
            $message = 'Invalid image type. Use JPG, PNG, GIF, or WebP.';
            $message_type = 'error';
        } elseif ($file_size > 5 * 1024 * 1024) {
            $message = 'Image too large. Max 5MB.';
            $message_type = 'error';
        } else {
            $ext = pathinfo($file_name, PATHINFO_EXTENSION);
            $unique_name = 'product_' . $_SESSION['user_id'] . '_' . time() . '.' . $ext;
            $dest = 'uploads/' . $unique_name;
            if (move_uploaded_file($file_tmp, $dest)) {
                $image_path = $dest;
            }
        }
    }

    // Update the product
    if (empty($message)) {
        $update_sql = "UPDATE products SET title='$title', brand='$brand', size='$size', colour='$colour', price='$price', description='$description', image_path='$image_path' WHERE product_id='$product_id'";
        if (mysqli_query($conn, $update_sql)) {
            $message = 'Item updated successfully!';
            $message_type = 'success';
            // Refresh item data
            $result = mysqli_query($conn, $sql);
            $item = mysqli_fetch_assoc($result);
        } else {
            $message = 'Error: ' . mysqli_error($conn);
            $message_type = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item - Second Charm Shop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #FDF9F0; --surface: #FFFFFF; --primary: #466447; --secondary: #8E4E14; --ink: #1C1C17; --muted: #737970; --error: #BA1A1A; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); min-height: 100vh; padding: 40px 20px; }
        header { display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; background: var(--surface); border-bottom: 2px solid var(--ink); margin: -40px -20px 30px -20px; }
        @media (min-width: 768px) { header { padding: 12px 40px; } }
        .logo { font-family: 'Bricolage Grotesque', sans-serif; font-size: 22px; font-weight: 800; color: var(--primary); text-decoration: none; }
        header a { color: var(--ink); text-decoration: none; font-weight: 700; font-size: 13px; font-family: 'Space Grotesk', sans-serif; }
        .card { background: var(--surface); border: 2px solid var(--ink); border-radius: 24px; padding: 40px; max-width: 600px; margin: 0 auto; box-shadow: 6px 6px 0px 0px var(--ink); }
        h1 { font-family: 'Bricolage Grotesque', sans-serif; font-size: 26px; font-weight: 800; margin-bottom: 10px; }
        .subtitle { color: var(--muted); font-size: 14px; margin-bottom: 28px; }
        .current-photo { width: 100%; max-height: 280px; object-fit: cover; border-radius: 12px; border: 2px solid var(--ink); margin-bottom: 24px; background: var(--bg); }
        .input-group { margin-bottom: 18px; }
        .input-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 12px; font-family: 'Space Grotesk', sans-serif; }
        .input-group input, .input-group textarea { width: 100%; padding: 12px 16px; border: 2px solid var(--ink); border-radius: 12px; font-family: inherit; font-size: 14px; background: var(--surface); }
        .input-group input:focus, .input-group textarea:focus { outline: none; background: #F9F7F2; }
        .input-group textarea { height: 100px; resize: vertical; }
        .input-group input[type="file"] { padding: 10px; cursor: pointer; }
        .btn { background: var(--secondary); color: #fff; padding: 14px; width: 100%; border: 2px solid var(--ink); border-radius: 16px; font-family: 'Bricolage Grotesque', sans-serif; font-size: 16px; font-weight: 700; cursor: pointer; box-shadow: 4px 4px 0 var(--ink); transition: all 0.15s; }
        .btn:active { transform: translate(2px, 2px); box-shadow: none; }
        .message { padding: 12px 16px; border-radius: 12px; margin-bottom: 20px; border: 2px solid var(--ink); font-weight: 500; font-size: 13px; }
        .success { color: #155724; background: #D4EDDA; }
        .error { color: var(--error); background: #FFDAD6; }
        .back-link { display: inline-block; margin-top: 20px; color: var(--primary); font-weight: 700; font-family: 'Space Grotesk', sans-serif; text-decoration: none; font-size: 13px; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

<header>
    <div style="text-align:center;padding:16px 16px 6px;">
        <a href="index.php" class="logo" style="font-size:28px;display:block;">Second Charm Shop</a>
    </div>
    <div style="display:flex;justify-content:center;gap:16px;padding:6px 16px 12px;flex-wrap:wrap;">
        <a href="index.php">Shop</a>
        <a href="cart.php">Cart</a>
        <a href="sell-item.php">Sell</a>
    </div>
</header>

<div class="card">
    <h1>Edit Your Listing</h1>
    <p class="subtitle">Update details or add a photo to your item.</p>

    <?php if ($message): ?>
        <div class="message <?php echo $message_type; ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <?php if ($item['image_path'] && $item['image_path'] !== 'uploads/default.svg'): ?>
        <img src="<?php echo htmlspecialchars($item['image_path']); ?>" alt="Current photo" class="current-photo">
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="input-group">
            <label for="title">Item Title</label>
            <input type="text" name="title" id="title" value="<?php echo htmlspecialchars($item['title']); ?>" required>
        </div>
        <div class="input-group">
            <label for="brand">Brand Name</label>
            <input type="text" name="brand" id="brand" value="<?php echo htmlspecialchars($item['brand']); ?>" placeholder="e.g., Levi, Zara, Nike">
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div class="input-group">
                <label for="size">Size</label>
                <input type="text" name="size" id="size" value="<?php echo htmlspecialchars($item['size']); ?>" placeholder="e.g., M, 32">
            </div>
            <div class="input-group">
                <label for="colour">Colour</label>
                <input type="text" name="colour" id="colour" value="<?php echo htmlspecialchars($item['colour']); ?>" placeholder="e.g., Navy Blue">
            </div>
        </div>
        <div class="input-group">
            <label for="price">Price (ZAR)</label>
            <input type="number" name="price" id="price" step="0.01" value="<?php echo $item['price']; ?>" required>
        </div>
        <div class="input-group">
            <label for="product_image">Replace Photo (JPG, PNG, GIF, WebP - Max 5MB)</label>
            <input type="file" name="product_image" id="product_image" accept="image/*">
        </div>
        <div class="input-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" required><?php echo htmlspecialchars($item['description']); ?></textarea>
        </div>
        <button type="submit" class="btn">Save Changes</button>
    </form>

    <a href="product-details.php?id=<?php echo $product_id; ?>" class="back-link">&larr; Back to Item</a>
</div>

</body>
</html>
