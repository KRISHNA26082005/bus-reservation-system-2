<?php
include 'db_connect.php';
$source = $conn->real_escape_string($_POST['source']);
$destination = $conn->real_escape_string($_POST['destination']);
$travel_date = $conn->real_escape_string($_POST['travel_date']);
$q = "SELECT * FROM buses WHERE source='$source' AND destination='$destination' AND travel_date='$travel_date'";
$res = $conn->query($q);
if ($res->num_rows>0) {
  while($r=$res->fetch_assoc()){
    echo "Bus ID: {$r['bus_id']} | {$r['bus_name']} | Time: {$r['departure_time']} | Seats: {$r['available_seats']} | Fare: ₹{$r['fare']}<br>";
  }
} else echo "No buses found for selected route/date.";
?>