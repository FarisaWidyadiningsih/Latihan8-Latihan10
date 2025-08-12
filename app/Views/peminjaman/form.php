<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= esc($judul) ?></h1>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; foreach ($buku as $b): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= esc($b['judul_buku']) ?></td>
                    <td><?= esc($b['pengarang']) ?></td>
                    <td>
                        <a href="<?= base_url('peminjaman/tambah/' . $b['id']) ?>" class="btn btn-sm btn-primary">
                            Pinjam
                        </a>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
