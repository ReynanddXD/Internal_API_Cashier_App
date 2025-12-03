<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use CodeIgniter\API\ResponseTrait;

class DashboardController extends BaseController
{
    use ResponseTrait;

    protected $transactionModel;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
    }

    /**
     * API: Dapatkan summary dashboard
     * Output: total_pemasukan, total_transaksi (hari ini)
     */
    public function summary()
{
    $today = date('Y-m-d');

    // Debug: lihat tanggal hari ini
    log_message('debug', "DashboardController::summary - Today: $today");

    // Ambil transaksi hari ini
    $transactionsToday = $this->transactionModel
        ->where('DATE(created_at)', $today)
        ->findAll();

    // Debug: lihat jumlah transaksi hari ini
    log_message('debug', "DashboardController::summary - Transaksi Today Count: ".count($transactionsToday));

    // Hitung total pemasukan
    $totalPemasukan = 0;
    foreach ($transactionsToday as $trx) {
        $totalPemasukan += $trx['total_harga'];
    }

    // Debug: total pemasukan
    log_message('debug', "DashboardController::summary - Total Pemasukan: $totalPemasukan");

    // Hitung total transaksi
    $totalTransaksi = count($transactionsToday);

    $data = [
        'status' => 200,
        'message' => 'Summary dashboard berhasil',
        'total_pemasukan' => $totalPemasukan,
        'total_transaksi' => $totalTransaksi,
    ];

    // Debug: lihat data yang dikirim
    log_message('debug', "DashboardController::summary - Data Response: ".json_encode($data));

    return $this->respond($data, 200);
    }
}

