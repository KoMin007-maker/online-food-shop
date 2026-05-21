<?php

include "../db.php";
session_start();
if(isset($_SESSION['user_id'])){
    if($_SESSION['user_role']=='admin'){
        $sql= "SELECT * FROM products";
        $result = mysqli_query($conn,$sql);
        
            if(!$result){
                echo "Error!: {$conn->error}";
            } else {
                
            }
    } else {
        echo "go for user dashboard"; 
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
    <script src="../js/bootstrap.bundle.min.js"></script>
    <title>Document</title>
</head>
<body>
    <?php if(isset($_SESSION['status'])): ?>
        <div class="alert alert-warning alert-dismissible fade show">
            <?= $_SESSION['status'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php
        unset($_SESSION['status']);
        ?>
    <?php endif ?>    
    <div class="dashboard_sidebar">
        <ul>
            <li><a href="add_product.php">Add Product</a></li>
            <li><a href="display_product.php">View Orders</a></li>
            <li><a href="../logout.php">logout</a></li>
            <li><a href="view_orders.php">View Orders</a></li>
        </ul>
    </div>

    <div class="dashboard-main">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product Title</th>
                    <th>Product Description</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Image</th>
                    <th>Category Name</th>
                    <th>Action</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                while($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['description'] ?></td>
                    <td><?= $row['price'] ?></td>
                    <td><?= $row['stock'] ?></td>
                    <td><img width="100px" height="100px" src="../images/<?= $row['image'] ?>" alt=""></td>
                    <td><?= $row['category_name'] ?>
                    </td>
                    <td>
                        <a class="update me-2" href="update_product.php?product_id=<?= $row['id'] ?>">Update</a>
                    </td>
                    <td>
                        <a class="delete" href="delete_product.php?product_id=<?php echo $row['id'] ?>">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>    
</body>
</html>