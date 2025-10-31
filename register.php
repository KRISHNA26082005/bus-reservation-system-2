<?php
include 'db_connect.php';
$name = $conn->real_escape_string($_POST['name']);
$email = $conn->real_escape_string($_POST['email']);
$password = password_hash($_POST['password'], PASSWORD_BCRYPT);
$sql = "INSERT INTO users (name,email,password) VALUES ('$name','$email','$password')";
if ($conn->query($sql)) { echo "<p>Registration successful. <a href='../login.html'>Login</a></p>"; }
else { echo "Error: " . $conn->error; }
?>