<?php
namespace App\Controllers;

use App\Models\UserTokenModel;

class LogoutController extends BaseController
{
    /**
     * Logout User
     * Endpoint: POST /logout
     * Header Wajib: Authorization: Bearer <token>
     */
    public function logout()
    {
        $modelToken = new UserTokenModel();

        // Ambil token dari header Authorization
        $authHeader = $this->request->getHeaderLine('Authorization');

        if (!$authHeader || !str_contains($authHeader, 'Bearer ')) {
            return $this->failResponse("Token tidak ditemukan", 401);
        }

        // Ambil token dari header
        $token = trim(str_replace('Bearer', '', $authHeader));

        // Cek apakah token ada di database
        $tokenData = $modelToken->where('auth_key', $token)->first();

        if (!$tokenData) {
            return $this->failResponse("Token tidak valid atau sudah logout", 401);
        }

        // Hapus token dari database (logout)
        try {
            $modelToken->delete($tokenData['id']);
        } catch (\Exception $e) {
            return $this->failResponse("Gagal logout: " . $e->getMessage(), 500);
        }

        // Response sukses
        return $this->successResponse("Logout berhasil, token telah dihapus", null, 200);
    }
}
