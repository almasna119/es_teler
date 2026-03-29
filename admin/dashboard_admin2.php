<?php
include "../config/koneksi.php";


?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <h4 class="mb-4">Dashboard Admin</h4>

                <div class="row">

                    <!-- Data Siswa -->
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body text-center">

                                <h5 class="fw-bold">Data Siswa</h5>
                                <p class="text-muted">Tambah siswa disini</p>
                                <a href="data_siswa.php" class="btn btn-primary">
                                    Buka
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Kategori -->
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body text-center">

                                <h5 class="fw-bold">Kategori</h5>
                                <p class="text-muted">List Kategori input aspirasi</p>
                                <a href="kategori.php" class="btn btn-success">
                                    Lihat
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Data Aspirasi -->
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body text-center">

                                <h5 class="fw-bold">Data Aspirasi</h5>
                                <p class="text-muted">Cek Aspirasi dan berikan feedback anda</p>
                                <a href="data_aspirasi.php" class="btn btn-warning">
                                    Lihat
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Laporan -->
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body text-center">

                                <h5 class="fw-bold">Logout</h5>
                                <p class="text-muted">Keluar dari sistem</p>
                                <a href="logout_admin.php" class="btn btn-danger">
                                    Logout
                                </a>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>
