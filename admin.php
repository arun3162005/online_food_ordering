<?php
session_start();
include 'db.php';
include 'header.php';


if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// --- ADD FOOD ITEM ---
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];

    // Handle Image Upload
    $image = "images/" . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], $image);

    $conn->query("INSERT INTO food_items (name, price, image, category_id) 
                  VALUES ('$name','$price','$image','$category_id')");
    echo "<script>alert('Food Item Added');</script>";
}

// --- DELETE FOOD ITEM ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM food_items WHERE id=$id");
    echo "<script>alert('Food Item Deleted'); window.location='admin.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>
<style>
body {
    font-family: Arial;
    background: url('images/adminbg.jpg') no-repeat center center/cover;
    color: #333;
}
h1 { text-align: center; color: darkred; }
.container { width: 90%; margin: auto; }
.card {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 30px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.3);
}
table { width: 100%; border-collapse: collapse; }
table th, table td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
}
button, .delete-btn {
    background: darkorange;
    border: none;
    padding: 8px 15px;
    color: white;
    border-radius: 5px;
    cursor: pointer;
}
button:hover, .delete-btn:hover {
    background: orangered;
}
</style>
</head>
<body>
<h1>👨‍🍳 Admin Dashboard</h1>
<div class="container">

<!-- Add Food Item -->
<div class="card">
<h2>Add Food Item</h2>
<form method="post" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Food Name" required>
    <input type="number" name="price" placeholder="Price" required>
    <select name="category_id" required>
        <option value="">Select Category</option>
        <?php
        $cats = $conn->query("SELECT * FROM categories");
        while ($cat = $cats->fetch_assoc()) {
            echo "<option value='{$cat['id']}'>{$cat['name']}</option>";
        }
        ?>
    </select>
    <input type="file" name="image" required>
    <button type="submit" name="add">Add</button>
</form>
</div>

<!-- Food Items List -->
<div class="card">
<h2>Food Items</h2>
<table>
<tr><th>ID</th><th>Name</th><th>Price</th><th>Category</th><th>Image</th><th>Action</th></tr>
<?php
$res = $conn->query("SELECT f.*, c.name as catname FROM food_items f JOIN categories c ON f.category_id=c.id");
while ($row = $res->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>₹{$row['price']}</td>
        <td>{$row['catname']}</td>
        <td><img src='{$row['image']}' width='80'></td>
        <td><a class='delete-btn' href='admin.php?delete={$row['id']}'>Delete</a></td>
    </tr>";
}
?>
</table>
</div>

<!-- Orders List -->
<div class="card">
<h2>All Orders</h2>
<table>
<tr><th>Order ID</th><th>User</th><th>Total</th><th>Points</th><th>Date</th></tr>
<?php
$orders = $conn->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id=u.id ORDER BY o.created_at DESC");
while ($o = $orders->fetch_assoc()) {
    echo "<tr>
        <td>{$o['id']}</td>
        <td>{$o['username']}</td>
        <td>₹{$o['total']}</td>
        <td>{$o['points']}</td>
        <td>{$o['created_at']}</td>
    </tr>";
}
?>
</table>
</div>

</div>
</body>
</html>
