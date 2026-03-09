<?php
session_start();
include 'db.php';

/* 🔐 SECURITY CHECK */
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'user'){
    header("Location: index.php");
    exit;
}

$username = $_SESSION['username'];

/* 💾 HANDLE BOOKING */
if(isset($_POST['book'])){
    $date  = $_POST['date'];
    $time  = $_POST['time'];
    $from  = $_POST['from'];
    $to    = $_POST['to'];
    $phone = $_POST['phone'];
    $seats = $_POST['seats']; // array

    foreach($seats as $seat){
        mysqli_query(
            $conn,
            "INSERT INTO bookings 
            (username, seat_no, travel_date, travel_time, travel_from, travel_to, phone, payment_status)
            VALUES
            ('$username','$seat','$date','$time','$from','$to','$phone','Pending')"
        );
    }

    echo "Booking successful. Payment pending confirmation.";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>User Dashboard - Salama Coach</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
body{background:black;color:yellow;}
.card{background:#111;color:yellow;}
.seat{
    width:42px;height:42px;margin:4px;
    text-align:center;line-height:42px;
    font-weight:bold;border-radius:6px;
    cursor:pointer;
}
.available{background:yellow;color:black;}
.booked{background:red;color:white;cursor:not-allowed;}
.selected{background:orange;color:black;}

.brand-header{
    background:linear-gradient(90deg, green, yellow, red);
    padding:15px;border-radius:12px;margin-bottom:20px;
}
.brand-title{font-size:28px;font-weight:bold;color:green;}
.summary-box{
    background:#000;border:1px solid yellow;
    padding:10px;border-radius:8px;
}
</style>
</head>

<body>
<div class="container mt-4">

<div class="brand-header d-flex justify-content-between align-items-center">
    <div class="brand-title">SALAMA COACH</div>
    <a href="logout.php" class="btn btn-dark">Logout</a>
</div>

<h4>Welcome, <?= htmlspecialchars($username) ?></h4>

<div class="row mt-3">

<!-- LEFT -->
<div class="col-md-6">
<div class="card p-3">

<h4>Book Ticket</h4>

<label>Travel Date</label>
<input type="date" id="date" class="form-control mb-2" min="<?= date('Y-m-d') ?>">

<label>Travel Time</label>
<select id="time" class="form-select mb-2">
<option value="">-- Select Time --</option>
<option>08:00 AM</option>
<option>09:00 AM</option>
<option>12:00 NOON</option>
<option>09:00 PM</option>
<option>09:30 PM</option>
<option>10:00 PM</option>
</select>

<label>From</label>
<select id="from" class="form-select mb-2">
<option>Nairobi</option><option>Mombasa</option>
<option>Kisumu</option><option>Nakuru</option>
<option>Eldoret</option>
</select>

<label>To</label>
<select id="to" class="form-select mb-2">
<option>Mombasa</option><option>Nairobi</option>
<option>Kisumu</option><option>Nakuru</option>
<option>Eldoret</option>
</select>

<label>M-Pesa Phone Number</label>
<input type="text" id="phone" class="form-control mb-3" placeholder="07XXXXXXXX">

<div class="summary-box mb-3">
<h6>Booking Summary</h6>
<p>Date: <span id="s_date">-</span></p>
<p>Time: <span id="s_time">-</span></p>
<p>Route: <span id="s_route">-</span></p>
<p>Seats: <span id="s_seats">-</span></p>
</div>

<button id="pay" class="btn btn-success w-100">
Make Payment (M-Pesa Simulation)
</button>

</div>
</div>

<!-- RIGHT -->
<div class="col-md-6">
<div class="card p-3">

<h4>Seat Map</h4>
<p>Seats Remaining: <span id="remaining">40</span></p>
<div id="seats" class="d-flex flex-wrap"></div>

</div>
</div>

</div>
</div>

<script>
let selectedSeats=[];
const TOTAL_SEATS=40;

/* 🔹 DRAW SEATS */
function drawSeats(booked=[]){
    let html='', free=0;
    selectedSeats=[];

    for(let i=1;i<=TOTAL_SEATS;i++){
        let cls = booked.includes(i) ? 'booked' : 'available';
        if(cls==='available') free++;
        html+=`<div class="seat ${cls}" data-seat="${i}">${i}</div>`;
    }
    $('#seats').html(html);
    $('#remaining').text(free);
}
drawSeats();

/* 🔄 LOAD BOOKED SEATS */
$('#date, #time').change(function(){
    if($('#date').val()==""||$('#time').val()=="") return;

    $.get('get_seats.php',{
        date:$('#date').val(),
        time:$('#time').val()
    },function(res){
        drawSeats(JSON.parse(res));
    });
});

/* 🪑 SELECT SEAT */
$(document).on('click','.seat.available',function(){
    let seat=$(this).data('seat');
    if($(this).hasClass('selected')){
        $(this).removeClass('selected');
        selectedSeats=selectedSeats.filter(s=>s!=seat);
    }else{
        $(this).addClass('selected');
        selectedSeats.push(seat);
    }
    updateSummary();
});

/* 🧾 SUMMARY */
function updateSummary(){
    $('#s_date').text($('#date').val());
    $('#s_time').text($('#time').val());
    $('#s_route').text($('#from').val()+" → "+$('#to').val());
    $('#s_seats').text(selectedSeats.join(', '));
}

/* 💳 PAY */
$('#pay').click(function(){
    if(selectedSeats.length==0){alert("Select seats");return;}
    if($('#phone').val()==""){alert("Enter phone");return;}

    $.post('user_dashboard.php',{
        book:true,
        date:$('#date').val(),
        time:$('#time').val(),
        from:$('#from').val(),
        to:$('#to').val(),
        phone:$('#phone').val(),
        seats:selectedSeats
    },function(msg){
        alert(msg);
        location.reload();
    });
});
</script>

</body>
</html>
