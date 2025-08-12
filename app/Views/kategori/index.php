<div class="container">
    <h1 class="h3 mb-4 text-gray-800"><?= $judul; ?></h1>
    <?= session()->getFlashdata('pesan'); ?>
    <form method="post" action="<?= base_url('kategori/tambah'); ?>" class="form-inline mb-3">
        <?= csrf_field(); ?>
        <input type="text" name="kategori" class="form-control mr-2" placeholder="Kategori Baru" required>
        <button type="submit" class="btn btn-success">Tambah</button>
    </form>
    <table class="table table-bordered">
        <thead class="thea