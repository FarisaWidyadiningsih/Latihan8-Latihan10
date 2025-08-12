<!-- app/Views/buku/tambah.php -->
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tambah Buku</h1>
    <form action="<?= base_url('buku/simpan'); ?>" method="post">
        <div class="form-group">
            <label for="judul">Judul</label>
            <input type="text" name="judul" id="judul" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="pengarang">Pengarang</label>
            <input type="text" name="pengarang" id="pengarang" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="penerbit">Penerbit</label>
            <input type="text" name="penerbit" id="penerbit" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="tahun">Tahun Terbit</label>
            <input type="number" name="tahun" id="tahun" class="form-control" required>
        </div> <div class="form-group">
            <label for="isbn">ISBN</label>
            <input type="text" name="isbn" id="isbn" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="stok">Stok</label>
            <input type="number" name="stok" id="stok" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>