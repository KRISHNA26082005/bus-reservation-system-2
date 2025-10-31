<?php
include 'db_connect.php';
$bus_name = $conn->real_escape_string($_POST['bus_name']);
$source = $conn->real_escape_string($_POST['source']);
$destination = $conn->real_escape_string($_POST['destination']);
$departure_time = $conn->real_escape_string($_POST['departure_time']);
$total_seats = intval($_POST['total_seats']);
$fare = floatval($_POST['fare']);
$available = $total_seats;
$conn->query("INSERT INTO buses (bus_name,source,destination,departure_time,travel_date,total_seats,available_seats,fare) VALUES ('$bus_name','$source','$destination','$departure_time',CURDATE(),$total_seats,$available,$fare)");
echo 'Bus added successfully';
?>