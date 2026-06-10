<link rel="stylesheet" href="assets/style.css">

<?php
include "koneksi.php";

if(isset($_POST['simpan'])){
    $nama = $_POST['nama_kendaraan'];
    $plat = $_POST['plat_nomor'];
    $status = $_POST['status'];
    $jadwal = $_POST['jadwal_service'];

    mysqli_query($conn, "INSERT INTO kendaraan 
    (nama_kendaraan, plat_nomor, status, jadwal_service)
    VALUES
    ('$nama','$plat','$status','$jadwal')");
    
    header("Location: kendaraan.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM kendaraan");
?>

<div style="display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;">

    <h2>🚗 Data Kendaraan</h2>

    <a href="fleet_manager/dashboard.php">

        <button type="button">
            ⬅ Kembali
        </button>

    </a>

</div>

<!-- FORM TAMBAH -->
<form method="POST">
    <input type="text" name="nama_kendaraan" placeholder="Nama Kendaraan"><br><br>
    <input type="text" name="plat_nomor" placeholder="Plat Nomor"><br><br>
    <input type="text" name="status" placeholder="Status">
    <br><br>

<input type="date"
name="jadwal_service">
<br><br>
    <button type="submit" name="simpan">Tambah</button>
</form>

<br>

<!-- TABLE -->
<table border="1">
<tr>
    <th>Nama</th>
    <th>Plat</th>
    <th>Status</th>
    <th>Jadwal Service</th>
    <th>Aksi</th>
</tr>

<?php while($d = mysqli_fetch_array($data)){ ?>
<tr>
    <td><?= $d['nama_kendaraan']; ?></td>
    <td><?= $d['plat_nomor']; ?></td>
    <td><?= $d['status']; ?></td>
    <td><?= $d['jadwal_service']; ?></td>

    <!-- INI TAMBAH ACTION -->
<td>
    <a href="edit_kendaraan.php?id=<?= $d['id']; ?>">Edit</a>

    |

    <a href="hapus_kendaraan.php?id=<?= $d['id']; ?>"
    onclick="return confirm('Yakin mau hapus?')">
    Hapus
    </a>
</td>
</tr>
<?php } ?>

</table>