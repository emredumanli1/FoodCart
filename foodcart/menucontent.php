<?php
session_start();
include("database.php");

if (isset($_GET['menu_id'])) {
    $menu_id = intval($_GET['menu_id']);

    $query = "
        SELECT 
            Menu.name AS menu_name, 
            Menu.price, 
            Item.name AS item_name, 
            Item.calories,
            Menu.restaurant_id
        FROM 
            Menu
        JOIN 
            Menu_Item ON Menu.id = Menu_Item.menu_id 
        JOIN 
            Item ON Menu_Item.item_id = Item.id 
        WHERE 
            Menu.id = $menu_id
    ";

    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $menu = mysqli_fetch_assoc($result);
        $restaurant_id = $menu['restaurant_id'];
        echo "<h1 '>Menu: " . $menu['menu_name'] . "</h1>";
        echo "<h3 '>Price: $" . $menu['price'] . "</h3>";
        echo "<h3 '>Items:</h3>";
        echo '<ul">';

        do {
            echo "<li>" . $menu['item_name'] . " - " . $menu['calories'] . " calories</li>";
        } while ($menu = mysqli_fetch_assoc($result));

        echo '</ul>';
    } else {
        echo "<p'>No items found for this menu.</p>";
    }
} else {
    echo "<p'>No menu selected.</p>";
}
?>

<div style="margin-top: 20px;">
<a href="menu.php?restaurant_id=<?php echo $restaurant_id; ?>">Back to Menu</a>
</div>
