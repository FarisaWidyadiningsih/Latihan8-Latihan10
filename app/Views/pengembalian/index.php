<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= esc($judul) ?></h1>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Judul Buku</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; foreach ($peminjaman as $p): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= esc($p['nama']) ?></td>
                    <td><?= esc($p['judul_buku']) ?></td>
                    <td><?= esc($p['tanggal_kembali']) ?></td>
                    <td><?= esc($p['status']) ?></td>
                    <td>
                        <?php if ($p['status'] === 'dipinjam'): ?>
                            <a href="<?= base_url('pengembalian/kembalikan/' . $p['id']) ?>" class="btn btn-sm btn-success">
                                Kembalikan
                            </a>
                        <?php else: ?>
                            <span class="text-muted">Selesai</span>
                        <?php endif ?>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
