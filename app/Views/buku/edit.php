<!-- app/Views/buku/edit.php -->
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Buku</h1>
    <form action="<?= base_url('buku/update/' . $buku['id']); ?>" method="post">
        <div class="form-group">
            <label for="judul">Judul</label>
            <input type="text" name="judul" id="judul" class="form-control" value="<?= esc($buku['judul_buku']); ?>" required>
        </div>
        <div class="form-group">
            <label for="pengarang">Pengarang</label>
            <input type="text" name="pengarang" id="pengarang" class="form-control" value="<?= esc($buku['pengarang']); ?>" required>
        </div>
        <div class="form-group">
            <label for="penerbit">Penerbit</label>
            <input type="text" name="penerbit" id="penerbit" class="form-control" value="<?= esc($buku['penerbit']); ?>" required>
        </div>
        <div class="form-group">
            <label for="tahun">Tahun Terbit</label>
            <input type="number" name="tahun" id="tahun" class="form-control" value="<?= esc($buku['tahun_terbit']); ?>" required>
        </div>
        <div class="form-group">
            <label for="isbn">ISBN</label>
            <input type="text" name="isbn" id="isbn" class="form-control" value="<?= esc($buku['isbn']); ?>" required>
        </div>
        <div class="form-group">
            <label for="stok">Stok</label>
            <input type="number" name="stok" id="stok" class="form-control" value="<?= esc($buku['stok']); ?>" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>