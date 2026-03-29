<?php
session_start();
include "../config/koneksi.php";

// Cek login
if (!isset($_SESSION['id_siswa'])) {
    header("Location: login_siswa.php");
    exit;
}

$id_siswa = $_SESSION['id_siswa'];

// ambil data aspirasi siswa
$query = mysqli_query(
    $conn,
    "SELECT a.*, k.nama_kategori
    FROM aspirasi a
    JOIN kategori k ON a.id_kategori = k.id_kategori
    WHERE a.id_siswa = '$id_siswa'
    ORDER BY a.id_aspirasi DESC"
);

$total = mysqli_num_rows($query);
?>




<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Aspirasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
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
                <h2 class="text-primary fw-bold mb-4">
                    Daftar Umpan Balik
                    <span class="badge bg-dark float-end"><?= $total ?>Aspirasi</span>
                </h2>
<!-- <a href="dashboard.php" class="btn btn-secondary mb-3">
            ← Kembali ke Dashboard
        </a> -->
                <?php while ($row = mysqli_fetch_assoc($query)) { ?>

                    <div class="card shadow-sm mb-4 border-0">
                        <div class="card-body">


                            <!-- Header -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold m-0">
                                    Kategori: <?= $row['nama_kategori']; ?>
                                </h6>

                                <?php
                                if ($row['status'] == "Menunggu") {
                                    echo '<span class="badge bg-warning text-dark">Menunggu</span>';
                                } elseif ($row['status'] == "Proses") {
                                    echo '<span class="badge bg-primary">Proses</span>';
                                } else {
                                    echo '<span class="badge bg-success">selesai</span>';
                                }
                                ?>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <small class="text-muted">NIS Siswa</small>
                                    <div><?= $_SESSION['nis'] ?></div>
                                </div>

                                <div class="col-md-6">
                                    <small class="text-muted">Lokasi Kejadian</small>
                                    <div><?= $row['lokasi']; ?></div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <small class="text-muted">Laporan/Aspirasi</small>
                                <div class="fw-semibold">
                                    "<?= $row['isi_laporan'] ?>"
                                </div>
                            </div>
                        </div>

                        <div class="p-3 bg-light border-start border-4 border-primary rounded">
                            <strong class="text-primary">Respon Admin: </strong>
                            <div class="fw-semibold">
                                <?= $row['feedback'] ? $row['feedback'] : 'Belum ada respon dari admin.'; ?>
                            </div>
                        </div>
                    </div>

                <?php } ?>

                <?php if ($total == 0) { ?>
                    <div class="alert alert-info">
                        Belum ada aspirasi yang dikirim
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>