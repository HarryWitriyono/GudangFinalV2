<div class="d-flex justify-content-between mb-3">
    <h4>Data Barang</h4>
    <div>
        <a href="index.php?url=barang/create" class="btn btn-sm btn-primary">+ Tambah Barang</a>
        <a href="index.php?url=barang/transaksi" class="btn btn-sm btn-outline-secondary">Transaksi</a>
    </div>
</div>

<div class="table-responsive">
<table class="table table-striped table-hover table-sm align-middle">
    <thead>
        <tr>
            <th>#</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Stok</th>
            <th>Satuan</th>
            <th>Opsi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($barang)): ?>
            <tr><td colspan="6" class="text-center text-muted">Belum ada data barang.</td></tr>
        <?php else: ?>
            <?php foreach ($barang as $i => $b): ?>
                <tr>
                    <td><?= $i+1; ?></td>
                    <td><?= Security::e($b['kode']); ?></td>
                    <td><?= Security::e($b['nama']); ?></td>
                    <td><?= (int)$b['stok']; ?></td>
                    <td><?= Security::e($b['satuan']); ?></td>
                    <td>
                        <a href="index.php?url=barang/edit/<?= (int)$b['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <form action="index.php?url=barang/delete/<?= (int)$b['id']; ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin hapus barang ini?');">
                            <input type="hidden" name="csrf_token" value="<?= Security::csrfToken(); ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
</div>
