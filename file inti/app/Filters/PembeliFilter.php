<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class PembeliFilter implements FilterInterface
{
    /**
     * Fungsi ini berjalan SEBELUM request masuk ke Controller.
     * Tugasnya mencegat user yang belum login atau bukan pembeli.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Cek session: kalau gak login ATAU role-nya bukan 'pembeli', tendang ke luar
        if (!session()->get('logged_in') || session()->get('role') !== 'pembeli') {
            return redirect()->to('/')->with('error', 'Silakan login sebagai pembeli untuk akses halaman ini.');
        }
    }

    /**
     * Fungsi ini berjalan SETELAH request selesai.
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Kosongkan saja untuk filter keamanan dasar
    }
}