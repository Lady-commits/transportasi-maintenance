<?php
include "koneksi.php";

// ambil ID dari URL
$id = $_GET['id'];

// ambil data lama
$data = mysqli_query($conn, "SELECT * FROM kendaraan WHERE id='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){
    $nama = $_POST['nama_kendaraan'];
    $plat = $_POST['plat_nomor'];
    $status = $_POST['status'];

    mysqli_query($conn, "UPDATE kendaraan SET 
        nama_kendaraan='$nama',
        plat_nomor='$plat',
        status='$status'
        WHERE id='$id'
    ");

    header("Location: kendaraan.php");
    exit;
}
?>

<h2>Edit Kendaraan</h2>

<form method="POST">
    <input type="text" name="nama_kendaraan" value="<?= $d['nama_kendaraan']; ?>"><br><br>
    <input type="text" name="plat_nomor" value="<?= $d['plat_nomor']; ?>"><br><br>
    <input type="text" name="status" value="<?= $d['status']; ?>"><br><br>

    <button type="submit" name="update">Update</button>
</form>