<?php
include 'db.php';
$bus_id=$_POST['bus_id'];
$seat_no=$_POST['seat_no'];
mysqli_query($conn,"UPDATE bookings SET status='confirmed' WHERE bus_id='$bus_id' AND seat_no='$seat_no'");
echo "Seat $seat_no confirmed successfully!";
