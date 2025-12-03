<?php
namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\TransactionDetailModel;
use App\Models\ProductModel;

class TransactionController extends BaseController
{
    /**
     * Helper membuat kode transaksi
     * Format: TRX202500001
     */
    private function generateKodeTransaksi()
    {
        $prefix = "TRX" . date("Y");
        $random = rand(10000, 99999);

        return $prefix . $random;
    }

    /**
     * GET /transaksi
     * Menampilkan semua transaksi
     */
    public function index()
    {
    $model = new TransactionModel();
    $data = $model->findAll();

    $detailModel = new TransactionDetailModel();
    $productModel = new ProductModel();

    foreach ($data as &$t) {
        $details = $detailModel->where('transaksi_id', $t['id'])->findAll();
        foreach ($details as &$d) {
            $produk = $productModel->find($d['produk_id']);
            $d['nama_produk'] = $produk['nama_produk'] ?? '';
        }
        $t['detail'] = $details;
    }

    return $this->successResponse("Daftar transaksi", $data, 200);
}

    /**
     * GET /transaksi/{id}
     * Menampilkan transaksi + detailnya
     */
    public function show($id)
    {
        $trans = new TransactionModel();
        $detail = new TransactionDetailModel();

        $t = $trans->find($id);
        if (!$t) {
            return $this->failResponse("Transaksi tidak ditemukan", 404);
        }

        $t['detail'] = $detail->where('transaksi_id', $id)->findAll();

        return $this->successResponse("Detail transaksi", $t, 200);
    }

    /**
     * POST /transaksi
     * Struktur JSON:
     * {
     *   "user_id": 1,
     *   "metode_pembayaran": "cash",
     *   "items": [
     *      {"produk_id": 2, "jumlah": 3},
     *      {"produk_id": 5, "jumlah": 1}
     *   ]
     * }
     */
    public function create()
    {
        $transModel = new TransactionModel();
        $detailModel = new TransactionDetailModel();
        $productModel = new ProductModel();

        $data = $this->request->getJSON(true);

        if (!isset($data['user_id']) || !isset($data['items'])) {
            return $this->failResponse("user_id dan items wajib diisi", 400);
        }

        $items = $data['items'];
        $total = 0;

        // Validasi produk + hitung total
        foreach ($items as $item) {
            if (!isset($item['produk_id']) || !isset($item['jumlah'])) {
                return $this->failResponse("Format items tidak valid", 400);
            }

            $produk = $productModel->find($item['produk_id']);
            if (!$produk) {
                return $this->failResponse("Produk ID " . $item['produk_id'] . " tidak ditemukan", 404);
            }

            if ($produk['stok'] < $item['jumlah']) {
                return $this->failResponse(
                    "Stok produk " . $produk['nama_produk'] . " tidak mencukupi",
                    400
                );
            }

            $subtotal = $produk['harga'] * $item['jumlah'];
            $total += $subtotal;
        }

        // Generate kode transaksi
        $kodeTrx = $this->generateKodeTransaksi();

        // Simpan transaksi utama
        $transaksiId = $transModel->insert([
            'user_id'           => $data['user_id'],
            'kode_transaksi'    => $kodeTrx,
            'total_harga'       => $total,
            'metode_pembayaran' => $data['metode_pembayaran'] ?? 'cash'
        ]);

        if (!$transaksiId) {
            return $this->failResponse("Gagal membuat transaksi", 500);
        }

        // Simpan detail + update stok
        foreach ($items as $item) {
            $produk = $productModel->find($item['produk_id']);
            $subtotal = $produk['harga'] * $item['jumlah'];

            $detailModel->insert([
                'transaksi_id'         => $transaksiId,
                'produk_id'            => $item['produk_id'],
                'jumlah'               => $item['jumlah'],
                'harga_saat_transaksi' => $produk['harga'],
                'subtotal'             => $subtotal
            ]);

            // Kurangi stok
            $productModel->update($produk['id'], [
                'stok' => $produk['stok'] - $item['jumlah']
            ]);
        }

        // Ambil transaksi lengkap + detailnya
        $transaksi = $transModel->find($transaksiId); // <--- perbaikan: hanya 1 $
        $transaksi['detail'] = $detailModel->where('transaksi_id', $transaksiId)->findAll();

        return $this->successResponse("Transaksi berhasil dibuat", $transaksi, 201);
    }
}
