<?php

namespace App\Controllers;

use App\Models\MataPelajaranModel;
use App\Models\LogAktivitasModel;

class MataPelajaran extends BaseController
{
    protected $mapelModel;
    protected $logModel;

    public function __construct()
    {
        $this->mapelModel = new MataPelajaranModel();
        $this->logModel   = new LogAktivitasModel();
    }

    public function index()
    {
        $data = [
            'page_title' => 'Manajemen Mata Pelajaran',
            'mapel'      => $this->mapelModel->where('deleted_at IS NULL')->orderBy('id', 'DESC')->findAll(),
        ];

        return view('mapel/index', $data);
    }

    public function create()
    {
        $data = [
            'page_title' => 'Tambah Mata Pelajaran',
        ];

        return view('mapel/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama_mapel' => 'required|min_length[3]|max_length[150]',
            'kode_mapel' => 'required|max_length[20]|is_unique[mata_pelajaran.kode_mapel]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal: pastikan Kode Mapel unik dan data lengkap.');
        }

        $insertData = [
            'nama_mapel' => $this->request->getPost('nama_mapel'),
            'kode_mapel' => strtoupper($this->request->getPost('kode_mapel')),
            'deskripsi'  => $this->request->getPost('deskripsi'),
            'created_by' => session()->get('user_id'),
        ];

        $this->mapelModel->insert($insertData);
        $mapelId = $this->mapelModel->getInsertID();

        $this->logModel->catat(session()->get('user_id'), 'Tambah Mapel', 'Mata Pelajaran', 'Admin menambahkan mapel baru ID: ' . $mapelId);

        return redirect()->to('/mapel')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $mapel = $this->mapelModel->find($id);
        if (!$mapel) {
            return redirect()->to('/mapel')->with('error', 'Mata pelajaran tidak ditemukan.');
        }

        $data = [
            'page_title' => 'Edit Mata Pelajaran',
            'mapel'      => $mapel,
        ];

        return view('mapel/edit', $data);
    }

    public function update($id)
    {
        $mapel = $this->mapelModel->find($id);
        if (!$mapel) {
            return redirect()->to('/mapel')->with('error', 'Mata pelajaran tidak ditemukan.');
        }

        $rules = [
            'nama_mapel' => 'required|min_length[3]|max_length[150]',
            'kode_mapel' => "required|max_length[20]|is_unique[mata_pelajaran.kode_mapel,id,{$id}]",
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal: pastikan Kode Mapel unik dan data lengkap.');
        }

        $updateData = [
            'nama_mapel' => $this->request->getPost('nama_mapel'),
            'kode_mapel' => strtoupper($this->request->getPost('kode_mapel')),
            'deskripsi'  => $this->request->getPost('deskripsi'),
        ];

        $this->mapelModel->update($id, $updateData);

        $this->logModel->catat(session()->get('user_id'), 'Update Mapel', 'Mata Pelajaran', 'Admin memperbarui mapel ID: ' . $id);

        return redirect()->to('/mapel')->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function delete($id)
    {
        $mapel = $this->mapelModel->find($id);
        if (!$mapel) {
            return redirect()->to('/mapel')->with('error', 'Mata pelajaran tidak ditemukan.');
        }

        $this->mapelModel->delete($id);

        $this->logModel->catat(session()->get('user_id'), 'Hapus Mapel', 'Mata Pelajaran', 'Admin menghapus mapel ID: ' . $id);

        return redirect()->to('/mapel')->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
