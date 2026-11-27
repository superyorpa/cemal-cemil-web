<aside class="admin-sidebar">
    <a class="brand-admin" href="<?= $baseUrl; ?>/admin/dashboard/index.php">
        <img src="<?= $baseUrl; ?>/assets/img/logo-web.png" alt="Cemal Cemil">
        <span>Cemal Cemil<br>ala Teh Lilis</span>
    </a>
    <nav class="admin-nav">
        <a class="<?= $activeMenu === 'dashboard' ? 'active' : ''; ?>" href="<?= $baseUrl; ?>/admin/dashboard/index.php">
            <!-- <i class="nav-icon nav-icon-dashboard"></i> -->
            <svg class="nav-svg" width="30" height="25" viewBox="0 0 30 25" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 10.7143H12.8571V0H0V10.7143ZM4.28571 3.57143H8.57143V7.14286H4.28571V3.57143ZM17.1429 0V10.7143H30V0H17.1429ZM25.7143 7.14286H21.4286V3.57143H25.7143V7.14286ZM0 25H12.8571V14.2857H0V25ZM4.28571 17.8571H8.57143V21.4286H4.28571V17.8571ZM27.8571 14.2857H30V21.4286H23.5714V19.6429H21.4286V25H17.1429V14.2857H23.5714V16.0714H27.8571V14.2857ZM27.8571 23.2143H30V25H27.8571V23.2143ZM23.5714 23.2143H25.7143V25H23.5714V23.2143Z" fill="white"/>
            </svg>

            <span>Dashboard</span>
        </a>
        <a class="<?= $activeMenu === 'pesanan' ? 'active' : ''; ?>" href="<?= $baseUrl; ?>/admin/pesanan/index.php">
            <!-- <i class="nav-icon nav-icon-order"></i> -->
            <svg width="30" height="25" viewBox="0 0 30 25" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M2.25 0C1.00922 0 0 1.05127 0 2.34375V5.46875C0 5.90039 0.335625 6.25 0.75 6.25H4.5V2.34375C4.5 1.05127 3.49078 0 2.25 0ZM12 20.145V17.1875H25.5V4.6875C25.5 2.10254 23.4816 0 21 0H5.23078C5.70656 0.654785 6 1.46094 6 2.34375V20.3125C6 22.2104 7.62422 23.7134 9.50391 23.3945C10.9791 23.1445 12 21.7021 12 20.145ZM13.5 18.75V20.3125C13.5 22.897 11.4816 25 9 25H24.75C27.6497 25 30 22.5518 30 19.5312C30 19.0996 29.6644 18.75 29.25 18.75H13.5Z" fill="white"/>
            </svg>

            <span>Pesanan</span>
        </a>
        <a class="<?= $activeMenu === 'produk' ? 'active' : ''; ?>" href="<?= $baseUrl; ?>/admin/produk/index.php">
            <!-- <i class="nav-icon nav-icon-product"></i> -->
             <svg width="30" height="25" viewBox="0 0 30 25" fill="none" xmlns="http://www.w3.org/2000/svg">
             <path d="M29.1667 14.0625H25V18.75L23.3333 17.71L21.6667 18.75V14.0625H17.5C17.0417 14.0625 16.6667 14.4141 16.6667 14.8438V24.2188C16.6667 24.6484 17.0417 25 17.5 25H29.1667C29.625 25 30 24.6484 30 24.2188V14.8438C30 14.4141 29.625 14.0625 29.1667 14.0625ZM9.16667 10.9375H20.8333C21.2917 10.9375 21.6667 10.5859 21.6667 10.1562V0.78125C21.6667 0.351562 21.2917 0 20.8333 0H16.6667V4.6875L15 3.64746L13.3333 4.6875V0H9.16667C8.70833 0 8.33333 0.351562 8.33333 0.78125V10.1562C8.33333 10.5859 8.70833 10.9375 9.16667 10.9375ZM12.5 14.0625H8.33333V18.75L6.66667 17.71L5 18.75V14.0625H0.833333C0.375 14.0625 0 14.4141 0 14.8438V24.2188C0 24.6484 0.375 25 0.833333 25H12.5C12.9583 25 13.3333 24.6484 13.3333 24.2188V14.8438C13.3333 14.4141 12.9583 14.0625 12.5 14.0625Z" fill="white"/>
             </svg>

            <span>Produk</span>
        </a>
        <div class="nav-report <?= in_array($activeMenu, ['pemasukan', 'pengeluaran'], true) ? 'open' : ''; ?>">
            <button class="nav-report-toggle <?= in_array($activeMenu, ['pemasukan', 'pengeluaran'], true) ? 'active' : ''; ?>" type="button" data-report-toggle aria-expanded="<?= in_array($activeMenu, ['pemasukan', 'pengeluaran'], true) ? 'true' : 'false'; ?>">
                <!-- <i class="nav-icon nav-icon-report"></i> -->
                 <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                 <path d="M21.875 3.125H16.6667C16.6667 1.40137 14.7982 0 12.5 0C10.2018 0 8.33333 1.40137 8.33333 3.125H3.125C1.39974 3.125 0 4.1748 0 5.46875V22.6562C0 23.9502 1.39974 25 3.125 25H21.875C23.6003 25 25 23.9502 25 22.6562V5.46875C25 4.1748 23.6003 3.125 21.875 3.125ZM6.25 20.7031C5.38411 20.7031 4.6875 20.1807 4.6875 19.5312C4.6875 18.8818 5.38411 18.3594 6.25 18.3594C7.11589 18.3594 7.8125 18.8818 7.8125 19.5312C7.8125 20.1807 7.11589 20.7031 6.25 20.7031ZM6.25 16.0156C5.38411 16.0156 4.6875 15.4932 4.6875 14.8438C4.6875 14.1943 5.38411 13.6719 6.25 13.6719C7.11589 13.6719 7.8125 14.1943 7.8125 14.8438C7.8125 15.4932 7.11589 16.0156 6.25 16.0156ZM6.25 11.3281C5.38411 11.3281 4.6875 10.8057 4.6875 10.1562C4.6875 9.50684 5.38411 8.98438 6.25 8.98438C7.11589 8.98438 7.8125 9.50684 7.8125 10.1562C7.8125 10.8057 7.11589 11.3281 6.25 11.3281ZM12.5 1.95312C13.3659 1.95312 14.0625 2.47559 14.0625 3.125C14.0625 3.77441 13.3659 4.29688 12.5 4.29688C11.6341 4.29688 10.9375 3.77441 10.9375 3.125C10.9375 2.47559 11.6341 1.95312 12.5 1.95312ZM20.8333 19.9219C20.8333 20.1367 20.599 20.3125 20.3125 20.3125H10.9375C10.651 20.3125 10.4167 20.1367 10.4167 19.9219V19.1406C10.4167 18.9258 10.651 18.75 10.9375 18.75H20.3125C20.599 18.75 20.8333 18.9258 20.8333 19.1406V19.9219ZM20.8333 15.2344C20.8333 15.4492 20.599 15.625 20.3125 15.625H10.9375C10.651 15.625 10.4167 15.4492 10.4167 15.2344V14.4531C10.4167 14.2383 10.651 14.0625 10.9375 14.0625H20.3125C20.599 14.0625 20.8333 14.2383 20.8333 14.4531V15.2344ZM20.8333 10.5469C20.8333 10.7617 20.599 10.9375 20.3125 10.9375H10.9375C10.651 10.9375 10.4167 10.7617 10.4167 10.5469V9.76562C10.4167 9.55078 10.651 9.375 10.9375 9.375H20.3125C20.599 9.375 20.8333 9.55078 20.8333 9.76562V10.5469Z" fill="white"/>
                 </svg>

                <span>Laporan</span>
                <span class="report-caret" aria-hidden="true">▾</span>
            </button>
            <div class="nav-submenu">
                <a class="<?= $activeMenu === 'pengeluaran' ? 'active-sub' : ''; ?>" href="<?= $baseUrl; ?>/admin/keuangan/pengeluaran.php">Pengeluaran</a>
                <a class="<?= $activeMenu === 'pemasukan' ? 'active-sub' : ''; ?>" href="<?= $baseUrl; ?>/admin/keuangan/pemasukan.php">Pemasukan</a>
            </div>
        </div>
        <a class="<?= $activeMenu === 'ulasan' ? 'active' : ''; ?>" href="<?= $baseUrl; ?>/admin/ulasan/index.php">
            <svg width="30" height="25" viewBox="0 0 30 25" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M4 2C1.8 2 0 3.8 0 6V14C0 16.2 1.8 18 4 18H7V23L13 18H26C28.2 18 30 16.2 30 14V6C30 3.8 28.2 2 26 2H4ZM6 7H24V9H6V7ZM6 12H18V14H6V12Z" fill="white"/>
            </svg>
            <span>Ulasan</span>
        </a>
    </nav>
<<<<<<< HEAD
    <a class="logout-link" href="<?= $baseUrl; ?>/admin/logout.php">
=======
    <a class="logout-link" href="<?= $baseUrl; ?>/admin/logout.php" onclick="return confirm('Yakin ingin logout dari admin?');">
>>>>>>> f18eba0710c230737a1cba98498b6213b83e4f8e
        <i class="nav-icon nav-icon-logout"></i>
        <span>Logout</span>
    </a>
</aside>
