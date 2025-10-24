<?php
session_start();
include 'db.php';
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id']; // safer casting

// Fetch cart items
$cart_sql = "SELECT c.id, c.food_id, c.quantity, f.name, f.price, f.image 
             FROM cart c 
             JOIN food_items f ON c.food_id = f.id 
             WHERE c.user_id = $user_id";
$cart_result = $conn->query($cart_sql);

// Fetch user points safely
$user_sql = "SELECT points FROM users WHERE id=$user_id LIMIT 1";
$user_result = $conn->query($user_sql);
$user_data = $user_result->fetch_assoc();
$points = $user_data ? (int)$user_data['points'] : 0;

$total = 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Cart</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('images/cart-bg.jpg') no-repeat center center/cover;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 50px auto;
            padding: 30px;
            background: rgba(255,255,255,0.95);
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: center;
        }
        th {
            background: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        img {
            width: 60px;
            height: 60px;
            border-radius: 8px;
        }
        .summary {
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
        }
        .discount {
            color: green;
        }
        .btn {
            display: inline-block;
            margin-top: 5px;
            padding: 8px 16px;
            background: orange;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background: darkorange;
        }
        .btn-remove {
            background: red;
        }
        .btn-remove:hover {
            background: darkred;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>🛒 My Cart</h2>

    <?php if ($cart_result->num_rows > 0) { ?>
        <table>
            <tr>
                <th>Food</th>
                <th>Image</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $cart_result->fetch_assoc()) {
                $subtotal = $row['price'] * $row['quantity'];
                $total += $subtotal;
            ?>
            <tr>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><img src="<?php echo htmlspecialchars($row['image']); ?>" alt="food"></td>
                <td>₹<?php echo $row['price']; ?></td>
                <td><?php echo $row['quantity']; ?></td>
                <td>₹<?php echo $subtotal; ?></td>
                <td>
                    <form action="remove_from_cart.php" method="post" style="display:inline;">
                        <input type="hidden" name="cart_id" value="<?php echo $row['id']; ?>">
                        <button type="submit" class="btn btn-remove">❌ Remove</button>
                    </form>
                </td>
            </tr>
            <?php } ?>
        </table>

        <p class="summary">Total: ₹<?php echo $total; ?></p>
        <p class="summary">Your Points: <?php echo $points; ?></p>

        <?php if ($points >= 200) { ?>
            <p class="summary discount">🎉 You are eligible for a ₹200 discount at checkout!</p>
        <?php } ?>

        <a href="checkout.php" class="btn">Proceed to Checkout</a>

    <?php } else { ?>
        <p class="summary">❌ Your cart is empty. Add some delicious food!</p>
    <?php } ?>
</div>
</body>
</html>
