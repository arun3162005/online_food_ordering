<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['food_id'])) {
    $user_id = (int)$_SESSION['user_id'];
    $food_id = (int)$_POST['food_id'];

    // check if already in cart
    $check = $conn->query("SELECT * FROM cart WHERE user_id=$user_id AND food_id=$food_id");

    if ($check->num_rows > 0) {
        // already in cart → update quantity
        $conn->query("UPDATE cart SET quantity = quantity + 1 WHERE user_id=$user_id AND food_id=$food_id");
    } else {
        // insert new item
        $conn->query("INSERT INTO cart (user_id, food_id, quantity) VALUES ($user_id, $food_id, 1)");
    }

    header("Location: cart.php");
    exit();
} else {
    header("Location: menu.php");
    exit();
}
?>
