<?php
session_start();
include("database.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['menu_items'])) {
    $menu_items = $_POST['menu_items'];
    $restaurant_id = intval($_POST['restaurant_id']);
    echo "<h1>Order Confirmation</h1>";
    echo "<form method='POST' action=''>";
    echo "<ul>";

    foreach ($menu_items as $menu_id) {
        $quantity_key = 'quantity_' . $menu_id;

        if (isset($_POST[$quantity_key]) && intval($_POST[$quantity_key]) > 0) {
            $quantity = intval($_POST[$quantity_key]);

            $menuNameQuery = "SELECT name FROM Menu WHERE id = $menu_id";
            $menuNameResult = mysqli_query($conn, $menuNameQuery);
            $menuName = "";
            if ($menuNameResult && mysqli_num_rows($menuNameResult) > 0) {
                $menuData = mysqli_fetch_assoc($menuNameResult);
                $menuName = $menuData['name'];
            }

            echo "<li>";
            echo $menuName . " (Quantity: $quantity)";
            echo "<input type='hidden' name='confirmed_menu_items[]' value='$menu_id'>";
            echo "<input type='hidden' name='quantity_$menu_id' value='$quantity'>";
            echo "</li>";
        }
    }

    echo "</ul>";
    echo "<input type='hidden' name='restaurant_id' value='$restaurant_id'>";
    echo "<button type='submit' name='submit_order'>Submit Order</button>";
    echo "</form>";
    echo "<br>";
    echo "<a href='menu.php?restaurant_id=$restaurant_id' class='restaurant-button'>Back to Restaurant</a>";
    
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_order'])) {
    if (isset($_POST['confirmed_menu_items'])) {
        $user_id = $_SESSION['id'];
        $restaurant_id = intval($_POST['restaurant_id']);
        $confirmed_menu_items = $_POST['confirmed_menu_items'];

        $orderInsertQuery = "INSERT INTO `Order` (user_id, restaurant_id, status, created_at) VALUES ($user_id, $restaurant_id, 'waiting', NOW())";
        if (mysqli_query($conn, $orderInsertQuery)) {
            $order_id = mysqli_insert_id($conn);

            foreach ($confirmed_menu_items as $menu_id) {
                $quantity_key = 'quantity_' . $menu_id;

                if (isset($_POST[$quantity_key]) && intval($_POST[$quantity_key]) > 0) {
                    $quantity = intval($_POST[$quantity_key]);

                    $orderMenuQuery = "INSERT INTO Order_Menu (order_id, menu_id, count) VALUES ($order_id, $menu_id, $quantity)";
                    if (mysqli_query($conn, $orderMenuQuery)) {} 
                    else {
                        echo "<p>Error adding order";
                    }
                }
            }

            echo "<p>Order completed successfully!</p>";
        } else {
            echo "<p>Error creating new order. Please try again later.</p>";
        }
    } else {
        echo "<p>No menu items were confirmed for the order.</p>";
    }

    echo "<a href='login.php' class='restaurant-button' style='margin-top: 20px;'>Back to Restaurants</a>";
} else {
    echo "<p>No menu items selected!</p>";
    echo "<a href='login.php' class='restaurant-button' style='margin-top: 20px;'>Back to Restaurants</a>";
}
?>
