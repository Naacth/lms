<?php

namespace App\Models;

use CodeIgniter\Model;

class PengumumanModel extends Model
{
    protected $table          = 'pengumuman';
    protected $primaryKey     = 'id';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'user_id', 'judul', 'isi', 'target', 'kelas_id',
        'file_lampiran', 'tanggal_mulai', 'tanggal_akhir', 'status',
    ];

    public function withDetail()
    {
        return $this->select('pengumuman.*, users.nama_lengkap as nama_pembuat, roles.nama_role')
                    ->join('users', 'users.id = pengumuman.user_id', 'left')
                    ->join('roles', 'roles.id = users.role_id', 'left');
    }

    public function getForUser(string $roleSlug, ?int $kelasId = null)
    {
        $now = date('Y-m-d H:i:s');
        $builder = $this->withDetail()
                        ->where('pengumuman.status', 'aktif')
                        ->where('pengumuman.deleted_at IS NULL')
                        ->groupStart()
                            ->where('pengumuman.tanggal_akhir IS NULL')
                            ->orWhere('pengumuman.tanggal_akhir >=', $now)
                        ->groupEnd()
                        ->groupStart()
                            ->where('pengumuman.target', 'semua')
                            ->orWhere('pengumuman.target', $roleSlug);

        if ($kelasId) {
            $builder->orGroupStart()
                        ->where('pengumuman.target', 'kelas')
                        ->where('pengumuman.kelas_id', $kelasId)
                    ->groupEnd();
        }

        $builder->groupEnd();

        return $builder->orderBy('pengumuman.created_at', 'DESC')->findAll();
    }
}
