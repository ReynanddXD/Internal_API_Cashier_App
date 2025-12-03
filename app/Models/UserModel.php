<?php
namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    // Tabel yang digunakan
    protected $table = 'user';

    // Primary key
    protected $primaryKey = 'id';

    // Kolom yang boleh diisi melalui insert/update
    protected $allowedFields = [
        'nama',
        'email',
        'password',
        'role',
        'created_at'
    ];

    // Aktifkan timestamps jika ingin CI mengisi otomatis
    // (created_at sudah otomatis oleh DB, tapi disiapkan jika memakai updated_at nanti)
    protected $useTimestamps = false;

    // Hash password sebelum insert
    protected $beforeInsert = ['hashPassword'];

    /**
     * Meng-hash password sebelum disimpan
     */
    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] =
                password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }
}
