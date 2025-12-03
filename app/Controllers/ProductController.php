<?php
namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\ProductModel;

class ProductController extends BaseController
{
    /**
     * GET /produk
     * Menampilkan semua produk
     */
    public function index()
    {
        $model = new ProductModel();
        $data = $model->findAll();

        return $this->successResponse("Daftar produk", $data, 200);
    }

    /**
     * POST /produk
     * Tambah produk baru
     */
    public function create()
    {
        $model = new ProductModel();

        $data = [
            "kode_produk" => $this->request->getPost("kode_produk"),
            "nama_produk" => $this->request->getPost("nama_produk"),
            "harga"       => $this->request->getPost("harga"),
            "stok"        => $this->request->getPost("stok"),
            "deskripsi"   => $this->request->getPost("deskripsi"),
        ];

        // Validasi
        if (!$data["kode_produk"] || !$data["nama_produk"] || !$data["harga"] || !$data["stok"]) {
            return $this->failResponse("Data tidak lengkap", 400);
        }

        // Upload gambar
        $file = $this->request->getFile("gambar");
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . "uploads/produk", $newName);

            // URL FULL (harus lengkap agar flutter bisa akses)
            $data["image_url"] = base_url("uploads/produk/" . $newName);
        }

        // Simpan ke database
        $model->insert($data);
        $id = $model->getInsertID();

        // Ambil ulang data lengkap dari database
        $product = $model->find($id);

        return $this->successResponse(
            "Produk berhasil ditambahkan",
            null,
            201
        );
    }

    /**
     * GET /produk/{id}
     * Menampilkan detail produk
     */
    public function show($id)
    {
        $model = new ProductModel();
        $product = $model->find($id);

        if (!$product) {
            return $this->failResponse("Produk tidak ditemukan", 404);
        }

        return $this->successResponse("Detail produk", $product, 200);
    }

    /**
     * PUT /produk/{id}
     * Update data produk
     */
    public function update($id)
    {
        $model = new ProductModel();

        // Cek produk ada atau tidak
        $product = $model->find($id);
        if (!$product) {
            return $this->failResponse("Produk tidak ditemukan", 404);
        }

        $data = [
            "kode_produk" => $this->request->getPost("kode_produk"),
            "nama_produk" => $this->request->getPost("nama_produk"),
            "harga"       => $this->request->getPost("harga"),
            "stok"        => $this->request->getPost("stok"),
            "deskripsi"   => $this->request->getPost("deskripsi"),
        ];

        // Upload gambar baru jika ada
        $file = $this->request->getFile("gambar");
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . "uploads/produk", $newName);

            // URL FULL (harus lengkap agar flutter bisa akses)
            $data["image_url"] = base_url("uploads/produk/" . $newName);
        }


        // Update database
        $model->update($id, $data);

        // Ambil ulang update terbaru
        $updatedProduct = $model->find($id);

        return $this->successResponse(
            200, "Produk berhasil diperbarui"
        );
    }

    /**
     * DELETE /produk/{id}
     * Hapus produk
     */
    public function delete($id)
    {
        $model = new ProductModel();

        if (!$model->find($id)) {
            return $this->failResponse("Produk tidak ditemukan", 404);
        }

        try {
            $model->delete($id);
            return $this->successResponse("Produk berhasil dihapus", null, 200);
        } catch (\Exception $e) {
            return $this->failResponse("Gagal menghapus produk: " . $e->getMessage(), 500);
        }
    }

    public function lastKode()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('produk');
        $builder->select('kode_produk');
        $builder->orderBy('id', 'DESC');
        $builder->limit(1);
        $result = $builder->get()->getRowArray();

        if (!$result) {
            return $this->response->setJSON(['kode' => 'PD000']);
        }

        return $this->response->setJSON(['kode' => $result['kode_produk']]);
    }


}
