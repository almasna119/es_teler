    <div class="col-md-3 col-lg-2 bg-dark text-white p-3 collapse d-md-block" id="sidebarMenu" style="min-height:100vh;">
        <h5>Menu Siswa</h5>
        <ul class="nav nav-pills flex-column mb-auto gap-2">
            <li class="nav-item">
                <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                    Dashboard
                </a>
            </li>
            <li>
                <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'buat_aspirasi.php' ? 'active' : ''; ?>" href="buat_aspirasi.php">Input Aspirasi</a>
            </li>
            <li>
                <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'riwayat.php' ? 'active' : '' ?>" href="riwayat.php">Riwayat Aspirasi</a>
            </li>
             <li>
                <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'ganti_password.php' ? 'active' : '' ?>" href="ganti_password.php">Ganti Password</a>
            </li>
            <li>
                <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'logout.php' ? 'active' : '' ?>" href="logout.php">Logout</a>
            </li>
        </ul>
    </div>