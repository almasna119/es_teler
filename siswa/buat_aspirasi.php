<?php
session_start();
include "../config/koneksi.php";

// cek login
if (!isset($_SESSION['id_siswa'])) {
    header("Location: login_siswa.php");
    exit;
}

if (isset($_POST['btn_simpan'])) {

    $id_siswa   = $_SESSION['id_siswa']; // ambil dari session
    $id_kategori = $_POST['id_kategori'];
    $lokasi      = $_POST['lokasi'];
    $isi         = $_POST['isi'];

    $query = "INSERT INTO aspirasi
              (id_siswa, id_kategori, lokasi, isi_laporan, status, feedback)
              VALUES
              ('$id_siswa', '$id_kategori', '$lokasi', '$isi', 'Menunggu', 'Belum ada feedback')";

    $simpan = mysqli_query($conn, $query);

    if ($simpan) {
        echo "<script>
                alert('Aspirasi berhasil dikirim!');
                window.location='riwayat.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menyimpan!');
              </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Aspirasi Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container-fluid">
        <div class="row">

            <!--SIDEBAR-->
            <?php include '../includes/sidebar_siswa.php'; ?>

            <!--COntent-->
            <div class="col-md-9 col-lg-10 p-4">

                <button class="btn btn-dark d-md-none mb-3"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#sidebarMenu">
                    ☰ Menu
                </button>
                <!-- <a href="dashboard.php" class="btn btn-secondary mb-3">
                ← Kembali ke Dashboard
            </a> -->
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Form Input Pengaduan Sarana</h4>
                    </div>
                    <div class="card-body">
                        <form action="" method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">NIS</label>
                                <input type="text"
                                    class="form-control"
                                    value="<?= $_SESSION['nis']; ?> - <?= $_SESSION['nama']; ?>"
                                    readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Kategori</label>
                                <select name="id_kategori" class="form-select" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php
                                    $kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
                                    while ($k = mysqli_fetch_assoc($kategori)) {
                                        echo "<option value='$k[id_kategori]'>$k[nama_kategori]</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Lokasi Kejadian</label>
                                <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Gedung B, Ruang 10" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Keterangan / Detail Laporan</label>
                                <textarea name="isi" class="form-control" rows="4" placeholder="Jelaskan detail kerusakan atau keluhan..." required></textarea>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="btn_simpan" class="btn btn-primary">
                                    Simpan Pengaduan
                                </button>
                                <button type="reset" class="btn btn-secondary">
                                    Reset Form
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>  
    </div> 
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>