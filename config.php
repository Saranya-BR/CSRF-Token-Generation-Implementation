<?php
$host = "localhost";    
$user = "root";         
$pass = "";             
$dbname = "clinic_db"; 


$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
?>

