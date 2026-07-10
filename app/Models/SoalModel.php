<?php

namespace App\Models;

use CodeIgniter\Model;

class SoalModel extends Model
{
    protected $table          = 'soal';
    protected $primaryKey     = 'id';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'ujian_id', 'mapel_id', 'guru_id', 'pertanyaan', 'jenis',
        'pilihan_a', 'pilihan_b', 'pilihan_c', 'pilihan_d', 'pilihan_e',
        'jawaban_benar', 'pembahasan', 'bobot', 'kategori', 'is_bank_soal', 'urutan',
    ];

    public function getByUjian(int $ujianId, bool $acak = false)
    {
        $builder = $this->where('ujian_id', $ujianId)->where('deleted_at IS NULL');
        if ($acak) {
            $builder->orderBy('', 'RANDOM');
        } else {
            $builder->orderBy('urutan', 'ASC');
        }
        return $builder->findAll();
    }

    public function getBankSoal(int $guruId, ?int $mapelId = null)
    {
        $builder = $this->where('is_bank_soal', 1)
                        ->where('guru_id', $guruId)
                        ->where('deleted_at IS NULL');
        if ($mapelId) {
            $builder->where('mapel_id', $mapelId);
        }
        return $builder->orderBy('created_at', 'DESC')->findAll();
    }
}
