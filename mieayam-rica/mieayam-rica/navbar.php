<nav class="navbar navbar-expand-lg navbar-dark warna1">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo01" aria-controls="navbarTogglerDemo01" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarTogglerDemo01">
            
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item me-4">
                    <a class="nav-link text-white" href="index.php">Home</a>
                </li>
                <li class="nav-item me-4">
                    <a class="nav-link text-white" href="produk.php">Produk</a>
                </li>
                
                <?php
                // Tampilkan Riwayat Pesanan hanya jika user sudah login
                if (isset($_SESSION['user_id'])):
                ?>
                    <li class="nav-item me-4">
                        <a class="nav-link text-white" href="riwayat-pesanan.php">Riwayat Pesanan</a>
                    </li>
                <?php endif; ?>
                
                <li class="nav-item me-4">
                    <a class="nav-link text-white" href="tentang-kami.php">Tentang Kami</a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                            <?php echo $_SESSION['nama']; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="login-choice.php">Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>