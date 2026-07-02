<?php
session_start();
include '../includes/db.php';
/** @var mysqli $conn */

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['delete_product_id'])) {
    $product_id = mysqli_real_escape_string($conn, $_GET['delete_product_id']);
    $sql = "DELETE FROM products WHERE product_id = '$product_id'";
    if (mysqli_query($conn, $sql)) {
        header("Location: manage-item.php?msg=Product removed successfully.");
        exit();
    } else {
        header("Location: manage-item.php?error=Unable to delete product: " . urlencode(mysqli_error($conn)));
        exit();
    }
}

if (isset($_GET['toggle_status_id']) && isset($_GET['new_status'])) {
    $product_id = mysqli_real_escape_string($conn, $_GET['toggle_status_id']);
    $new_status = mysqli_real_escape_string($conn, $_GET['new_status']);
    if (!in_array($new_status, ['available','sold'])) {
        header("Location: manage-item.php?error=Invalid status selected.");
        exit();
    }

    $sql = "UPDATE products SET status = '$new_status' WHERE product_id = '$product_id'";
    if (mysqli_query($conn, $sql)) {
        header("Location: manage-item.php?msg=Product status updated.");
        exit();
    } else {
        header("Location: manage-item.php?error=Unable to update status: " . urlencode(mysqli_error($conn)));
        exit();
    }
}

$sql = "SELECT p.product_id, p.title, p.price, p.status, u.username AS seller_name FROM products p JOIN users u ON p.seller_id = u.user_id ORDER BY p.product_id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Listings - Second Charm Shop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #FDF9F0; --surface: #FFFFFF; --primary: #466447; --primary-dark: #3A523B; --secondary: #8E4E14; --tertiary-light: #E8DEFF; --ink: #1C1C17; --muted: #737970; --error: #BA1A1A; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--ink); }
        header { display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; background: var(--surface); border-bottom: 2px solid var(--ink); flex-wrap: wrap; gap: 12px; }
        @media (min-width: 768px) { header { padding: 12px 40px; } }
        header h1 { font-family: 'Bricolage Grotesque', sans-serif; font-size: 22px; font-weight: 800; color: var(--primary); }
        .header-nav { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        .header-nav a { color: var(--ink); text-decoration: none; font-weight: 700; font-size: 12px; padding: 6px 12px; border-radius: 999px; font-family: 'Space Grotesk', sans-serif; border: 2px solid var(--ink); transition: all 0.15s; }
        .header-nav a:hover { background: var(--tertiary-light); }
        .header-nav a.home-btn { background: var(--secondary); color: #fff; }
        .header-nav a.home-btn:hover { background: #A85C1A; }
        .panel { max-width: 1100px; margin: 40px auto; padding: 0 16px; }
        @media (min-width: 768px) { .panel { padding: 0 40px; } }
        .card { background: var(--surface); border: 2px solid var(--ink); border-radius: 20px; padding: 28px; box-shadow: 4px 4px 0px 0px var(--ink); }
        h2 { font-family: 'Bricolage Grotesque', sans-serif; font-size: 22px; font-weight: 800; margin-bottom: 8px; }
        p { color: var(--muted); margin-bottom: 20px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 2px solid var(--ink); text-align: left; font-size: 13px; }
        th { background: var(--primary); color: #fff; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 11px; text-transform: uppercase; }
        tr:nth-child(even) { background: #F9F7F2; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 10px; font-weight: 700; border: 2px solid var(--ink); font-family: 'Space Grotesk', sans-serif; }
        .badge-available { background: var(--primary); color: #fff; }
        .badge-sold { background: #999; color: #fff; }
        .btn-action { text-decoration: none; margin-right: 10px; font-weight: 700; font-size: 11px; font-family: 'Space Grotesk', sans-serif; padding: 4px 10px; border-radius: 999px; border: 2px solid var(--ink); display: inline-block; transition: all 0.15s; }
        .btn-delete { color: var(--error); }
        .btn-delete:hover { background: #FFDAD6; }
        .btn-toggle { color: var(--primary); }
        .btn-toggle:hover { background: var(--tertiary-light); }
        .alert-success { color: #155724; background: #D4EDDA; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; border: 2px solid var(--ink); font-weight: 500; font-size: 13px; }
        .alert-error { color: var(--error); background: #FFDAD6; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; border: 2px solid var(--ink); font-weight: 500; font-size: 13px; }
    </style>
</head>
<body>

<header>
    <h1>Listing Management</h1>
    <div class="header-nav">
        <a href="dashboard.php">Dashboard</a>
        <a href="manage-users.php">Users</a>
        <a href="../index.php" class="home-btn">Home</a>
        <a href="../logout.php">Log Out</a>
    </div>
</header>

<div class="panel">
    <div class="card">
    <h2>Marketplace Listing Management</h2>
    <p>View all product listings, update availability status, and remove listings that violate platform guidelines.</p>

    <?php if (isset($_GET['msg'])): ?>
        <p class="alert-success"><?php echo htmlspecialchars($_GET['msg']); ?></p>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <p class="alert-error"><?php echo htmlspecialchars($_GET['error']); ?></p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Seller</th>
                <th>Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['product_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo htmlspecialchars($row['seller_name']); ?></td>
                        <td>R <?php echo number_format($row['price'], 2); ?></td>
                        <td>
                            <span class="badge <?php echo $row['status'] === 'available' ? 'badge-available' : 'badge-sold'; ?>">
                                <?php echo ucfirst(htmlspecialchars($row['status'])); ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($row['status'] === 'available'): ?>
                                <a href="manage-item.php?toggle_status_id=<?php echo $row['product_id']; ?>&new_status=sold" class="btn-action btn-toggle">Mark as Sold</a>
                            <?php else: ?>
                                <a href="manage-item.php?toggle_status_id=<?php echo $row['product_id']; ?>&new_status=available" class="btn-action btn-toggle">Mark Available</a>
                            <?php endif; ?>
                            <a href="manage-item.php?delete_product_id=<?php echo $row['product_id']; ?>" class="btn-action btn-delete" onclick="return confirm('Delete this listing permanently?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align:center; color:#888;">No product listings have been created yet.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    </div><!-- end card -->
</div>

</body>
</html>
