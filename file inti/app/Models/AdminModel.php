<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table = 'admin';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['user_id', 'nama_lengkap', 'posisi', 'departemen', 'foto_profil', 'level_akses', 'last_login', 'is_active', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getAdminWithUser($id)
    {
        return $this->select('admin.*, users.email, users.username')
            ->join('users', 'users.id = admin.user_id')
            ->where('admin.id', $id)
            ->first();
    }

    public function getAllAdminActive()
    {
        return $this->select('admin.*, users.email, users.username')
            ->join('users', 'users.id = admin.user_id')
            ->where('admin.is_active', 1)
            ->where('users.is_active', 1)
            ->orderBy('admin.created_at', 'DESC')
            ->findAll();
    }

    public function getLoginHistory($adminId, $limit = 50)
    {
        return $this->db->table('admin_login_logs')
            ->where('admin_id', $adminId)
            ->orderBy('login_time', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }
}
