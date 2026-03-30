<?php
include "../config/koneksi.php";

// Cek apakah admin sudah login
if (!isset($_SESSION['admin'])) {
    // Kalau belum login, redirect ke halaman login
    header("Location: login_admin.php");
    exit;
}

// =====================
// TAMBAH ASPIRASI
// =====================
if (isset($_POST['tambah'])) {
    $id_siswa = $_POST['id_siswa'];
    $id_kategori = $_POST['id_kategori'];
    $isi = $_POST['isi'];
    $created_at = date('Y-m-d');
    $status = "Menunggu";

    mysqli_query($conn, "INSERT INTO aspirasi
        (id_siswa,id_kategori,isi_laporan,created_at,status)
        VALUES
        ('$id_siswa','$id_kategori','$isi','$created_at','$status')
    ");

    echo "<script>window.location='data_aspirasi.php'</script>";
}


// =====================
// HAPUS
// =====================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM aspirasi
        WHERE id_aspirasi='$id'");

    echo "<script>window.location='data_aspirasi.php'</script>";
}


// =====================
// UPDATE STATUS
// =====================
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    $feedback = $_POST['feedback'];

    mysqli_query($conn, "UPDATE aspirasi
        SET status='$status',
            feedback='$feedback'
        WHERE id_aspirasi='$id'");

    echo "<script>window.location='data_aspirasi.php'</script>";
}


// =====================
// SEARCH
// =====================
// =====================
// FILTER & SEARCH
// =====================

$search   = $_GET['search'] ?? '';
$tanggal  = $_GET['tanggal'] ?? '';
$bulan    = $_GET['bulan'] ?? '';

$where = "WHERE 1=1";

// SEARCH
if ($search != '') {
    $where .= " AND (
        s.nama LIKE '%$search%' OR
        s.kelas LIKE '%$search%' OR
        k.nama_kategori LIKE '%$search%' OR
        a.status LIKE '%$search%'
    )";
}

// FILTER TANGGAL (AMAN UNTUK DATETIME)
if ($tanggal != '') {
    $where .= " AND DATE(a.created_at) = '$tanggal'";
}

// FILTER BULAN
if ($bulan != '') {
    $where .= " AND DATE_FORMAT(a.created_at, '%Y-%m') = '$bulan'";
}

// QUERY UTAMA
$query = mysqli_query($conn, "
    SELECT a.*, s.nama, s.kelas, k.nama_kategori
    FROM aspirasi a
    JOIN siswa s ON a.id_siswa = s.id_siswa
    JOIN kategori k ON a.id_kategori = k.id_kategori
    $where
    ORDER BY a.id_aspirasi DESC
");

// Dropdown Data
$siswa = mysqli_query($conn, "SELECT * FROM siswa");
$kategori = mysqli_query($conn, "SELECT * FROM kategori");
$kategori = mysqli_query($conn, "SELECT * FROM kategori");
?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Aspirasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="d-flex">
        <!-- SIDEBAR -->
        <?php include '../includes/sidebar_admin.php'; ?>

        <!-- CONTENT -->
        <div class="p-4 w-100">
            <h4 class="mb-4">Data Aspirasi</h4>

            <!-- FORM TAMBAH
    <div class="card mb-4 shadow-sm">
        <div class="card-body">

            <form method="POST">
                <div class="row">
                </div>
            </form>

        </div>
    </div> -->

            <!-- FILTER -->
            <form method="GET" class="mb-3">
                <div class="row g-2">

                    <!-- Search Text -->
                    <div class="col-md-3">
                        <input type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari siswa/kategori/status..."
                            value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
                    </div>

                    <!-- Filter Tanggal -->
                    <div class="col-md-3">
                        <input type="date"
                            name="tanggal"
                            class="form-control"
                            value="<?= isset($_GET['tanggal']) ? $_GET['tanggal'] : '' ?>">
                    </div>

                    <!-- Filter Bulan -->
                    <div class="col-md-2">
                        <input type="month"
                            name="bulan"
                            class="form-control"
                            value="<?= isset($_GET['bulan']) ? $_GET['bulan'] : '' ?>">
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-success w-100">Filter</button>
                    </div>

                    <div class="col-md-2">
                        <a href="data_aspirasi.php" class="btn btn-secondary w-100">Reset</a>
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
                                <th>Tanggal</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th>Isi Aspirasi</th>
                                <th>Status</th>
                                <th>Feedback</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php $no = 1;
                            while ($row = mysqli_fetch_assoc($query)) { ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $row['created_at']; ?></td>
                                    <td><?= $row['nama']; ?></td>
                                    <td><?= $row['kelas']; ?></td>
                                    <td><?= $row['nama_kategori']; ?></td>
                                    <td><?= $row['lokasi'] ?></td>
                                    <td><?= $row['isi_laporan']; ?></td>
                                    <td>
                                        <?php if ($row['status'] == "Menunggu") { ?>
                                            <span class="badge bg-warning">Menunggu</span>
                                        <?php } elseif ($row['status'] == "Proses") { ?>
                                            <span class="badge bg-primary">Proses</span>
                                        <?php } else { ?>
                                            <span class="badge bg-success">Selesai</span>
                                        <?php } ?>
                                    </td>
                                    <td><?= $row['feedback']; ?></td>
                                    <td>

                                        <!-- Edit Status -->
                                        <button class="btn btn-info btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#edit<?= $row['id_aspirasi']; ?>">
                                            Update Status
                                        </button>

                                        <a href="?hapus=<?= $row['id_aspirasi']; ?>"
                                            onclick="return confirm('Yakin hapus?')"
                                            class="btn btn-danger btn-sm">
                                            Hapus
                                        </a>

                                    </td>
                                </tr>


                                <!-- MODAL UPDATE STATUS -->
                                <div class="modal fade" id="edit<?= $row['id_aspirasi']; ?>">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form method="POST">

                                                <div class="modal-header">
                                                    <h5 class="modal-title">Update Status</h5>
                                                    <button type="button"
                                                        class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">

                                                    <input type="hidden"
                                                        name="id"
                                                        value="<?= $row['id_aspirasi']; ?>">

                                                    <label>Status</label>
                                                    <select name="status" class="form-select mb-3">

                                                        <option value="Menunggu"
                                                            <?= $row['status'] == "Menunggu" ? "selected" : ""; ?>>
                                                            Menunggu
                                                        </option>

                                                        <option value="Proses"
                                                            <?= $row['status'] == "Proses" ? "selected" : ""; ?>>
                                                            Proses
                                                        </option>

                                                        <option value="Selesai"
                                                            <?= $row['status'] == "Selesai" ? "selected" : ""; ?>>
                                                            Selesai
                                                        </option>

                                                    </select>

                                                    <label>Feedback</label>
                                                    <textarea name="feedback"
                                                        class="form-control"
                                                        rows="3"
                                                        placeholder="Tulis feedback untuk siswa..."><?= $row['feedback']; ?></textarea>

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