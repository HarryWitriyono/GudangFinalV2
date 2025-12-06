<h4 class="mb-3">Edit Barang</h4>
<form action="index.php?url=barang/edit/<?= (int)$barang['id']; ?>" method="post" class="row g-3">
    <input type="hidden" name="csrf_token" value="<?= Security::csrfToken(); ?>">
    <div class="col-md-3">
        <label class="form-label">Kode</label>
        <input type="text" name="kode" class="form-control" value="<?= Security::e($barang['kode']); ?>" required>
    </div>
    <div class="col-md-5">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" value="<?= Security::e($barang['nama']); ?>" required>
    </div>
    <div class="col-md-2">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control" min="0" value="<?= (int)$barang['stok']; ?>">
    </div>
    <div class="col-md-2">
        <label class="form-label">Satuan</label>
        <input type="text" name="satuan" class="form-control" value="<?= Security::e($barang['satuan']); ?>">
    </div>
    <div class="col-12">
        <a href="index.php?url=barang/index" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-primary">Update</button>
    </div>
</form>
