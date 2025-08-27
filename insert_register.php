<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "movies";
// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$email = $_POST['email'];
$password = $_POST['password'];
$repeatPassword = $_POST['repeatPassword'];



$sql = "INSERT INTO register (firstName, lastName, email, password, repeatPassword)
VALUES ('$firstName', '$lastName', '$email', '$password', '$repeatPassword')";

if ($conn->query($sql) === TRUE) {
  header('location:register.php');
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>