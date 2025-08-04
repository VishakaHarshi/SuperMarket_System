<?php
//include page connection
include_once "con_dbb.php";
//verifier session exist
if(!isset($_SESSION)){
    // non session
    session_start();
}
//session
if(!isset($_SESSION['panier'])){
    //s'il nexiste pas une session on creer une et on mets un tableau a l'interieur
    $_SESSION['panier'] = array();
}
//id
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $produit = mysqli_query($con,"SELECT * FROM product WHERE id = $id");
    if(empty(mysqli_fetch_assoc($produit))){
        
        die("produit exist pass");
    }
    
    if(isset($_SESSION['panier'][$id])){
        $_SESSION['panier'][$id]++;
     } else{
        $_SESSION['panier'][$id]= 1;
       /* echo "produit a panier !";
        //afficher
        var_dump($_SESSION['panier']);*/
    }
     //redirectionindex.php
     header("Location:index.php");
}

?>