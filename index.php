<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Aspirasi Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        .card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="bg-light">
    <div class="container vh-100 d-flex flex-column justify-content-center">

        <!-- Judul -->
        <div class="text-center mb-5">
            <i class="bi bi-mortarboard-fill display-4 text-primary"></i>
            <h2 class="fw-bold">Sistem Aspirasi Sekolah</h2>
            <p class="text-muted">Silakan pilih jenis login</p>
        </div>

        <!--Row untuk card-->
        <div class="row justify-content-center g-4">

            <!-- card siswa -->
            <div class=" col-12 col-md-4 d-flex">
                <div class="card shadow border-0 w-100 d-flex flex-column">

                    <!--Header-->
                    <h5 class="card-header  bg-primary text-white text-center fw-bold">Login Siswa<i class="bi bi-person-fill ms-2"></i></h5>

                    <!--body-->
                    <div class="card-body text-center p-4 d-flex flex-column">
                        <p class="card-text text-muted">Masuk menggunakan NIS dan Password untuk memberikan aspirasi</p>
                        <a href="siswa/login_siswa.php" class="btn btn-primary w-100 mt-auto">Masuk sebagai Siswa <i class="bi bi-box-arrow-in-right ms-2"></i></a>
                    </div>
                </div>
            </div>

            <!-- card admin -->
            <div class="col-12 col-md-4 d-flex">
                <div class="card shadow border-0 w-100 d-flex flex-column">

                    <!--Header-->
                    <h5 class="card-header bg-dark text-white text-center fw-bold">Login Admin<i class="bi bi-shield-lock-fill ms-2"></i></h5>

                    <!--body-->
                    <div class="card-body text-center p-4 d-flex flex-column">
                        <p class="card-text text-muted">Masuk menggunakan Username dan Password <br>
                            <strong> Akses khusus admin </strong>
                        </p>
                        <a href="admin/login_admin.php" class="btn btn-dark w-100 mt-auto">Masuk sebagai Admin <i class="bi bi-box-arrow-in-right ms-2"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>