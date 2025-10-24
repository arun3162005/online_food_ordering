<?php 
session_start();
include '../db.php'; // Make sure db.php defines $conn

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<html>
<head>
    <title>Manage Orders</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fafafa;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #222;
            margin-bottom: 25px;
        }
        table {
            width: 95%;
            margin: 0 auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }
        th {
            background: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
    </style>
</head>

<body>
    <h1>All Orders</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Food</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Total</th>
            <th>Date</th>
        </tr>

        <?php
        // Fetch all orders with food details
        $sql = "SELECT o.id, o.user_id, f.name AS food_name, o.quantity, o.price, 
                       o.total, o.order_date
                FROM orders o
                JOIN food_items f ON o.food_id = f.id
                ORDER BY o.id DESC";
        $res = mysqli_query($conn, $sql);

        if ($res && mysqli_num_rows($res) > 0) {
            while ($row = mysqli_fetch_assoc($res)) {
                ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['user_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['food_name']); ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td>₹<?php echo number_format($row['price'], 2); ?></td>
                    <td>₹<?php echo number_format($row['total'], 2); ?></td>
                    <td><?php echo $row['order_date']; ?></td>
                </tr>
                <?php
            }
        } else {
            ?>
            <tr>
                <td colspan="7">No orders found.</td>
            </tr>
            <?php
        }
        ?>
    </table>
</body>
</html>
