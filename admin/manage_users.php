<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['update_points'])) {
    $user_id = $_POST['user_id'];
    $new_points = $_POST['points'];
    $conn->query("UPDATE users SET points=$new_points WHERE id=$user_id");
    header("Location: manage_users.php");
}
$result = $conn->query("SELECT * FROM users");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('../images/users-bg.jpg') no-repeat center center/cover;
            margin: 0; padding: 0;
        }
        .container {
            width: 90%; margin: 40px auto; padding: 20px;
            background: rgba(255,255,255,0.95);
            border-radius: 15px; box-shadow: 0 0 15px rgba(0,0,0,0.3);
        }
        table {
            width: 100%; border-collapse: collapse;
        }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 12px; text-align: center; }
        th { background: #28a745; color: white; }
        input { width: 70px; padding: 5px; text-align: center; }
        button {
            padding: 5px 10px; background: orange; color: white;
            border: none; border-radius: 5px; cursor: pointer;
        }
        button:hover { background: darkorange; }
    </style>
</head>
<body>
    <div class="container">
        <h2>👤 Manage Users</h2>
        <table>
            <tr>
                <th>User ID</th>
                <th>Username</th>
                <th>Points</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['username']; ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
                            <input type="number" name="points" value="<?php echo $row['points']; ?>">
                            <button type="submit" name="update_points">Update</button>
                        </form>
                    </td>
                    <td><?php echo $row['points']; ?> pts</td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
