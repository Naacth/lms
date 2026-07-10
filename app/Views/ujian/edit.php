<?= $this->extend('layouts/layout') ?>
<?= $this->section('content') ?>
<div class="content-area">
    <div class="d-flex align-items-center mb-4 gap-3">
        <a href="/ujian" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
        <div>
            <h5 class="fw-bold text-white mb-0">Edit Ujian</h5>
            <small class="text-secondary"><?= esc($ujian['judul']) ?></small>
        </div>
    </div>

    <div class="glass-card">
        <form action="/ujian/update/<?= $ujian['id'] ?>" method="POST">
            <?= csrf_field() ?>
            <div class="row g-4">
                <div class="col-md-8">
                    <label class="form-label-premium">Judul Ujian</label>
                    <input type="text" name="judul" class="form-control form-control-premium"
                           value="<?= esc($ujian['judul']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label-premium">Kelas</label>
                    <select name="kelas_id" class="form-select form-select-premium" required>
                        <?php foreach ($kelasList as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= $ujian['kelas_id'] == $k['id'] ? 'selected' : '' ?>>
                                <?= esc($k['nama_kelas']) ?> — <?= esc($k['nama_mapel'] ?? '') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label-premium">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control form-control-premium" rows="2"><?= esc($ujian['deskripsi']) ?></textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label-premium">Jenis</label>
                    <select name="jenis" class="form-select form-select-premium">
                        <?php foreach (['ulangan','kuis','uts','uas'] as $j): ?>
                            <option value="<?= $j ?>" <?= $ujian['jenis'] === $j ? 'selected' : '' ?>><?= ucfirst($j) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label-premium">Durasi (menit)</label>
                    <input type="number" name="durasi_menit" class="form-control form-control-premium"
                           value="<?= $ujian['durasi_menit'] ?>" min="5">
                </div>
                <div class="col-md-3">
                    <label class="form-label-premium">Nilai Maksimal</label>
                    <input type="number" name="nilai_max" class="form-control form-control-premium"
                           value="<?= $ujian['nilai_max'] ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label-premium">Passing Grade</label>
                    <input type="number" name="passing_grade" class="form-control form-control-premium"
                           value="<?= $ujian['passing_grade'] ?>" min="0" max="100">
                </div>
                <div class="col-md-6">
                    <label class="form-label-premium">Waktu Mulai</label>
                    <input type="datetime-local" name="waktu_mulai" class="form-control form-control-premium"
                           value="<?= date('Y-m-d\TH:i', strtotime($ujian['waktu_mulai'])) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label-premium">Waktu Selesai</label>
                    <input type="datetime-local" name="waktu_selesai" class="form-control form-control-premium"
                           value="<?= date('Y-m-d\TH:i', strtotime($ujian['waktu_selesai'])) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label-premium">Status</label>
                    <select name="status" class="form-select form-select-premium">
                        <?php foreach (['draft','aktif','selesai'] as $s): ?>
                            <option value="<?= $s ?>" <?= $ujian['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <div class="glass-card" style="background: rgba(255,255,255,0.03);">
                        <h6 class="text-white fw-semibold mb-3"><i class="bi bi-sliders text-primary me-2"></i>Opsi</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="acak_soal" id="acakSoal"
                                           <?= $ujian['acak_soal'] ? 'checked' : '' ?>>
                                    <label class="form-check-label text-white" for="acakSoal">Acak Soal</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="acak_jawaban" id="acakJawaban"
                                           <?= $ujian['acak_jawaban'] ? 'checked' : '' ?>>
                                    <label class="form-check-label text-white" for="acakJawaban">Acak Jawaban</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="tampilkan_hasil" id="tampilkan"
                                           <?= $ujian['tampilkan_hasil'] ? 'checked' : '' ?>>
                                    <label class="form-check-label text-white" for="tampilkan">Tampilkan Hasil</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <hr class="border-secondary">
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-gradient-primary px-5">
                            <i class="bi bi-check-lg me-2"></i>Simpan Perubahan
                        </button>
                        <a href="/ujian/soal/<?= $ujian['id'] ?>" class="btn btn-outline-primary px-4">
                            <i class="bi bi-list-check me-2"></i>Kelola Soal
                        </a>
                        <a href="/ujian" class="btn btn-outline-secondary px-4">Batal</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
