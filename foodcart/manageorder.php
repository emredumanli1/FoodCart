<?php
session_start();
include("database.php");

$user = $_SESSION['user'];

$userQuery = "SELECT id FROM User WHERE name = '$user'";
$userResult = mysqli_query($conn, $userQuery);
$userData  = mysqli_fetch_assoc($userResult);
$user_id   = $userData['id'];

$ownerRestSql = "SELECT restaurant_id FROM User_Restaurant WHERE user_id = $user_id";
$ownerRestRes = mysqli_query($conn, $ownerRestSql);

$ownerRow = mysqli_fetch_assoc($ownerRestRes);
$ownedRestaurantId = $ownerRow['restaurant_id'];

if (isset($_POST['complete_order'])) {
    $orderId = (int)$_POST['order_id']; 

    $updateSql = "
        UPDATE `Order`
        SET status = 'delivered'
        WHERE id = $orderId
          AND restaurant_id = $ownedRestaurantId
    ";
    mysqli_query($conn, $updateSql);
}

if (isset($_POST['cancel_order'])) {
    $orderId = (int)$_POST['order_id'];

    $updateSql = "
        UPDATE `Order`
        SET status = 'canceled'
        WHERE id = $orderId
          AND restaurant_id = $ownedRestaurantId
    ";
    mysqli_query($conn, $updateSql);
}

if (isset($_POST['waiting_order'])) {
    $orderId = (int)$_POST['order_id'];
    $updateSql = "
        UPDATE `Order`
        SET status = 'waiting'
        WHERE id = $orderId
          AND restaurant_id = $ownedRestaurantId
    ";
    mysqli_query($conn, $updateSql);
}

$orderSql = "
    SELECT 
        o.id AS order_id,
        o.status AS order_status,
        u.name AS customer_name,
        r.name AS restaurant_name
    FROM `Order` o
    JOIN User u ON o.user_id = u.id
    JOIN Restaurant r ON o.restaurant_id = r.id
    WHERE o.restaurant_id = $ownedRestaurantId
    ORDER BY o.id ASC
";
$orderRes = mysqli_query($conn, $orderSql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Restaurant</title>
    <style>
        body {
            margin: 20px;
            padding: 0;
        }
        table {
            width: 80%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid lightgray;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: lightgray;
        }
        .complete-btn {
            padding: 5px 10px;
            background-color: blue;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .cancel-btn {
            padding: 5px 10px;
            background-color: red;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .waiting-btn {
            padding: 5px 10px;
            background-color: green;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }  
    </style>
</head>
<body>
    <h1>Orders for My Restaurant</h1>
    <?php
    $restNameQuery = "SELECT name FROM Restaurant WHERE id = $ownedRestaurantId";
    $restNameRes = mysqli_query($conn, $restNameQuery);
    if ($restNameRes && mysqli_num_rows($restNameRes) > 0) {
        $restData = mysqli_fetch_assoc($restNameRes);
        echo "<h2>" . $restData['name'] . "</h2>";
    }
    ?>

    <table>
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Ordered Items</th>
            <th>Status</th>
            <th>Manage</th>
        </tr>
        <?php
        if ($orderRes && mysqli_num_rows($orderRes) > 0) {
            while ($orderRow = mysqli_fetch_assoc($orderRes)) {
                echo "<tr>";

                echo "<td>" . $orderRow['order_id'] . "</td>";
                echo "<td>" . $orderRow['customer_name'] . "</td>";

                $orderId   = $orderRow['order_id'];
                $itemSql   = "
                    SELECT m.name AS menu_name, om.count
                    FROM Order_Menu om
                    JOIN Menu m ON om.menu_id = m.id
                    WHERE om.order_id = $orderId
                ";
                $itemRes   = mysqli_query($conn, $itemSql);

                echo "<td>";
                if ($itemRes && mysqli_num_rows($itemRes) > 0) {
                    while ($itemRow = mysqli_fetch_assoc($itemRes)) {
                        $menuName = $itemRow['menu_name'];
                        $count    = $itemRow['count'];
                        echo "$menuName (Quantity: $count)<br>";
                    }
                }
                echo "</td>";

                echo "<td>" . $orderRow['order_status'] . "</td>";

                echo "<td>";
                echo "<form method='POST' style='display:inline;'>";
                echo "<input type='hidden' name='order_id' value='" . $orderRow['order_id'] . "'/>";
                echo "<button type='submit' name='complete_order' class='complete-btn'>Complete Order</button>";
                echo "</form>";

                echo "<form method='POST' style='display:inline; margin-left:5px;'>";
                        echo "<input type='hidden' name='order_id' value='" . $orderRow['order_id'] . "'/>";
                        echo "<button type='submit' name='cancel_order' class='cancel-btn'>Cancel Order</button>";
                echo "</form>";

                echo "<form method='POST' style='display:inline; margin-left:5px;'>";
                echo "<input type='hidden' name='order_id' value='" . $orderRow['order_id'] . "'/>";
                echo "<button type='submit' name='waiting_order' class='waiting-btn'>Set Waiting</button>";
                echo "</form>";
                
                echo "</td>";

                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No orders found for your restaurant.</td></tr>";
        }
        ?>
    </table>
    <a href="login.php">Back to Home</a>
</body>
</html>
