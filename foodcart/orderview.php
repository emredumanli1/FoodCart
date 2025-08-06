<?php
session_start();
include("database.php");

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <style>
        body {
            margin: 20px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        .order-item {
            width: 80%;
            max-width: 600px;
            margin: 20px auto;
            padding: 15px;
            border: 1px solid gray;
            border-radius: 8px;
            background-color: lightgray;
        }
        .order-header {
            font-weight: bold;
            margin-bottom: 10px;
        }
        .menu-item {
            margin-left: 20px;
        }
        .back-button {
            display: block;
            width: 150px;
            margin: 20px auto;
            text-align: center;
            padding: 10px 15px;
            background-color: blue;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <h1>My Orders</h1>

    <?php
    $orderQuery = "SELECT o.id AS order_id, o.created_at, o.status, r.name AS restaurant_name 
                   FROM `Order` o 
                   JOIN Restaurant r ON o.restaurant_id = r.id 
                   WHERE o.user_id = $user_id 
                   ORDER BY o.created_at DESC";
    $ordersResult = mysqli_query($conn, $orderQuery);

    if (mysqli_num_rows($ordersResult) > 0) {
        while ($order = mysqli_fetch_assoc($ordersResult)) {
            echo '<div class="order-item">';
            echo '<div class="order-header">';
            echo 'Order ID: ' . $order['order_id'] . '<br>';
            echo 'Restaurant: ' . $order['restaurant_name'] . '<br>';
            echo 'Date: ' . $order['created_at'] . '<br>';
            echo 'Status: ' . $order['status'];
            echo '</div>';

            $order_id = $order['order_id'];
            $menuQuery = "SELECT m.name AS menu_name, om.count
              FROM Order_Menu om
              JOIN Menu m ON om.menu_id = m.id
              JOIN `Order` o ON om.order_id = o.id
              JOIN User u ON o.user_id = u.id
              WHERE o.user_id = $user_id AND om.order_id = $order_id";
            $menuResult = mysqli_query($conn, $menuQuery);

            if (mysqli_num_rows($menuResult) > 0) {
                echo '<div class="menu-items">';
                while ($menuItem = mysqli_fetch_assoc($menuResult)) {
                    echo '<div class="menu-item">';
                    echo $menuItem['menu_name'] . ' - Quantity: ' . intval($menuItem['count']);
                    echo '</div>';
                }
                echo '</div>';
            }

            echo '</div>';
        }
    } else {
        echo '<div">You have no orders yet.</div>';
    }
    ?>

    <a href="login.php" class="back-button">Back to Restaurants</a>
</body>
</html>
