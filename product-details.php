<?php
// 1. Wake up session memory tracking
session_start();

// 2. Connect to the database notebook
include 'includes/db.php';
/** @var mysqli $conn */

// 3. Catch the unique Item ID from the homepage click link
if (isset($_GET['id'])) {
    $product_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Fetch this item's specific details along with the seller's username
    $sql = "SELECT p.*, u.username 
            FROM products p 
            JOIN users u ON p.seller_id = u.user_id 
            WHERE p.product_id = '$product_id'";
            
    $result = mysqli_query($conn, $sql);
    
    // If the item exists, save its rows into an array variable
    if (mysqli_num_rows($result) === 1) {
        $item = mysqli_fetch_assoc($result);
    } else {
        echo "<h2>Error: Item not found!</h2>";
        exit();
    }
} else {
    echo "<h2>Error: No product selected!</h2>";
    exit();
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'add_to_cart') {
        if (!isset($_SESSION['username'])) {
            $message = 'Please log in to add items to cart.';
        } elseif ($item['status'] !== 'available') {
            $message = 'This item is no longer available.';
        } else {
            $user_id = $_SESSION['user_id'];
            $check_sql = "SELECT * FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id'";
            $check_result = mysqli_query($conn, $check_sql);
            
            if (mysqli_num_rows($check_result) > 0) {
                $update_sql = "UPDATE cart SET quantity = quantity + 1 WHERE user_id = '$user_id' AND product_id = '$product_id'";
                mysqli_query($conn, $update_sql);
            } else {
                $add_sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', 1)";
                mysqli_query($conn, $add_sql);
            }
            $message = 'Item added to cart!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($item['title']); ?> - Second Charm Shop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #FDF9F0; --surface: #FFFFFF; --primary: #466447; --primary-dark: #3A523B; --secondary: #8E4E14; --secondary-light: #FFAB69; --tertiary: #615682; --tertiary-light: #E8DEFF; --ink: #1C1C17; --muted: #737970; --error: #BA1A1A; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg); color: var(--ink); }
        header { position: fixed; top: 0; width: 100%; z-index: 50; display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; background: var(--surface); border-bottom: 2px solid var(--ink); }
        @media (min-width: 768px) { header { padding: 12px 40px; } }
        .logo { font-family: 'Bricolage Grotesque', sans-serif; font-size: 22px; font-weight: 800; color: var(--primary); text-decoration: none; }
        header a { color: var(--ink); text-decoration: none; font-weight: 700; font-size: 13px; font-family: 'Space Grotesk', sans-serif; }
        .details-container { max-width: 700px; margin: 120px auto 60px; padding: 0 16px; }
        .card { background: var(--surface); border: 2px solid var(--ink); border-radius: 24px; padding: 36px; box-shadow: 6px 6px 0px 0px var(--ink); }
        .product-image-display { width: 100%; height: 400px; object-fit: cover; border-radius: 16px; border: 2px solid var(--ink); margin-bottom: 24px; background: var(--bg); }
        .item-title { font-family: 'Bricolage Grotesque', sans-serif; font-size: 28px; font-weight: 800; margin-bottom: 12px; }
        .condition-badge { display: inline-block; background: var(--primary); color: #fff; padding: 6px 14px; border-radius: 999px; border: 2px solid var(--ink); font-family: 'Space Grotesk', sans-serif; font-size: 11px; font-weight: 700; margin-bottom: 16px; }
        .price { font-family: 'Bricolage Grotesque', sans-serif; font-size: 32px; font-weight: 800; color: var(--secondary); margin: 16px 0; }
        .description-box { background: var(--bg); padding: 20px; border-radius: 12px; line-height: 1.8; margin: 20px 0; border: 2px solid var(--ink); font-size: 15px; }
        .meta-info { font-size: 14px; color: var(--muted); margin: 20px 0; line-height: 1.8; padding-bottom: 16px; border-bottom: 2px solid var(--ink); font-family: 'Space Grotesk', sans-serif; }
        .alert { padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; font-size: 14px; border: 2px solid var(--ink); font-weight: 500; }
        .alert-success { background-color: #D4EDDA; color: #155724; }
        .alert-warning { background-color: #FFF3CD; color: #856404; }
        .btn-buy { display: block; text-align: center; background: var(--secondary); color: #fff; padding: 16px 30px; text-decoration: none; border-radius: 16px; font-family: 'Bricolage Grotesque', sans-serif; font-weight: 700; font-size: 16px; border: 2px solid var(--ink); box-shadow: 4px 4px 0px 0px var(--ink); transition: all 0.15s; margin-bottom: 12px; cursor: pointer; width: 100%; }
        .btn-buy:active { transform: translate(2px, 2px); box-shadow: none; }
        .back-link { display: inline-block; margin-top: 20px; color: var(--primary); text-decoration: none; font-weight: 700; font-family: 'Space Grotesk', sans-serif; font-size: 13px; }
        .back-link:hover { text-decoration: underline; }
        .unavailable { color: var(--error); font-weight: 700; padding: 14px; background: #FFDAD6; border-radius: 12px; border: 2px solid var(--ink); font-size: 14px; }
        .seller-owner { font-weight: 600; color: var(--primary); padding: 14px; background: var(--tertiary-light); border-radius: 12px; border: 2px solid var(--ink); font-size: 14px; }
    </style>
</head>
<body>

<header>
    <div style="text-align:center;padding:16px 16px 6px;">
        <a href="index.php" class="logo" style="font-size:28px;display:block;">Second Charm Shop</a>
    </div>
    <div style="display:flex;justify-content:center;gap:16px;padding:6px 16px 12px;flex-wrap:wrap;">
        <a href="index.php">Shop</a>
        <?php if (isset($_SESSION['username'])): ?>
            <a href="cart.php">Cart</a>
            <a href="sell-item.php">Sell</a>
        <?php endif; ?>
    </div>
</header>

<div class="details-container">
    <div class="card">
    <?php if (!empty($message)): ?>
        <div class="alert <?php echo strpos($message, 'Thank you') === 0 ? 'alert-success' : 'alert-warning'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <img src="<?php echo htmlspecialchars($item['image_path']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" class="product-image-display">

    <h1 class="item-title"><?php echo htmlspecialchars($item['title']); ?></h1>
    
    <span class="condition-badge">PRE-LOVED</span>
    
    <div class="price">R <?php echo number_format($item['price'], 2); ?></div>
    
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;margin:20px 0;">
        <?php if (!empty($item['brand'])): ?>
            <div style="background:#F9F7F2;padding:10px;border-radius:10px;border:2px solid var(--ink);text-align:center;">
                <div style="font-family:'Space Grotesk',sans-serif;font-size:10px;font-weight:700;color:var(--muted);text-transform:uppercase;">Brand</div>
                <div style="font-weight:700;font-size:14px;"><?php echo htmlspecialchars($item['brand']); ?></div>
            </div>
        <?php endif; ?>
        <?php if (!empty($item['size'])): ?>
            <div style="background:#F9F7F2;padding:10px;border-radius:10px;border:2px solid var(--ink);text-align:center;">
                <div style="font-family:'Space Grotesk',sans-serif;font-size:10px;font-weight:700;color:var(--muted);text-transform:uppercase;">Size</div>
                <div style="font-weight:700;font-size:14px;"><?php echo htmlspecialchars($item['size']); ?></div>
            </div>
        <?php endif; ?>
        <?php if (!empty($item['colour'])): ?>
            <div style="background:#F9F7F2;padding:10px;border-radius:10px;border:2px solid var(--ink);text-align:center;">
                <div style="font-family:'Space Grotesk',sans-serif;font-size:10px;font-weight:700;color:var(--muted);text-transform:uppercase;">Colour</div>
                <div style="font-weight:700;font-size:14px;"><?php echo htmlspecialchars($item['colour']); ?></div>
            </div>
        <?php endif; ?>
    </div>
    
    <h3 style="color: var(--ink); font-family:'Bricolage Grotesque',sans-serif; font-size: 16px; margin: 20px 0 10px 0;">About This Item</h3>
    <div class="description-box">
        <?php echo nl2br(htmlspecialchars($item['description'])); ?>
    </div>
    
    <div class="meta-info">
        <strong>Seller:</strong> <?php echo htmlspecialchars($item['username']); ?><br>
        <strong>Status:</strong> <span style="color: <?php echo $item['status'] === 'available' ? '#466447' : '#BA1A1A'; ?>; font-weight: bold;"><?php echo ucfirst($item['status']); ?></span>
    </div>

    <?php if ($item['status'] !== 'available'): ?>
        <p class="unavailable">This item has been sold. Check back soon!</p>
    <?php elseif (!isset($_SESSION['username'])): ?>
        <a href="login.php" class="btn-buy">Log In to Purchase</a>
    <?php else: ?>
        <form action="product-details.php?id=<?php echo urlencode($product_id); ?>" method="POST">
            <input type="hidden" name="action" value="add_to_cart">
            <button type="submit" class="btn-buy">Add to Cart</button>
        </form>
        <?php if ($_SESSION['user_id'] == $item['seller_id']): ?>
            <a href="edit-item.php?id=<?php echo $product_id; ?>" style="display:block;text-align:center;margin:10px 0;padding:10px;border:2px solid #1C1C17;border-radius:12px;color:#1C1C17;text-decoration:none;font-family:'Space Grotesk',sans-serif;font-weight:700;font-size:13px;">Edit Listing / Add Photo</a>
        <?php endif; ?>
    <?php endif; ?>
    
    <a href="index.php" class="back-link">&larr; Back to Browse</a>
    </div><!-- end card -->
</div>