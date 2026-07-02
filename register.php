<?php
// 1. Link this page to your database engine
include 'includes/db.php';

// Create empty variables to hold messages
$message = "";
$message_color = "red";

// 2. CHECK IF THE USER CLICKED "REGISTER"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Grab what they typed into the form boxes safely
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $role = mysqli_real_escape_string($conn, $_POST['role']); // 'buyer' or 'seller'

    // Simple validation: make sure fields aren't empty
    if (empty($username) || empty($password) || empty($phone) || empty($address) || empty($city) || empty($role)) {
        $message = "Please fill in all the fields!";
    } else {
        // Scramble the password so hackers can't read it in the database
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Check if that username already exists in our notebook
        $check_user = "SELECT * FROM users WHERE username = '$username'";
        $result = mysqli_query($conn, $check_user);

        if (mysqli_num_rows($result) > 0) {
            $message = "Oops! That username is already taken.";
        } else {
            // Write the new user into our database notebook
            $sql = "INSERT INTO users (username, password, phone, address, city, role) 
                    VALUES ('$username', '$hashed_password', '$phone', '$address', '$city', '$role')";
            
            if (mysqli_query($conn, $sql)) {
                $message = "Success! Account created. Redirecting to login...";
                $message_color = "green";
                header("refresh:2;url=login.php");
            } else {
                $message = "Something went wrong: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Second Charm Shop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #FDF9F0; --surface: #FFFFFF; --primary: #466447; --primary-dark: #3A523B; --secondary: #8E4E14; --ink: #1C1C17; --muted: #737970; --error: #BA1A1A; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .form-container { background: var(--surface); padding: 40px; border-radius: 24px; max-width: 500px; width: 100%; border: 2px solid var(--ink); box-shadow: 6px 6px 0px 0px var(--ink); }
        h2 { font-family: 'Bricolage Grotesque', sans-serif; color: var(--ink); margin-bottom: 8px; font-size: 28px; font-weight: 800; text-align: center; }
        .subtitle { text-align: center; color: var(--muted); font-size: 14px; margin-bottom: 24px; }
        .input-group { margin-bottom: 16px; }
        .input-group label { display: block; margin-bottom: 6px; color: var(--ink); font-weight: 600; font-size: 12px; font-family: 'Space Grotesk', sans-serif; }
        .input-group input, .input-group select { width: 100%; padding: 12px 16px; border: 2px solid var(--ink); border-radius: 12px; font-size: 14px; font-family: inherit; background: var(--surface); transition: all 0.2s; }
        .input-group input:focus, .input-group select:focus { outline: none; background: #F9F7F2; }
        .btn { background: var(--secondary); color: #fff; padding: 14px; width: 100%; border: 2px solid var(--ink); border-radius: 16px; cursor: pointer; font-family: 'Bricolage Grotesque', sans-serif; font-size: 16px; font-weight: 700; box-shadow: 4px 4px 0px 0px var(--ink); transition: all 0.15s; }
        .btn:active { transform: translate(2px, 2px); box-shadow: none; }
        .message { padding: 12px 16px; border-radius: 12px; margin-bottom: 20px; font-size: 13px; border: 2px solid var(--ink); font-weight: 500; }
        .success { color: #155724; background-color: #D4EDDA; }
        .error { color: var(--error); background-color: #FFDAD6; }
        .login-link { text-align: center; margin-top: 20px; font-size: 14px; color: var(--muted); }
        .login-link a { color: var(--primary); text-decoration: none; font-weight: 700; }
        .login-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Create Your Account</h2>
    <p class="subtitle">Join Second Charm Shop and start shopping or selling</p>
    
    <?php if (!empty($message)): ?>
        <p class="message <?php echo $message_color === 'green' ? 'success' : 'error'; ?>"><?php echo $message; ?></p>
    <?php endif; ?>

    <form action="register.php" method="POST">
        <div class="input-group">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" required placeholder="Choose a unique username">
        </div>

        <div class="input-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required placeholder="Create a secure password">
        </div>

        <div class="input-group">
            <label for="phone">Cell Number</label>
            <input type="tel" name="phone" id="phone" required placeholder="e.g., +27 71 234 5678">
        </div>

        <div class="input-group">
            <label for="address">Street Address</label>
            <input type="text" name="address" id="address" required placeholder="e.g., 123 Fashion St">
        </div>

        <div class="input-group">
            <label for="city">City</label>
            <input type="text" name="city" id="city" required placeholder="e.g., Cape Town">
        </div>

        <div class="input-group">
            <label for="role">Account Type</label>
            <select name="role" id="role" required>
                <option value="">-- Select Account Type --</option>
                <option value="buyer">Buyer - I want to purchase items</option>
                <option value="seller">Seller - I want to sell items</option>
            </select>
        </div>

        <button type="submit" class="btn">Create Account</button>
    </form>

    <p class="login-link">Already have an account? <a href="login.php">Log in here</a></p>
</div>

</body>
</html>