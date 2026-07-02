<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';
$message_type = '';

// Get cart items
$sql = "SELECT c.*, p.title, p.price, p.seller_id, p.image_path
        FROM cart c 
        JOIN products p ON c.product_id = p.product_id 
        WHERE c.user_id = '$user_id'";
$result = mysqli_query($conn, $sql);
$cart_items = [];
$total = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $cart_items[] = $row;
    $total += $row['price'] * $row['quantity'];
}

if (empty($cart_items)) {
    header("Location: cart.php");
    exit();
}

// Get user info
$user_sql = "SELECT phone, address, city FROM users WHERE user_id = '$user_id'";
$user_result = mysqli_query($conn, $user_sql);
$user_info = mysqli_fetch_assoc($user_result);

// Handle checkout submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    if (empty($phone) || empty($address)) {
        $message = "Please fill in all delivery details";
        $message_type = "error";
    } else {
        // Create order
        $order_sql = "INSERT INTO orders (buyer_id, total_amount, phone, address, status) 
                     VALUES ('$user_id', '$total', '$phone', '$address', 'pending')";
        
        if (mysqli_query($conn, $order_sql)) {
            $order_id = mysqli_insert_id($conn);
            
            // Add order items
            foreach ($cart_items as $item) {
                $item_sql = "INSERT INTO order_items (order_id, product_id, seller_id, quantity, price) 
                            VALUES ('$order_id', '{$item['product_id']}', '{$item['seller_id']}', '{$item['quantity']}', '{$item['price']}')";
                mysqli_query($conn, $item_sql);
                
                // Update product status to sold
                $update_sql = "UPDATE products SET status = 'sold' WHERE product_id = '{$item['product_id']}'";
                mysqli_query($conn, $update_sql);
            }
            
            // Clear cart
            $clear_sql = "DELETE FROM cart WHERE user_id = '$user_id'";
            mysqli_query($conn, $clear_sql);
            
            $message = "Order placed successfully! Order ID: #$order_id";
            $message_type = "success";
            header("refresh:3;url=index.php");
        } else {
            $message = "Error placing order: " . mysqli_error($conn);
            $message_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Second Charm Shop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #FDF9F0; --surface: #FFFFFF; --primary: #466447; --primary-dark: #3A523B; --secondary: #8E4E14; --ink: #1C1C17; --muted: #737970; --error: #BA1A1A; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--ink); }
        header { position: fixed; top: 0; width: 100%; z-index: 50; display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; background: var(--surface); border-bottom: 2px solid var(--ink); }
        @media (min-width: 768px) { header { padding: 12px 40px; } }
        .logo { font-family: 'Bricolage Grotesque', sans-serif; font-size: 22px; font-weight: 800; color: var(--primary); text-decoration: none; }
        header a { color: var(--ink); text-decoration: none; font-weight: 700; font-size: 13px; font-family: 'Space Grotesk', sans-serif; }
        main { max-width: 960px; margin: 120px auto 60px; padding: 0 16px; }
        @media (min-width: 768px) { main { padding: 0 40px; } }
        .checkout-grid { display: grid; grid-template-columns: 1fr; gap: 24px; }
        @media (min-width: 768px) { .checkout-grid { grid-template-columns: 2fr 1fr; } }
        .card { background: var(--surface); border: 2px solid var(--ink); border-radius: 20px; padding: 28px; box-shadow: 4px 4px 0px 0px var(--ink); }
        .section h3 { font-family: 'Bricolage Grotesque', sans-serif; font-size: 18px; font-weight: 800; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 2px solid var(--ink); }
        .input-group { margin-bottom: 16px; }
        .input-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 12px; font-family: 'Space Grotesk', sans-serif; }
        .input-group input, .input-group textarea { width: 100%; padding: 12px 16px; border: 2px solid var(--ink); border-radius: 12px; font-family: inherit; font-size: 14px; background: var(--surface); transition: all 0.2s; }
        .input-group input:focus, .input-group textarea:focus { outline: none; background: #F9F7F2; }
        .input-group textarea { resize: vertical; min-height: 80px; }
        .summary-item { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 2px solid var(--ink); font-size: 13px; }
        .summary-item:last-child { border-bottom: none; }
        .summary-total { display: flex; justify-content: space-between; padding: 16px 0; font-family: 'Bricolage Grotesque', sans-serif; font-size: 20px; font-weight: 800; }
        .submit-btn { display: block; width: 100%; background: var(--secondary); color: #fff; padding: 15px; border: 2px solid var(--ink); border-radius: 16px; font-family: 'Bricolage Grotesque', sans-serif; font-size: 16px; font-weight: 700; cursor: pointer; box-shadow: 4px 4px 0px 0px var(--ink); transition: all 0.15s; }
        .submit-btn:active { transform: translate(2px, 2px); box-shadow: none; }
        .message { padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; font-weight: 500; border: 2px solid var(--ink); font-size: 14px; }
        .success { color: #155724; background-color: #D4EDDA; }
        .error { color: var(--error); background-color: #FFDAD6; }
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
        <a href="cart.php">Cart</a>
        <a href="sell-item.php">Sell</a>
    </div>
</header>

<main>
    <a href="cart.php" class="back-btn">&larr; Back to Cart</a>
    
    <?php if ($message): ?>
        <div class="message <?php echo $message_type; ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    
    <div class="checkout-grid">
        <form method="POST" class="card">
            <div class="section">
                <h3>Delivery Details</h3>
                <div class="input-group">
                    <label for="phone">Cell Number</label>
                    <input type="tel" name="phone" id="phone" value="<?php echo htmlspecialchars($user_info['phone']); ?>" required>
                </div>
                <div class="input-group">
                    <label for="address">Delivery Address</label>
                    <textarea name="address" id="address" rows="3" required><?php echo htmlspecialchars($user_info['address']); ?></textarea>
                </div>
            </div>
            <button type="submit" class="submit-btn">Complete Purchase</button>
        </form>

        <div class="card" style="height: fit-content;">
            <h3 style="font-family: 'Bricolage Grotesque', sans-serif; font-size: 18px; font-weight: 800; margin-bottom: 20px;">Order Summary</h3>
            <?php foreach ($cart_items as $item): ?>
                <div class="summary-item">
                    <span><?php echo htmlspecialchars($item['title']); ?> x <?php echo $item['quantity']; ?></span>
                    <span>R <?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                </div>
            <?php endforeach; ?>
            <div class="summary-total">
                <span>Total:</span>
                <span>R <?php echo number_format($total, 2); ?></span>
            </div>
        </div>
    </div>
</main>

</body>
</html>
