<?php
include 'db_connect.php';
$user_email = $conn->real_escape_string($_GET['email'] ?? '');
$res = $conn->query("SELECT r.id,r.bus_id,r.seats_booked,r.total_fare,b.bus_name,b.source,b.destination,b.travel_date,b.departure_time FROM reservations r JOIN buses b ON r.bus_id=b.bus_id WHERE r.user_email='$user_email' ORDER BY r.id DESC LIMIT 1");
if ($res->num_rows==0) { echo json_encode([]); exit; }
echo json_encode($res->fetch_assoc());
?>