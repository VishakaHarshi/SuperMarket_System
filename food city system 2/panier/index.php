<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="panier.php" class="link">Pay<span><?=array_sum($_SESSION['panier'])?></span></a>
    <section class="product_list">
    <?php
        //include page connection
        include_once "con_dbb.php";
        //list of products
        $req=mysqli_query($con,"SELECT * FROM product");
        while($row=mysqli_fetch_assoc($req)){
        ?>
      
    <form action="" class="product">
            <div class="image_product">
            <img src="project_images/<?=$row['img']?>">
            </div>
            <div class="content">
                <h4 class="name"><?=$row['name']?></h4>
                <h2 class="price"><?=$row['price']?>Rs.</h2>
                <a href="only_panier.php?id=<?=$row['id']?>" class="id_product">Pay</a>
            </div>
        </form>
        <?php } ?>

    </section>
</body>
</html>