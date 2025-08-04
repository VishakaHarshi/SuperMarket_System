<?php

session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food City System</title>
    
    <link rel="stylesheet" href="style.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>

<body>
    <form action="" method="post">
        Employee Name : <input type="text" name="empname" placeholder="employee name" required autocomplete="additional-name">
        Employee age : <input type="number" name="empage" min="18" max="60" placeholder="employee age" required autocomplete="additional-name">
        Employee ID : <input type="id" name="empid" placeholder="employee id" required autocomplete="additional-name">
        Employee Email : <input type="email" name="empemail" placeholder="employee email" required autocomplete="additional-name">
        Employee Address : <input type="text" name="empaddress" placeholder="employee address" required autocomplete="additional-name">
        Employee PhoneNo : <input type="tel" name="emptel" placeholder="employee phoneno" required autocomplete="additional-name">
        <input type=" submit" name="submit" value="send">
    </form>
    <nav class="sidebar" id="sidebar">
        <div class="logo-menu">
            <h2 class="logo">Iceland</h2>
            <i class="bx bx-menu toggle-btn" id="toggle-btn"></i>
        </div>
        <ul class="list">
            <li class="list-item active">
                <a href="#">
                    <i class='bx bx-grid-alt'></i>
                    <span class="link-name">Dashboard</span>
                </a>
            </li>
            <li class="list-item">
                <a href="#">
                    <i class='bx bx-user-plus'></i>
                    <span class="link-name">User</span>
                </a>
            </li>
            <li class="list-item">
                <a href="#">
                    <i class='bx bx-chat'></i>
                    <span class="link-name">Chat</span>
                </a>
            </li>
            <li class="list-item">
                <a href="#">
                    <i class='bx bx-folder'></i>
                    <span class="link-name">Folder</span>
                </a>
            </li>
            <li class="list-item">
                <a href="#">
                    <i class='bx bx-pie-chart-alt-2'></i>
                    <span class="link-name">Analytics</span>
                </a>
            </li>
            <li class="list-item">
                <a href="#">
                    <i class='bx bx-cart-alt'></i>
                    <span class="link-name">Cart</span>
                </a>
            </li>
            <li class="list-item">
                <a href="#">
                    <i class='bx bx-heart'></i>
                    <span class="link-name">Cart</span>
                </a>
            </li>
            <li class="list-item">
                <a href="#">
                    <i class='bx bx-cog'></i>
                    <span class="link-name">Settings</span>
                </a>
            </li>
        </ul>
    </nav>

    
  