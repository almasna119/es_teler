<?php
session_start();
include "../config/koneksi.php";

// cek login
if (!isset($_SESSION['id_siswa'])) {
    header("Location: login_siswa.php");
    exit;
}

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

            <h4 class="mb-3">Dashboard</h4>
            <p>Selamat datang, <b><?= $_SESSION['nama']; ?></b></p>

            <?php
            $id_siswa = $_SESSION['id_siswa'] ?? 0;

            $total = mysqli_fetch_assoc(mysqli_query(
                $conn,
                "SELECT COUNT(*) as total FROM aspirasi WHERE id_siswa='$id_siswa'"
            ))['total'];
            ?>

            <div class="card shadow-sm mt-3" style="max-width: 300px;">
                <div class="card-body text-center">
                    <h5>Total Aspirasi</h5>
                    <h3><?= $total; ?></h3>
                </div>
            </div>

            </main>
        </div>

    </div>        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>