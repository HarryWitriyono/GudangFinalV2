<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white text-center">
                <strong>Login Gudang Final v2</strong>
            </div>
            <div class="card-body">
                <form method="post" action="index.php?url=auth/login">
                    <input type="hidden" name="csrf_token" value="<?= Security::csrfToken(); ?>">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" required class="form-control" autofocus>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <input type="password" name="password" id="password" required class="form-control">
                    </div>
                    <button type="submit" class="btn btn-dark w-100">Masuk</button>
                </form>
            </div>
            <div class="card-footer text-muted small text-center">
                &copy; <?= date('Y'); ?> <?= APP_NAME; ?>
            </div>
        </div>
    </div>
</div>
