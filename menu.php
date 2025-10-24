<?php
session_start();
include("db.php");
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$categories = mysqli_query($conn, "SELECT * FROM categories");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Menu | Online Food Order</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('/online_food_order/images/bg-menu.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #333;
        }
        h2 { text-align: center; color: #ff5722; }
        .category {
            margin: 20px;
            padding: 20px;
            background: rgba(255,255,255,0.9);
            border-radius: 15px;
        }
        .food-item {
            display: inline-block;
            margin: 15px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background: #fff;
            width: 200px;
            text-align: center;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        .food-item img {
            width: 180px;
            height: 120px;
            border-radius: 10px;
            object-fit: cover;
        }
        .btn {
            background: #ff5722;
            padding: 8px;
            color: white;
            border: none;
            border-radius: 6px;
            margin-top: 8px;
            cursor: pointer;
        }
        .navbar {
            background: rgba(0,0,0,0.8);
            padding: 10px;
            text-align: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
        }
        .navbar a:hover {
            color: #ff9800;
        }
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

    <h2>
        Welcome, 
        <?php 
            if (isset($_SESSION['username'])) {
                echo htmlspecialchars($_SESSION['username']); 
            } else {
                echo "User";
            }
        ?>! Explore Our Menu
    </h2>

    <?php while($cat = mysqli_fetch_assoc($categories)) { ?>
        <div class="category">
            <h3><?php echo htmlspecialchars($cat['name']); ?></h3>
            <?php
                $foods = mysqli_query($conn, "SELECT * FROM food_items WHERE category_id=".$cat['id']);
                while($food = mysqli_fetch_assoc($foods)) {

                    // Assign default image paths if empty
                    $imagePath = htmlspecialchars($food['image']);
                    if (empty($imagePath)) {
                        switch (strtolower($food['name'])) {
                            case 'masala dosa':
                                $imagePath = '/online_food_order/images/dosa.jpg';
                                break;
                            case 'idli sambhar':
                                $imagePath = '/online_food_order/images/idli.jpg';
                                break;
                            case 'veg thali':
                                $imagePath = '/online_food_order/images/thali.jpg';
                                break;
                            case 'chicken biryani':
                                $imagePath = '/online_food_order/images/biryani.jpg';
                                break;
                            case 'samosa':
                                $imagePath = '/online_food_order/images/samosa.jpg';
                                break;
                            case 'french fries':
                                $imagePath = '/online_food_order/images/fries.jpg';
                                break;
                            case 'coca cola':
                                $imagePath = '/online_food_order/images/coke.jpg';
                                break;
                            case 'fresh juice':
                                $imagePath = '/online_food_order/images/juice.jpg';
                                break;
                            default:
                                $imagePath = '/online_food_order/images/default-food.jpg';
                        }
                    }
            ?>
                <div class="food-item">
                    <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($food['name']); ?>">
                    <h4><?php echo htmlspecialchars($food['name']); ?></h4>
                    <p>₹<?php echo htmlspecialchars($food['price']); ?></p>
                    <form method="post" action="add_to_cart.php">
                        <input type="hidden" name="food_id" value="<?php echo $food['id']; ?>">
                        <input type="submit" name="add" value="Add to Cart" class="btn">
                    </form>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
</body>
</html>
