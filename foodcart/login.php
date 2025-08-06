<?php
    session_start();
    include("database.php");
    $user = $_SESSION['user'];

    $userQuery = "SELECT id FROM User WHERE name = '$user'";
    $userResult = mysqli_query($conn, $userQuery);
    if (mysqli_num_rows($userResult) > 0) {
        $userData = mysqli_fetch_assoc($userResult);
        $user_id = $userData['id'];
    }

    if (isset($_POST['checkOwner'])) {
        $ownerCheckSql = "SELECT * FROM User_Restaurant WHERE user_id = $user_id";
        $ownerCheckRes = mysqli_query($conn, $ownerCheckSql);
    
        if ($ownerCheckRes && mysqli_num_rows($ownerCheckRes) > 0) {
            header("Location: manageorder.php");
            exit;
        } else {
            $ownerError = "You do not own a restaurant.";
        }
    }
    $orderQuery = "
        SELECT Restaurant.id AS restaurant_id, Restaurant.name AS restaurant_name
        FROM Restaurant
        WHERE Restaurant.id IN (
            SELECT `Order`.restaurant_id
            FROM `Order`
            WHERE `Order`.user_id = $user_id
        )
    ";
    $orders = mysqli_query($conn, $orderQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
</head>
<body>
    <a href="logout.php">Logout</a>
    <h2>Welcome, <?php echo $user; ?>!</h2>

    <div>
    <a href="orderview.php" class="restaurant-button">View My Orders</a>
    <br><br>
    <a href="rankings.php" class="restaurant-button">Rankings</a>
    <br><br>
    <form method="POST">
            <button type="submit" name="checkOwner" class="restaurant-button">
                Manage Orders (Owners only)
            </button>
    </form>
    <br><br>
    <form action="calories.php" method="GET" style="display:inline;">
        <button type="submit" class="restaurant-button">Diet Menu List</button>
    </form>
    </div>
    <?php
        if (isset($ownerError)) {
            echo '<p style="color:red; margin-top:10px;">' . $ownerError . '</p>';
        }
        ?>
    <div class="menu-box">
        <h3>Top 5 Best-Selling Menus</h3>
        <table>
            <tr>
                <th>Menu</th>
                <th>Restaurant</th>
                <th>Sold</th>
            </tr>
            <?php
            $topMenusSql = "
                SELECT m.id AS menu_id, m.name AS menu_name, r.name AS rest_name,
                       SUM(om.count) AS total_sold
                FROM Order_Menu om
                JOIN Menu m ON om.menu_id = m.id
                JOIN Restaurant r ON m.restaurant_id = r.id
                GROUP BY m.id
                ORDER BY total_sold DESC
                LIMIT 5
            ";
            $topMenusRes = mysqli_query($conn, $topMenusSql);
            if ($topMenusRes && mysqli_num_rows($topMenusRes) > 0) {
                while ($menuRow = mysqli_fetch_assoc($topMenusRes)) {
                    $menuName  = htmlspecialchars($menuRow['menu_name']);
                    $restName  = htmlspecialchars($menuRow['rest_name']);
                    $totalSold = (int)$menuRow['total_sold'];

                    echo "<tr>";
                    echo "<td>{$menuName}</td>";
                    echo "<td>{$restName}</td>";
                    echo "<td>{$totalSold}</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3'>No sales data</td></tr>";
            }
            ?>
        </table>
    </div>
    <h1>Order Again</h1>
    <?php
    if (mysqli_num_rows($orders) > 0) {
        echo '<div class="restaurant-list">';
        while ($order = mysqli_fetch_assoc($orders)) {
            echo '<div class="restaurant-item">';
            echo '<span class="restaurant-name">' . $order['restaurant_name'] . '</span>';
            echo '<a href="menu.php?restaurant_id=' . $order["restaurant_id"] . '" class="restaurant-button">View Menu</a>';
            echo '</div>';
        }
        echo '</div>';
    }
    ?>
</body>
</html>
<style>
        body {
            margin: 20px;
            padding: 0;
        }
        h1 {
            margin-bottom: 20px;
            margin-left: 30%; 
        }
        .restaurant-list {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            margin-left: 30%;
        }
        .restaurant-item {
            width: 80%;
            max-width: 600px;
            background-color: lightgray;
            border: 1px solid white;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .restaurant-name {
            font-size: 18px;
            font-weight: bold;
        }
        .restaurant-button {
            padding: 5px 10px;
            background-color: blue;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .menu-box {
            float: right;
            width: 300px;
            margin: 0 0 20px 20px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            padding: 10px;
            box-sizing: border-box;
        }
        .menu-box h3 {
            margin-top: 0;
            text-align: center;
        }
        .menu-table {
            width: 100%;
            border-collapse: collapse;
        }
        .menu-table th, .top-menus-table td {
            border: 1px solid lightgray;
            padding: 5px;
            text-align: center;
        }
        .menus-table th {
            background-color: #f4f4f4;
        }
       
    </style>
</head>
<body>

<h1>Restaurants</h1>

<div class="restaurant-list">
    <?php
    $restsql = "SELECT * FROM Restaurant";
    $restaurants = mysqli_query($conn, $restsql);
    if (mysqli_num_rows($restaurants) > 0) {
        while ($row = mysqli_fetch_assoc($restaurants)) {
            echo '<div class="restaurant-item">';
            echo '<span class="restaurant-name">' . $row["name"] . '</span>';
            echo '<a href="menu.php?restaurant_id=' . $row["id"] . '" class="restaurant-button">View Menu</a>';
            echo '</div>';
        }
    }
    ?>
</div>

