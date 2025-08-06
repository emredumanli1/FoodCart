<?php
session_start();
include("database.php");

if (isset($_GET['restaurant_id'])) {
    $restaurant_id = intval($_GET['restaurant_id']);
    $restname = "";
    $menuQuery = "SELECT * FROM Menu WHERE restaurant_id = $restaurant_id";
    $menuResult = mysqli_query($conn, $menuQuery);
    $restquery = "SELECT * FROM Restaurant WHERE id = $restaurant_id";
    $result2 = mysqli_query($conn, $restquery);
    if (mysqli_num_rows($result2) > 0) {
        while ($r = mysqli_fetch_assoc($result2)) {
            $restname = $r["name"];
        }
    }

    echo "<h1>Menu for $restname</h1>";
    if (mysqli_num_rows($menuResult) > 0) {
        echo '<form method="POST" action="order.php">';
        while ($menu = mysqli_fetch_assoc($menuResult)) {

            $menu_id = $menu['id'];
            $itemQuery = "
                SELECT SUM(Item.calories) AS total_calories 
                FROM Item
                JOIN Menu_Item ON Item.id = Menu_Item.item_id
                WHERE Menu_Item.menu_id = $menu_id
                ";
            $itemResult = mysqli_query($conn, $itemQuery);
            $total_calories = 0;
            if ($itemResult && mysqli_num_rows($itemResult) > 0) {
                $itemData = mysqli_fetch_assoc($itemResult);
                $total_calories = $itemData['total_calories'];
            }

            echo '<div style="margin-bottom: 10px;">';
            echo '<input type="hidden" name="restaurant_id" value="' . $restaurant_id . '">';
            echo '<input type="checkbox" name="menu_items[]" value="' . $menu["id"] . '">';
            echo '<label>' . $menu["name"] . ' - $' . $menu["price"] . '</label>';
            echo ' <input type="number" name="quantity_' . $menu["id"] . '" min="1" placeholder="Quantity" style="width: 70px; margin-left: 10px;">';
            echo '<a href="menucontent.php?menu_id=' . $menu["id"] . '" style="margin-left: 20px; padding: 5px 10px; background-color: red; color: white; text-decoration: none; border-radius: 5px;">View Menu</a>';
            echo '<label>' . ' Total Calories: ' . $total_calories . '</label>';
            echo '</div>';
        }
        echo '<button type="submit" style="margin-top: 20px;">Order</button>';
        echo '</form>'. "<br>";
    }


}
?>
<a href="login.php" style="margin-top: 20px;">Back to Restaurants</a>
