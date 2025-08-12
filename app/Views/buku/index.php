<!-- app/Views/buku/index.php -->
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= esc($judul); ?></h1>
    <a href="<?= base_url('buku/tambah'); ?>" class="btn btn-primary mb-3">Tambah Buku</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>ISBN</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($buku as $b) : ?>
                <tr>
                    <td><?= esc($b['judul_buku']); ?></td>
                    <td><?= esc($b['pengarang']); ?></td>
                    <td><?= esc($b['penerbit']); ?></td>
                    <td><?= esc($b['tahun_terbit']); ?></td>
                    <td><?= esc($b['isbn']); ?></td>
                    <td><?= esc($b['stok']); ?></td>
                    <td> <a href="<?= base_url('buku/edit/' . $b['id']); ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="<?= base_url('buku/hapus/' . $b['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>