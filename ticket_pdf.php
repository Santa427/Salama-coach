<?php
require('fpdf/fpdf.php');
session_start();
include 'db.php';

$id = $_GET['id'];
$user = $_SESSION['user_id'];

$q = mysqli_query($conn,"
SELECT b.*,bs.bus_name,u.username
FROM bookings b
JOIN buses bs ON b.bus_id=bs.id
JOIN users u ON b.user_id=u.id
WHERE b.id='$id' AND b.user_id='$user'
");

$d = mysqli_fetch_assoc($q);

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);

$pdf->Cell(0,10,'SALAMA COACH BUS TICKET',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','',12);
$pdf->Cell(0,8,"Passenger: {$d['username']}",0,1);
$pdf->Cell(0,8,"Bus: {$d['bus_name']}",0,1);
$pdf->Cell(0,8,"Seat: {$d['seat_no']}",0,1);
$pdf->Cell(0,8,"Date: {$d['booking_date']}",0,1);
$pdf->Cell(0,8,"Route: {$d['travel_from']} → {$d['travel_to']}",0,1);
$pdf->Cell(0,8,"Status: ".strtoupper($d['status']),0,1);

$pdf->Ln(10);
$pdf->Cell(0,8,"Safe Journey with Salama Coach 🚍",0,1,'C');

$pdf->Output();
