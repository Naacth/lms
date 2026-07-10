<?php

namespace App\Models;

use CodeIgniter\Model;

class MataPelajaranModel extends Model
{
    protected $table          = 'mata_pelajaran';
    protected $primaryKey     = 'id';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $allowedFields  = ['nama_mapel', 'kode_mapel', 'deskripsi', 'created_by'];

    protected $validationRules = [
        'nama_mapel'  => 'required|min_length[3]|max_length[150]',
        'kode_mapel'  => 'required|max_length[20]|is_unique[mata_pelajaran.kode_mapel,id,{id}]',
    ];
}
