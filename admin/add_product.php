<?php

include "../db.php";
session_start();
if(isset($_SESSION['user_id'])){

    $sql1= "SELECT * FROM categories";
    $result1 = mysqli_query($conn,$sql1); 

    if($_SESSION['user_role']=='admin'){
        if(isset($_POST['submit'])){
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $stock = $_POST['stock'];
            $image = $_FILES['image']['name'];
            $temp_location = $_FILES['image']['tmp_name'];
            $upload_location = "../images/";
            $category_name = $_POST['category_name'];
            $sql = "INSERT into products(name,description,price,stock,image,category_name) VALUES ('$name','$description','$price','$stock','$image','$category_name')";
            $result = mysqli_query($conn,$sql);
            if(!$result){
                echo "Error!: {$conn->error}";
            }else {
                echo "product added successfully";
                move_uploaded_file($temp_location,$upload_location.$image);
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
            <li><a href="view_orders.php">View Orders</a></li>
        </ul>
    </div>
    <div class="add_product">
        <form action="add_product.php" method="post" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Enter product name!" required>
            <textarea name="description" placeholder="Enter product description" required></textarea>
            <input type="number" name="price" step="0.01" placeholder="Enter price here!" required>
            <input type="number" name="stock" placeholder="Enter stock number" required>
            <h2>Upload image here!</h2>
            <input type="file" name="image">
            <select name="category_name">
                <?php while($row = mysqli_fetch_assoc($result1)){ ?>
                    <option value="<?php echo $row['name']; ?>"><?php echo $row['name']; ?></option>
                <?php } ?>    
            </select>
                
            
            <input class="add_button" type="submit" name="submit" value="add product">
        </form>
    </div>
</body>
</html>