<?php
include "../config/koneksi.php";

// Cek apakah admin sudah login
if (!isset($_SESSION['admin'])) {
    // Kalau belum login, redirect ke halaman login
    header("Location: login_admin.php");
    exit;
}


// =====================
// TAMBAH DATA
// =====================
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_kategori'];

    mysqli_query($conn, "INSERT INTO kategori (nama_kategori)
        VALUES ('$nama')");

    echo "<script>window.location='kategori.php'</script>";
}


// =====================
// HAPUS
// =====================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM kategori 
        WHERE id_kategori='$id'");

    echo "<script>window.location='kategori.php'</script>";
}


// =====================
// UPDATE
// =====================
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama_kategori'];

    mysqli_query($conn, "UPDATE kategori 
        SET nama_kategori='$nama'
        WHERE id_kategori='$id'");

    echo "<script>window.location='kategori.php'</script>";
}


// =====================
// SEARCH
// =====================
$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM kategori 
         WHERE nama_kategori LIKE '%$search%'
         ORDER BY id_kategori DESC"
    );
} else {
    $query = mysqli_query(
        $conn,
        "SELECT * FROM kategori 
         ORDER BY id_kategori DESC"
    );
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="d-flex">

    
<!--SIDEBAR-->
    <?php include '../includes/sidebar_admin.php'; ?>

<!--COntent-->
<div class="p-4 w-100">


        <h4 class="mb-4">Data Kategori</h4>

        <!-- FORM TAMBAH -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-8">
                            <input type="text" name="nama_kategori"
                                class="form-control"
                                placeholder="Nama Kategori"
                                required>
                        </div>
                        <div class="col-md-4">
                            <button type="submit"
                                name="tambah"
                                class="btn btn-primary w-100">
                                Tambah
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>


        <!-- SEARCH -->
        <form method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-4">
                    <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari kategori..."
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
                            <th width="50">No</th>
                            <th>Nama Kategori</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        while ($row = mysqli_fetch_assoc($query)) { ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $row['nama_kategori']; ?></td>
                                <td>

                                    <!-- EDIT -->
                                    <button class="btn btn-warning btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#edit<?= $row['id_kategori']; ?>">
                                        Edit
                                    </button>

                                    <!-- HAPUS -->
                                    <a href="?hapus=<?= $row['id_kategori']; ?>"
                                        onclick="return confirm('Yakin hapus kategori ini?')"
                                        class="btn btn-danger btn-sm">
                                        Hapus
                                    </a>

                                </td>
                            </tr>


                            <!-- MODAL EDIT -->
                            <div class="modal fade"
                                id="edit<?= $row['id_kategori']; ?>">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST">

                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Kategori</h5>
                                                <button type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">

                                                <input type="hidden"
                                                    name="id"
                                                    value="<?= $row['id_kategori']; ?>">

                                                <div class="mb-3">
                                                    <label>Nama Kategori</label>
                                                    <input type="text"
                                                        name="nama_kategori"
                                                        class="form-control"
                                                        value="<?= $row['nama_kategori']; ?>"
                                                        required>
                                                </div>

                                            </div>

                                            <div class="modal-footer">
                                                <button type="submit"
                                                    name="update"
                                                    class="btn btn-primary">
                                                    Update
                                                </button>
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