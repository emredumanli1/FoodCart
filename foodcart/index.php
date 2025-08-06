<?php
    session_start();
    include("database.php");

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $sql1 = "SELECT * FROM User WHERE name = '$username'";

        $result = mysqli_query($conn, $sql1);
        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
                $user = $row["name"];
                $pass = $row["password"];
                $id = $row["id"];
            }
        }
    
        if (isset($user) && $pass == $password) {
            $_SESSION['user'] = $user;
            $_SESSION['id'] = $id;
            header("Location: login.php");
            exit;
        } else {
            $error_message = "Incorrect password or user does not exist!";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foodcart</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .login-container input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

    </style>
</head>
<body>
    <div class="login-container">
        <h2>Welcome to Foodcart!</h2>
        <h3>Login to order</h3>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username">
            <input type="password" name="password" placeholder="Password">
            <button type="submit">Login</button>
        </form>
        <?php
        if (isset($error_message)) {
            echo "<p class='error'>$error_message</p>";
        }
        ?>
    </div>
</body>
</html>
