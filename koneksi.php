<?php
$conn = mysqli_connect("localhost","root","","maintenance_laddy");

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>