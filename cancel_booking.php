<?php
include 'db_connect.php';
$ticket_id = intval($_POST['ticket_id']);
$res = $conn->query("SELECT bus_id,seats_booked,total_fare FROM reservations WHERE id=$ticket_id");
if ($res->num_rows==0) { echo 'Ticket not found'; exit;}
$row = $res->fetch_assoc();
$conn->query("UPDATE buses SET available_seats = available_seats + {$row['seats_booked']} WHERE bus_id={$row['bus_id']}");
$conn->query("DELETE FROM reservations WHERE id=$ticket_id");
echo 'Reservation cancelled. Refund: ₹' . $row['total_fare'];
?>