<?php

namespace App\Controllers;

class PageController extends BaseController
{
    public function carikanProperti()
    {
        // Nantinya ini akan return view('carikan_properti');
        echo "Ini nanti jadi halaman form Carikan Properti.";
    }

    public function pasangIklan()
    {
        helper('form');
        // Mengarahkan ke file view pasang_iklan.php
        return view('pasang_iklan');
    }

    public function submitIklan()
    {
        helper(['filesystem']);

        $package = $this->request->getPost('package');
        $amount  = $this->request->getPost('amount');

        $savedFiles = [];

        $propertyPhotos = $this->request->getFileMultiple('property_photos');
        if (!empty($propertyPhotos)) {
            $targetDir = WRITEPATH . 'uploads/property_photos';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            foreach ($propertyPhotos as $photo) {
                if ($photo->isValid() && !$photo->hasMoved()) {
                    $savedFiles[] = $photo->getRandomName();
                    $photo->move($targetDir, end($savedFiles));
                }
            }
        }

        $ktpPhoto = $this->request->getFile('ktp_photo');
        if ($ktpPhoto && $ktpPhoto->isValid() && !$ktpPhoto->hasMoved()) {
            $targetDir = WRITEPATH . 'uploads/ktp';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            $ktpPhoto->move($targetDir, $ktpPhoto->getRandomName());
        }

        return redirect()->to(base_url('pasang-iklan'))->with('success', 'Foto properti dan KTP berhasil diupload. Kami akan memverifikasi data Anda.');
    }

    public function cariAgen()
    {
        echo "Ini nanti jadi halaman direktori Agen Properti.";
    }

    public function turunHarga()
    {
        echo "Ini nanti jadi halaman list properti yang lagi diskon.";
    }

    public function kalkulatorKpr()
{
    // Mengarahkan ke file view kalkulator_kpr.php
    return view('kalkulator_kpr');
}
    public function pindahKpr()
    {
        echo "Ini nanti jadi halaman info Take Over/Pindah KPR.";
    }

    public function konsultasiAi()
    {
        return redirect()->to(base_url('asisten-ai'));
    }

    public function pricing()
    {
        $propertyId = $this->request->getGet('property_id');
        return view('pricing', [
            'propertyId' => $propertyId,
            'title'      => 'Upgrade Premium - GriyaGata'
        ]);
    }
}