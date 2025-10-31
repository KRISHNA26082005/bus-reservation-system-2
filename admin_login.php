<?php
include 'db_connect.php';
$user = $conn->real_escape_string($_POST['username']);
$pass = $_POST['password'];
// default admin: admin / admin123
if ($user==='admin' && $pass==='admin123') echo '<p>Admin login success. <a href="dashboard.html">Dashboard</a></p>';
else echo 'Invalid admin credentials';
?>