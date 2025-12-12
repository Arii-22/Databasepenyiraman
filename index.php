<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Jadwal Penyiraman</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5 p-4 bg-white shadow rounded">

    <h3 class="text-center mb-4">Jadwal Penyiraman</h3>

    <!-- Form Tambah -->
    <form method="POST" action="">
        <div class="row">

            <div class="col-md-4">
                <label>Hari</label>
                <input type="text" class="form-control" name="hari" required>
            </div>

            <div class="col-md-4">
                <label>Jam Penyiraman</label>
                <input type="time" class="form-control" name="jam_penyiraman" required>
            </div>

            <div class="col-md-3">
                <label>Jumlah Penyiraman</label>
                <input type="number" class="form-control" name="jumlah_penyiraman" required> <!-- Ubah jadi lowercase -->
            </div>

            <div class="col-md-1 d-flex align-items-end">
                <button class="btn btn-primary w-100" name="tambah">Tambah</button>
            </div>

        </div>
    </form>

    <hr>

    <!-- Tambah Data PHP -->
    <?php
    if(isset($_POST['tambah'])){
        $hari = $_POST['hari'];
        $jam = $_POST['jam_penyiraman'];
        $banyak = $_POST['jumlah_penyiraman']; // Ubah jadi lowercase

        // Perbaikan query INSERT - gunakan variabel yang benar
        $query = "INSERT INTO jadwal (hari, jam_penyiraman, jumlah_penyiraman) VALUES ('$hari', '$jam', '$banyak')";
        
        if(mysqli_query($koneksi, $query)){
            echo "<script>window.location='index.php';</script>";
        } else {
            echo "<div class='alert alert-danger'>Error: " . mysqli_error($koneksi) . "</div>";
        }
    }
    ?>

    <!-- Tabel Data -->
    <table class="table table-bordered mt-3 text-center">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Hari</th>
                <th>Jam Penyiraman</th>
                <th>Jumlah Penyiraman</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $no = 1;
            $data = mysqli_query($koneksi, "SELECT * FROM jadwal");
            if(mysqli_num_rows($data) > 0){
                while($d = mysqli_fetch_array($data)){
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($d['hari']) ?></td>
                <td><?= htmlspecialchars($d['jam_penyiraman']) ?></td>
                <td><?= htmlspecialchars($d['jumlah_penyiraman']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a onclick="return confirm('Yakin hapus?')" 
                       href="hapus.php?id=<?= $d['id'] ?>" 
                       class="btn btn-danger btn-sm">
                       Hapus
                    </a>
                </td>
            </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='5'>Tidak ada data</td></tr>";
            }
            ?>
        </tbody>
    </table>

</div>

</body>
</html>