<?php
// 1. Start session memory
session_start();

// 2. Connect to the database notebook
include '../includes/db.php';
/** @var mysqli $conn */

// SECURITY LOCK: Only let someone in if they are logged in AND their role is 'admin'
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// 3. Count how many users and products exist to show cool dashboard stats
$user_count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role != 'admin'");
$user_data = mysqli_fetch_assoc($user_count_query);

$product_count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM products");
$product_data = mysqli_fetch_assoc($product_count_query);

$available_count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE status = 'available'");
$available_data = mysqli_fetch_assoc($available_count_query);

$sold_count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE status = 'sold'");
$sold_data = mysqli_fetch_assoc($sold_count_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Second Charm Shop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #FDF9F0; --surface: #FFFFFF; --primary: #466447; --primary-dark: #3A523B; --secondary: #8E4E14; --tertiary: #615682; --tertiary-light: #E8DEFF; --ink: #1C1C17; --muted: #737970; }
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
        .container { max-width: 960px; margin: 40px auto; padding: 0 16px; }
        @media (min-width: 768px) { .container { padding: 0 40px; } }
        .card { background: var(--surface); border: 2px solid var(--ink); border-radius: 20px; padding: 28px; box-shadow: 4px 4px 0px 0px var(--ink); margin-bottom: 24px; }
        .welcome-msg { background: var(--surface); border: 2px solid var(--ink); border-radius: 20px; padding: 24px 28px; box-shadow: 4px 4px 0px 0px var(--ink); margin-bottom: 28px; border-left: 4px solid var(--primary); }
        .stats-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; margin-bottom: 28px; }
        @media (min-width: 768px) { .stats-grid { grid-template-columns: repeat(4, 1fr); } }
        .stat-card { background: var(--surface); border: 2px solid var(--ink); border-radius: 16px; padding: 24px; box-shadow: 3px 3px 0px 0px var(--ink); text-align: center; transition: transform 0.15s; }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-card h3 { font-family: 'Space Grotesk', sans-serif; font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; }
        .stat-card .number { font-family: 'Bricolage Grotesque', sans-serif; font-size: 32px; font-weight: 800; color: var(--primary); }
        .actions { display: grid; grid-template-columns: 1fr; gap: 12px; }
        @media (min-width: 600px) { .actions { grid-template-columns: repeat(3, 1fr); } }
        .btn-card { display: block; background: var(--surface); border: 2px solid var(--ink); border-radius: 16px; padding: 24px; text-align: center; text-decoration: none; font-family: 'Bricolage Grotesque', sans-serif; font-size: 16px; font-weight: 700; color: var(--ink); box-shadow: 4px 4px 0px 0px var(--ink); transition: all 0.15s; }
        .btn-card:hover { transform: translateY(-2px); }
        .btn-card:active { transform: translate(2px, 2px); box-shadow: none; }
    </style>
</head>
<body>

<header>
    <h1>Admin Command Center</h1>
    <div class="header-nav">
        <a href="../index.php" class="home-btn">Home</a>
        <a href="manage-users.php">Users</a>
        <a href="manage-item.php">Listings</a>
        <a href="../logout.php">Log Out</a>
    </div>
</header>

<div class="container">
    <div class="welcome-msg">
        <h2>System Status: Active</h2>
        <p>Logged in as: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> (System Administrator)</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Customers</h3>
            <div class="number"><?php echo $user_data['total']; ?></div>
        </div>
        <div class="stat-card">
            <h3>Total Items</h3>
            <div class="number"><?php echo $product_data['total']; ?></div>
        </div>
        <div class="stat-card">
            <h3>Available</h3>
            <div class="number"><?php echo $available_data['total']; ?></div>
        </div>
        <div class="stat-card">
            <h3>Sold</h3>
            <div class="number"><?php echo $sold_data['total']; ?></div>
        </div>
    </div>

    <div class="actions">
        <a href="manage-users.php" class="btn-card">User Management</a>
        <a href="manage-item.php" class="btn-card">Listing Management</a>
        <a href="../index.php" class="btn-card">View Marketplace</a>
    </div>
</div>

</body>
</html>