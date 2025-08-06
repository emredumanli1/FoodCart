<?php
session_start();
include("database.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rankings</title>
    <style>
        body {
            margin: 20px;
        }
        h1 {
            margin-bottom: 20px;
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
            background-color: #f4f4f4;
            font-weight: bold;
        }
        .gold {
            background-color: #FFD700;
        }
        .silver {
            background-color: #C0C0C0;
        }
        .bronze {
            background-color: #CD7F32;
        }
    </style>
</head>
<body>
    <div>
        <a href="login.php">Back to Restaurants</a>
    </div>
    <h1>Best Restaurants</h1>

    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>Restaurant Name</th>
                <th>Order Count</th>
                <th>Total Profit (in $)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $rankingsQuery = "
                SELECT 
                    r.id AS restaurant_id,
                    r.name AS restaurant_name,
                    COUNT(o.id) AS order_count,
                    SUM(m.price * om.count) AS total_profit
                FROM Restaurant r
                LEFT JOIN `Order` o ON r.id = o.restaurant_id
                LEFT JOIN Order_Menu om ON o.id = om.order_id
                LEFT JOIN Menu m ON om.menu_id = m.id
                GROUP BY r.id
                ORDER BY total_profit DESC, order_count DESC
            ";

            $result = mysqli_query($conn, $rankingsQuery);
            if (mysqli_num_rows($result) > 0) {
                $rank = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    $class = '';
                    if ($rank == 1) {
                        $class = 'gold';
                    } elseif ($rank == 2) {
                        $class = 'silver';
                    } elseif ($rank == 3) {
                        $class = 'bronze';
                    }

                    echo "<tr class='$class'>";
                    echo "<td>" . $rank++ . "</td>";
                    echo "<td>" . $row['restaurant_name'] . "</td>";
                    echo "<td>" . $row['order_count'] . "</td>";
                    echo "<td>" . $row['total_profit']. "</td>";
                    echo "</tr>";
                }
            }
            ?>
        </tbody>
    </table>
    
    <h1>Top Spending Customers</h1>
    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>Customer</th>
                <th>Total Orders</th>
                <th>Total Spent (in $)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $customerQuery = "
                SELECT 
                    u.id AS user_id,
                    u.name AS user_name,
                    COUNT(o.id) AS total_orders,
                    SUM(m.price * om.count) AS total_spent
                FROM User u
                LEFT JOIN `Order` o ON u.id = o.user_id
                LEFT JOIN Order_Menu om ON o.id = om.order_id
                LEFT JOIN Menu m ON om.menu_id = m.id
                GROUP BY u.id
                ORDER BY total_spent DESC
                LIMIT 10
            ";

            $customerResult = mysqli_query($conn, $customerQuery);
            if (mysqli_num_rows($customerResult) > 0) {
                $customerRank = 1;
                while ($row = mysqli_fetch_assoc($customerResult)) {
                    $class = '';
                    if ($customerRank == 1) {
                        $class = 'gold';
                    } elseif ($customerRank == 2) {
                        $class = 'silver';
                    } elseif ($customerRank == 3) {
                        $class = 'bronze';
                    }

                    echo "<tr class='$class'>";
                    echo "<td>" . $customerRank++ . "</td>";
                    echo "<td>" . $row['user_name'] . "</td>";
                    echo "<td>" . $row['total_orders'] . "</td>";
                    echo "<td>" . $row['total_spent'] . "</td>";
                    echo "</tr>";
                }
            }
            ?>
        </tbody>
    </table>


</body>
</html>
