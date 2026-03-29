<div class="col-md-3 col-lg-2 p-0 sidebar shadow-sm">
    <div class="d-flex flex-column p-3">
        <h6 class="text-muted px-3 mb-3 mt-2 text-uppercase small fw-bold">Menu Utama</h6>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="dashboard.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="data_siswa.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'data_siswa.php' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> Data Siswa
                </a>
            </li>
            <li>
                <a href="kategori.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'kategori.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tags"></i> Kategori
                </a>
            </li>
            <li>
                <a href="data_aspirasi.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'data_aspirasi.php' ? 'active' : ''; ?>">
                    <i class="fas fa-envelope-open-text"></i> Data Aspirasi
                </a>
            </li>
            <hr>
            <li>
                <a href="laporan.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'laporan.php' ? 'active' : ''; ?>">
                    <i class="fas fa-file-pdf"></i> Laporan
                </a>
            </li>
        </ul>
    </div>
</div>
