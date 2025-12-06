<h4 class="mb-3">Tambah Pengguna</h4>
<form action="index.php?url=pengguna/create" method="post" class="row g-3">
    <input type="hidden" name="csrf_token" value="<?= Security::csrfToken(); ?>">
    <div class="col-md-4">
        <label class="form-label">Nama</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Role</label>
        <select name="role" class="form-select">
            <option value="staff">Staff</option>
            <option value="admin">Admin</option>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="col-12">
        <a href="index.php?url=pengguna/index" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
</form>
