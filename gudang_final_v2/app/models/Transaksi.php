<?php
require_once __DIR__ . '/../core/Database.php';

class Transaksi
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($data)
    {
        $stmt = $this->db->prepare('INSERT INTO transaksi (barang_id, jenis, jumlah, keterangan, tanggal) 
            VALUES (:barang_id, :jenis, :jumlah, :keterangan, :tanggal)');
        $success = $stmt->execute($data);
        if ($success) {
            // update stok barang
            $operator = $data['jenis'] === 'masuk' ? '+' : '-';
            $update = $this->db->prepare("UPDATE barang SET stok = stok $operator :jumlah WHERE id = :barang_id");
            $update->execute([
                'jumlah'    => $data['jumlah'],
                'barang_id' => $data['barang_id']
            ]);
        }
        return $success;
    }

    public function latest($limit = 10)
    {
        $stmt = $this->db->prepare('SELECT t.*, b.nama as nama_barang, b.kode as kode_barang
            FROM transaksi t
            JOIN barang b ON b.id = t.barang_id
            ORDER BY t.created_at DESC
            LIMIT :limit');
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAll()
    {
        $stmt = $this->db->query('SELECT COUNT(*) as total FROM transaksi');
        return $stmt->fetch()['total'] ?? 0;
    }
}
