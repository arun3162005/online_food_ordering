<?php
session_start();
include 'db.php';
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

// Fetch cart items
$cart_sql = "SELECT c.food_id, c.quantity, f.price 
             FROM cart c 
             JOIN food_items f ON c.food_id = f.id 
             WHERE c.user_id = $user_id";
$cart_result = $conn->query($cart_sql);

if ($cart_result->num_rows == 0) {
    echo "<p>Your cart is empty. <a href='menu.php'>Go back to Menu</a></p>";
    exit();
}

// Fetch user points
$user_sql = "SELECT points FROM users WHERE id=$user_id LIMIT 1";
$user_result = $conn->query($user_sql);
$user_data = $user_result->fetch_assoc();
$points = $user_data ? (int)$user_data['points'] : 0;

$total_amount = 0;
while ($row = $cart_result->fetch_assoc()) {
    $subtotal = $row['price'] * $row['quantity'];
    $total_amount += $subtotal;
}

// Apply ₹200 discount if eligible
if ($points >= 200) {
    $total_amount = max(0, $total_amount - 200);
    $conn->query("UPDATE users SET points = points - 200 WHERE id=$user_id"); // deduct points
}

// Reset result pointer
$cart_result->data_seek(0);

// Place orders (without status column)
while ($row = $cart_result->fetch_assoc()) {
    $food_id = (int)$row['food_id'];
    $quantity = (int)$row['quantity'];
    $price = (float)$row['price'];
    $total = $price * $quantity;

    // Insert into orders table (no 'status' column)
    $insert_order = "INSERT INTO orders (user_id, food_id, quantity, price, total, order_date) 
                     VALUES ($user_id, $food_id, $quantity, $price, $total, NOW())";
    $conn->query($insert_order);

    // Reduce stock (if column exists)
    $conn->query("UPDATE food_items SET quantity = quantity - $quantity WHERE id = $food_id");
}

// Clear cart
$conn->query("DELETE FROM cart WHERE user_id=$user_id");

// Reward user (50 points per order)
$conn->query("UPDATE users SET points = points + 50 WHERE id=$user_id");

?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout Success</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('images/checkout-bg.jpg') no-repeat center center/cover;
            color: #333;
            text-align: center;
            padding: 50px;
        }
        .navbar {
            background: rgba(0,0,0,0.85);
            padding: 12px;
            text-align: center;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin: 0 18px;
            font-weight: bold;
            transition: 0.3s;
        }
        .navbar a:hover {
            color: #ff9800;
        }
        .box {
            background: rgba(255,255,255,0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
            display: inline-block;
            margin-top: 100px;
        }
        h2 { color: green; }
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 20px;
            background: orange;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
        }
        .btn:hover { background: darkorange; }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="cart.php">Cart</a>
        <a href="register.php">Register</a>
        <a href="admin/admin_login.php">Admin</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">User Login</a>
        <?php endif; ?>
    </div>

    <div class="box">
        <h2>✅ Order Placed Successfully!</h2>
        <p>Your total amount is: <b>₹<?php echo $total_amount; ?></b></p>
        <p>Thank you for ordering with us 🎉</p>
        <a href="menu.php" class="btn">Continue Ordering</a>
    </div>
</body>
</html>
