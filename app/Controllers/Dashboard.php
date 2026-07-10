<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\KelasModel;
use App\Models\MataPelajaranModel;
use App\Models\TugasModel;
use App\Models\UjianModel;
use App\Models\AbsensiModel;
use App\Models\PengumumanModel;
use App\Models\LogAktivitasModel;
use App\Models\PengumpulanTugasModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $role = session()->get('role_slug');
        $userId = session()->get('user_id');

        $userModel        = new UserModel();
        $kelasModel       = new KelasModel();
        $mapelModel       = new MataPelajaranModel();
        $tugasModel       = new TugasModel();
        $ujianModel       = new UjianModel();
        $absensiModel     = new AbsensiModel();
        $pengumumanModel  = new PengumumanModel();
        $logModel         = new LogAktivitasModel();
        $pengumpulanModel = new PengumpulanTugasModel();

        $data = [
            'page_title' => 'Dashboard ' . ucfirst($role),
        ];

        // Fetch announcements
        $data['announcements'] = $pengumumanModel->getForUser($role);

        if ($role === 'admin') {
            // Stats
            $data['stats'] = [
                'total_users'  => $userModel->where('deleted_at IS NULL')->countAllResults(),
                'total_guru'   => $userModel->join('roles', 'roles.id = users.role_id')->where('roles.slug', 'guru')->where('users.deleted_at IS NULL')->countAllResults(),
                'total_siswa'  => $userModel->join('roles', 'roles.id = users.role_id')->where('roles.slug', 'siswa')->where('users.deleted_at IS NULL')->countAllResults(),
                'total_mapel'  => $mapelModel->where('deleted_at IS NULL')->countAllResults(),
                'total_kelas'  => $kelasModel->where('deleted_at IS NULL')->countAllResults(),
            ];

            // Recent System Logs
            $data['recent_logs'] = $logModel->select('log_aktivitas.*, users.nama_lengkap')
                                            ->join('users', 'users.id = log_aktivitas.user_id', 'left')
                                            ->orderBy('log_aktivitas.created_at', 'DESC')
                                            ->limit(10)
                                            ->get()->getResultArray();
            
            return view('dashboard/admin', $data);
        }

        if ($role === 'guru') {
            // Classes taught
            $kelas = $kelasModel->getByGuru($userId);
            $data['kelas'] = $kelas;

            $kelasIds = array_column($kelas, 'id') ?: [0];

            // Stats
            $data['stats'] = [
                'total_kelas'     => count($kelas),
                'total_materi'    => (new \App\Models\MateriModel())->where('guru_id', $userId)->where('deleted_at IS NULL')->countAllResults(),
                'total_tugas'     => $tugasModel->where('guru_id', $userId)->where('deleted_at IS NULL')->countAllResults(),
                'total_ujian'     => $ujianModel->where('guru_id', $userId)->where('deleted_at IS NULL')->countAllResults(),
                'pending_grading' => $pengumpulanModel->join('tugas', 'tugas.id = pengumpulan_tugas.tugas_id')
                                                      ->where('tugas.guru_id', $userId)
                                                      ->where('pengumpulan_tugas.nilai IS NULL')
                                                      ->countAllResults(),
            ];

            // Active sessions
            $data['active_absensi'] = $absensiModel->select('absensi.*, kelas.nama_kelas')
                                                   ->join('kelas', 'kelas.id = absensi.kelas_id')
                                                   ->where('absensi.guru_id', $userId)
                                                   ->where('absensi.status', 'buka')
                                                   ->findAll();

            return view('dashboard/guru', $data);
        }

        if ($role === 'siswa') {
            // Classes followed
            $classes = $kelasModel->getBySiswa($userId);
            $data['kelas'] = $classes;

            $kelasIds = array_column($classes, 'id') ?: [0];

            // Active assignments
            $data['tugas'] = $tugasModel->getAktifBySiswa($userId);

            // Active exams
            $data['ujian'] = $ujianModel->getAktifBySiswa($userId);

            // Active Attendance Sessions to fill
            $db = \Config\Database::connect();
            $data['active_absensi'] = $db->table('absensi')
                                         ->select('absensi.*, kelas.nama_kelas, detail_absensi.status as status_absen')
                                         ->join('kelas', 'kelas.id = absensi.kelas_id')
                                         ->join('kelas_siswa', 'kelas_siswa.kelas_id = kelas.id')
                                         ->join('detail_absensi', 'detail_absensi.absensi_id = absensi.id AND detail_absensi.siswa_id = ' . $userId, 'left')
                                         ->where('kelas_siswa.siswa_id', $userId)
                                         ->where('absensi.status', 'buka')
                                         ->get()->getResultArray();

            return view('dashboard/siswa', $data);
        }

        return redirect()->to('/login');
    }
}
