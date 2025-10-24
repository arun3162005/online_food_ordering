<?php
if (!isset($_SESSION)) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html>
<head>
<style>
.navbar {
    background: rgba(0,0,0,0.8);
    padding: 15px;
    text-align: center;
}
.navbar a {
    color: white;
    margin: 0 15px;
    text-decoration: none;
    font-weight: bold;
}
.navbar a:hover {
    color: orange;
}
</style>
</head>
<body>

<?php if (!in_array($current_page, ['cart.php', 'menu.php'])): ?>
<div class="navbar">
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'user') { ?>
        <a href="menu.php">🍔 Menu</a>
        <a href="cart.php">🛒 Cart</a>
        <a href="my_orders.php">📜 My Orders</a>
        <a href="logout.php">🚪 Logout</a>
    <?php } elseif (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { ?>
        <a href="admin.php">⚙️ Admin Dashboard</a>
        <a href="logout.php">🚪 Logout</a>
    <?php } else { ?>
        <a href="login.php">🔑 Login</a>
    <?php } ?>
</div>
<?php endif; ?>
