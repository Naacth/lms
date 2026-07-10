<?= $this->extend('layouts/layout') ?>
<?= $this->section('content') ?>
<div class="content-area">
    <div class="d-flex align-items-center mb-4 gap-3">
        <a href="/ujian" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
        <h5 class="fw-bold text-white mb-0">Hasil Ujian Anda</h5>
    </div>

    <!-- Score Card -->
    <?php
    $lulus = $hasil['lulus'];
    $nilai = number_format($hasil['nilai'], 1);
    ?>
    <div class="glass-card mb-4 text-center py-5">
        <div class="mb-3" style="font-size: 4rem;"><?= $lulus ? '🎉' : '📚' ?></div>
        <h2 class="fw-black mb-1" style="font-size: 4rem; color: <?= $lulus ? '#22c55e' : '#ef4444' ?>;">
            <?= $nilai ?>
        </h2>
        <p class="text-secondary mb-3">dari <?= $ujian['nilai_max'] ?> &bull; Passing Grade: <?= $ujian['passing_grade'] ?></p>
        <div class="mb-4">
            <?php if ($lulus): ?>
                <span class="badge bg-success" style="font-size: 1rem; padding: 0.5rem 1.5rem;">✓ LULUS</span>
            <?php else: ?>
                <span class="badge bg-danger" style="font-size: 1rem; padding: 0.5rem 1.5rem;">✗ TIDAK LULUS</span>
            <?php endif; ?>
        </div>
        <div class="row g-4 justify-content-center" style="max-width: 500px; margin: 0 auto;">
            <div class="col-4">
                <div class="text-success">
                    <div style="font-size: 2rem; font-weight: 800;"><?= $hasil['total_benar'] ?></div>
                    <small class="text-secondary">Benar</small>
                </div>
            </div>
            <div class="col-4">
                <div class="text-danger">
                    <div style="font-size: 2rem; font-weight: 800;"><?= $hasil['total_salah'] ?></div>
                    <small class="text-secondary">Salah</small>
                </div>
            </div>
            <div class="col-4">
                <div class="text-warning">
                    <div style="font-size: 2rem; font-weight: 800;">
                        <?= $hasil['total_soal'] - $hasil['total_benar'] - $hasil['total_salah'] ?>
                    </div>
                    <small class="text-secondary">Kosong</small>
                </div>
            </div>
        </div>
    </div>

    <?php if ($ujian['tampilkan_hasil']): ?>
    <div class="text-center mb-4">
        <a href="/ujian/hasil/detail/<?= $hasil['id'] ?>" class="btn btn-gradient-primary px-5">
            <i class="bi bi-eye me-2"></i>Review Jawaban
        </a>
        <a href="/ujian" class="btn btn-outline-secondary ms-3 px-5">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
    <?php else: ?>
    <div class="text-center">
        <a href="/ujian" class="btn btn-gradient-primary px-5">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar Ujian
        </a>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
