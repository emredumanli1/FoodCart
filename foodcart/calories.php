<?php
session_start();
include("database.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Calorie Stats</title>
    <style>
        body {
            margin: 20px;
            padding: 0;
        }
        h1 {
            text-align: center;
        }
        table {
            width: 40%;
            border-collapse: collapse;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px 10px;
            text-align: center;
        }
        th {
            background-color: lightgray;
        }
        
        .calories-title {
            text-align: center;
            margin-top: 40px;
        }
    </style>
</head>
<body>
    <h1>Calorie Stats of Menus</h1>
    <div>
        <a href="login.php">Back to Restaurants</a>
    </div>

    <?php

    $lowestCalSql = "
        SELECT 
            m.id AS menu_id,
            m.name AS menu_name,
            r.name AS rest_name,
            SUM(i.calories) AS total_cal
        FROM Menu m
        JOIN Menu_Item mi ON m.id = mi.menu_id
        JOIN Item i ON mi.item_id = i.id
        JOIN Restaurant r ON m.restaurant_id = r.id
        GROUP BY m.id
        ORDER BY total_cal ASC
        LIMIT 5
    ";
    $lowestCalRes = mysqli_query($conn, $lowestCalSql);

    $highestCalSql = "
        SELECT 
            m.id AS menu_id,
            m.name AS menu_name,
            r.name AS rest_name,
            SUM(i.calories) AS total_cal
        FROM Menu m
        JOIN Menu_Item mi ON m.id = mi.menu_id
        JOIN Item i ON mi.item_id = i.id
        JOIN Restaurant r ON m.restaurant_id = r.id
        GROUP BY m.id
        ORDER BY total_cal DESC
        LIMIT 5
    ";
    $highestCalRes = mysqli_query($conn, $highestCalSql);
    ?>

    <h2 class="calories-title">Lowest Calorie Menus</h2>
    <table>
        <thead>
            <tr>
                <th>Menu</th>
                <th>Restaurant</th>
                <th>Total Calories</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($lowestCalRes && mysqli_num_rows($lowestCalRes) > 0) {
                while ($row = mysqli_fetch_assoc($lowestCalRes)) {
                    echo "<tr>";
                    echo "<td>" . $row['menu_name'] . "</td>";
                    echo "<td>" . $row['rest_name'] . "</td>";
                    echo "<td>" . $row['total_cal'] . "</td>";
                    echo "</tr>";
                }
            }
            ?>
        </tbody>
    </table>

    <h2 class="calories-title">Highest Calorie Menus</h2>
    <table>
        <thead>
            <tr>
                <th>Menu</th>
                <th>Restaurant</th>
                <th>Total Calories</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($highestCalRes && mysqli_num_rows($highestCalRes) > 0) {
                while ($row = mysqli_fetch_assoc($highestCalRes)) {
                    echo "<tr>";
                    echo "<td>" . $row['menu_name'] . "</td>";
                    echo "<td>" . $row['rest_name'] . "</td>";
                    echo "<td>" . $row['total_cal'] . "</td>";
                    echo "</tr>";
                }
            }
            ?>
        </tbody>
    </table>

</body>
</html>
