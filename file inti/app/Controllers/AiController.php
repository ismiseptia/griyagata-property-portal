<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class AiController extends BaseController
{
    public function index()
    {
        // Menampilkan halaman utama chat
        return view('asisten_ai');
    }

    public function chat()
    {
        $pesanUser = $this->request->getPost('pesan');

        if (empty($pesanUser)) {
            return $this->response->setJSON([
                'status' => 'error',
                'jawaban' => 'Pesan tidak boleh kosong ya.'
            ]);
        }

        // API KEY KAMU
        $apiKey = "AIzaSyDudoO2jQJkF-dYYDzDcf4sQtY8zjtdMD8"; 
        
        // URL UNTUK GEMINI 1.5 FLASH (Versi Terbaru & Stabil)
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $apiKey;

        // STRUKTUR DATA YANG BENAR (Harus pakai 'contents' bukan 'prompt')
        $data = [
            "contents" => [
                [
                    "parts" => [
                        [
                            "text" => "Nama kamu adalah Asisten GriyaGata. Kamu adalah ahli properti profesional. 
                                       Tugasmu membantu pengguna mencari rumah atau properti impian. 
                                       Gunakan bahasa yang ramah dan solutif.
                                       Pesan user: " . $pesanUser
                        ]
                    ]
                ]
            ],
            "generationConfig" => [
                "temperature" => 0.7,
                "maxOutputTokens" => 800
            ]
        ];

        // Eksekusi CURL
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        // Cek jika ada error koneksi (CURL)
        if ($err) {
            return $this->response->setJSON([
                'status' => 'error', 
                'jawaban' => "Koneksi bermasalah (CURL): " . $err
            ]);
        }

        $result = json_decode($response, true);

        // Cek jika HTTP Code bukan 200 (Gagal dari Google)
        if ($httpCode !== 200) {
            $errorMsg = $result['error']['message'] ?? "Error HTTP: $httpCode";
            return $this->response->setJSON([
                'status' => 'error', 
                'jawaban' => "Masalah API Gemini: " . $errorMsg
            ]);
        }

        // AMBIL JAWABAN (Struktur khusus Gemini 1.5)
        $aiResponse = null;
        if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
            $aiResponse = $result['candidates'][0]['content']['parts'][0]['text'];
        }

        if ($aiResponse) {
            return $this->response->setJSON([
                'status' => 'success',
                'jawaban' => $aiResponse
            ]);
        }

        return $this->response->setJSON([
            'status' => 'error',
            'jawaban' => "Maaf, Asisten GriyaGata tidak bisa merespon saat ini. Coba lagi ya."
        ]);
    }
}