<?php

$conn = mysqli_connect("localhost","root","","maintenance_laddy");

if($conn){
    echo "Koneksi berhasil";
}else{
    echo "Koneksi gagal";
}
?>