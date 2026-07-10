<?php

namespace App\Controllers;

use App\Models\AbsensiModel;
use App\Models\DetailAbsensiModel;
use App\Models\KelasModel;
use App\Models\KelasSiswaModel;
use App\Models\NotifikasiModel;
use App\Models\LogAktivitasModel;

class Absensi extends BaseController
{
    protected $absensiModel;
    protected $detailAbsensiModel;
    protected $kelasModel;
    protected $kelasSiswaModel;
    protected $notifModel;
    protected $logModel;

    public function __construct()
    {
        $this->absensiModel       = new AbsensiModel();
        $this->detailAbsensiModel = new DetailAbsensiModel();
        $this->kelasModel         = new KelasModel();
        $this->kelasSiswaModel    = new KelasSiswaModel();
        $this->notifModel         = new NotifikasiModel();
        $this->logModel           = new LogAktivitasModel();
    }

    public function index()
    {
        $role   = session()->get('role_slug');
        $userId = session()->get('user_id');
        $kelasFilter = $this->request->getGet('kelas_id');

        if ($role === 'guru') {
            $kelas = $this->kelasModel->getByGuru($userId);
            
            $absensi = [];
            if ($kelasFilter) {
                $absensi = $this->absensiModel->getByKelas($kelasFilter);
            } else if (!empty($kelas)) {
                $firstKelasId = $kelas[0]['id'];
                $absensi = $this->absensiModel->getByKelas($firstKelasId);
                $kelasFilter = $firstKelasId;
            }
        } else {
            // Siswa
            $kelas = $this->kelasModel->getBySiswa($userId);
            
            $absensi = [];
            if ($kelasFilter) {
                if ($this->kelasSiswaModel->isEnrolled($kelasFilter, $userId)) {
                    $absensi = $this->absensiModel->select('absensi.*, detail_absensi.status as status_absen, detail_absensi.waktu_absen')
                                                  ->join('detail_absensi', 'detail_absensi.absensi_id = absensi.id AND detail_absensi.siswa_id = ' . $userId, 'left')
                                                  ->where('absensi.kelas_id', $kelasFilter)
                                                  ->orderBy('absensi.tanggal', 'DESC')
                                                  ->findAll();
                } else {
                    return redirect()->to('/absensi')->with('error', 'Akses ditolak.');
                }
            } else if (!empty($kelas)) {
                $firstKelasId = $kelas[0]['id'];
                $absensi = $this->absensiModel->select('absensi.*, detail_absensi.status as status_absen, detail_absensi.waktu_absen')
                                              ->join('detail_absensi', 'detail_absensi.absensi_id = absensi.id AND detail_absensi.siswa_id = ' . $userId, 'left')
                                              ->where('absensi.kelas_id', $firstKelasId)
                                              ->orderBy('absensi.tanggal', 'DESC')
                                              ->findAll();
                $kelasFilter = $firstKelasId;
            }
        }

        $data = [
            'page_title'   => 'Presensi Kehadiran',
            'kelas'        => $kelas,
            'absensi'      => $absensi,
            'kelas_filter' => $kelasFilter,
        ];

        return view('absensi/index', $data);
    }

    public function buka()
    {
        if (session()->get('role_slug') !== 'guru') {
            return redirect()->to('/absensi')->with('error', 'Akses ditolak.');
        }

        $kelasId = $this->request->getPost('kelas_id');
        
        $rules = [
            'kelas_id'     => 'required|is_not_unique[kelas.id]',
            'pertemuan_ke' => 'required|integer',
            'materi_pokok' => 'required|min_length[3]|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal: lengkapi materi pokok dan pertemuan.');
        }

        // Check if there is already an active session for this class
        $activeSession = $this->absensiModel->where('kelas_id', $kelasId)->where('status', 'buka')->first();
        if ($activeSession) {
            return redirect()->back()->withInput()->with('error', 'Sudah ada sesi absensi yang aktif untuk kelas ini.');
        }

        $insertData = [
            'kelas_id'     => $kelasId,
            'guru_id'      => session()->get('user_id'),
            'tanggal'      => date('Y-m-d'),
            'pertemuan_ke' => $this->request->getPost('pertemuan_ke'),
            'materi_pokok' => $this->request->getPost('materi_pokok'),
            'waktu_buka'   => date('Y-m-d H:i:s'),
            'status'       => 'buka',
        ];

        $this->absensiModel->insert($insertData);
        $absId = $this->absensiModel->getInsertID();

        // Log
        $this->logModel->catat(session()->get('user_id'), 'Buka Absensi', 'Absensi', 'Guru membuka sesi absensi ID: ' . $absId);

        // Notify students
        $students = $this->kelasSiswaModel->getSiswaByKelas($kelasId);
        foreach ($students as $student) {
            $this->notifModel->kirim(
                $student['siswa_id'],
                'Presensi Dibuka',
                'Sesi absensi kelas dibuka untuk Pertemuan Ke-' . $insertData['pertemuan_ke'] . '. Silakan segera lakukan absensi!',
                'absensi',
                '/absensi?kelas_id=' . $kelasId,
                $absId
            );
        }

        return redirect()->to('/absensi?kelas_id=' . $kelasId)->with('success', 'Sesi absensi berhasil dibuka.');
    }

    public function tutup($id)
    {
        if (session()->get('role_slug') !== 'guru') {
            return redirect()->to('/absensi')->with('error', 'Akses ditolak.');
        }

        $abs = $this->absensiModel->find($id);
        if (!$abs || (int)$abs['guru_id'] !== (int)session()->get('user_id')) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        // Close session
        $this->absensiModel->update($id, [
            'status'      => 'tutup',
            'waktu_tutup' => date('Y-m-d H:i:s')
        ]);

        // Auto mark un-attended students as 'alpa'
        $students = $this->kelasSiswaModel->getSiswaByKelas($abs['kelas_id']);
        foreach ($students as $st) {
            $exists = $this->detailAbsensiModel->where('absensi_id', $id)->where('siswa_id', $st['siswa_id'])->first();
            if (!$exists) {
                $this->detailAbsensiModel->insert([
                    'absensi_id' => $id,
                    'siswa_id'   => $st['siswa_id'],
                    'status'     => 'alpa',
                    'keterangan' => 'Alpha (Tidak hadir otomatis setelah sesi ditutup)',
                ]);
            }
        }

        $this->logModel->catat(session()->get('user_id'), 'Tutup Absensi', 'Absensi', 'Guru menutup sesi absensi ID: ' . $id);

        return redirect()->back()->with('success', 'Sesi absensi berhasil ditutup. Siswa yang tidak absen otomatis ditandai Alpha.');
    }

    public function detail($id)
    {
        $abs = $this->absensiModel->withDetail()->find($id);
        if (!$abs) {
            return redirect()->to('/absensi')->with('error', 'Sesi absensi tidak ditemukan.');
        }

        $role   = session()->get('role_slug');
        $userId = session()->get('user_id');

        if ($role === 'guru' && (int)$abs['guru_id'] !== (int)$userId) {
            return redirect()->to('/absensi')->with('error', 'Akses ditolak.');
        }

        if ($role === 'siswa') {
            if (!$this->kelasSiswaModel->isEnrolled($abs['kelas_id'], $userId)) {
                return redirect()->to('/absensi')->with('error', 'Akses ditolak.');
            }
        }

        // Fetch students and their check-in details
        $students = $this->kelasSiswaModel->getSiswaByKelas($abs['kelas_id']);
        $detailsRaw = $this->detailAbsensiModel->getByAbsensi($id);
        $details = [];
        foreach ($detailsRaw as $det) {
            $details[$det['siswa_id']] = $det;
        }

        $data = [
            'page_title' => 'Detail Presensi Kelas ' . $abs['nama_kelas'],
            'abs'        => $abs,
            'students'   => $students,
            'details'    => $details,
        ];

        return view('absensi/detail', $data);
    }

    public function hadir($id)
    {
        $abs = $this->absensiModel->find($id);
        if (!$abs || $abs['status'] !== 'buka') {
            return redirect()->back()->with('error', 'Sesi absensi tidak aktif.');
        }

        $role   = session()->get('role_slug');
        $userId = session()->get('user_id');

        // Check if student or teacher editing
        if ($role === 'siswa') {
            if (!$this->kelasSiswaModel->isEnrolled($abs['kelas_id'], $userId)) {
                return redirect()->back()->with('error', 'Akses ditolak.');
            }

            // Student self check-in
            $status = $this->request->getPost('status') ?: 'hadir';
            $keterangan = $this->request->getPost('keterangan') ?: 'Absen Mandiri Siswa';

            // Check if already checked in
            $existing = $this->detailAbsensiModel->where('absensi_id', $id)->where('siswa_id', $userId)->first();
            if ($existing) {
                return redirect()->back()->with('error', 'Anda sudah melakukan presensi.');
            }

            $this->detailAbsensiModel->insert([
                'absensi_id'  => $id,
                'siswa_id'    => $userId,
                'status'      => $status,
                'keterangan'  => $keterangan,
                'waktu_absen' => date('Y-m-d H:i:s'),
            ]);

            $this->logModel->catat($userId, 'Absen Mandiri', 'Absensi', "Siswa melakukan absen {$status} pada sesi ID {$id}");

            return redirect()->back()->with('success', 'Presensi Anda berhasil dicatat.');
        }

        // Guru manually updating student attendance status
        if ($role === 'guru') {
            if ((int)$abs['guru_id'] !== (int)$userId) {
                return redirect()->back()->with('error', 'Akses ditolak.');
            }

            $siswaId    = $this->request->getPost('siswa_id');
            $status     = $this->request->getPost('status');
            $keterangan = $this->request->getPost('keterangan');

            $existing = $this->detailAbsensiModel->where('absensi_id', $id)->where('siswa_id', $siswaId)->first();
            
            $detailData = [
                'absensi_id'  => $id,
                'siswa_id'    => $siswaId,
                'status'      => $status,
                'keterangan'  => $keterangan ?: 'Diubah oleh Guru',
                'waktu_absen' => date('Y-m-d H:i:s'),
            ];

            if ($existing) {
                $this->detailAbsensiModel->update($existing['id'], $detailData);
            } else {
                $this->detailAbsensiModel->insert($detailData);
            }

            $this->logModel->catat(session()->get('user_id'), 'Ubah Absen Siswa', 'Absensi', "Guru mengubah absensi Siswa ID {$siswaId} menjadi {$status} pada sesi ID {$id}");

            return redirect()->back()->with('success', 'Status presensi siswa berhasil diupdate.');
        }

        return redirect()->back()->with('error', 'Akses ditolak.');
    }

    public function rekapKelas($kelasId)
    {
        $role   = session()->get('role_slug');
        $userId = session()->get('user_id');

        $kelas = $this->kelasModel->withDetail()->find($kelasId);
        if (!$kelas) {
            return redirect()->to('/absensi')->with('error', 'Kelas tidak ditemukan.');
        }

        if ($role === 'guru' && (int)$kelas['guru_id'] !== (int)$userId) {
            return redirect()->to('/absensi')->with('error', 'Akses ditolak.');
        }

        // Get all meetings (Absensi sessions)
        $meetings = $this->absensiModel->where('kelas_id', $kelasId)->orderBy('pertemuan_ke', 'ASC')->findAll();
        
        // Get students in the class
        $students = $this->kelasSiswaModel->getSiswaByKelas($kelasId);

        // Fetch detail presence mapping
        $presenceMap = [];
        $db = \Config\Database::connect();
        $details = $db->table('detail_absensi da')
                      ->select('da.absensi_id, da.siswa_id, da.status')
                      ->join('absensi a', 'a.id = da.absensi_id')
                      ->where('a.kelas_id', $kelasId)
                      ->get()->getResultArray();

        foreach ($details as $det) {
            $presenceMap[$det['siswa_id']][$det['absensi_id']] = $det['status'];
        }

        $data = [
            'page_title'   => 'Rekap Absensi Kelas: ' . $kelas['nama_kelas'],
            'kelas'        => $kelas,
            'meetings'     => $meetings,
            'students'     => $students,
            'presence_map' => $presenceMap,
        ];

        return view('absensi/rekap', $data);
    }
}
