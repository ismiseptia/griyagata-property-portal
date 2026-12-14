<?php

namespace App\Controllers;

// use App\Models\PropertyModel;

class Home extends BaseController
{
    public function index(): string
    {
        // $model = new PropertyModel();

        // Mengambil semua data properti dari database
        $data = [
            'title'      => 'GriyaGata - Temukan Hunian Masa Depan',
            'properties' => [
                [
                    'id' => 1,
                    'judul' => 'Rumah Minimalis Modern',
                    'harga' => 500000000,
                    'lokasi' => 'Jakarta Selatan',
                    'deskripsi' => 'Rumah minimalis dengan desain modern',
                    'kamar_tidur' => 3,
                    'kamar_mandi' => 2,
                    'luas_tanah' => 120,
                    'gambar' => 'rumah1.jpg'
                ],
                [
                    'id' => 2,
                    'judul' => 'Apartemen Mewah',
                    'harga' => 800000000,
                    'lokasi' => 'Jakarta Pusat',
                    'deskripsi' => 'Apartemen mewah dengan fasilitas lengkap',
                    'kamar_tidur' => 2,
                    'kamar_mandi' => 1,
                    'luas_tanah' => 80,
                    'gambar' => 'apartemen1.jpg'
                ]
            ], // $model->findAll(), 
        ];

        // Pastikan nama view sesuai dengan file di app/Views/
        return view('landing_page', $data);
    }

    public function detail($id)
    {
        $model = new PropertyModel();
        $data['property'] = $model->find($id);

        if (empty($data['property'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Properti tidak ditemukan: ' . $id);
        }

        return view('property_detail', $data);
    }
    public function kalkulator()
     {
    return view('kalkulator_kpr'); // Ini akan memanggil file app/Views/kalkulator_kpr.php
    }
    public function checkout()
{
    // Ambil data user dari session kalau ada, kalau tidak ada set null/guest
    $userId = session()->get('id') ?? null; 
    $username = session()->get('username') ?? 'Guest';

    // Proses kirim data ke Midtrans...
    // Pastikan parameter 'customer_details' di Midtrans disesuaikan jika user-nya guest
}
} // Penutup Class harus di paling bawah