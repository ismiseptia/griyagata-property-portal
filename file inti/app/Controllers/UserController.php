<?php

namespace App\Controllers;

class UserController extends BaseController
{
    public function index()
    {
        // LOGIKA SETELAH DIPERBAIKI:
        // Kita hapus pengecekan otomatis redirect ke admin.
        // Biarkan admin tetap bisa melihat Landing Page pembeli jika mereka mau.
        
        // Kamu bisa mengirimkan data properti ke sini nanti jika sudah ada modelnya
        $data = [
            'title' => 'GriyaGata - Temukan Hunian Impian Anda'
        ];

        return view('landing_page', $data);
    }

    public function search()
    {
        $keyword = $this->request->getGet('keyword');
        
        // After: Biasanya diarahkan ke view khusus pencarian
        return view('search_results', ['keyword' => $keyword]);
    }

    public function detail($id)
    {
        // After: Diarahkan ke view detail properti
        // $properti = $this->propertiModel->find($id);
        return view('property_detail', ['id' => $id]);
    }

    public function kpr()
    {
        // After: Mengarah ke halaman kalkulator KPR yang sudah kamu buat route-nya
        return redirect()->to(base_url('kalkulator-kpr'));
    }

    public function ai_consultation()
    {
        // Tetap arahkan ke asisten-ai sesuai route yang ada
        return redirect()->to(base_url('asisten-ai'));
    }
}