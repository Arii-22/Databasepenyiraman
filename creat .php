<?php
// Koneksi database
$koneksi = new mysqli("localhost", "root", "", "penyiraman_db");

// Proses CREATE
if (isset($_POST['tambah'])) {
    $hari   = $_POST['hari'];
    $jam    = $_POST['jam_penyiraman'];
    $jumlah = $_POST['jumlah_penyiraman'];

    // PERBAIKAN: variabel yang benar
    $query = "INSERT INTO jadwal (hari, jam_penyiraman, jumlah_penyiraman) 
              VALUES ('$hari', '$jam', '$jumlah')";

    if ($koneksi->query($query)) {
        echo "<script>alert('Data berhasil ditambahkan');</script>";
        echo "<meta http-equiv='refresh' content='0; url=index.php'>";
    } else {
        echo "Gagal: " . $koneksi->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Jadwal Penyiraman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        .container {
            max-width: 600px;
        }
        .card {
            border-radius: 10px;
        }
    </style>
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card p-4 shadow">
            <h3 class="mb-4 text-center">➕ Tambah Jadwal Penyiraman</h3>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold">Hari</label>
                    <select name="hari" class="form-select" required>
                        <option value="" selected disabled>Pilih Hari</option>
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                        <option value="Sabtu">Sabtu</option>
                        <option value="Minggu">Minggu</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Waktu Penyiraman</label>
                    <input type="time" name="jam_penyiraman" class="form-control" step="1" required>
                    <div class="form-text">Format: Jam:Menit:Detik</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Durasi (detik)</label>
                    <input type="number" name="jumlah_penyiraman" class="form-control" 
                           min="1" max="3600" placeholder="Contoh: 300" required>
                    <div class="form-text">300 detik = 5 menit</div>
                </div>

                <button type="submit" name="tambah" class="btn btn-primary w-100 py-2">Simpan</button>
                <a href="index.php" class="btn btn-secondary w-100 mt-2">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>