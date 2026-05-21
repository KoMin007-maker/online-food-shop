<?php

session_start();
if(isset($_SESSION['user_id'])){
    if($_SESSION['user_role']=='admin'){

    } else {
        header("location: ../user_dashboard.php"); 
    }
} else {
    header("location: ../index.php");
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Document</title>
</head>
<body>
    <div class="dashboard_sidebar">
        <ul>
            <li><a href="add_product.php">Add Product</a></li>
            <li><a href="display_product.php">View Products</a></li>
            <li><a href="../logout.php">logout</a></li>
            <li><a href="view_orders.php">View Orders</a></li>
        </ul>
    </div>
    <div class="dashboard-main">
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Veritatis, veniam vel! Enim omnis commodi eius harum odio dolorum sapiente neque pariatur numquam itaque quis illo veniam fuga, obcaecati excepturi laudantium!</p>
    </div>
</body>
</html>