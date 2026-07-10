<?= $this->extend('layouts/layout') ?>
<?= $this->section('styles') ?>
<style>
.pilihan-section { display: none; }
.pilihan-section.show { display: block; }
.soal-card {
    border-left: 3px solid var(--primary);
    background: rgba(99,102,241,0.06);
    border-radius: 10px;
    padding: 1rem 1.25rem;
    margin-bottom: 0.75rem;
    transition: 0.2s;
}
.soal-card:hover { background: rgba(99,102,241,0.12); }
.soal-number { 
    background: var(--gradient-primary);
    color: #fff;
    border-radius: 50%;
    width: 32px; height: 32px;
    display: flex; align-items: center; justify-content: center;
    font-weight: bold; font-size: 0.85rem; flex-shrink: 0;
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="content-area">
    <div class="d-flex align-items-center mb-4 gap-3">
        <a href="/ujian" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
        <div class="flex-grow-1">
            <h5 class="fw-bold text-white mb-0">Kelola Soal Ujian</h5>
            <small class="text-secondary"><?= esc($ujian['judul']) ?> &bull; <?= esc($ujian['nama_kelas'] ?? '') ?></small>
        </div>
        <div class="d-flex gap-2">
            <a href="/ujian/edit/<?= $ujian['id'] ?>" class="btn btn-sm btn-outline-warning">
                <i class="bi bi-gear me-1"></i>Edit Ujian
            </a>
            <a href="/ujian/hasil/<?= $ujian['id'] ?>" class="btn btn-sm btn-outline-info">
                <i class="bi bi-bar-chart-fill me-1"></i>Lihat Hasil
            </a>
        </div>
    </div>

    <!-- Info Bar -->
    <div class="glass-card mb-4">
        <div class="row g-3">
            <div class="col-md-3 text-center">
                <small class="text-secondary d-block">Total Soal</small>
                <span class="h4 fw-bold text-primary"><?= count($soalList) ?></span>
            </div>
            <div class="col-md-3 text-center">
                <small class="text-secondary d-block">Durasi</small>
                <span class="h4 fw-bold text-white"><?= $ujian['durasi_menit'] ?><small class="text-secondary fs-6"> menit</small></span>
            </div>
            <div class="col-md-3 text-center">
                <small class="text-secondary d-block">Passing Grade</small>
                <span class="h4 fw-bold text-warning"><?= $ujian['passing_grade'] ?></span>
            </div>
            <div class="col-md-3 text-center">
                <small class="text-secondary d-block">Status</small>
                <span class="badge badge-gradient-primary fs-6"><?= ucfirst($ujian['status']) ?></span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Daftar Soal -->
        <div class="col-lg-7">
            <div class="glass-card">
                <h6 class="fw-semibold text-white mb-3">
                    <i class="bi bi-list-ol text-primary me-2"></i>Daftar Soal (<?= count($soalList) ?>)
                </h6>
                <?php if (empty($soalList)): ?>
                    <div class="text-center py-4">
                        <i class="bi bi-question-circle text-secondary" style="font-size: 2.5rem;"></i>
                        <p class="text-secondary mt-2">Belum ada soal. Tambahkan soal di sebelah kanan.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($soalList as $i => $soal): ?>
                    <div class="soal-card">
                        <div class="d-flex align-items-start gap-3">
                            <div class="soal-number"><?= $i + 1 ?></div>
                            <div class="flex-grow-1">
                                <p class="text-white mb-2" style="font-size: 0.9rem;"><?= esc($soal['pertanyaan']) ?></p>
                                <?php if ($soal['jenis'] === 'pilihan_ganda'): ?>
                                <div class="row g-1">
                                    <?php foreach (['a','b','c','d','e'] as $opt):
                                        if (empty($soal["pilihan_{$opt}"])) continue;
                                        $isBenar = $soal['jawaban_benar'] === $opt;
                                    ?>
                                    <div class="col-12">
                                        <small class="<?= $isBenar ? 'text-success fw-bold' : 'text-secondary' ?>">
                                            <?= $isBenar ? '✓' : '○' ?> <?= strtoupper($opt) ?>. <?= esc($soal["pilihan_{$opt}"]) ?>
                                        </small>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php else: ?>
                                    <small class="text-secondary"><i class="bi bi-pencil me-1"></i>Soal Esai</small>
                                <?php endif; ?>
                                <div class="d-flex align-items-center gap-2 mt-2">
                                    <span class="badge bg-primary bg-opacity-20 text-primary">Bobot: <?= $soal['bobot'] ?></span>
                                    <?php if ($soal['kategori']): ?>
                                        <span class="badge bg-secondary bg-opacity-50"><?= esc($soal['kategori']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                <form action="/ujian/soal/delete/<?= $soal['id'] ?>" method="POST"
                                      onsubmit="return confirm('Hapus soal ini?')">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Form Tambah Soal -->
        <div class="col-lg-5">
            <div class="glass-card sticky-top" style="top: 80px;">
                <h6 class="fw-semibold text-white mb-3">
                    <i class="bi bi-plus-circle-fill text-primary me-2"></i>Tambah Soal Baru
                </h6>
                <form action="/ujian/soal/store/<?= $ujian['id'] ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label-premium small">Jenis</label>
                                <select name="jenis" class="form-select form-select-premium form-select-sm" id="jenisSelect">
                                    <option value="pilihan_ganda">Pilihan Ganda</option>
                                    <option value="esai">Esai</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label-premium small">Bobot</label>
                                <input type="number" name="bobot" class="form-control form-control-premium form-control-sm" value="1" min="1">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-premium small">Pertanyaan *</label>
                        <textarea name="pertanyaan" class="form-control form-control-premium" rows="3"
                                  required placeholder="Tulis pertanyaan..."></textarea>
                    </div>

                    <!-- Pilihan jawaban -->
                    <div id="pilihanSection" class="pilihan-section show">
                        <label class="form-label-premium small mb-2">Pilihan Jawaban</label>
                        <?php foreach (['a','b','c','d','e'] as $opt): ?>
                        <div class="input-group mb-2 input-group-sm">
                            <span class="input-group-text bg-dark border-secondary text-primary fw-bold" style="min-width: 32px;"><?= strtoupper($opt) ?></span>
                            <input type="text" name="pilihan_<?= $opt ?>" class="form-control form-control-premium"
                                   placeholder="Pilihan <?= strtoupper($opt) ?>">
                        </div>
                        <?php endforeach; ?>
                        <div class="mb-3">
                            <label class="form-label-premium small">Jawaban Benar</label>
                            <select name="jawaban_benar" class="form-select form-select-premium form-select-sm">
                                <?php foreach (['a','b','c','d','e'] as $opt): ?>
                                    <option value="<?= $opt ?>">Pilihan <?= strtoupper($opt) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label-premium small">Kategori (opsional)</label>
                        <input type="text" name="kategori" class="form-control form-control-premium form-control-sm"
                               placeholder="Bab 1, Mudah, dsb">
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="tambah_ke_bank" id="tambahKeBankSwitch">
                            <label class="form-check-label text-secondary small" for="tambahKeBankSwitch">
                                Simpan juga ke Bank Soal
                            </label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-gradient-primary w-100">
                        <i class="bi bi-plus-lg me-2"></i>Tambah Soal
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('jenisSelect').addEventListener('change', function () {
    document.getElementById('pilihanSection').classList.toggle('show', this.value === 'pilihan_ganda');
});
</script>
<?= $this->endSection() ?>
