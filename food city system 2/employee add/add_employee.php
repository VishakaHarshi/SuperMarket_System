<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "employee";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Capture form data
$Employee_Name= $_POST['name'];
$Employee_age = $_POST['age'];
$Employee_ID = $_POST['id'];
$Employee_Email = $_POST['email'];
$Employee_Address= $_POST['address'];
$Employee_PhoneNo= $_POST['no'];
// Insert into database
$sql = "INSERT INTO add_client (Employee_Name,Employee_age,Employee_ID,Employee_Email,Employee_Address,Employee_PhoneNo) VALUES ('$Employee_Name','$Employee_age','$Employee_ID','$Employee_Email','$Employee_Address','$Employee_PhoneNo')";

if ($conn->query($sql) === TRUE) {
    echo "<h2>Employee added successfully!</h2>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
