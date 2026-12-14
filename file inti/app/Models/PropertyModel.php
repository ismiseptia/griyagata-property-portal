<?php

namespace App\Models;

use CodeIgniter\Model;

class PropertyModel extends Model
{
    // Nama tabel di database
    protected $table      = 'properties';
    
    // Nama primary key
    protected $primaryKey = 'id';

    // Field yang diizinkan untuk diisi (saat input data)
    protected $allowedFields = [
        'judul', 'harga', 'lokasi', 'deskripsi', 
        'kamar_tidur', 'kamar_mandi', 'luas_tanah', 'gambar'
    ];

    // Mengaktifkan fitur pencatatan waktu otomatis (created_at, updated_at)
    protected $useTimestamps = true;
}