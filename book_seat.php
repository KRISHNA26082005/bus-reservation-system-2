<?php
include 'db_connect.php';
$bus_id = intval($_POST['bus_id']);
$seats = intval($_POST['seats']);
$user_email = $conn->real_escape_string($_POST['user_email']);
$bus = $conn->query("SELECT available_seats,fare FROM buses WHERE bus_id=$bus_id")->fetch_assoc();
if (!$bus) { echo 'Invalid bus ID'; exit; }
if ($bus['available_seats'] < $seats) { echo 'Not enough seats'; exit; }
$total = $bus['fare'] * $seats;
$conn->query("INSERT INTO reservations (bus_id,seats_booked,user_email,total_fare) VALUES ($bus_id,$seats,'$user_email',$total)");
$conn->query("UPDATE buses SET available_seats = available_seats - $seats WHERE bus_id=$bus_id");
echo 'Booking successful. Ticket ID: ' . $conn->insert_id;
?>