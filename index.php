<!DOCTYPE html>
<html>
<head>
    <title>Online Food Order</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: url('images/home_bg.jpg') no-repeat center center/cover;
            height: 100vh;
            color: white;
        }
        /* Navigation bar */
        .navbar {
            background: rgba(0, 0, 0, 0.8);
            padding: 15px;
            text-align: right;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-size: 18px;
        }
        .navbar a:hover {
            color: #ff5722;
        }
        /* Center content */
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: calc(100vh - 60px);
            text-align: center;
        }
        .content {
            background: rgba(0,0,0,0.6);
            padding: 40px;
            border-radius: 15px;
        }
        h1 {
            font-size: 3em;
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            margin: 10px;
            padding: 15px 25px;
            background: #ff5722;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 18px;
        }
        .btn:hover {
            background: #e64a19;
        }
    </style>
</head>
<body>
    <!-- Navigation bar -->
    <div class="navbar">
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="login.php">User Login</a>
        <a href="register.php">Register</a>
        <a href="admin/admin_login.php">Admin</a>
    </div>

    <!-- Main content -->
    <div class="container">
        <div class="content">
            <h1>🍔 Welcome to Online Food Order 🍕</h1>
            <p>Order your favorite meals with just a few clicks!</p>
            <a href="login.php" class="btn">User Login</a>
            <a href="register.php" class="btn">Register</a>
            <a href="admin/admin_login.php" class="btn">Admin Login</a>
        </div>
    </div>
</body>
</html>
