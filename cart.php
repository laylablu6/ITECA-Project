<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';

// Handle remove from cart
if (isset($_GET['remove'])) {
    $product_id = mysqli_real_escape_string($conn, $_GET['remove']);
    $sql = "DELETE FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id'";
    mysqli_query($conn, $sql);
    header("Location: cart.php");
    exit();
}

// Fetch cart items
$sql = "SELECT c.*, p.title, p.price, p.image_path, u.username 
        FROM cart c 
        JOIN products p ON c.product_id = p.product_id 
        JOIN users u ON p.seller_id = u.user_id 
        WHERE c.user_id = '$user_id'";
$result = mysqli_query($conn, $sql);
$cart_items = [];
$total = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $cart_items[] = $row;
    $total += $row['price'] * $row['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Second Charm Shop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #FDF9F0; --surface: #FFFFFF; --primary: #466447; --primary-dark: #3A523B; --secondary: #8E4E14; --tertiary: #615682; --tertiary-light: #E8DEFF; --ink: #1C1C17; --muted: #737970; --error: #BA1A1A; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--ink); }
        header { position: fixed; top: 0; width: 100%; z-index: 50; display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; background: var(--surface); border-bottom: 2px solid var(--ink); }
        @media (min-width: 768px) { header { padding: 12px 40px; } }
        .logo { font-family: 'Bricolage Grotesque', sans-serif; font-size: 22px; font-weight: 800; color: var(--primary); text-decoration: none; }
        header a { color: var(--ink); text-decoration: none; font-weight: 700; font-size: 13px; font-family: 'Space Grotesk', sans-serif; }
        main { max-width: 960px; margin: 120px auto 60px; padding: 0 16px; }
        @media (min-width: 768px) { main { padding: 0 40px; } }
        .cart-grid { display: grid; grid-template-columns: 1fr; gap: 24px; }
        @media (min-width: 768px) { .cart-grid { grid-template-columns: 2fr 1fr; } }
        .card { background: var(--surface); border: 2px solid var(--ink); border-radius: 20px; padding: 28px; box-shadow: 4px 4px 0px 0px var(--ink); }
        .cart-item { display: flex; gap: 16px; padding: 16px 0; border-bottom: 2px solid var(--ink); align-items: start; }
        .cart-item:last-child { border-bottom: none; }
        .item-image { width: 80px; height: 80px; background: var(--bg); border-radius: 12px; border: 2px solid var(--ink); object-fit: cover; flex-shrink: 0; }
        .item-details { flex: 1; }
        .item-title { font-family: 'Space Grotesk', sans-serif; font-size: 15px; font-weight: 700; margin-bottom: 4px; }
        .item-seller { font-size: 12px; color: var(--muted); margin-bottom: 6px; }
        .item-price { font-family: 'Bricolage Grotesque', sans-serif; font-size: 18px; font-weight: 800; color: var(--secondary); }
        .remove-btn { color: var(--error); text-decoration: none; font-weight: 700; font-size: 12px; font-family: 'Space Grotesk', sans-serif; display: inline-block; margin-top: 6px; }
        .remove-btn:hover { text-decoration: underline; }
        .empty-cart { text-align: center; padding: 60px; color: var(--muted); font-size: 16px; }
        .summary-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 2px solid var(--ink); font-size: 14px; }
        .summary-total { display: flex; justify-content: space-between; padding: 16px 0; font-family: 'Bricolage Grotesque', sans-serif; font-size: 20px; font-weight: 800; }
        .checkout-btn { display: block; text-align: center; background: var(--secondary); color: #fff; padding: 15px; border: 2px solid var(--ink); border-radius: 16px; font-family: 'Bricolage Grotesque', sans-serif; font-size: 16px; font-weight: 700; text-decoration: none; box-shadow: 4px 4px 0px 0px var(--ink); transition: all 0.15s; margin-top: 16px; }
        .checkout-btn:active { transform: translate(2px, 2px); box-shadow: none; }
        .checkout-btn:disabled { opacity: 0.4; cursor: not-allowed; }
        .back-btn { display: inline-block; color: var(--primary); text-decoration: none; font-weight: 700; font-family: 'Space Grotesk', sans-serif; font-size: 13px; margin-bottom: 16px; }
        .back-btn:hover { text-decoration: underline; }
    </style>
</head>
<body>

<header>
    <div style="text-align:center;padding:16px 16px 6px;">
        <a href="index.php" class="logo" style="font-size:28px;display:block;">Second Charm Shop</a>
    </div>
    <div style="display:flex;justify-content:center;gap:16px;padding:6px 16px 12px;flex-wrap:wrap;">
        <a href="index.php">Shop</a>
        <a href="sell-item.php">Sell</a>
        <a href="checkout.php">Checkout</a>
    </div>
</header>

<main>
    <a href="index.php" class="back-btn">&larr; Continue Shopping</a>
    
    <div class="cart-grid">
        <div class="card">
            <?php if (count($cart_items) > 0): ?>
                <?php foreach ($cart_items as $item): ?>
                    <div class="cart-item">
                        <img src="<?php echo htmlspecialchars($item['image_path']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" class="item-image">
                        <div class="item-details">
                            <div class="item-title"><?php echo htmlspecialchars($item['title']); ?></div>
                            <div class="item-seller">Seller: <?php echo htmlspecialchars($item['username']); ?></div>
                            <div class="item-price">R <?php echo number_format($item['price'], 2); ?></div>
                            <a href="cart.php?remove=<?php echo $item['product_id']; ?>" class="remove-btn">Remove</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-cart">
                    <p style="font-size: 18px; margin-bottom: 15px;">Your cart is empty</p>
                    <a href="index.php" style="color: var(--primary); font-weight: 700; text-decoration: none;">Browse Items</a>
                </div>
            <?php endif; ?>
        </div>

        <div class="card" style="height: fit-content;">
            <h3 style="font-family: 'Bricolage Grotesque', sans-serif; font-size: 20px; font-weight: 800; margin-bottom: 20px;">Order Summary</h3>
            <div class="summary-row"><span>Items:</span><span><?php echo count($cart_items); ?></span></div>
            <div class="summary-row"><span>Subtotal:</span><span>R <?php echo number_format($total, 2); ?></span></div>
            <div class="summary-total"><span>Total:</span><span>R <?php echo number_format($total, 2); ?></span></div>
            <?php if (count($cart_items) > 0): ?>
                <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
            <?php else: ?>
                <button class="checkout-btn" disabled>Proceed to Checkout</button>
            <?php endif; ?>
        </div>
    </div>
</main>

</body>
</html>
