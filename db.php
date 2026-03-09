<?php
$host = "localhost";
$user = "root"; // XAMPP default
$pass = "";     // XAMPP default
$db   = "salama_coach";

$conn = mysqli_connect($host,$user,$pass,$db);
if(!$conn) die("Database connection failed: ".mysqli_connect_error());
