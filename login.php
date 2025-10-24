<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Admin login (fixed username/password)
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['admin'] = true;
        header("Location: admin_dashboard.php");
        exit();
    }

    // Normal user login
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        header("Location: menu.php");
        exit();
    } else {
        $error = "❌ Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('images/login-bg.jpg') no-repeat center center/cover;
            margin: 0; padding: 0;
        }

        /* 🌟 Stylish Navigation Bar (same as other pages) */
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

        .login-container {
            width: 400px; 
            margin: 150px auto; 
            padding: 30px;
            background: rgba(255,255,255,0.9);
            border-radius: 12px; 
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            text-align: center;
        }

        h2 { 
            color: #ff5722;
            font-weight: bold;
        }

        input[type="text"], input[type="password"] {
            width: 90%; 
            padding: 12px; 
            margin: 10px 0;
            border: 1px solid #ccc; 
            border-radius: 8px;
            font-size: 15px;
        }

        button {
            width: 95%; 
            padding: 12px; 
            background: #ff5722;
            border: none; 
            color: white; 
            font-size: 16px;
            border-radius: 8px; 
            cursor: pointer;
            transition: background 0.3s ease;
            font-weight: bold;
        }

        button:hover { 
            background: #e64a19; 
        }

        .error { 
            color: red; 
            font-weight: bold; 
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

    <div class="login-container">
        <h2>🔐 User Login</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Enter Username" required><br>
            <input type="password" name="password" placeholder="Enter Password" required><br>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
