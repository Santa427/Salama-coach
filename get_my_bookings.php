<?php
session_start();
include 'db.php';
$user_id = $_SESSION['user_id'] ?? null;
$bus_id = $_GET['bus_id'];

$res = mysqli_query($conn,"SELECT bookings.seat_no, bookings.status, buses.bus_name 
FROM bookings JOIN buses ON bookings.bus_id=buses.id
WHERE bookings.user_id='$user_id' AND bookings.bus_id='$bus_id'");
$result=[];
while($row=mysqli_fetch_assoc($res)) $result[]=$row;
echo json_encode($result);
