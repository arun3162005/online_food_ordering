<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; text-align: center; }
        .container { margin-top: 50px; }
        a {
            display: inline-block;
            margin: 10px;
            padding: 15px 25px;
            background: #ff5722;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        a:hover { background: #e64a19; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome, Admin</h1>
        <a href="manage_food.php">Manage Food Items</a>
        <a href="manage_orders.php">View Orders</a>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>
