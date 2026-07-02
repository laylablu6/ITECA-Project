<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Second Charm Shop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #FDF9F0; --surface: #FFFFFF; --primary: #466447; --secondary: #8E4E14; --ink: #1C1C17; --muted: #737970; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--ink); }
        header { display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; background: var(--surface); border-bottom: 2px solid var(--ink); }
        @media (min-width: 768px) { header { padding: 12px 40px; } }
        .logo { font-family: 'Bricolage Grotesque', sans-serif; font-size: 22px; font-weight: 800; color: var(--primary); text-decoration: none; }
        header a { color: var(--ink); text-decoration: none; font-weight: 700; font-size: 13px; font-family: 'Space Grotesk', sans-serif; }
        main { max-width: 700px; margin: 60px auto; padding: 0 16px; }
        .card { background: var(--surface); border: 2px solid var(--ink); border-radius: 24px; padding: 40px; box-shadow: 6px 6px 0 var(--ink); }
        h1 { font-family: 'Bricolage Grotesque', sans-serif; font-size: 36px; font-weight: 800; margin-bottom: 10px; }
        .tagline { color: var(--secondary); font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 14px; margin-bottom: 28px; }
        p { line-height: 1.8; margin-bottom: 16px; font-size: 15px; }
        .features { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin: 24px 0; }
        .feat { background: #F9F7F2; border: 2px solid var(--ink); border-radius: 12px; padding: 16px; text-align: center; font-weight: 600; font-size: 13px; }
    </style>
</head>
<body>

<header>
    <a href="index.php" class="logo">Second Charm Shop</a>
    <div style="display:flex;gap:12px;">
        <a href="index.php">Shop</a>
        <?php if (isset($_SESSION['username'])): ?>
            <a href="cart.php">Cart</a>
            <a href="sell-item.php">Sell</a>
        <?php else: ?>
            <a href="login.php">Log In</a>
            <a href="register.php">Sign Up</a>
        <?php endif; ?>
    </div>
</header>

<main>
    <div class="card">
        <h1>Second Charm Shop</h1>
        <div class="tagline">PRE-LOVED FASHION MARKETPLACE</div>
        <p>Second Charm Shop is a community-driven marketplace where fashion finds a second life. We connect buyers looking for unique, affordable pieces with sellers who have pre-loved clothing ready for a new home.</p>
        <p>Every item on our platform has a story -- and together, we're making fashion more sustainable, one purchase at a time.</p>
        
        <div class="features">
            <div class="feat">Curated Second-Hand</div>
            <div class="feat">Sustainable Fashion</div>
            <div class="feat">Local Sellers</div>
            <div class="feat">Unique Pieces</div>
            <div class="feat">Affordable Prices</div>
            <div class="feat">Quality Brands</div>
        </div>
        
        <p style="margin-top:20px;font-size:13px;color:var(--muted);">Built with care. For the love of fashion.</p>
    </div>
</main>

</body>
</html>
