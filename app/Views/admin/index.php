<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

    <!-- Main Content -->
    <div id="content">

        <!-- Include Topbar Here -->

        <!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard Perpustakaan
                </h1>
                <div class="d-flex">
                    <a href="<?= base_url('laporan/generate');
                    ?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm mr-2">
                        <i class="fas fa-download fa-sm text-white-50"></i> Generate Laporan
                    </a>
                    <a href="<?= base_url('buku/tambah');
                    ?>" class="d-none d-sm-inline-block btn btn-sm btn-success shadow-sm">
                        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Buku
                    </a>
                </div>
            </div>


            <!-- Statistics Cards Row -->
            <div class="row">
                <!-- Total Anggota Card -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2 card-stats bg-gradient-primary">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-sm font-weight-bold text-white text-uppercase mb-1">
                                        Total Anggota
                                    </div>
                                    <div class="h4 mb-0 font-weight-bold text-white">
                                        <?= (new \App\Models\UserModel())->where('role_id', 1)
                                        ->countAllResults(); ?>
                                    </div>
                                    <div class="text-xs text-white-50 mt-1">
                                        <i class="fas fa-arrow-up"></i> Anggota terdaftar
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <a href="<?= base_url('user/anggota'); ?>" class="text-decoration-none">
                                        <i class="fas fa-users fa-3x text-white-50"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Total Stok Buku Card -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2 card-stats bg-gradient-success">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-sm font-weight-bold text-white text-uppercase mb-1">
                                        Stok Buku Tersedia
                                    </div>
                                    <div class="h4 mb-0 font-weight-bold text-white">
                                        <?php
                                        $bukuModel = new \App\Models\BukuModel();
                                        $totalstok = $bukuModel->where('stok >', 0)
                                        ->selectSum('stok')->first()['stok'] ?? 0;
                                        echo number_format($totalstok);
                                        ?>
                                    </div>
                                    <div class="text-xs text-white-50 mt-1">
                                        <i class="fas fa-check-circle"></i> Siap dipinjam
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <a href="<?= base_url('buku'); ?>" class="text-decoration-none">
                                        <i class="fas fa-book fa-3x text-white-50"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Buku Dipinjam Card -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2 card-stats bg-gradient-warning">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-sm font-weight-bold text-white text-uppercase mb-1">
                                        Sedang Dipinjam
                                    </div>
                                    <div class="h4 mb-0 font-weight-bold text-white">
                                        <?php
                                        $totaldipinjam = $bukuModel->where('dipinjam >', 0)
                                        ->selectSum('dipinjam')->first()['dipinjam'] ?? 0;
                                        echo number_format($totaldipinjam);
                                        ?>
                                    </div>
                                    <div class="text-xs text-white-50 mt-1">
                                        <i class="fas fa-hourglass-half"></i> Buku belum dikembalikan
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <a href="<?= base_url('peminjaman'); ?>" class="text-decoration-none">
                                        <i class="fas fa-book-reader fa-3x text-white-50"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Total Buku Card -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2 card-stats bg-gradient-info">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-sm font-weight-bold text-white text-uppercase mb-1">
                                        Total Buku
                                    </div>
                                    <div class="h4 mb-0 font-weight-bold text-white">
                                        <?php
                                        $totalbuku = $bukuModel->countAllResults();
                                        echo number_format($totalbuku);
                                        ?>
                                    </div>
                                    <div class="text-xs text-white-50 mt-1">
                                        <i class="fas fa-layer-group"></i> Buku terdata
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <a href="<?= base_url('buku'); ?>" class="text-decoration-none">
                                        <i class="fas fa-book-open fa-3x text-white-50"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- You can continue with other dashboard elements here -->
            <!-- Divider -->
            <hr class="sidebar-divider my-4">


            <!-- Data Peminjam Aktif -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">Data Peminjam Aktif</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered text-center" width="100%" cellspacing="0">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Peminjam</th>
                                    <th>Judul Buku</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Tanggal Kembali</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($peminjaman)) : ?>
                                    <?php $no = 1;
                                    foreach ($peminjaman as $row) : ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= esc($row['nama']); ?></td>
                                            <td><?= esc($row['judul_buku']); ?></td>
                                            <td><?= date('d-m-Y', strtotime
                                            ($row['tanggal_pinjam'])); ?></td>
                                            <td><?= date('d-m-Y', strtotime
                                            ($row['tanggal_kembali'])); ?></td>
                                            <td>
                                                <?php if (strtotime($row['tanggal_kembali']) < time()) : ?>
                                                    <span class="badge badge-danger">Terlambat</span>
                                                <?php else : ?>
                                                    <span class="badge badge-success">Aktif</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="6">Tidak ada data peminjaman aktif.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.container-fluid -->
    </div>
    <!-- End of Main Content -->
</div>
<!-- End of Content Wrapper -->
