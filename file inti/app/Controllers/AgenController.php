<?php

namespace App\Controllers;

use App\Models\AgenModel;
use CodeIgniter\Controller;

class AgenController extends Controller
{
    protected $agenModel;

    public function __construct()
    {
        $this->agenModel = new AgenModel();
        
        // Cek apakah sudah login dan role agen
        if (!session()->get('logged_in') || session()->get('role') !== 'agen') {
            return redirect()->to('/');
        }
    }

    public function dashboard()
    {
        $data = [
            'title' => 'Dashboard Agen - GriyaGata',
            'user' => [
                'username' => session()->get('username'),
                'email' => session()->get('email'),
            ]
        ];

        return view('agen/dashboard', $data);
    }

    public function listProperti()
    {
        $data = [
            'title' => 'Daftar Properti Saya - GriyaGata',
        ];

        return view('agen/properti', $data);
    }

    public function tambahProperti()
    {
        if ($this->request->getMethod() === 'post') {
            // TODO: Implementasi tambah properti
            session()->setFlashdata('success', 'Properti berhasil ditambahkan');
            return redirect()->to('/agen/properti');
        }

        $data = [
            'title' => 'Tambah Properti Baru - GriyaGata',
        ];

        return view('agen/tambah_properti', $data);
    }

    public function editProperti($id)
    {
        if ($this->request->getMethod() === 'post') {
            // TODO: Implementasi edit properti
            session()->setFlashdata('success', 'Properti berhasil diperbarui');
            return redirect()->to('/agen/properti');
        }

        $data = [
            'title' => 'Edit Properti - GriyaGata',
            'properti_id' => $id,
        ];

        return view('agen/edit_properti', $data);
    }

    public function analytics()
    {
        $data = [
            'title' => 'Analytics & Lead - GriyaGata',
        ];

        return view('agen/analytics', $data);
    }

    public function promosi()
    {
        $data = [
            'title' => 'Kelola Promosi - GriyaGata',
        ];

        return view('agen/promosi', $data);
    }
}
