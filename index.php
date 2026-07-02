<?php
// 1. Wake up the session tracking memory
session_start();

// 2. Connect to the database notebook
include 'includes/db.php';
/** @var mysqli $conn */

// 3. Grab all products that are currently marked 'available'
$sql = "SELECT p.*, u.username FROM products p JOIN users u ON p.seller_id = u.user_id WHERE p.status = 'available' ORDER BY p.product_id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Second Charm Shop | Curated Second-Hand Fashion</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #FDF9F0;
            --surface: #FFFFFF;
            --surface2: #F1EEE5;
            --primary: #466447;
            --primary-dark: #3A523B;
            --secondary: #8E4E14;
            --secondary-light: #FFAB69;
            --tertiary: #615682;
            --tertiary-light: #E8DEFF;
            --ink: #1C1C17;
            --muted: #737970;
            --border: #C2C8BF;
            --error: #BA1A1A;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--bg); 
            color: var(--ink);
            min-height: 100vh;
            padding-bottom: 100px;
        }
        /* NEO-BRUTALIST SHADOWS */
        .neo-shadow { box-shadow: 4px 4px 0px 0px var(--ink); }
        .neo-shadow-sm { box-shadow: 2px 2px 0px 0px var(--ink); }
        .sink:active { transform: translate(2px, 2px); box-shadow: none; }

        /* TOP NAV BAR */                                
        header { 
            width: 100%; z-index: 50;
            background: var(--surface);
            border-bottom: 2px solid var(--ink);
            font-family: 'Space Grotesk', sans-serif;
        }
        @media (min-width: 1024px) { 
            header { position: fixed; top: 0; }
        }
        .header-top {
            text-align: center;
            padding: 16px 16px 6px 16px;
        }
        .logo { 
            font-family: 'Bricolage Grotesque', sans-serif; 
            font-size: 28px; 
            font-weight: 800; 
            color: var(--primary); 
            text-decoration: none;
            display: inline-block;
            position: relative;
            padding-bottom: 6px;
            margin-bottom: 4px;
        }
        .logo::after {
            content: '';
            position: absolute;
            left: 50%; bottom: 0;
            transform: translateX(-50%);
            width: 100%;
            height: 3px;
            background: var(--primary);
            border-radius: 2px;
        }
        @media (min-width: 768px) { .logo { font-size: 34px; } }
        .header-nav-row {
            display: flex; justify-content: center; align-items: center;
            padding: 6px 16px 12px 16px;
            gap: 16px;
            flex-wrap: wrap;
        }
        .header-nav-row a { 
            color: var(--ink); text-decoration: none; font-weight: 700; 
            font-size: 13px; padding: 6px 12px; border-radius: 6px; 
            transition: background 0.15s; 
        }
        .header-nav-row a:hover { background: var(--surface2); }
        .header-nav-row a.active { color: var(--primary); border-bottom: 2px solid var(--primary); }
        .header-nav-row a.btn-nav { 
            padding: 6px 14px; border-radius: 999px; border: 2px solid var(--ink);
        }
        .btn-cart { background: var(--secondary); color: #fff !important; }
        .btn-cart:hover { background: #A85C1A !important; }
        .btn-admin-nav { background: var(--tertiary); color: #fff !important; }
        .btn-admin-nav:hover { background: #4E4468 !important; }
        .btn-list { background: var(--primary); color: #fff !important; }
        .btn-list:hover { background: var(--primary-dark) !important; }
        .header-user-row {
            display: flex; justify-content: center; align-items: center;
            padding: 0 16px 10px 16px; gap: 14px;
            font-size: 12px; color: var(--muted);
        }
        .header-user-row a { color: var(--ink); text-decoration: none; font-weight: 700; font-size: 12px; }

        /* MAIN CONTENT */
        main { padding: 0 16px 40px; max-width: 1280px; margin: 0 auto; }
        @media (min-width: 768px) { main { padding: 0 40px 40px; } }
        @media (min-width: 1024px) { main { padding: 150px 40px 40px; } }

        /* HERO */
        .hero { 
            position: relative; margin-top: 24px; padding: 40px 28px;
            background: var(--secondary-light);
            border: 2px solid var(--ink); border-radius: 24px;
            neo-shadow: 4px 4px 0 var(--ink);
            box-shadow: 4px 4px 0px 0px var(--ink);
            overflow: hidden;
        }
        .hero-badge { display: inline-block; padding: 6px 16px; background: var(--primary); color: #fff; border-radius: 999px; border: 2px solid var(--ink); font-family: 'Space Grotesk', sans-serif; font-size: 12px; font-weight: 700; margin-bottom: 20px; }
        .hero h1 { font-family: 'Bricolage Grotesque', sans-serif; font-size: 36px; font-weight: 800; line-height: 1.1; color: var(--ink); margin-bottom: 16px; max-width: 500px; }
        @media (min-width: 768px) { .hero h1 { font-size: 44px; } }
        .hero p { font-size: 16px; color: rgba(28,28,23,0.7); margin-bottom: 24px; max-width: 440px; line-height: 1.6; }
        .btn-hero { display: inline-block; background: var(--secondary); color: #fff; padding: 14px 32px; border-radius: 16px; border: 2px solid var(--ink); font-family: 'Bricolage Grotesque', sans-serif; font-size: 16px; font-weight: 700; text-decoration: none; box-shadow: 4px 4px 0px 0px var(--ink); transition: all 0.15s; cursor: pointer; }
        .btn-hero:active { transform: translate(2px, 2px); box-shadow: none; }

        /* FILTER PILLS */
        .filters { display: flex; gap: 12px; margin: 32px 0; flex-wrap: wrap; align-items: center; }
        .filter-pill { padding: 8px 16px; background: var(--surface); border: 2px solid var(--ink); border-radius: 999px; font-family: 'Space Grotesk', sans-serif; font-size: 12px; font-weight: 500; cursor: pointer; transition: all 0.15s; white-space: nowrap; }
        .filter-pill.active { background: var(--tertiary-light); color: var(--ink); font-weight: 700; }
        .filter-pill:hover { background: var(--surface2); }

        /* SECTION HEADER */
        .section-header { display: flex; justify-content: space-between; align-items: end; margin-bottom: 20px; margin-top: 10px; }
        .section-header h2 { font-family: 'Bricolage Grotesque', sans-serif; font-size: 28px; font-weight: 800; }
        .section-header a { color: var(--primary); font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 13px; text-decoration: none; }
        .section-header a:hover { text-decoration: underline; }

        /* PRODUCT GRID */
        .product-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
        @media (min-width: 768px) { .product-grid { grid-template-columns: repeat(3, 1fr); } }
        @media (min-width: 1024px) { .product-grid { grid-template-columns: repeat(4, 1fr); } }
        .product-card { 
            background: var(--surface); 
            border: 2px solid var(--ink); 
            border-radius: 20px; 
            padding: 16px;
            box-shadow: 4px 4px 0px 0px var(--ink);
            transition: transform 0.2s;
            position: relative;
        }
        .product-card:hover { transform: translateY(-4px); }
        .product-card .img-wrap { 
            aspect-ratio: 4/5; 
            border-radius: 12px; 
            border: 2px solid var(--ink); 
            overflow: hidden; 
            margin-bottom: 14px;
            background: var(--surface2);
        }
        .product-card .img-wrap img { width: 100%; height: 100%; object-fit: cover; }
        .product-card .condition-tag {
            position: absolute; top: 28px; left: 28px;
            background: var(--primary); color: #fff;
            padding: 4px 10px; border-radius: 999px;
            border: 2px solid var(--ink);
            font-family: 'Space Grotesk', sans-serif; font-size: 10px; font-weight: 700;
        }
        .product-card h3 { font-family: 'Space Grotesk', sans-serif; font-size: 15px; font-weight: 700; margin-bottom: 4px; }
        .product-card .item-seller { font-size: 11px; color: var(--muted); margin-bottom: 8px; font-family: 'Space Grotesk', sans-serif; }
        .product-card .item-price { font-family: 'Bricolage Grotesque', sans-serif; font-size: 20px; font-weight: 800; color: var(--secondary); }
        .btn-view-item { 
            display: block; text-align: center; margin-top: 14px;
            background: var(--surface); color: var(--ink);
            padding: 10px; border-radius: 12px; border: 2px solid var(--ink);
            font-family: 'Space Grotesk', sans-serif; font-size: 12px; font-weight: 700;
            text-decoration: none;
            box-shadow: 2px 2px 0 var(--ink);
            transition: all 0.15s;
        }
        .btn-view-item:active { transform: translate(1px, 1px); box-shadow: none; }

        /* EMPTY STATE */
        .no-items { text-align: center; padding: 60px 20px; color: var(--muted); font-size: 16px; }
        .no-items a { color: var(--primary); font-weight: 700; text-decoration: none; }

        /* MOBILE BOTTOM NAV */
        .mobile-nav { 
            display: flex; position: fixed; bottom: 16px; left: 50%; transform: translateX(-50%);
            background: var(--surface); border: 2px solid var(--ink); border-radius: 999px;
            padding: 8px 20px; gap: 24px;
            box-shadow: 4px 4px 0px 0px var(--ink);
            z-index: 50;
        }
        @media (min-width: 1024px) { .mobile-nav { display: none; } }
        .mobile-nav a { color: var(--muted); text-decoration: none; font-family: 'Space Grotesk', sans-serif; font-size: 11px; font-weight: 700; text-align: center; display: flex; flex-direction: column; align-items: center; gap: 2px; }
        .mobile-nav a.active { color: var(--primary); }
        .mobile-nav .nav-icon { font-size: 22px; }
    </style>
</head>
<body>

<header>
    <div class="header-top">
        <a href="index.php" class="logo">Second Charm Shop</a>
    </div>
    <div class="header-nav-row">
        <a href="index.php" class="active">Shop</a>
        <?php if (isset($_SESSION['username'])): ?>
            <a href="cart.php" class="btn-nav btn-cart">Cart</a>
            <a href="checkout.php">Checkout</a>
            <a href="sell-item.php" class="btn-nav btn-list">+ Sell</a>
            <a href="my-listings.php">My Listings</a>
            <a href="my-orders.php">My Orders</a>
        <?php endif; ?>
        <a href="about.php">About</a>
        <?php if (isset($_SESSION['username']) && $_SESSION['role'] === 'admin'): ?>
            <a href="admin/dashboard.php" class="btn-nav btn-admin-nav">Admin</a>
        <?php endif; ?>
    </div>
    <div class="header-user-row">
        <?php if (isset($_SESSION['username'])): ?>
            <span>Hi, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
            <a href="logout.php">Exit</a>
        <?php else: ?>
            <a href="login.php">Log In</a>
            <a href="register.php">Sign Up</a>
        <?php endif; ?>
    </div>
</header>

<main>
    <section class="hero">
        <span class="hero-badge">PRE-LOVED FASHION</span>
        <h1>Style with a Conscience.</h1>
        <p>Curated second-hand gems for the modern shopper. Eco-friendly looks that never compromise on quality or trend.</p>
        <a href="#shop" class="btn-hero">Shop Now</a>
    </section>

    <div class="filters" id="shop">
        <span style="font-family:'Space Grotesk',sans-serif;font-weight:700;font-size:13px;margin-right:4px;">Filter:</span>
        <span class="filter-pill active" data-filter="all">All Items</span>
        <span class="filter-pill" data-filter="under200">Under R200</span>
        <span class="filter-pill" data-filter="200to500">R200 - R500</span>
        <span class="filter-pill" data-filter="over500">Over R500</span>
    </div>

    <div class="section-header">
        <h2>Available Now</h2>
        <span id="itemCount" style="font-family:'Space Grotesk',sans-serif;font-size:13px;color:var(--muted);"></span>
    </div>

    <div class="product-grid" id="productGrid">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="product-card" data-price="<?php echo $row['price']; ?>">
                    <div class="img-wrap">
                        <img src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                    </div>
                    <span class="condition-tag">PRE-LOVED</span>
                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                    <div class="item-seller"><?php if (!empty($row['brand'])) { echo htmlspecialchars($row['brand']) . ' &middot; '; } ?><?php if (!empty($row['size'])) { echo 'Size ' . htmlspecialchars($row['size']); } ?></div>
                    <div class="item-price">R <?php echo number_format($row['price'], 2); ?></div>
                    <a href="product-details.php?id=<?php echo $row['product_id']; ?>" class="btn-view-item">View Details</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-items" id="noItems">No items listed yet. Be the first to sell!</div>
        <?php endif; ?>
    </div>
</main>

<script>
// ---- FILTER SYSTEM ----
const pills = document.querySelectorAll('.filter-pill');
const cards = document.querySelectorAll('.product-card');
const countEl = document.getElementById('itemCount');

function updateCount() {
    const visible = document.querySelectorAll('.product-card:not(.hidden-card)').length;
    if (countEl) countEl.textContent = visible + ' item' + (visible !== 1 ? 's' : '');
}
updateCount();

pills.forEach(pill => {
    pill.addEventListener('click', () => {
        pills.forEach(p => p.classList.remove('active'));
        pill.classList.add('active');
        const filter = pill.dataset.filter;

        cards.forEach(card => {
            const price = parseFloat(card.dataset.price);
            let show = true;
            if (filter === 'under200') show = price < 200;
            else if (filter === '200to500') show = price >= 200 && price <= 500;
            else if (filter === 'over500') show = price > 500;

            if (show) card.classList.remove('hidden-card');
            else card.classList.add('hidden-card');
        });
        updateCount();
    });
});

// Add hidden style
const style = document.createElement('style');
style.textContent = '.hidden-card { display: none !important; }';
document.head.appendChild(style);
</script>

<nav class="mobile-nav">
    <a href="index.php" class="active">Shop</a>
    <?php if (isset($_SESSION['username'])): ?>
        <a href="cart.php">Cart</a>
        <a href="sell-item.php">Sell</a>
    <?php endif; ?>
    <a href="<?php echo isset($_SESSION['username']) ? 'logout.php' : 'login.php'; ?>"><?php echo isset($_SESSION['username']) ? 'Exit' : 'Login'; ?></a>
</nav>
</nav>

</body>
</html>