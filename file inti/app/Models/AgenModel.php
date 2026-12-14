<?php

namespace App\Models;

use CodeIgniter\Model;

class AgenModel extends Model
{
    protected $table = 'agen';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['user_id', 'nama_agensi', 'nomor_lisensi', 'alamat', 'telepon', 'foto_profil', 'deskripsi', 'rating', 'jumlah_properti', 'status', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getAgenWithUser($id)
    {
        return $this->select('agen.*, users.email, users.username')
            ->join('users', 'users.id = agen.user_id')
            ->where('agen.id', $id)
            ->first();
    }

    public function getAllAgenActive()
    {
        return $this->select('agen.*, users.email, users.username')
            ->join('users', 'users.id = agen.user_id')
            ->where('agen.status', 'active')
            ->where('users.is_active', 1)
            ->findAll();
    }
}
