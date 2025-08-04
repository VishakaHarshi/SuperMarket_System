<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "supplier";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Capture form data
$Supplier_Name= $_POST['name'];
$Supplier_ID = $_POST['id'];
$Supplier_Email = $_POST['email'];
$Supplier_Address= $_POST['address'];
$Supplier_PhoneNo= $_POST['no'];
// Insert into database
$sql = "INSERT INTO add_supplier (Supplier_Name,Supplier_ID,Supplier_Email ,Supplier_Address,Supplier_PhoneNo) VALUES ('$Supplier_Name','$Supplier_ID ','$Supplier_Email ','$Supplier_Address','$Supplier_PhoneNo')";

if ($conn->query($sql) === TRUE) {
    echo "<h2>Employee added successfully!</h2>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
