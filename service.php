<link rel="stylesheet" href="assets/style.css">

<?php
include "koneksi.php";

// tambah service
if(isset($_POST['simpan'])){

    $kendaraan_id = $_POST['kendaraan_id'];
    $tanggal = $_POST['tanggal_service'];
    $biaya = $_POST['biaya'];
    $teknisi = $_POST['teknisi'];
    $status = $_POST['status'];

    mysqli_query($conn, "INSERT INTO service
    (kendaraan_id, tanggal_service, biaya, teknisi, status)
    VALUES
    ('$kendaraan_id','$tanggal','$biaya','$teknisi','$status')");

    header("Location: service.php");
    exit;
}

// ambil data kendaraan
$kendaraan = mysqli_query($conn, "SELECT * FROM kendaraan");

// ambil data service
$data = mysqli_query($conn,
"SELECT service.*, kendaraan.nama_kendaraan
FROM service
JOIN kendaraan ON service.kendaraan_id = kendaraan.id");
?>

<div style="display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;">

    <h2>🔧 Data Service Kendaraan</h2>

    <a href="fleet_manager/dashboard.php">

        <button type="button">
            ⬅ Kembali
        </button>

    </a>

</div>

<!-- FORM -->
<form method="POST">

    <label>Kendaraan</label><br>

    <select name="kendaraan_id">
        <?php while($k = mysqli_fetch_array($kendaraan)){ ?>
            <option value="<?= $k['id']; ?>">
                <?= $k['nama_kendaraan']; ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    <label>Tanggal Service</label><br>
    <input type="date" name="tanggal_service"><br><br>

    <label>Biaya</label><br>
    <input type="number" name="biaya"><br><br>

    <label>Teknisi</label><br>
    <input type="text" name="teknisi"><br><br>

    <label>Status</label><br>
    <input type="text" name="status"><br><br>

    <button type="submit" name="simpan">
        Tambah Service
    </button>

</form>

<br><br>

<!-- TABLE -->
<table border="1" cellpadding="10">

<tr>
    <th>Kendaraan</th>
    <th>Tanggal</th>
    <th>Biaya</th>
    <th>Teknisi</th>
    <th>Status</th>
</tr>

<?php while($d = mysqli_fetch_array($data)){ ?>

<tr>

    <td><?= $d['nama_kendaraan']; ?></td>
    <td><?= $d['tanggal_service']; ?></td>
    <td><?= $d['biaya']; ?></td>
    <td><?= $d['teknisi']; ?></td>
    <td><?= $d['status']; ?></td>

</tr>

<?php } ?>

</table>