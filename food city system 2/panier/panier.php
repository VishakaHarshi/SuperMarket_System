<?php
    session_start();
    include_once "con_dbb.php";
    if(isset($_GET['del'])){
        $id_del=$_GET['del'];
        unset($_SESSION['panier'][$id_del]);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pay</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="panier">
    <a href="index.php" class="link">Boutique</a>
 
    <a href="receipt.php" class="link">Print</a>   
    <section>
        <table>
            <tr>
                <th></th>
                <th>Name</th>
                <th>Prix</th>
                <th>Quantitate</th>
                <th>Action</th>
            </tr>
            <?php
            $total=0;
                //list produits
                //recuperer session
                $ids = array_keys($_SESSION['panier']);
                //s'il n'y 
                if(empty($ids)){
                    echo "Votre panier est";
                }else{
                    //si out
                    $products = mysqli_query($con, "SELECT * FROM product WHERE id IN (".implode(',', $ids).")");
                
                //lise produit
                foreach($products as $product):
                   // calculate total(price*quentitate)
                   //addition cheque results
                   $total=$total+$product['price'] * $_SESSION['panier'][$product['id']];
                ?>
                <tr>
                    <td><img src="project_images/<?=$product['img']?>"></td>
                    <td><?=$product['name']?></td>
                    <td><?=$product['price']?>Rs.</td>
                    <td><?=$_SESSION['panier'][$product['id']]?>//quantitate</td>
                    <td><a href="panier.php?del=<?=$product['id']?>"><img src="project_images/drop.png"></a></td>
                </tr>
                
            <?php endforeach ;} ?>
            <tr class="total">
                    <th>Total : <?=$total?>Rs.</th>
            </tr>
        </table>
    </section>
</body>
</html>
