<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-premium p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-white m-0"><i class="bi bi-clipboard-plus-fill text-primary"></i> Buat Tugas Baru</h4>
                <a href="/tugas" class="btn btn-premium-outline btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>

            <form action="/tugas/store" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                
                <div class="mb-3">
                    <label for="kelas_id" class="form-label text-secondary small fw-semibold">Pilih Kelas Sasaran</label>
                    <select name="kelas_id" id="kelas_id" class="form-select form-select-premium" required>
                        <?php foreach ($kelas as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= ($kelas_filter == $k['id']) ? 'selected' : '' ?>><?= esc($k['nama_kelas']) ?> (<?= esc($k['nama_mapel']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="judul" class="form-label text-secondary small fw-semibold">Judul Tugas</label>
                    <input type="text" name="judul" id="judul" class="form-control form-control-premium" required placeholder="Contoh: Tugas Praktikum 1 - Laporan Percobaan" value="<?= old('judul') ?>">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="deadline" class="form-label text-secondary small fw-semibold">Batas Pengumpulan (Deadline)</label>
                        <input type="datetime-local" name="deadline" id="deadline" class="form-control form-control-premium" required value="<?= old('deadline') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="nilai_max" class="form-label text-secondary small fw-semibold">Nilai Maksimal</label>
                        <input type="number" name="nilai_max" id="nilai_max" class="form-control form-control-premium" required value="100" placeholder="100">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="file_lampiran" class="form-label text-secondary small fw-semibold">Unggah Lampiran Pendukung (Maks. 15MB, opsional)</label>
                    <input type="file" name="file_lampiran" id="file_lampiran" class="form-control form-control-premium">
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label text-secondary small fw-semibold">Deskripsi / Detail Instruksi Tugas</label>
                    <textarea name="deskripsi" id="deskripsi" rows="5" class="form-control form-control-premium" placeholder="Tulis rincian soal atau panduan pengerjaan tugas..."><?= old('deskripsi') ?></textarea>
                </div>

                <div class="mb-4">
                    <label for="status" class="form-label text-secondary small fw-semibold">Status Penerbitan</label>
                    <select name="status" id="status" class="form-select form-select-premium" required>
                        <option value="aktif">Aktif (Tugaskan sekarang)</option>
                        <option value="draft">Draft (Simpan draft)</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-premium"><i class="bi bi-save-fill"></i> Buat & Bagikan Tugas</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
