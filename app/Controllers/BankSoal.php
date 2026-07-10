<?php

namespace App\Controllers;

use App\Models\SoalModel;
use App\Models\MataPelajaranModel;

class BankSoal extends BaseController
{
    protected SoalModel $soalModel;
    protected MataPelajaranModel $mapelModel;

    public function __construct()
    {
        $this->soalModel  = new SoalModel();
        $this->mapelModel = new MataPelajaranModel();
    }

    public function index()
    {
        $role    = session()->get('role_slug');
        $userId  = session()->get('user_id');
        $mapelId = $this->request->getGet('mapel_id');

        if ($role === 'admin') {
            // Admin melihat semua soal dari bank soal
            $builder = $this->soalModel
                ->select('soal.*, mata_pelajaran.nama_mapel, users.nama_lengkap as nama_guru')
                ->join('mata_pelajaran', 'mata_pelajaran.id = soal.mapel_id', 'left')
                ->join('users', 'users.id = soal.guru_id', 'left')
                ->where('soal.is_bank_soal', 1)
                ->where('soal.deleted_at IS NULL');
            if ($mapelId) {
                $builder->where('soal.mapel_id', $mapelId);
            }
            $soalList = $builder->orderBy('soal.created_at', 'DESC')->findAll();
        } else {
            $soalList = $this->soalModel->getBankSoal($userId, $mapelId ?: null);
            // Enrich with mapel name
            foreach ($soalList as &$s) {
                $mapel = $this->mapelModel->find($s['mapel_id']);
                $s['nama_mapel'] = $mapel['nama_mapel'] ?? '-';
            }
        }

        $mapelList = $this->mapelModel->findAll();

        return view('banksoal/index', [
            'title'      => 'Bank Soal',
            'page_title' => 'Bank Soal',
            'soalList'   => $soalList,
            'mapelList'  => $mapelList,
            'mapelId'    => $mapelId,
        ]);
    }

    public function create()
    {
        $mapelList = $this->mapelModel->findAll();
        return view('banksoal/create', [
            'title'      => 'Tambah Soal Bank',
            'page_title' => 'Bank Soal - Tambah Soal',
            'mapelList'  => $mapelList,
        ]);
    }

    public function store()
    {
        $userId = session()->get('user_id');

        $rules = [
            'mapel_id'     => 'required|integer',
            'pertanyaan'   => 'required|min_length[5]',
            'jenis'        => 'required|in_list[pilihan_ganda,esai]',
            'bobot'        => 'required|numeric',
            'kategori'     => 'permit_empty|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(', ', $this->validator->getErrors()));
        }

        $jenis = $this->request->getPost('jenis');

        $data = [
            'mapel_id'      => $this->request->getPost('mapel_id'),
            'guru_id'       => $userId,
            'pertanyaan'    => $this->request->getPost('pertanyaan'),
            'jenis'         => $jenis,
            'bobot'         => $this->request->getPost('bobot'),
            'kategori'      => $this->request->getPost('kategori'),
            'pembahasan'    => $this->request->getPost('pembahasan'),
            'is_bank_soal'  => 1,
            'ujian_id'      => null,
        ];

        if ($jenis === 'pilihan_ganda') {
            $data['pilihan_a']    = $this->request->getPost('pilihan_a');
            $data['pilihan_b']    = $this->request->getPost('pilihan_b');
            $data['pilihan_c']    = $this->request->getPost('pilihan_c');
            $data['pilihan_d']    = $this->request->getPost('pilihan_d');
            $data['pilihan_e']    = $this->request->getPost('pilihan_e');
            $data['jawaban_benar'] = $this->request->getPost('jawaban_benar');
        }

        $this->soalModel->insert($data);
        return redirect()->to('/banksoal')->with('success', 'Soal berhasil ditambahkan ke bank soal.');
    }

    public function edit(int $id)
    {
        $soal = $this->soalModel->find($id);
        if (!$soal || $soal['is_bank_soal'] != 1) {
            return redirect()->to('/banksoal')->with('error', 'Soal tidak ditemukan.');
        }

        // Only owner or admin can edit
        $role   = session()->get('role_slug');
        $userId = session()->get('user_id');
        if ($role !== 'admin' && $soal['guru_id'] != $userId) {
            return redirect()->to('/banksoal')->with('error', 'Anda tidak memiliki akses.');
        }

        $mapelList = $this->mapelModel->findAll();
        return view('banksoal/edit', [
            'title'      => 'Edit Soal Bank',
            'page_title' => 'Bank Soal - Edit Soal',
            'soal'       => $soal,
            'mapelList'  => $mapelList,
        ]);
    }

    public function update(int $id)
    {
        $soal = $this->soalModel->find($id);
        if (!$soal) {
            return redirect()->to('/banksoal')->with('error', 'Soal tidak ditemukan.');
        }

        $role   = session()->get('role_slug');
        $userId = session()->get('user_id');
        if ($role !== 'admin' && $soal['guru_id'] != $userId) {
            return redirect()->to('/banksoal')->with('error', 'Anda tidak memiliki akses.');
        }

        $jenis = $this->request->getPost('jenis');
        $data  = [
            'mapel_id'    => $this->request->getPost('mapel_id'),
            'pertanyaan'  => $this->request->getPost('pertanyaan'),
            'jenis'       => $jenis,
            'bobot'       => $this->request->getPost('bobot'),
            'kategori'    => $this->request->getPost('kategori'),
            'pembahasan'  => $this->request->getPost('pembahasan'),
        ];

        if ($jenis === 'pilihan_ganda') {
            $data['pilihan_a']     = $this->request->getPost('pilihan_a');
            $data['pilihan_b']     = $this->request->getPost('pilihan_b');
            $data['pilihan_c']     = $this->request->getPost('pilihan_c');
            $data['pilihan_d']     = $this->request->getPost('pilihan_d');
            $data['pilihan_e']     = $this->request->getPost('pilihan_e');
            $data['jawaban_benar'] = $this->request->getPost('jawaban_benar');
        }

        $this->soalModel->update($id, $data);
        return redirect()->to('/banksoal')->with('success', 'Soal berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $soal = $this->soalModel->find($id);
        if (!$soal) {
            return redirect()->to('/banksoal')->with('error', 'Soal tidak ditemukan.');
        }

        $role   = session()->get('role_slug');
        $userId = session()->get('user_id');
        if ($role !== 'admin' && $soal['guru_id'] != $userId) {
            return redirect()->to('/banksoal')->with('error', 'Anda tidak memiliki akses.');
        }

        $this->soalModel->delete($id);
        return redirect()->to('/banksoal')->with('success', 'Soal berhasil dihapus.');
    }
}
