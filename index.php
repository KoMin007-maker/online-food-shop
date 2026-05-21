<?php

session_start();
include "db.php";
if(isset($_GET['category_name'])){
    $category_name= $_GET['category_name'];
    $sql_product_category = "SELECT * FROM products WHERE category_name='$category_name'";
    $result_product_category = mysqli_query($conn,$sql_product_category);
} else {
    $sql_product_category = "SELECT * FROM products where stock > 0 ";
    $result_product_category=mysqli_query($conn,$sql_product_category);
}
$sql_category = "SELECT * FROM categories";
$result_category = mysqli_query($conn,$sql_category); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>index</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <a href="index.php">Shop</a>
        <ul>
            <?php while($row_category=mysqli_fetch_assoc($result_category)) { ?>
            <li><a href="index.php?category_name=<?= $row_category['name'] ?>"><?= $row_category['name'] ?></a></li>
            <?php } ?>
        </ul>
        <nav>
            <ul>
                <?php if(!isset($_SESSION['user_id'])){ ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Signup</a></li>
                <?php } ?>
                <li><a href="admin/dashboard.php">dashboard</a></li>
                <li><a href="logout.php">logout</a></li>
            </ul>
        </nav>
    </header>
    <main class="main">
    <?php while($row_product_category=mysqli_fetch_assoc($result_product_category)){ ?>
                <div class="product">
                    <img width="100px" height="150px" src="images/<?= $row_product_category['image'] ?>" alt="">
                    <h2><?= $row_product_category['name'] ?></h2>
                    <p><?= $row_product_category['description'] ?></p>
                    <p>Available stock: <?= $row_product_category['stock'] ?></p>

                    <?php if(isset($_SESSION['user_id'])): ?>
                        <form action="single_order.php" method="get">
                            <input type="hidden" name="user_id" value="<?= $_SESSION['user_id'] ?>">
                            <input type="number" name="product_id" value="<?= $row_product_category['id'] ?>" hidden>
                            <input type="number" name="product_price" value="<?= $row_product_category['price'] ?>" hidden>
                            <input type="number" name="quantity" min="1" max="<?php echo $row_product_category['stock'] ?>" placeholder="Enter quantity">
                            <input type="submit" name="submit" value="Buy Now">
                        </form>
                    <?php endif; ?>    
                    <p class="product_price">Price: <?= $row_product_category['price'] ?>Kyats</p>
                    
                    <?php if(isset($_SESSION['user_id'])){ ?>
                        <a href="single_order.php?user_id=<?= $_SESSION['user_id']; ?>&product_id=<?= $row_product_category['id'] ?>&product_price=<?= $row_product_category['price'] ?>">Buy Now</a>
                        <?php } ?>
                        <?php if(!isset($_SESSION['user_id'])){ ?>
                        <a href="login.php">Buy Now</a>
                    <?php } ?>
                </div>
            <?php } ?>
    </main>
    <footer class="footer">
        <p>copyright@: webtech knowledge</p>
    </footer>
</body>
</html>