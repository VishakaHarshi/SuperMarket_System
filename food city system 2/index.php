<?php

session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Market System</title>
    
    <link rel="stylesheet" href="style.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>

<body>
    
    <nav class="sidebar" id="sidebar">
        <div class="logo-menu">
            <h2 class="logo">Iceland</h2>
            <i class="bx bx-menu toggle-btn" id="toggle-btn"></i>
        </div>
        <ul class="list">
            <li class="list-item active">
                <a href="panier/index.php">
                    <i class='bx bx-grid-alt'></i>
                    <span class="link-name">Products</span>
                </a>
            </li>
          
            <li class="list-item">
                <a href="supplier add/supplier_form.html">
                    <i class='bx bx-user-plus'></i>
                    <span class="link-name">Supplier</span>
                </a>
            </li>
            <li class="list-item">
                <a href="employee add/employee_form.html">
                    <i class='bx bx-chat'></i>
                    <span class="link-name">Employee</span>
                </a>
            </li>
            <li class="list-item">
                <a href="login form/login.php">
                    <i class='bx bx-folder'></i>
                    <span class="link-name">Admin Login</span>
                </a>
            </li>
            <li class="list-item">
                <a href="login form/login.php">
                    <i class='bx bx-pie-chart-alt-2'></i>
                    <span class="link-name">Employee Login</span>
                </a>
            </li>
            <li class="list-item">
                <a href="report/report.php">
                    <i class='bx bx-heart'></i>
                    <span class="link-name">Report</span>
                </a>
            </li>
            <li class="list-item">
                    <a href="about/about us.html">
                        <i class='bx bx-cog'></i>
                        <span class="link-name">About Us</span>
                    </a>
                </li>
            <!--<li class="list-item">
                <a href="#">
                    <i class='bx bx-cart-alt'></i>
                    <span class="link-name">Cart</span>
                </a>
            </li>
            <li class="list-item">
                <a href="#">
                    <i class='bx bx-cog'></i>
                    <span class="link-name">Settings</span>
                </a>
            </li>-->
        </ul>
    </nav>

    
    <div class="container">
        <h1 class="heading">Super Market System</h1>

        <div class="box-container">
            <div class="box">
                <img src="image/products.jpg" alt="">
                <h3>Products</h3>
                <a href="panier/index.php" class="btn">Read More</a>
            </div>

            <div class="box">
                <img src="image/supplier.jpg" alt="">
                <h3>Supplier</h3>
                <a href="supplier add/supplier_form.html" class="btn">Read More</a>
            </div>

            <div class="box">
                <img src="image/employee.png" alt="">
                <h3>Employee</h3>
                <a href="employee add/employee_form.html" class="btn">Read More</a>
            </div>
           
            <div class="box">
                <img src="image/adminlogin.jpg" alt="">
                <h3>Admin Login</h3>
                <a href="login form/login.php" class="btn">Read More</a>
            </div>
            <div class="box">
                <img src="image/employeelogin.jpg" alt="">
                <h3>Employee Login</h3>
                <a href="login form/login.php" class="btn">Read More</a>
            </div>

            <div class="box">
                <img src="image/report.png" alt="">
                <h3>Report</h3>
                <a href="report/report.php" class="btn">Read More</a>
            </div>
            
            <div class="box">
                <img src="image/about us.png" alt="">
                <h3>About Us</h3>
                <a href="about/about us.html" class="btn">Read More</a>
            </div>
        </div>
    </div>

    
    <script src="script.js"></script>

</body>

</html>
