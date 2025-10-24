<?php
$host = "localhost";
$user = "root";   // default MySQL user
$pass = "";       // default no password
$dbname = "online_food_order";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>
