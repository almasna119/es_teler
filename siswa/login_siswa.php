<?php
session_start();
include "../config/koneksi.php";

if (isset($_POST['login'])) {
    $nis = mysqli_real_escape_string($conn, $_POST['nis']);
    $password = md5($_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM siswa WHERE nis='$nis' AND password='$password'");

    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['id_siswa'] = $data['id_siswa'];
        $_SESSION['nis'] = $data['nis'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['kelas'] = $data['kelas'];

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "NIS atau Password salah!";
    }
}
?>
<!--siswa : NIS : 112 pw : 123, NIS 113 pw : 112-->

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <div class="container vh-100 d-flex align-items-center justify-content-center">
        <div class="col-md-4">
            <div class="card shadow border-0">
                <div class="card-body p-4">
                    <h4 class="text-center mb-4">Login Siswa</h4>
                    <form method="post">
                        <?php if (isset($error)) : ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>
                        <div class="mb-3">
                            <label class="form-label">NIS</label>
                            <input type="text" name="nis" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100" name="login">Login</button>
                    </form>

                    <div class="text-center mt-4">
                        <a href="../index.php">
                            <i class="bi bi-arrow-left"></i> Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>