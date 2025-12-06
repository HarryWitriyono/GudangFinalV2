<div class="d-flex justify-content-between mb-3">
    <h4>Manajemen Pengguna</h4>
    <a href="index.php?url=pengguna/create" class="btn btn-sm btn-primary">+ Tambah Pengguna</a>
</div>

<div class="table-responsive">
<table class="table table-striped table-hover table-sm align-middle">
    <thead>
        <tr>
            <th>#</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Dibuat</th>
            <th>Opsi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($users)): ?>
            <tr><td colspan="6" class="text-center text-muted">Belum ada pengguna.</td></tr>
        <?php else: ?>
            <?php foreach ($users as $i => $u): ?>
                <tr>
                    <td><?= $i+1; ?></td>
                    <td><?= Security::e($u['name']); ?></td>
                    <td><?= Security::e($u['email']); ?></td>
                    <td><span class="badge bg-<?= $u['role'] === 'admin' ? 'danger' : 'secondary'; ?>"><?= Security::e($u['role']); ?></span></td>
                    <td><?= Security::e($u['created_at']); ?></td>
                    <td>
                        <a href="index.php?url=pengguna/edit/<?= (int)$u['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <form action="index.php?url=pengguna/delete/<?= (int)$u['id']; ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin hapus pengguna ini?');">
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
