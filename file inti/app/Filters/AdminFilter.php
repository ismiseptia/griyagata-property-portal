<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    /**
     * Cek sebelum request ke controller admin dijalankan.
     * Hanya boleh akses jika login dan role admin.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $isLoggedIn = session()->get('logged_in') || session()->get('isLoggedIn');
        $role = session()->get('role') ?? session()->get('user_role');

        if (!$isLoggedIn || strtolower($role ?? '') !== 'admin') {
            return redirect()->to(base_url('admin/login'))->with('error', 'Silakan login sebagai admin terlebih dahulu.');
        }
    }

    /**
     * Tidak perlu aksi khusus setelah request.
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Kosongkan saja.
    }
}
