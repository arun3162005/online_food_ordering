<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['cart_id'])) {
    $cart_id = (int)$_POST['cart_id'];
    $user_id = (int)$_SESSION['user_id'];

    // delete only if it belongs to the logged-in user
    $sql = "DELETE FROM cart WHERE id=$cart_id AND user_id=$user_id";
    $conn->query($sql);
}

header("Location: cart.php");
exit();
?>
