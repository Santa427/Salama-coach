<?php
session_start();
include 'db.php';

/* 🔐 SECURITY CHECK */
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'agent'){
    header("Location: index.php");
    exit;
}

/* ✅ CONFIRM PAYMENT (SIMULATION) */
if(isset($_GET['confirm'])){
    $id = intval($_GET['confirm']);
    mysqli_query($conn, "UPDATE bookings SET payment_status='Paid' WHERE id=$id");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Agent Dashboard</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<style>
body{
    background:#8B4513; /* 🟤 Brown agent background */
    color:white;
}

.table{
    background:white;
    color:black;
}

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}
</style>
</head>

<body class="p-4">

<div class="top-bar">
    <h3>Agent Dashboard</h3>
    <a href="logout.php" class="btn btn-dark">Logout</a>
</div>

<table class="table table-bordered">
<tr>
    <th>Username</th>
    <th>Seat</th>
    <th>Phone</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php
/* ✅ SAFE QUERY — NO JOIN */
$res = mysqli_query($conn, "SELECT * FROM bookings");

if($res && mysqli_num_rows($res) > 0){
    while($r = mysqli_fetch_assoc($res)){
        $btn = ($r['payment_status'] === 'Paid')
            ? "<span class='badge bg-success'>Paid</span>"
            : "<a href='?confirm={$r['id']}' class='btn btn-success btn-sm'>Confirm Payment</a>";

        echo "<tr>
            <td>{$r['username']}</td>
            <td>{$r['seat_no']}</td>
            <td>{$r['phone']}</td>
            <td>{$r['payment_status']}</td>
            <td>$btn</td>
        </tr>";
    }
}else{
    echo "<tr><td colspan='5'>No bookings found</td></tr>";
}
?>
</table>

</body>
</html>
