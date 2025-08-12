<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">


    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('dashboard'); ?>">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-book-open"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Perpustakaan <sup>Digital</sup></div>
    </a>


    <!-- Divider -->
    <hr class="sidebar-divider my-0">


    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="<?= base_url('dashboard'); ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>


    <!-- Divider -->
    <hr class="sidebar-divider">


    <!-- Heading -->
    <div class="sidebar-heading">
        Master Data
    </div>


    <!-- Nav Item - Anggota -->
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('user/anggota'); ?>">
            <i class="fas fa-fw fa-users"></i>
            <span>Data Anggota</span>
        </a>
    </li>


    <!-- Nav Item - Buku -->
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('buku'); ?>">
            <i class="fas fa-fw fa-book"></i>
            <span>Data Buku</span>
        </a>
    </li>


    <!-- Nav Item - Kategori -->
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('kategori'); ?>">
            <i class="fas fa-fw fa-tags"></i>
            <span>Kategori Buku</span>
        </a>
    </li>


    <!-- Divider -->
    <hr class="sidebar-divider">


    <!-- Heading -->
    <div class="sidebar-heading">
        Transaksi
    </div>


    <!-- Nav Item - Peminjaman -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePeminjaman"
            aria-expanded="true" aria-controls="collapsePeminjaman">
            <i class="fas fa-fw fa-handshake"></i>
            <span>Peminjaman</span>
        </a>
        <div id="collapsePeminjaman" class="collapse" aria-labelledby="headingPeminjaman" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Menu Peminjaman:</h6>
                <a class="collapse-item" href="<?= base_url('peminjaman/tambah'); ?>">Pinjam Buku</a>
                <a class="collapse-item" href="<?= base_url('peminjaman'); ?>">Data Peminjaman</a>
                <a class="collapse-item" href="<?= base_url('pengembalian'); ?>">Pengembalian</a>
            </div>
        </div>
    </li>


    <!-- Nav Item - Booking -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBooking"
            aria-expanded="true" aria-controls="collapseBooking">
            <i class="fas fa-fw fa-calendar-check"></i>
            <span>Booking</span>
        </a>
        <div id="collapseBooking" class="collapse" aria-labelledby="headingBooking" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Menu Booking:</h6>
                <a class="collapse-item" href="<?= base_url('booking/tambah'); ?>">Booking Buku</a>
                <a class="collapse-item" href="<?= base_url('booking'); ?>">Data Booking</a>
            </div>
        </div>
    </li>


    <!-- Divider -->
    <hr class="sidebar-divider">


    <!-- Heading -->
    <div class="sidebar-heading">
        Laporan
    </div>


    <!-- Nav Item - Laporan -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLaporan"
            aria-expanded="true" aria-controls="collapseLaporan">
            <i class="fas fa-fw fa-chart-area"></i>
            <span>Laporan</span>
        </a>
        <div id="collapseLaporan" class="collapse" aria-labelledby="headingLaporan" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Jenis Laporan:</h6>
                <a class="collapse-item" href="<?= base_url('laporan/anggota'); ?>">Laporan Anggota</a>
                <a class="collapse-item" href="<?= base_url('laporan/buku'); ?>">Laporan Buku</a>
                <a class="collapse-item" href="<?= base_url('laporan/peminjaman'); ?>">Laporan Peminjaman</a>
            </div>
        </div>
    </li>


    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">


    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>


    <!-- Sidebar Message -->
    <div class="sidebar-card d-none d-lg-flex">
        <img class="sidebar-card-illustration mb-2" src="<?= base_url('assets/img/undraw_books.svg');
        ?>" alt="Books">
        <p class="text-center mb-2"><strong>Sistem Perpustakaan</strong> Digital untuk kemudahan pengelolaan buku!</p>
        <a class="btn btn-success btn-sm" href="<?= base_url('user/profile'); ?>">Lihat Profile</a>
    </div>

    
</ul>
<!-- End of Sidebar -->
