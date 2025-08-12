<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $judul ?></h1>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama User</th>
                <th>Email</th>
                <th>Judul Buku</th>
                <th>Pengarang</th>
                <th>Tanggal Booking</th>
                <th>Batas Ambil</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1;
            foreach ($booking as $b) : ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= esc($b['nama']) ?></td>
                    <td><?= esc($b['email']) ?></td>
                    <td><?= esc($b['judul']) ?></td>
                    <td><?= esc($b['pengarang']) ?></td>
                    <td><?= $b['tgl_booking'] ?></td>
                    <td><?= $b['batas_ambil'] ?></td>
                    <td><?= $b['status'] ?></td>
                    <td>
                        <a href="<?= base_url('booking/hapus/' . $b['id']) ?>"
                            onclick="return confirm('Yakin ingin menghapus?')"
                            class="btn btn-danger btn-sm">
                            Hapus
                        </a>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
