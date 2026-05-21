<?php
    session_start();
    include "db.php";
    if(isset($_POST['submit'])){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $role = "user";
        $sql = "INSERT into users(name,email,password,phone,address,role) VALUES('$name','$email','$password','$phone','$address','$role')";
        $result = mysqli_query($conn,$sql);
        if(!$result){
            echo "Error: {$conn->error}";
        } else {
            $_SESSION['success_register'] = 'register successfully';
            header("location: login.php");
            exit();

        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Register</title>
</head>
<body>
    <a class="shop_link" href="index.php">Shop</a>
    <div class="register_div">    
        <form action="register.php" method="post">
                <input type="text" name="name" placeholder="Enter your name" required>
                <input type="email" name="email" placeholder="Enter your email" required>
                <input type="password" name="password" placeholder="Enter your password" required>
                <input type="text" name="phone" placeholder="Enter your phone" required>
                <textarea name="address" placeholder="Enter your address" required></textarea>
                <input class="button" type="submit" name="submit" value="sign up">
                <p>Go for login <a href="login.php">Login</a> </p>
        </form>
    </div>
</body>
</html>