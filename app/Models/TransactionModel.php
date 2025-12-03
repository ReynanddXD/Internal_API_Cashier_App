<?php
namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table      = 'transaksi';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'kode_transaksi',
        'total_harga',
        'metode_pembayaran'
    ];

    protected $orderBy = 'id DESC';
}
