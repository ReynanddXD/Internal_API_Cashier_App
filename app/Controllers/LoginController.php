<?php
namespace App\Controllers;

use App\Models\UserModel;
use App\Models\UserTokenModel;

class LoginController extends BaseController
{
    /**
     * Proses Login User
     * Endpoint: POST /login
     */
    public function login()
    {
        $modelUser  = new UserModel();
        $modelToken = new UserTokenModel();

        // Ambil JSON body
        $data = $this->request->getJSON();

        // Validasi input
        if (!isset($data->email) || !isset($data->password)) {
            return $this->failResponse("Email dan password diperlukan", 400);
        }

        // Cari user berdasarkan email
        $user = $modelUser->where('email', $data->email)->first();

        // Verifikasi user dan password
        if (!$user || !password_verify($data->password, $user['password'])) {
            return $this->failResponse("Email atau password salah", 401);
        }

        // Generate token acak (non-JWT)
        $token = bin2hex(random_bytes(32));

        // Simpan token ke tabel user_token
        try {
            $modelToken->insert([
                'user_id'  => $user['id'],  // Mengikuti struktur database kasir_api
                'auth_key' => $token
            ]);
        } catch (\Exception $e) {
            return $this->failResponse("Gagal membuat token: " . $e->getMessage(), 500);
        }

        // Return success response
        return $this->successResponse("Login berhasil", [
            'token' => $token,
            'user'  => [
                'id'    => $user['id'],
                'nama'  => $user['nama'],
                'email' => $user['email'],
                'role'  => $user['role']     // Tambahan: role (admin/kasir)
            ]
        ], 200);
    }
}
