<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $judul ?></h1>

    <?php if (!empty($buku)) : ?>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Pengarang</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1;
                foreach ($buku as $b) : ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= esc($b['judul_buku']) ?></td>
                        <td><?= esc($b['pengarang']) ?></td>
                        <td><?= esc($b['penerbit']) ?></td>
                        <td><?= esc($b['tahun_terbit']) ?></td>
                        <td><?= esc($b['stok']) ?></td>
                        <td>
                            <a href="<?= base_url('booking/tambah/' . $b['id']) ?>" class="btn btn-sm btn-success">
                                Booking
                            </a>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    <?php else : ?>
        <div class="alert alert-warning">Tidak ada data buku.</div>
    <?php endif; ?>
</div>
