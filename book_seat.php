<?php
session_start();
include 'db.php';

$user = $_SESSION['user_id'];
$bus = $_POST['bus'];
$date = $_POST['date'];
$from = $_POST['from'];
$to = $_POST['to'];
$seats = $_POST['seats'];

foreach($seats as $seat){
    $check = mysqli_query($conn,
        "SELECT * FROM bookings 
         WHERE bus_id='$bus' 
         AND seat_no='$seat' 
         AND booking_date='$date'"
    );

    if(mysqli_num_rows($check)==0){
        mysqli_query($conn,"
        INSERT INTO bookings
        (user_id,bus_id,seat_no,booking_date,travel_from,travel_to,status)
        VALUES
        ('$user','$bus','$seat','$date','$from','$to','pending')");
    }
}

echo "📲 M-Pesa STK Push Sent\nPayment simulated successfully!\nStatus: PENDING";
