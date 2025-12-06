<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/User.php';

class PenggunaController extends Controller
{
    private $userModel;

    public function __construct()
    {
        Auth::requireRole(['admin']);
        $this->userModel = new User();
    }

    public function index()
    {
        $data = [
            'title' => 'Manajemen Pengguna',
            'view'  => 'pengguna/index',
            'users' => $this->userModel->all()
        ];
        $this->view('pengguna/index', $data);
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrf($_POST['csrf_token'] ?? '');

            $name     = trim($_POST['name'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $role     = $_POST['role'] ?? 'staff';

            if ($name === '' || $email === '' || $password === '') {
                $_SESSION['flash_error'] = 'Semua field wajib diisi.';
                header('Location: index.php?url=pengguna/create');
                exit;
            }

            $hashed = password_hash($password, PASSWORD_BCRYPT);

            $ok = $this->userModel->create([
                'name'     => $name,
                'email'    => $email,
                'password' => $hashed,
                'role'     => $role
            ]);

            $_SESSION['flash_success'] = $ok ? 'Pengguna berhasil ditambahkan.' : 'Gagal menambahkan pengguna.';
            header('Location: index.php?url=pengguna/index');
            exit;
        }

        $this->view('pengguna/create', [
            'title' => 'Tambah Pengguna',
            'view'  => 'pengguna/create'
        ]);
    }

    public function edit($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            http_response_code(404);
            echo 'Pengguna tidak ditemukan.';
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrf($_POST['csrf_token'] ?? '');

            $name  = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $role  = $_POST['role'] ?? 'staff';

            $ok = $this->userModel->update($id, [
                'name'  => $name,
                'email' => $email,
                'role'  => $role
            ]);

            if (!empty($_POST['password'])) {
                $hashed = password_hash($_POST['password'], PASSWORD_BCRYPT);
                $this->userModel->updatePassword($id, $hashed);
            }

            $_SESSION['flash_success'] = $ok ? 'Pengguna berhasil diperbarui.' : 'Gagal memperbarui pengguna.';
            header('Location: index.php?url=pengguna/index');
            exit;
        }

        $this->view('pengguna/edit', [
            'title' => 'Edit Pengguna',
            'view'  => 'pengguna/edit',
            'user'  => $user
        ]);
    }

    public function delete($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo 'Metode tidak diizinkan.';
            exit;
        }

        Security::verifyCsrf($_POST['csrf_token'] ?? '');

        $ok = $this->userModel->delete($id);
        $_SESSION['flash_success'] = $ok ? 'Pengguna berhasil dihapus.' : 'Gagal menghapus pengguna.';
        header('Location: index.php?url=pengguna/index');
        exit;
    }
}
