<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user's orders
$sql = "SELECT o.*, COUNT(oi.order_item_id) as item_count 
        FROM orders o 
        LEFT JOIN order_items oi ON o.order_id = oi.order_id 
        WHERE o.buyer_id = '$user_id' 
        GROUP BY o.order_id 
        ORDER BY o.order_date DESC";
$orders = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Second Charm Shop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #FDF9F0; --surface: #FFFFFF; --primary: #466447; --secondary: #8E4E14; --tertiary: #615682; --ink: #1C1C17; --muted: #737970; --error: #BA1A1A; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--ink); }
        header { display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; background: var(--surface); border-bottom: 2px solid var(--ink); }
        @media (min-width: 768px) { header { padding: 12px 40px; } }
        .logo { font-family: 'Bricolage Grotesque', sans-serif; font-size: 22px; font-weight: 800; color: var(--primary); text-decoration: none; }
        header a { color: var(--ink); text-decoration: none; font-weight: 700; font-size: 13px; font-family: 'Space Grotesk', sans-serif; }
        main { max-width: 900px; margin: 40px auto; padding: 0 16px; }
        h2 { font-family: 'Bricolage Grotesque', sans-serif; font-size: 28px; font-weight: 800; margin-bottom: 24px; }
        .card { background: var(--surface); border: 2px solid var(--ink); border-radius: 20px; padding: 28px; box-shadow: 4px 4px 0 var(--ink); margin-bottom: 20px; }
        .order-header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 16px; padding-bottom: 16px; border-bottom: 2px solid var(--ink); flex-wrap: wrap; gap: 10px; }
        .order-id { font-family: 'Bricolage Grotesque', sans-serif; font-size: 20px; font-weight: 800; }
        .order-date { font-size: 12px; color: var(--muted); font-family: 'Space Grotesk', sans-serif; }
        .order-status { padding: 4px 12px; border-radius: 999px; border: 2px solid var(--ink); font-family: 'Space Grotesk', sans-serif; font-size: 11px; font-weight: 700; display: inline-block; }
        .status-pending { background: #FFF3CD; color: #856404; }
        .status-completed { background: #D4EDDA; color: #155724; }
        .order-details { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; font-size: 13px; }
        .order-total { font-family: 'Bricolage Grotesque', sans-serif; font-size: 20px; font-weight: 800; color: var(--secondary); margin-top: 16px; padding-top: 16px; border-top: 2px solid var(--ink); }
        .empty { text-align: center; padding: 60px; color: var(--muted); font-size: 16px; }
        .empty a { color: var(--primary); font-weight: 700; text-decoration: none; }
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
    <h2>My Orders</h2>
    
    <?php if (mysqli_num_rows($orders) > 0): ?>
        <?php while ($order = mysqli_fetch_assoc($orders)): ?>
            <div class="card">
                <div class="order-header">
                    <div>
                        <div class="order-id">Order #<?php echo $order['order_id']; ?></div>
                        <div class="order-date"><?php echo date('d M Y, H:i', strtotime($order['order_date'])); ?></div>
                    </div>
                    <span class="order-status <?php echo $order['status'] === 'pending' ? 'status-pending' : 'status-completed'; ?>">
                        <?php echo ucfirst($order['status']); ?>
                    </span>
                </div>
                <div class="order-details">
                    <div><strong>Items:</strong> <?php echo $order['item_count']; ?></div>
                    <div><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></div>
                    <div style="grid-column:1/-1;"><strong>Address:</strong> <?php echo htmlspecialchars($order['address']); ?></div>
                </div>
                <div class="order-total">Total: R <?php echo number_format($order['total_amount'], 2); ?></div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="card empty">
            <p style="font-size:18px;margin-bottom:12px;">No orders yet</p>
            <a href="index.php">Start Shopping</a>
        </div>
    <?php endif; ?>
</main>

</body>
</html>
