<link rel="stylesheet" href="assets/style.css">

<?php
include "koneksi.php";

// tambah teknisi
if(isset($_POST['simpan'])){

    $nama = $_POST['nama_teknisi'];
    $kontak = $_POST['kontak'];
    $spesialis = $_POST['spesialis'];

    mysqli_query($conn, "INSERT INTO teknisi
    (nama_teknisi, kontak, spesialis)
    VALUES
    ('$nama','$kontak','$spesialis')");

    header("Location: teknisi.php");
    exit;
}

// ambil data
$data = mysqli_query($conn, "SELECT * FROM teknisi");
?>

<h2>Data Teknisi</h2>

<form method="POST">

    <input type="text"
    name="nama_teknisi"
    placeholder="Nama Teknisi">

    <br><br>

    <input type="text"
    name="kontak"
    placeholder="Kontak">

    <br><br>

    <input type="text"
    name="spesialis"
    placeholder="Spesialis">

    <br><br>

    <button type="submit" name="simpan">
        Tambah Teknisi
    </button>

</form>

<br><br>

<table border="1" cellpadding="10">

<tr>
    <th>Nama Teknisi</th>
    <th>Kontak</th>
    <th>Spesialis</th>
</tr>

<?php while($d = mysqli_fetch_array($data)){ ?>

<tr>

    <td><?= $d['nama_teknisi']; ?></td>
    <td><?= $d['kontak']; ?></td>
    <td><?= $d['spesialis']; ?></td>

</tr>

<?php } ?>

</table>