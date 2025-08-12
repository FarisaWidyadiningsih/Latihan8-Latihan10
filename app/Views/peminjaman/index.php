<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= esc($judul) ?></h1>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Judul Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; foreach ($peminjaman as $p): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= esc($p['nama']) ?></td>
                    <td><?= esc($p['judul_buku']) ?></td>
                    <td><?= esc($p['tanggal_pinjam']) ?></td>
                    <td><?= esc($p['tanggal_kembali']) ?></td>
                    <td><?= esc($p['status']) ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
