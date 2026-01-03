<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form values
$userName = $_POST['username'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$weight = $_POST['weight'];
$bloodGroup = $_POST['blood_group'];

// Insert query
$sql = "INSERT INTO UserDetails (username, phone, email, age, gender, weight, blood_group) 
        VALUES ('$userName', '$phone', '$email', $age, '$gender', $weight, '$bloodGroup')";

if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
