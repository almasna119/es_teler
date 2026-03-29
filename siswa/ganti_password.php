<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['id_siswa'])) {
    header("Location: login_siswa.php");
    exit;
}

?>

<?php
if (isset($_POST['ganti'])) {

    $id_siswa = $_SESSION['id_siswa'];
    $password_lama = md5($_POST['password_lama']);
    $password_baru = md5($_POST['password_baru']);
    $konfirmasi = md5($_POST['konfirmasi']);

    // Cek password lama
    $cek = mysqli_query($conn, "SELECT * FROM siswa 
        WHERE id_siswa='$id_siswa' 
        AND password='$password_lama'");

    if (mysqli_num_rows($cek) == 0) {
        echo "<script>alert('Password lama salah!')</script>";
    } elseif ($password_baru != $konfirmasi) {
        echo "<script>alert('Konfirmasi password tidak cocok!')</script>";
    } else {

        mysqli_query($conn, "UPDATE siswa 
            SET password='$password_baru' 
            WHERE id_siswa='$id_siswa'");

        echo "<script>alert('Password berhasil diganti!')</script>";
        echo "<script>window.location='dashboard.php'</script>";
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ganti Password</title>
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
                <!-- <a href="dashboard.php" class="btn btn-secondary mb-3">
            ← Kembali ke Dashboard
        </a> -->
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        Ganti Password
                    </div>
                    <div class="card-body">

                        <form method="POST">

                            <div class="mb-3">
                                <label>Password Lama</label>
                                <input type="password" name="password_lama"
                                    class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Password Baru</label>
                                <input type="password" name="password_baru"
                                    class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Konfirmasi Password</label>
                                <input type="password" name="konfirmasi"
                                    class="form-control" required>
                            </div>

                            <button type="submit" name="ganti"
                                class="btn btn-success w-100">
                                Ganti Password
                            </button>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>