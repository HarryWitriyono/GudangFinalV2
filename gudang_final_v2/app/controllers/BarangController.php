<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Barang.php';
require_once __DIR__ . '/../models/Transaksi.php';

class BarangController extends Controller
{
    private $barangModel;

    public function __construct()
    {
        Auth::requireLogin();
        $this->barangModel = new Barang();
    }

    public function index()
    {
        $data = [
            'title'  => 'Data Barang',
            'view'   => 'barang/index',
            'barang' => $this->barangModel->all()
        ];
        $this->view('barang/index', $data);
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrf($_POST['csrf_token'] ?? '');

            $kode   = trim($_POST['kode'] ?? '');
            $nama   = trim($_POST['nama'] ?? '');
            $stok   = (int)($_POST['stok'] ?? 0);
            $satuan = trim($_POST['satuan'] ?? '');

            if ($kode === '' || $nama === '') {
                $_SESSION['flash_error'] = 'Kode dan nama barang wajib diisi.';
                header('Location: index.php?url=barang/create');
                exit;
            }

            $ok = $this->barangModel->create([
                'kode'   => $kode,
                'nama'   => $nama,
                'stok'   => $stok,
                'satuan' => $satuan
            ]);

            $_SESSION['flash_success'] = $ok ? 'Barang berhasil ditambahkan.' : 'Gagal menambahkan barang.';
            header('Location: index.php?url=barang/index');
            exit;
        }

        $this->view('barang/create', [
            'title' => 'Tambah Barang',
            'view'  => 'barang/create'
        ]);
    }

    public function edit($id)
    {
        $barang = $this->barangModel->find($id);
        if (!$barang) {
            http_response_code(404);
            echo 'Barang tidak ditemukan.';
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrf($_POST['csrf_token'] ?? '');

            $kode   = trim($_POST['kode'] ?? '');
            $nama   = trim($_POST['nama'] ?? '');
            $stok   = (int)($_POST['stok'] ?? 0);
            $satuan = trim($_POST['satuan'] ?? '');

            $ok = $this->barangModel->update($id, [
                'kode'   => $kode,
                'nama'   => $nama,
                'stok'   => $stok,
                'satuan' => $satuan
            ]);

            $_SESSION['flash_success'] = $ok ? 'Barang berhasil diperbarui.' : 'Gagal memperbarui barang.';
            header('Location: index.php?url=barang/index');
            exit;
        }

        $this->view('barang/edit', [
            'title'  => 'Edit Barang',
            'view'   => 'barang/edit',
            'barang' => $barang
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

        $ok = $this->barangModel->delete($id);
        $_SESSION['flash_success'] = $ok ? 'Barang berhasil dihapus.' : 'Gagal menghapus barang.';
        header('Location: index.php?url=barang/index');
        exit;
    }

    public function transaksi()
    {
        Auth::requireLogin();
        $barangModel    = new Barang();
        $transaksiModel = new Transaksi();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrf($_POST['csrf_token'] ?? '');

            $barang_id  = (int)($_POST['barang_id'] ?? 0);
            $jenis      = $_POST['jenis'] ?? 'masuk';
            $jumlah     = (int)($_POST['jumlah'] ?? 0);
            $keterangan = trim($_POST['keterangan'] ?? '');
            $tanggal    = $_POST['tanggal'] ?? date('Y-m-d');

            if ($barang_id <= 0 || $jumlah <= 0) {
                $_SESSION['flash_error'] = 'Barang dan jumlah wajib diisi.';
                header('Location: index.php?url=barang/transaksi');
                exit;
            }

            $ok = $transaksiModel->create([
                'barang_id'  => $barang_id,
                'jenis'      => $jenis,
                'jumlah'     => $jumlah,
                'keterangan' => $keterangan,
                'tanggal'    => $tanggal
            ]);

            $_SESSION['flash_success'] = $ok ? 'Transaksi berhasil disimpan.' : 'Gagal menyimpan transaksi.';
            header('Location: index.php?url=barang/transaksi');
            exit;
        }

        $data = [
            'title'    => 'Transaksi Barang',
            'view'     => 'barang/transaksi',
            'barang'   => $barangModel->all()
        ];
        $this->view('barang/transaksi', $data);
    }
}
