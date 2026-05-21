<?php

include "../db.php";
session_start();
if(isset($_SESSION['user_id'])){
    if($_SESSION['user_role']=='admin'){
        $sql1= "SELECT * FROM categories";
        $result1 = mysqli_query($conn,$sql1);
        if(isset($_GET['product_id'])){
            $product_id = $_GET['product_id'];
            $sql2 = "SELECT * FROM products where id='$product_id'";
            $result2 = mysqli_query($conn,$sql2);
            $row2 = mysqli_fetch_assoc($result2);
        }

        if(isset($_POST['submit'])){
            $product_id = $_GET['product_id'];
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $stock = $_POST['stock'];
            $sql3 = "UPDATE products SET name='$name',description='$description',price='$price',stock='$stock' WHERE id = '$product_id'";
            $result3 = mysqli_query($conn,$sql3);
            if($result3){
                header("location: display_product.php");
            } else {
                "Error!: {$conn->error}";
            }

            $image = $_FILES['image']['name'];
            if($image){
                $temp_location = $_FILES['image']['tmp_name'];
                $upload_location = "../images/";
                $sql4 = "Update products SET name='$name', description='$description',price='$price',stock='$stock',image='$image' WHERE id='$product_id'";
                $result4 = mysqli_query($conn,$sql4);
                if($result4){
                    move_uploaded_file($temp_location,$upload_location.$image);
                    header("location: display_product.php");
                } else {
                    echo "Error!: {$conn->error}";
                }
            }
            
            $category_name = $_POST['category_name'];
            if($category_name){
                
                $sql5 = "Update products SET name='$name', description='$description',price='$price',stock='$stock',category_name='$category_name' WHERE id='$product_id'";
                $result5 = mysqli_query($conn,$sql5);
                if($result5){
                    
                    header("location: display_product.php");
                } else {
                    echo "Error!: {$conn->error}";
                }
            }
            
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
    <title>Document</title>
</head>
<body>
    <div class="dashboard_sidebar">
        <ul>
            <li><a href="add_product.php">Add Product</a></li>
            <li><a href="display_product.php">View Orders</a></li>
            <li><a href="../logout.php">logout</a></li>
        </ul>
    </div>
    <div class="add_product">
        <form action="update_product.php?product_id=<?= $product_id ?>" method="post" enctype="multipart/form-data">
            <input type="text" name="name" value="<?= $row2['name'] ?>" >
            <textarea name="description"><?= $row2['description'] ?></textarea>
            <input type="number" name="price" step="0.01" value="<?= $row2['price']?>">
            <input type="number" name="stock" value="<?= $row2['stock'] ?>">
            <img src="../images/<?= $row2['image'] ?>" width="300px" alt="">
            <input type="file" name="image">
            <h1>Category Name is:</h1>
            <select name="category_name">
                <?php while($row = mysqli_fetch_assoc($result1)){ ?>
                
                    <option value="<?php echo $row['name']; ?>"><?php echo $row['name']; ?></option>
                <?php } ?>    
            </select>
                
            
            <input class="add_button" type="submit" name="submit" value="update product">
        </form>
    </div>
</body>
</html>