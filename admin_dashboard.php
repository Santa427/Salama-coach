<?php
session_start();
include 'db.php';

/* 🔐 SECURITY CHECK */
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<style>
body{
    background:#ff0000; /* 🔴 Red background */
    color:white;
}

.table{
    background:white;
    color:black;
}

h3{
    margin-bottom:20px;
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
    <h3>Admin Dashboard</h3>
    <a href="logout.php" class="btn btn-dark">Logout</a>
</div>

<table class="table table-bordered">
<tr>
    <th>Username</th>
    <th>Seat</th>
    <th>Phone</th>
    <th>Status</th>
    <th>Print</th>
</tr>

<?php
$res = mysqli_query($conn, "SELECT * FROM bookings");

if($res && mysqli_num_rows($res) > 0){
    while($r = mysqli_fetch_assoc($res)){
        echo "<tr>
            <td>{$r['username']}</td>
            <td>{$r['seat_no']}</td>
            <td>{$r['phone']}</td>
            <td>{$r['payment_status']}</td>
            <td>
                <button onclick='window.print()' class='btn btn-primary btn-sm'>
                    Print Ticket
                </button>
            </td>
        </tr>";
    }
}else{
    echo "<tr><td colspan='5'>No bookings found</td></tr>";
}
?>
</table>

</body>
</html>
