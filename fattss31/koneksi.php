<?php
$host = "localhost";
$user = "root"; 
$pass = "";     
$db   = "pa_haris";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>