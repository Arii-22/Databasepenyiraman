<?php 
include 'koneksi.php'; 
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM jadwal WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Jadwal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5 p-4 bg-white shadow rounded">

    <h3 class="text-center mb-4">Edit Jadwal Penyiraman</h3>

    <form method="POST" action="">
        <label>Hari</label>
        <input type="text" class="form-control" name="hari" value="<?= $d['hari'] ?>"><br>

        <label>Jam Penyiraman</label>
        <input type="time" class="form-control" name="jam_penyiraman" value="<?= $d['jam_penyiraman'] ?>" step="1"><br>

        <label>Durasi (detik)</label>
        <input type="number" class="form-control" name="jumlah_penyiraman" value="<?= $d['jumlah_penyiraman'] ?>" min="1" max="3600"><br>

        <button class="btn btn-success" name="update">Update</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>

    <?php
    if(isset($_POST['update'])){
        $hari = $_POST['hari'];
        $jam = $_POST['jam_penyiraman'];
        $jumlah = $_POST['jumlah_penyiraman']; // NAMA VARIABEL DIPERBAIKI
        
        // Query UPDATE dengan variabel yang benar
        mysqli_query($koneksi, "UPDATE jadwal SET 
            hari='$hari', 
            jam_penyiraman='$jam', 
            jumlah_penyiraman='$jumlah' 
            WHERE id='$id'");
        
        echo "<script>window.location='index.php';</script>";
    }
    ?>

</div>

</body>
</html>