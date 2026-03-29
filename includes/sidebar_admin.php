    <div class="bg-dark text-white p-3" style="width: 220px; min-height: 100vh;">
        <h5>Menu</h5>
        <ul class="nav nav-pills flex-column mb-auto gap-2">
            <li class="nav-item">
                <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                    Dashboard
                </a>
            </li>
            <li>
                <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'kategori.php' ? 'active' : ''; ?>" href="kategori.php">Data Kategori</a>
            </li>
            <li>
                <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'data_siswa.php' ? 'active' : '' ?>" href="data_siswa.php">Data Siswa</a>
            </li>
            <li>
                <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'data_aspirasi.php'  ? 'active' : '' ?>" href="data_aspirasi.php">Data Aspirasi</a>
            </li>
            <li>
                <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'logout.php' ? 'active' : '' ?>" href="logout.php">Logout</a>
            </li>
        </ul>
    </div>