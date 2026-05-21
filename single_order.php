<?php 

session_start();
include "db.php";
if(isset($_SESSION['user_id'])){
    if(isset($_GET['submit'])){
        $user_id=$_GET['user_id'];
        $product_quantity=$_GET['quantity'];
        $product_id = $_GET['product_id'];
        $price = $_GET['product_price'];
        $total_amount = $product_quantity*$price;
        $sql = "INSERT into single_order(user_id,product_id,product_quantity,total_amount) VALUES ('$user_id','$product_id','$product_quantity','$total_amount')";
        $result = mysqli_query($conn,$sql);
        if($result){
            
                $sql_update_stock = "update products set stock= stock - $product_quantity where id='$product_id'";
                $result_stock = mysqli_query($conn,$sql_update_stock);
                if(!$result_stock){
                echo "Error: {$conn->error}";
                } 
                echo "order added successfully! <a href='index.php'>Buy more</a>";
             
            }
        } else {
            echo "ERROR {$conn->error}";
        }
    } else {
    header("location: index.php");
    }


?>