<?php
namespace App\Models;

use CodeIgniter\Model;

class TransactionDetailModel extends Model
{
    protected $table      = 'transaksi_detail';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'transaksi_id',
        'produk_id',
        'jumlah',
        'harga_saat_transaksi',
        'subtotal'
    ];

    protected $orderBy = 'id ASC';
}
