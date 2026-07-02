<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';

// Handle status toggle
if (isset($_GET['toggle']) && isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $new_status = $_GET['toggle'] === 'sold' ? 'sold' : 'available';
    $sql = "UPDATE products SET status='$new_status' WHERE product_id='$id' AND seller_id='$user_id'";
    if (mysqli_query($conn, $sql)) {
        $message = 'Status updated.';
    }
    header("Location: my-listings.php");
    exit();
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    $sql = "DELETE FROM products WHERE product_id='$id' AND seller_id='$user_id'";
    if (mysqli_query($conn, $sql)) {
        $message = 'Listing deleted.';
    }
    header("Location: my-listings.php");
    exit();
}

// Fetch user's own items
$sql = "SELECT * FROM products WHERE seller_id='$user_id' ORDER BY product_id DESC";
$items = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Listings - Second Charm Shop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #FDF9F0; --surface: #FFFFFF; --primary: #466447; --secondary: #8E4E14; --tertiary: #615682; --tertiary-light: #E8DEFF; --ink: #1C1C17; --muted: #737970; --error: #BA1A1A; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--ink); }
        header { display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; background: var(--surface); border-bottom: 2px solid var(--ink); }
        @media (min-width: 768px) { header { padding: 12px 40px; } }
        .logo { font-family: 'Bricolage Grotesque', sans-serif; font-size: 22px; font-weight: 800; color: var(--primary); text-decoration: none; }
        header a { color: var(--ink); text-decoration: none; font-weight: 700; font-size: 13px; font-family: 'Space Grotesk', sans-serif; }
        main { max-width: 1100px; margin: 40px auto; padding: 0 16px; }
        h2 { font-family: 'Bricolage Grotesque', sans-serif; font-size: 28px; font-weight: 800; margin-bottom: 24px; }
        table { width: 100%; border-collapse: collapse; background: var(--surface); border: 2px solid var(--ink); border-radius: 16px; overflow: hidden; box-shadow: 4px 4px 0 var(--ink); }
        th, td { padding: 14px; border-bottom: 2px solid var(--ink); text-align: left; font-size: 13px; }
        th { background: var(--primary); color: #fff; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 11px; text-transform: uppercase; }
        tr:last-child td { border-bottom: none; }
        .badge { padding: 4px 10px; border-radius: 999px; border: 2px solid var(--ink); font-family: 'Space Grotesk', sans-serif; font-size: 10px; font-weight: 700; }
        .badge-available { background: var(--primary); color: #fff; }
        .badge-sold { background: #999; color: #fff; }
        .btn-sm { padding: 4px 10px; border-radius: 999px; border: 2px solid var(--ink); font-family: 'Space Grotesk', sans-serif; font-size: 10px; font-weight: 700; text-decoration: none; display: inline-block; margin: 2px; transition: all 0.15s; }
        .btn-edit { color: var(--primary); }
        .btn-edit:hover { background: var(--tertiary-light); }
        .btn-toggle { color: var(--secondary); }
        .btn-toggle:hover { background: #FFDCC4; }
        .btn-delete { color: var(--error); }
        .btn-delete:hover { background: #FFDAD6; }
        .empty { text-align: center; padding: 60px; color: var(--muted); font-size: 16px; background: var(--surface); border: 2px solid var(--ink); border-radius: 20px; box-shadow: 4px 4px 0 var(--ink); }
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
    <h2>My Listings</h2>
    
    <?php if (mysqli_num_rows($items) > 0): ?>
        <table>
            <thead>
                <tr><th>ID</th><th>Title</th><th>Brand</th><th>Size</th><th>Price</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($items)): ?>
                    <tr>
                        <td>#<?php echo $row['product_id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['brand'] ?: '-'); ?></td>
                        <td><?php echo htmlspecialchars($row['size'] ?: '-'); ?></td>
                        <td>R <?php echo number_format($row['price'], 2); ?></td>
                        <td><span class="badge <?php echo $row['status']==='available'?'badge-available':'badge-sold'; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                        <td>
                            <a href="edit-item.php?id=<?php echo $row['product_id']; ?>" class="btn-sm btn-edit">Edit</a>
                            <?php if ($row['status'] === 'available'): ?>
                                <a href="?toggle=sold&id=<?php echo $row['product_id']; ?>" class="btn-sm btn-toggle">Mark Sold</a>
                            <?php else: ?>
                                <a href="?toggle=available&id=<?php echo $row['product_id']; ?>" class="btn-sm btn-toggle">Relist</a>
                            <?php endif; ?>
                            <a href="?delete=<?php echo $row['product_id']; ?>" class="btn-sm btn-delete" onclick="return confirm('Delete this listing?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="empty">
            <p style="font-size:18px;margin-bottom:12px;">You haven't listed any items yet</p>
            <a href="sell-item.php">List Your First Item</a>
        </div>
    <?php endif; ?>
</main>

</body>
</html>
