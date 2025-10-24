<?php
session_start();
include '../db.php';
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Add new food
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $image_name = $_FILES['image']['name'];
    $target_dir = "../images/";
    $target_file = $target_dir . basename($image_name);

    // Move uploaded file to images directory
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
        $image_path = "images/" . $image_name;  // Store relative path
    } else {
        $image_path = "";
    }

    // ✅ Find category_id from category name
    $cat_query = "SELECT id FROM categories WHERE name = '$category'";
    $cat_result = mysqli_query($conn, $cat_query);

    if (mysqli_num_rows($cat_result) > 0) {
        $cat_row = mysqli_fetch_assoc($cat_result);
        $category_id = $cat_row['id'];
    } else {
        // If category doesn't exist, create it
        mysqli_query($conn, "INSERT INTO categories (name) VALUES ('$category')");
        $category_id = mysqli_insert_id($conn);
    }

    // ✅ Insert food with proper category_id
    $sql = "INSERT INTO food_items (name, price, category, category_id, image)
            VALUES ('$name', '$price', '$category', '$category_id', '$image_path')";
    mysqli_query($conn, $sql);
}

// Delete food
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM food_items WHERE id=$id");
}

$foods = mysqli_query($conn, "SELECT * FROM food_items");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Food</title>
    <style>
        body { font-family: Arial; background: #fff3e0; }
        table { width: 80%; margin: auto; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        input, button { padding: 8px; margin: 5px; }
        form { margin: 20px; text-align: center; }
        a { color: red; }
        img { border-radius: 8px; }
    </style>
</head>
<body>
    <h2 align="center">Manage Food Items</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Food Name" required>
        <input type="number" name="price" placeholder="Price" required>
        <input type="text" name="category" placeholder="Category (e.g., Lunch, Snacks)" required>
        <input type="file" name="image" accept="image/*" required>
        <button type="submit" name="add">Add Food</button>
    </form>

    <table>
        <tr><th>ID</th><th>Name</th><th>Price</th><th>Category</th><th>Image</th><th>Action</th></tr>
        <?php while($row = mysqli_fetch_assoc($foods)) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td>₹<?= number_format($row['price'], 2) ?></td>
                <td><?= $row['category'] ?></td>
                <td>
                    <?php if (!empty($row['image'])) { ?>
                        <img src="../<?= $row['image'] ?>" width="70" height="60">
                    <?php } else { ?>
                        No Image
                    <?php } ?>
                </td>
                <td><a href="manage_food.php?delete=<?= $row['id'] ?>">❌ Delete</a></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
