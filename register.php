<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', 'user')";
    if ($conn->query($sql)) {
        header("Location: login.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body {
            background: url('images/register-bg.jpg') no-repeat center center/cover;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        /* 🌟 Stylish Navigation Bar (same as admin page) */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            background: linear-gradient(90deg, #ff5722, #ff9800);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 14px 0;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            z-index: 1000;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin: 0 20px;
            font-weight: bold;
            font-size: 17px;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            padding: 8px 12px;
            border-radius: 6px;
        }

        .navbar a:hover {
            background: white;
            color: #ff5722;
            transform: scale(1.1);
            box-shadow: 0 0 10px rgba(255,255,255,0.6);
        }

        .container {
            width: 400px;
            margin: 150px auto;
            background: rgba(255,255,255,0.9);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            text-align: center;
        }

        input {
            width: 80%;
            padding: 12px;
            margin: 10px;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        button {
            background: #ff5722;
            padding: 12px;
            border: none;
            border-radius: 10px;
            width: 90%;
            color: white;
            font-size: 1em;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background: #e64a19;
        }

        h2 {
            color: #ff5722;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="login.php">User Login</a>
        <a href="register.php">Register</a>
        <a href="admin/admin_login.php">Admin</a>
    </div>

    <div class="container">
        <h2>📝 Register</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Enter Username" required><br>
            <input type="password" name="password" placeholder="Enter Password" required><br>
            <button type="submit">Register</button>
        </form>
    </div>
</body>
</html>
 