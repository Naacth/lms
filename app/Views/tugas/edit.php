<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-premium p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-white m-0"><i class="bi bi-pencil-square text-primary"></i> Edit Tugas</h4>
                <a href="/tugas?kelas_id=<?= $tugas['kelas_id'] ?>" class="btn btn-premium-outline btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>

            <form action="/tugas/update/<?= $tugas['id'] ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                
                <div class="mb-3">
                    <label for="kelas_id" class="form-label text-secondary small fw-semibold">Pilih Kelas</label>
                    <select name="kelas_id" id="kelas_id" class="form-select form-select-premium" required>
                        <?php foreach ($kelas as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= ($tugas['kelas_id'] == $k['id']) ? 'selected' : '' ?>><?= esc($k['nama_kelas']) ?> (<?= esc($k['nama_mapel']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="judul" class="form-label text-secondary small fw-semibold">Judul Tugas</label>
                    <input type="text" name="judul" id="judul" class="form-control form-control-premium" required value="<?= old('judul', $tugas['judul']) ?>">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="deadline" class="form-label text-secondary small fw-semibold">Batas Pengumpulan (Deadline)</label>
                        <?php
                        // Format to HTML datetime-local format
                        $deadlineFormatted = date('Y-m-d\TH:i', strtotime($tugas['deadline']));
                        ?>
                        <input type="datetime-local" name="deadline" id="deadline" class="form-control form-control-premium" required value="<?= old('deadline', $deadlineFormatted) ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="nilai_max" class="form-label text-secondary small fw-semibold">Nilai Maksimal</label>
                        <input type="number" name="nilai_max" id="nilai_max" class="form-control form-control-premium" required value="<?= old('nilai_max', $tugas['nilai_max']) ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="file_lampiran" class="form-label text-secondary small fw-semibold">Ganti File Lampiran (Kosongkan jika tidak ganti)</label>
                    <input type="file" name="file_lampiran" id="file_lampiran" class="form-control form-control-premium">
                    <?php if (!empty($tugas['file_lampiran'])): ?>
                        <small class="text-info d-block mt-1">Lampiran saat ini: <a href="/uploads/tugas/<?= $tugas['file_lampiran'] ?>" target="_blank" class="text-primary text-decoration-none fw-semibold"><i class="bi bi-file-earmark-check"></i> <?= esc($tugas['file_lampiran']) ?></a></small>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label text-secondary small fw-semibold">Deskripsi / Detail Instruksi Tugas</label>
                    <textarea name="deskripsi" id="deskripsi" rows="5" class="form-control form-control-premium"><?= old('deskripsi', $tugas['deskripsi']) ?></textarea>
                </div>

                <div class="mb-4">
                    <label for="status" class="form-label text-secondary small fw-semibold">Status Penerbitan</label>
                    <select name="status" id="status" class="form-select form-select-premium" required>
                        <option value="aktif" <?= ($tugas['status'] === 'aktif') ? 'selected' : '' ?>>Aktif</option>
                        <option value="draft" <?= ($tugas['status'] === 'draft') ? 'selected' : '' ?>>Draft</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-premium"><i class="bi bi-save-fill"></i> Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
