<h4 class="mb-3">Transaksi Barang</h4>
<form action="index.php?url=barang/transaksi" method="post" class="row g-3">
    <input type="hidden" name="csrf_token" value="<?= Security::csrfToken(); ?>">
    <div class="col-md-4">
        <label class="form-label">Barang</label>
        <select name="barang_id" class="form-select" required>
            <option value="">-- Pilih Barang --</option>
            <?php foreach ($barang as $b): ?>
                <option value="<?= (int)$b['id']; ?>">
                    <?= Security::e($b['kode'] . ' - ' . $b['nama']); ?> (Stok: <?= (int)$b['stok']; ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label">Jenis</label>
        <select name="jenis" class="form-select">
            <option value="masuk">Masuk</option>
            <option value="keluar">Keluar</option>
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label">Jumlah</label>
        <input type="number" name="jumlah" class="form-control" min="1" required>
    </div>
    <div class="col-md-2">
        <label class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d'); ?>">
    </div>
    <div class="col-md-12">
        <label class="form-label">Keterangan</label>
        <input type="text" name="keterangan" class="form-control" placeholder="(Opsional)">
    </div>
    <div class="col-12">
        <a href="index.php?url=barang/index" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
    </div>
</form>
