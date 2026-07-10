<?= $this->extend('layouts/layout') ?>
<?= $this->section('content') ?>
<div class="content-area">
    <div class="d-flex align-items-center mb-4 gap-3">
        <a href="/ujian" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
        <div>
            <h5 class="fw-bold text-white mb-0">Buat Ujian Baru</h5>
            <small class="text-secondary">Isi detail ujian terlebih dahulu, lalu tambahkan soal</small>
        </div>
    </div>

    <div class="glass-card">
        <form action="/ujian/store" method="POST">
            <?= csrf_field() ?>
            <div class="row g-4">
                <div class="col-md-8">
                    <label class="form-label-premium">Judul Ujian <span class="text-danger">*</span></label>
                    <input type="text" name="judul" class="form-control form-control-premium"
                           value="<?= old('judul') ?>" placeholder="Contoh: UTS Matematika Kelas X-A" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label-premium">Kelas <span class="text-danger">*</span></label>
                    <select name="kelas_id" class="form-select form-select-premium" required>
                        <option value="">-- Pilih Kelas --</option>
                        <?php foreach ($kelasList as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= old('kelas_id') == $k['id'] ? 'selected' : '' ?>>
                                <?= esc($k['nama_kelas']) ?> — <?= esc($k['nama_mapel'] ?? '') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label-premium">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control form-control-premium" rows="2"
                              placeholder="Petunjuk mengerjakan ujian..."><?= old('deskripsi') ?></textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label-premium">Jenis Ujian <span class="text-danger">*</span></label>
                    <select name="jenis" class="form-select form-select-premium" required>
                        <option value="ulangan" <?= old('jenis') === 'ulangan' ? 'selected' : '' ?>>Ulangan Harian</option>
                        <option value="kuis" <?= old('jenis') === 'kuis' ? 'selected' : '' ?>>Kuis</option>
                        <option value="uts" <?= old('jenis') === 'uts' ? 'selected' : '' ?>>UTS</option>
                        <option value="uas" <?= old('jenis') === 'uas' ? 'selected' : '' ?>>UAS</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label-premium">Durasi (menit) <span class="text-danger">*</span></label>
                    <input type="number" name="durasi_menit" class="form-control form-control-premium"
                           value="<?= old('durasi_menit', 60) ?>" min="5" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label-premium">Nilai Maksimal</label>
                    <input type="number" name="nilai_max" class="form-control form-control-premium"
                           value="<?= old('nilai_max', 100) ?>" min="1">
                </div>
                <div class="col-md-3">
                    <label class="form-label-premium">Passing Grade <span class="text-danger">*</span></label>
                    <input type="number" name="passing_grade" class="form-control form-control-premium"
                           value="<?= old('passing_grade', 70) ?>" min="0" max="100" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label-premium">Waktu Mulai <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="waktu_mulai" class="form-control form-control-premium"
                           value="<?= old('waktu_mulai') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label-premium">Waktu Selesai <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="waktu_selesai" class="form-control form-control-premium"
                           value="<?= old('waktu_selesai') ?>" required>
                </div>

                <!-- Options -->
                <div class="col-12">
                    <div class="glass-card" style="background: rgba(255,255,255,0.03);">
                        <h6 class="text-white fw-semibold mb-3"><i class="bi bi-sliders text-primary me-2"></i>Opsi Ujian</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="acak_soal" id="acakSoal"
                                           <?= old('acak_soal') ? 'checked' : '' ?>>
                                    <label class="form-check-label text-white" for="acakSoal">Acak Urutan Soal</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="acak_jawaban" id="acakJawaban"
                                           <?= old('acak_jawaban') ? 'checked' : '' ?>>
                                    <label class="form-check-label text-white" for="acakJawaban">Acak Pilihan Jawaban</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="tampilkan_hasil" id="tampilkanHasil"
                                           <?= old('tampilkan_hasil') ? 'checked' : '' ?> checked>
                                    <label class="form-check-label text-white" for="tampilkanHasil">Tampilkan Hasil ke Siswa</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <hr class="border-secondary">
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-gradient-primary px-5">
                            <i class="bi bi-arrow-right me-2"></i>Buat & Tambah Soal
                        </button>
                        <a href="/ujian" class="btn btn-outline-secondary px-4">Batal</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
