<?php
include "../config/koneksi.php";

// Cek apakah admin sudah login
if (!isset($_SESSION['admin'])) {
    // Kalau belum login, redirect ke halaman login
    header("Location: login_admin.php");
    exit;
}

// =====================
// PROSES TAMBAH DATA
// =====================
if (isset($_POST['tambah'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $password = md5($_POST['password']);

    mysqli_query($conn, "INSERT INTO siswa (nis,nama,kelas,password)
    VALUES ('$nis','$nama','$kelas','$password')");

    echo "<script>window.location='data_siswa.php'</script>";
}


// =====================
// PROSES HAPUS
// =====================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM siswa WHERE id_siswa='$id'");
    echo "<script>window.location='data_siswa.php'</script>";
}


// =====================
// PROSES EDIT
// =====================
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];

    mysqli_query($conn, "UPDATE siswa SET 
        nis='$nis',
        nama='$nama',
        kelas='$kelas'
        WHERE id_siswa='$id'
    ");

    echo "<script>window.location='data_siswa.php'</script>";
}


// =====================
// SEARCH
// =====================
$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $query = mysqli_query($conn, "SELECT * FROM siswa 
        WHERE nama LIKE '%$search%' 
        OR nis LIKE '%$search%'
        ORDER BY id_siswa DESC");
} else {
    $query = mysqli_query($conn, "SELECT * FROM siswa ORDER BY id_siswa DESC");
}
?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="d-flex">
        <!-- SIDEBAR -->
        <?php include '../includes/sidebar_admin.php'; ?>

        <!-- CONTENT -->
        <div class="p-4 w-100">
            <h4 class="mb-4">Data Siswa</h4>

            <!-- FORM TAMBAH -->
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-3">
                                <input type="text" name="nis" class="form-control" placeholder="NIS" required>
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="nama" class="form-control" placeholder="Nama Siswa" required>
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="kelas" class="form-control" placeholder="Kelas" required>
                            </div>
                            <div class="col-md-2">
                                <input type="password" name="password" class="form-control" placeholder="Password" required>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" name="tambah" class="btn btn-primary w-100">Tambah</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>


            <!-- SEARCH -->
            <form method="GET" class="mb-3">
                <div class="row">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control"
                            placeholder="Cari nama / NIS..."
                            value="<?= $search; ?>">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-success">Search</button>
                    </div>
                </div>
            </form>


            <!-- TABEL -->
            <div class="card shadow-sm">
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>NIS</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            while ($row = mysqli_fetch_assoc($query)) { ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $row['nis']; ?></td>
                                    <td><?= $row['nama']; ?></td>
                                    <td><?= $row['kelas']; ?></td>
                                    <td>
                                        <!-- Tombol Edit -->
                                        <button class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#edit<?= $row['id_siswa']; ?>">
                                            Edit
                                        </button>

                                        <!-- Tombol Hapus -->
                                        <a href="?hapus=<?= $row['id_siswa']; ?>"
                                            onclick="return confirm('Yakin hapus?')"
                                            class="btn btn-danger btn-sm">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>


                                <!-- MODAL EDIT -->
                                <div class="modal fade" id="edit<?= $row['id_siswa']; ?>">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form method="POST">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Siswa</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <input type="hidden" name="id" value="<?= $row['id_siswa']; ?>">

                                                    <div class="mb-3">
                                                        <label>NIS</label>
                                                        <input type="text" name="nis" class="form-control"
                                                            value="<?= $row['nis']; ?>" required>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label>Nama</label>
                                                        <input type="text" name="nama" class="form-control"
                                                            value="<?= $row['nama']; ?>" required>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label>Kelas</label>
                                                        <input type="text" name="kelas" class="form-control"
                                                            value="<?= $row['kelas']; ?>" required>
                                                    </div>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="submit" name="update" class="btn btn-primary">Update</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>