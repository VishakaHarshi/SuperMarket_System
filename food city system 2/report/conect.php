<?php
$server='localhost';
$name='root';
$pass='';
$db='panier';
$link=mysqli_connect($server,$name,$pass,$db);
if(!$link)
{
    die('connection failed:'.mysqli_connect_error());
}
?>