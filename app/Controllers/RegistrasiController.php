<?php
namespace App\Controllers;

use App\Models\UserModel;

class RegistrasiController extends BaseController
{
    /**
     * Proses registrasi user baru (POST /registrasi)
     */
    public function create()
    {
        $model = new UserModel();

        // Ambil JSON dari body request
        $data = $this->request->getJSON(true);

        // Validasi input
        if (
            empty($data['nama']) ||
            empty($data['email']) ||
            empty($data['password'])
        ) {
            return $this->failResponse("Nama, email, dan password wajib diisi.", 400);
        }

        // Jika role tidak dikirim dari frontend, set default menjadi 'kasir'
        $role = isset($data['role']) ? $data['role'] : "kasir";

        // Validasi role agar hanya 'admin' atau 'kasir'
        if (!in_array($role, ['admin', 'kasir'])) {
            return $this->failResponse("Role tidak valid. Gunakan admin atau kasir.", 400);
        }

        // Cek apakah email sudah terdaftar
        if ($model->where('email', $data['email'])->first()) {
            return $this->failResponse("Email sudah terdaftar.", 400);
        }

        try {
            // Insert user baru
            $model->insert([
                'nama'     => $data['nama'],
                'email'    => $data['email'],
                'password' => $data['password'],     // akan di-hash otomatis oleh Model
                'role'     => $role,
            ]);

            return $this->successResponse(
                "Registrasi berhasil.",
                [
                    "nama"  => $data['nama'],
                    "email" => $data['email'],
                    "role"  => $role
                ],
                201
            );

        } catch (\Exception $e) {
            return $this->failResponse(
                "Gagal mendaftar: " . $e->getMessage(),
                500
            );
        }
    }
}
