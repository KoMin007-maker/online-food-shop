<?php
    include "db.php";
    session_start();
    if(isset($_POST['submit'])){
        $email = $_POST['email'];
        $password = $_POST['password'];
        $sql= "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn,$sql);
        if($result->num_rows>0){
            $row = mysqli_fetch_assoc($result);
            if($row['password']== $password){
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['name'];
                $_SESSION['user_role'] = $row['role'];
                if($_SESSION['user_role']=='admin'){
                    header("location:admin/dashboard.php");
                }else {
                    header("location: index.php");
                    exit();
                }
            } else {
                echo "wrong password";
            }
        }else {
            echo "Please! go for sign up";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <title>Document</title>
    <script src="js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php if(isset($_SESSION['success_register'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= $_SESSION['success_register'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success_register']); ?>
    <?php endif ?>    
    <div class="login">
        <form action="login.php" method="post">
            <input type="email" name="email" placeholder="Enter your email" required>
            <input type="password" name="password" placeholder="Enter your password" required>
            <p>Don't Register Yet! <a href="register.php">Sign Up</a> </p>
            <input class="log_button" type="submit" name="submit" value="Log in">
        </form>
    </div>    
</body>
</html>