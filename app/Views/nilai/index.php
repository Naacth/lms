<?= $this->extend('layouts/layout') ?>
<?= $this->section('content') ?>
<div class="content-area">
    <div class="mb-4">
        <h5 class="fw-bold text-white mb-1">Rekap Nilai</h5>
        <small class="text-secondary">Pilih kelas untuk melihat dan menghitung nilai akhir siswa</small>
    </div>

    <?php if (empty($kelasList)): ?>
        <div class="glass-card text-center py-5">
            <i class="bi bi-building-x text-secondary" style="font-size: 3rem;"></i>
            <p class="text-secondary mt-3">Belum ada kelas yang tersedia.</p>
        </div>
    <?php else: ?>
    <div class="row g-4">
        <?php foreach ($kelasList as $kelas): ?>
        <div class="col-md-6 col-lg-4">
            <div class="glass-card h-100">
                <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="stat-icon-box" style="width:48px;height:48px;font-size:1.3rem;">
                        <i class="bi bi-award-fill"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-white mb-1"><?= esc($kelas['nama_kelas']) ?></h6>
                        <span class="badge badge-gradient-primary"><?= esc($kelas['nama_mapel'] ?? '') ?></span>
                    </div>
                </div>
                <small class="text-secondary d-block mb-3">
                    <i class="bi bi-person-fill me-1"></i><?= esc($kelas['nama_guru'] ?? '-') ?>
                </small>
                <div class="d-flex gap-2">
                    <a href="/nilai/kelas/<?= $kelas['id'] ?>" class="btn btn-gradient-primary btn-sm flex-grow-1">
                        <i class="bi bi-table me-1"></i>Lihat Nilai
                    </a>
                    <a href="/nilai/export/<?= $kelas['id'] ?>" class="btn btn-outline-success btn-sm" title="Export CSV">
                        <i class="bi bi-file-earmark-spreadsheet"></i>
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
