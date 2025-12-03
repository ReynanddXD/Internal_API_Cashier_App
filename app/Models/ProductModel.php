<?php
namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table      = 'produk';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'kode_produk',
        'nama_produk',
        'harga',
        'stok',
        'deskripsi',
        'image_url'
    ];

    // optional: otomatis order by ID DESC
    protected $orderBy = 'id DESC';
}
