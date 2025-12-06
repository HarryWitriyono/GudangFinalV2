<?php
require_once __DIR__ . '/../models/Barang.php';

class ApiController
{
    public function gudangBarang()
    {
        header('Content-Type: application/json; charset=utf-8');

        // Contoh sangat sederhana: harus login untuk akses API
        if (!Auth::check()) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        $barangModel = new Barang();
        $data = $barangModel->all();
        echo json_encode([
            'status' => 'ok',
            'data'   => $data
        ]);
    }
}
