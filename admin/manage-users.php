<?php
// 1. Start system session tracking
session_start();

// 2. Step backwards out of admin folder to find the database connector
include '../includes/db.php';
/** @var mysqli $conn */

// SECURITY LOCK: Kick out non-admins immediately
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// 3. HANDLE USER CREATION
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create_user') {
    $new_username = mysqli_real_escape_string($conn, $_POST['new_username']);
    $new_password = $_POST['new_password'];
    $new_role     = mysqli_real_escape_string($conn, $_POST['new_role']);

    if (empty($new_username) || empty($new_password) || empty($new_role)) {
        header("Location: manage-users.php?error=Please complete all new user fields.");
        exit();
    }

    $check_user_sql = "SELECT * FROM users WHERE username = '$new_username'";
    $existing_user_result = mysqli_query($conn, $check_user_sql);

    if (mysqli_num_rows($existing_user_result) > 0) {
        header("Location: manage-users.php?error=That username is already registered.");
        exit();
    }

    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $create_sql = "INSERT INTO users (username, password, role) VALUES ('$new_username', '$hashed_password', '$new_role')";

    if (mysqli_query($conn, $create_sql)) {
        header("Location: manage-users.php?msg=New user account created successfully.");
        exit();
    } else {
        header("Location: manage-users.php?error=Could not create new user: " . urlencode(mysqli_error($conn)));
        exit();
    }
}

// 4. HANDLE ROLE UPDATES
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_role') {
    $update_user_id = mysqli_real_escape_string($conn, $_POST['update_role_user_id']);
    $updated_role   = mysqli_real_escape_string($conn, $_POST['new_role']);

    if ($update_user_id == $_SESSION['user_id']) {
        header("Location: manage-users.php?error=You cannot change your own admin account role here.");
        exit();
    }

    $update_sql = "UPDATE users SET role = '$updated_role' WHERE user_id = '$update_user_id'";
    if (mysqli_query($conn, $update_sql)) {
        header("Location: manage-users.php?msg=User role updated successfully.");
        exit();
    } else {
        header("Location: manage-users.php?error=Could not update role: " . urlencode(mysqli_error($conn)));
        exit();
    }
}

// 5. THE DELETE OPERATION: If an admin clicks a "Delete" button, erase that user row
if (isset($_GET['delete_user_id'])) {
    $id_to_delete = mysqli_real_escape_string($conn, $_GET['delete_user_id']);
    
    // Prevent the admin from accidentally deleting themselves!
    if ($id_to_delete == $_SESSION['user_id']) {
        header("Location: manage-users.php?error=You cannot delete your own admin account!");
        exit();
    }

    $sql = "DELETE FROM users WHERE user_id = '$id_to_delete'";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: manage-users.php?msg=User account successfully removed.");
        exit();
    } else {
        header("Location: manage-users.php?error=Error deleting user: " . mysqli_error($conn));
        exit();
    }
}

// 4. READ OPERATION: Fetch all registered users (except current admin) to list on the screen
$sql_fetch_users = "SELECT user_id, username, role FROM users WHERE user_id != '" . $_SESSION['user_id'] . "' ORDER BY user_id DESC";
$users_result = mysqli_query($conn, $sql_fetch_users);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Users - Second Charm Shop</title>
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
        .panel-container { max-width: 960px; margin: 40px auto; padding: 0 16px; }
        @media (min-width: 768px) { .panel-container { padding: 0 40px; } }
        .card { background: var(--surface); border: 2px solid var(--ink); border-radius: 20px; padding: 28px; box-shadow: 4px 4px 0px 0px var(--ink); margin-bottom: 24px; }
        h2 { font-family: 'Bricolage Grotesque', sans-serif; font-size: 22px; font-weight: 800; margin-bottom: 8px; }
        p { color: var(--muted); margin-bottom: 20px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 2px solid var(--ink); text-align: left; font-size: 13px; }
        th { background: var(--primary); color: #fff; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 11px; text-transform: uppercase; }
        tr:nth-child(even) { background: #F9F7F2; }
        .user-form { background: #F9F7F2; border: 2px solid var(--ink); border-radius: 16px; padding: 20px; margin-bottom: 28px; }
        .user-form label { display: block; margin-top: 12px; margin-bottom: 6px; font-weight: 600; font-size: 12px; font-family: 'Space Grotesk', sans-serif; }
        .user-form input, .user-form select { width: 100%; padding: 10px 14px; border: 2px solid var(--ink); border-radius: 10px; font-family: inherit; font-size: 13px; background: var(--surface); transition: all 0.2s; }
        .user-form input:focus, .user-form select:focus { outline: none; background: #FDF9F0; }
        .user-form button { background: var(--secondary); color: #fff; padding: 10px 20px; border: 2px solid var(--ink); border-radius: 12px; cursor: pointer; font-family: 'Bricolage Grotesque', sans-serif; font-weight: 700; font-size: 14px; box-shadow: 3px 3px 0 var(--ink); transition: all 0.15s; margin-top: 12px; }
        .user-form button:active { transform: translate(1px, 1px); box-shadow: none; }
        .role-select { padding: 6px; border-radius: 8px; border: 2px solid var(--ink); font-family: inherit; font-size: 12px; }
        .btn-delete { color: var(--error); text-decoration: none; font-weight: 700; font-size: 12px; font-family: 'Space Grotesk', sans-serif; }
        .btn-delete:hover { text-decoration: underline; }
        .alert-success { color: #155724; background: #D4EDDA; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; border: 2px solid var(--ink); font-weight: 500; font-size: 13px; }
        .alert-error { color: var(--error); background: #FFDAD6; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; border: 2px solid var(--ink); font-weight: 500; font-size: 13px; }
    </style>
</head>
<body>

<header>
    <h1>User Account Management</h1>
    <div class="header-nav">
        <a href="dashboard.php">Dashboard</a>
        <a href="manage-item.php">Listings</a>
        <a href="../index.php" class="home-btn">Home</a>
        <a href="../logout.php">Log Out</a>
    </div>
</header>

<div class="panel-container">
    <div class="card">
    <h2>Customer Account Management</h2>
    <p>Manage user accounts, assign roles, and control platform access below.</p>
    
    <?php if (isset($_GET['msg'])): ?>
        <p class="alert-success"><?php echo htmlspecialchars($_GET['msg']); ?></p>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <p class="alert-error"><?php echo htmlspecialchars($_GET['error']); ?></p>
    <?php endif; ?>

    <div class="user-form">
        <h2>Create a New User Account</h2>
        <form action="manage-users.php" method="POST">
            <input type="hidden" name="action" value="create_user">
            <label for="new_username">Username</label>
            <input type="text" id="new_username" name="new_username" required>
            <label for="new_password">Password</label>
            <input type="password" id="new_password" name="new_password" required>
            <label for="new_role">Role</label>
            <select id="new_role" name="new_role" required>
                <option value="">-- Select role --</option>
                <option value="buyer">Buyer</option>
                <option value="seller">Seller</option>
            </select>
            <button type="submit">Create User</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>User ID</th>
                <th>Username</th>
                <th>Assigned Role</th>
                <th>Role Management</th>
                <th>Management Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($users_result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($users_result)): ?>
                    <tr>
                        <td><?php echo $row['user_id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['username']); ?></strong></td>
                        <td><?php echo ucfirst(htmlspecialchars($row['role'])); ?></td>
                        <td>
                            <form action="manage-users.php" method="POST" style="display:inline-block; margin:0;">
                                <input type="hidden" name="action" value="update_role">
                                <input type="hidden" name="update_role_user_id" value="<?php echo $row['user_id']; ?>">
                                <select name="new_role" class="role-select" required>
                                    <option value="buyer" <?php echo ($row['role'] === 'buyer') ? 'selected' : ''; ?>>Buyer</option>
                                    <option value="seller" <?php echo ($row['role'] === 'seller') ? 'selected' : ''; ?>>Seller</option>
                                </select>
                                <button type="submit">Update</button>
                            </form>
                        </td>
                        <td>
                            <a href="manage-users.php?delete_user_id=<?php echo $row['user_id']; ?>" 
                               class="btn-delete" 
                               onclick="return confirm('Are you sure you want to permanently delete user: <?php echo htmlspecialchars($row['username']); ?>?');">
                               Delete Account
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: #888;">No customer accounts registered in the database yet.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    </div><!-- end card -->
</div>

</body>
</html>