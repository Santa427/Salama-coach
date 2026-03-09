<?php
include 'db.php';
$bus_id = $_GET['bus_id'];
$res = mysqli_query($conn,"SELECT seats FROM buses WHERE id='$bus_id'");
$bus = mysqli_fetch_assoc($res);
$seats_total = $bus['seats'];
$booked = [];
$bk = mysqli_query($conn,"SELECT seat_no FROM bookings WHERE bus_id='$bus_id'");
while($b=mysqli_fetch_assoc($bk)) $booked[] = $b['seat_no'];

$result=[];
for($i=1;$i<=$seats_total;$i++){
    $result[]=['seat_no'=>$i,'booked'=>in_array($i,$booked)];
}
echo json_encode($result);
