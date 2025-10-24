<?php
session_start();
include 'db.php';

// Only allow admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: url('images/admin-bg.jpg') no-repeat center center/cover;
            color: white;
        }

        .container {
            background: rgba(0,0,0,0.7);
            padding: 40px;
            border-radius: 20px;
            margin: 40px auto;
            width: 80%;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        a {
            display: inline-block;
            background: orange;
            padding: 12px 25px;
            margin: 10px;
            border-radius: 30px;
            text-decoration: none;
            color: white;
            font-weight: bold;
        }

        a:hover {
            background: darkorange;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>⚙️ Admin Dashboard</h2>
        <div style="text-align:center;">
            <a href="manage_food.php">🍔 Manage Food Items</a>
            <a href="manage_orders.php">📦 Manage Orders</a>
            <a href="logout.php">🚪 Logout</a>
        </div>
    </div>
</body>
</html>
