<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Barang.php';
require_once __DIR__ . '/../models/Transaksi.php';

class DashboardController extends Controller
{
    public function __construct()
    {
        Auth::requireLogin();
    }

    public function index()
    {
        $barangModel    = new Barang();
        $transaksiModel = new Transaksi();

        $data = [
            'title'           => 'Dashboard',
            'view'            => 'dashboard/index',
            'total_barang'    => $barangModel->countAll(),
            'total_stok'      => $barangModel->totalStok(),
            'total_transaksi' => $transaksiModel->countAll(),
            'latest_transaksi'=> $transaksiModel->latest(10)
        ];

        $this->view('dashboard/index', $data);
    }
}
