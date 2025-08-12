<div class="container">
    <h1 class="h3 mb-4 text-gray-800"><?= $judul; ?></h1>
    <?= session()->getFlashdata('pesan'); ?>
    <table class="table table-bordered table-hover">
        <thead class="thead-light">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Tanggal Input</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
                foreach ($anggota as $a) : ?>
                    <tr>
                        <td><?= $no++; ?></td> <td><?= esc($a['nama']); ?></td>
                        <td><?= esc($a['email']); ?></td>
                        <td><?= date('d-m-Y', strtotime($a['tanggal_input'])); ?></td>
                        <td> <a href="<?= base_url('user/hapus/' . $a['id']); ?>" onclick="return confirm('Yakin?')" class="btn btn-danger btn-sm">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>