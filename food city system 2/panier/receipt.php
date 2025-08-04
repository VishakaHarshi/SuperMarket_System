<html>
    <head>
        <body bgcolor="#04202e"></body>
        <style>
    body{
   
    .product-list   {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background: #1f293a; /* Background color */
    }

  .print-button button {
    width: 200px; /* Button width */
    height: 50px; /* Button height */
    background: cyan; /* Cyan button background color */
    color: #1f293a; /* Dark text color for contrast */
    border: none; /* Remove border */
    outline: none; /* Remove outline */
    border-radius: 10px; /* Slightly rounded corners */
    cursor: pointer; /* Pointer cursor on hover */
    font-size: 1.2em; /* Font size */
    font-weight: bold; /* Bold text */
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2); /* Add shadow */
    transition: all 0.3s ease; /* Smooth transitions */
}

.print-button button:hover {
    background: #00bcd4; /* Darker cyan on hover */
    color: white; /* White text for hover state */
    transform: translateY(-2px); /* Lift effect on hover */
}

}
</style>
</head>
</html>

<?php
session_start();
include_once "con_dbb.php";

// Check if the cart is empty
if (!isset($_SESSION['panier']) || empty($_SESSION['panier'])) {
    echo "<p>Your cart is empty.</p>";
    exit();
}

// Retrieve product details from the database based on cart contents
$cart_items = $_SESSION['panier'];
$products = [];
$total = 0;

foreach ($cart_items as $id => $quantity) {
    $result = mysqli_query($con, "SELECT * FROM product WHERE id = $id");
    $product = mysqli_fetch_assoc($result);
    $product['quantity'] = $quantity;
    $product['subtotal'] = $product['price'] * $quantity;
    $total += $product['subtotal'];
    $products[] = $product;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        .receipt-container { width: 60%; margin: auto; padding: 20px; border: 1px solid #ddd; }
        h1 { text-align: center; }
        .product-list { width: 100%; margin-top: 20px; border-collapse: collapse; }
        .product-list th, .product-list td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        .total { text-align: right; padding: 10px; font-weight: bold; }
        .print-button { text-align: center; margin-top: 20px; }
        .print-button button { padding: 10px 20px; font-size: 16px; }
    </style>
</head>
<body>

<div class="receipt-container">

    <h1 style="color:blue;">Receipt</h1>
    <table class="product-list">
        <tr>
            <th>Product</th>
            <th>Price (Rs.)</th>
            <th>Quantity</th>
            <th>Subtotal (Rs.)</th>
        </tr>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= htmlspecialchars($product['name']) ?></td>
                <td><?= number_format($product['price'], 2) ?></td>
                <td><?= $product['quantity'] ?></td>
                <td><?= number_format($product['subtotal'], 2) ?></td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="3" class="total">Total:</td>
            <td class="total"><?= number_format($total, 2) ?> Rs.</td>
        </tr>
    </table>
    <div class="print-button">
        <button onclick="window.print()">Print Receipt</button>
    </div>
</div>

</body>
</html>
