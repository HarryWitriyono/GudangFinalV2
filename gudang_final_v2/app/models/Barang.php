<?php
require_once __DIR__ . '/../core/Database.php';

class Barang
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function all()
    {
        $stmt = $this->db->query('SELECT * FROM barang ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM barang WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function create($data)
    {
        $stmt = $this->db->prepare('INSERT INTO barang (kode, nama, stok, satuan) VALUES (:kode, :nama, :stok, :satuan)');
        return $stmt->execute($data);
    }

    public function update($id, $data)
    {
        $data['id'] = $id;
        $stmt = $this->db->prepare('UPDATE barang SET kode = :kode, nama = :nama, stok = :stok, satuan = :satuan WHERE id = :id');
        return $stmt->execute($data);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM barang WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function countAll()
    {
        $stmt = $this->db->query('SELECT COUNT(*) as total FROM barang');
        return $stmt->fetch()['total'] ?? 0;
    }

    public function totalStok()
    {
        $stmt = $this->db->query('SELECT COALESCE(SUM(stok),0) as total_stok FROM barang');
        return $stmt->fetch()['total_stok'] ?? 0;
    }
}
