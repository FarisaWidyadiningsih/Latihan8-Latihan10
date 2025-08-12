<div class="container">
    <h1 class="h3 mb-4 text-gray-800"><?= $judul; ?></h1>
    <form action="<?= base_url('user/update'); ?>" method="post">
        <?= csrf_field(); ?>
        <div class="form-group">
            <label>Email</label>
            <input type="text" readonly class="form-control" value="<?= $user['email']; ?>">
        </div>
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" value="<?= $user['nama']; ?>">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>