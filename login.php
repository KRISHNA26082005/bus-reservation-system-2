<?php
include 'db_connect.php';
$email = $conn->real_escape_string($_POST['email']);
$password = $_POST['password'];
$res = $conn->query("SELECT * FROM users WHERE email='$email'");
if ($res->num_rows==1) {
  $row = $res->fetch_assoc();
  if (password_verify($password, $row['password'])) {
    echo "<p>Login successful. Go to <a href='../search.html'>Search</a></p>";
  } else echo "Invalid password";
} else echo "User not found";
?>