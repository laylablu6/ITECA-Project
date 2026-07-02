<?php
// 1. Start a session (this tells the website to remember the user)
session_start();

// 2. Link to your database engine
include 'includes/db.php';

$message = "";

// 3. CHECK IF THE USER CLICKED "LOG IN"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $message = "Please fill in both text boxes!";
    } else {
        // Look for the username in our database notebook
        $sql = "SELECT * FROM users WHERE username = '$username'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);
            
            // Check if the password they typed matches the scrambled one in the database
            if (password_verify($password, $user['password'])) {
                
                // Save user details into the website's memory (session)
                $_SESSION['user_id']  = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role']     = $user['role']; // 'buyer', 'seller', or 'admin'

                // Redirect them based on who they are!
                if ($user['role'] === 'admin') {
                    header("Location: admin/dashboard.php");
                } else {
                    header("Location: index.php");
                }
                exit();
                
            } else {
                $message = "Incorrect password! Try again.";
            }
        } else {
            $message = "Username not found! Try signing up first.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In - Second Charm Shop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #FDF9F0; --surface: #FFFFFF; --primary: #466447; --primary-dark: #3A523B; --secondary: #8E4E14; --ink: #1C1C17; --muted: #737970; --error: #BA1A1A; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .form-container { background: var(--surface); padding: 48px; border-radius: 24px; max-width: 420px; width: 100%; border: 2px solid var(--ink); box-shadow: 6px 6px 0px 0px var(--ink); }
        h2 { font-family: 'Bricolage Grotesque', sans-serif; color: var(--ink); margin-bottom: 8px; font-size: 28px; font-weight: 800; text-align: center; }
        .subtitle { text-align: center; color: var(--muted); font-size: 14px; margin-bottom: 28px; }
        .input-group { margin-bottom: 18px; }
        .input-group label { display: block; margin-bottom: 6px; color: var(--ink); font-weight: 600; font-size: 13px; font-family: 'Space Grotesk', sans-serif; }
        .input-group input { width: 100%; padding: 14px 16px; border: 2px solid var(--ink); border-radius: 12px; font-size: 15px; font-family: inherit; background: var(--surface); transition: all 0.2s; }
        .input-group input:focus { outline: none; background: #F9F7F2; }
        .btn { background: var(--secondary); color: #fff; padding: 14px; width: 100%; border: 2px solid var(--ink); border-radius: 16px; cursor: pointer; font-family: 'Bricolage Grotesque', sans-serif; font-size: 16px; font-weight: 700; box-shadow: 4px 4px 0px 0px var(--ink); transition: all 0.15s; }
        .btn:active { transform: translate(2px, 2px); box-shadow: none; }
        .error { color: var(--error); background-color: #FFDAD6; padding: 12px 16px; border-radius: 12px; margin-bottom: 20px; font-size: 13px; border: 2px solid var(--ink); font-weight: 500; }
        .signup-link { text-align: center; margin-top: 20px; font-size: 14px; color: var(--muted); }
        .signup-link a { color: var(--primary); text-decoration: none; font-weight: 700; }
        .signup-link a:hover { text-decoration: underline; }
        .home-link { display: block; text-align: center; margin-top: 16px; color: var(--muted); text-decoration: none; font-size: 13px; font-weight: 500; }
        .home-link:hover { color: var(--ink); }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Welcome Back</h2>
    <p class="subtitle">Log in to your Second Charm Shop account</p>
    
    <?php if (!empty($message)): ?>
        <p class="error"><?php echo $message; ?></p>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <div class="input-group">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" required placeholder="Enter your username">
        </div>

        <div class="input-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required placeholder="Enter your password">
        </div>

        <button type="submit" class="btn">Log In</button>
    </form>

    <p class="signup-link">New here? <a href="register.php">Create an account</a></p>
</div>

</body>
</html>