<link rel="stylesheet" href="assets/style.css">

<?php
include "koneksi.php";

// tambah sparepart
if(isset($_POST['simpan'])){

    $nama = $_POST['nama_sparepart'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];

    mysqli_query($conn, "INSERT INTO sparepart
    (nama_sparepart, stok, harga)
    VALUES
    ('$nama','$stok','$harga')");

    header("Location: sparepart.php");
    exit;
}

// ambil data
$data = mysqli_query($conn, "SELECT * FROM sparepart");
?>

<h2>Data Sparepart</h2>

<!-- FORM -->
<form method="POST">

    <input type="text"
    name="nama_sparepart"
    placeholder="Nama Sparepart">

    <br><br>

    <input type="number"
    name="stok"
    placeholder="Stok">

    <br><br>

    <input type="number"
    name="harga"
    placeholder="Harga">

    <br><br>

    <button type="submit" name="simpan">
        Tambah Sparepart
    </button>

</form>

<br><br>

<!-- TABLE -->
<table border="1" cellpadding="10">

<tr>
    <th>Nama Sparepart</th>
    <th>Stok</th>
    <th>Harga</th>
</tr>

<?php while($d = mysqli_fetch_array($data)){ ?>

<tr>

    <td><?= $d['nama_sparepart']; ?></td>
    <td><?= $d['stok']; ?></td>
    <td><?= $d['harga']; ?></td>

</tr>

<?php } ?>

</table>