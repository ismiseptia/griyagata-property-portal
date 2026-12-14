<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class PembeliController extends Controller
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        
        // Cek apakah sudah login dan role pembeli
        if (!session()->get('logged_in') || session()->get('role') !== 'pembeli') {
            return redirect()->to('/');
        }
    }

    public function dashboard()
    {
        $data = [
            'title' => 'Dashboard Pembeli - GriyaGata',
            'user' => [
                'username' => session()->get('username'),
                'email' => session()->get('email'),
            ]
        ];

        return view('pembeli/dashboard', $data);
    }

    public function favorit()
    {
        $data = [
            'title' => 'Rumah Favorit Saya - GriyaGata',
        ];

        return view('pembeli/favorit', $data);
    }

    public function tambahFavorit($properti_id)
    {
        // TODO: Implementasi tambah favorit
        session()->setFlashdata('success', 'Properti ditambahkan ke favorit');
        return redirect()->back();
    }

    public function keranjang()
    {
        $data = [
            'title' => 'Keranjang Properti - GriyaGata',
        ];

        return view('pembeli/keranjang', $data);
    }

    public function cari()
    {
        $keyword = $this->request->getGet('q');
        $lokasi = $this->request->getGet('lokasi');
        $harga_min = $this->request->getGet('harga_min');
        $harga_max = $this->request->getGet('harga_max');

        $data = [
            'title' => 'Cari Properti - GriyaGata',
            'keyword' => $keyword,
            'lokasi' => $lokasi,
            'harga_min' => $harga_min,
            'harga_max' => $harga_max,
        ];

        return view('pembeli/cari', $data);
    }

    public function bandingkan()
    {
        $data = [
            'title' => 'Bandingkan Properti - GriyaGata',
        ];

        return view('pembeli/bandingkan', $data);
    }
}
