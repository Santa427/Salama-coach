<?php
include 'db.php';
$bus_id = $_GET['bus_id'];
$res = mysqli_query($conn,"SELECT bookings.seat_no, bookings.status, users.username 
FROM bookings JOIN users ON bookings.user_id=users.id
WHERE bookings.bus_id='$bus_id'");
$result=[];
while($r=mysqli_fetch_assoc($res)) $result[]=$r;
echo json_encode($result);
