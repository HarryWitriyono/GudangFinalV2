<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted text-uppercase">Total Barang</h6>
                <h3><?= (int)$total_barang; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted text-uppercase">Total Stok</h6>
                <h3><?= (int)$total_stok; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted text-uppercase">Total Transaksi</h6>
                <h3><?= (int)$total_transaksi; ?></h3>
            </div>
        </div>
    </div>
</div>

<h5 class="mt-4 mb-3">Transaksi Terbaru</h5>
<div class="table-responsive">
<table class="table table-sm table-striped align-middle">
    <thead>
        <tr>
            <th>#</th>
            <th>Tanggal</th>
            <th>Barang</th>
            <th>Jenis</th>
            <th>Jumlah</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($latest_transaksi)): ?>
            <tr><td colspan="6" class="text-center text-muted">Belum ada transaksi.</td></tr>
        <?php else: ?>
            <?php foreach ($latest_transaksi as $i => $t): ?>
                <tr>
                    <td><?= $i+1; ?></td>
                    <td><?= Security::e($t['tanggal']); ?></td>
                    <td><?= Security::e($t['kode_barang'] . ' - ' . $t['nama_barang']); ?></td>
                    <td>
                        <span class="badge bg-<?= $t['jenis'] === 'masuk' ? 'success' : 'danger'; ?>">
                            <?= Security::e(ucfirst($t['jenis'])); ?>
                        </span>
                    </td>
                    <td><?= (int)$t['jumlah']; ?></td>
                    <td><?= Security::e($t['keterangan']); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
</div>
