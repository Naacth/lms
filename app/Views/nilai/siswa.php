<?= $this->extend('layouts/layout') ?>
<?= $this->section('content') ?>
<div class="content-area">
    <div class="mb-4">
        <h5 class="fw-bold text-white mb-1">Laporan Hasil Belajar</h5>
        <small class="text-secondary">Rekap nilai Anda di semua kelas dan mata pelajaran</small>
    </div>

    <?php if (empty($nilaiList)): ?>
        <div class="glass-card text-center py-5">
            <i class="bi bi-clipboard2-x text-secondary" style="font-size: 3rem;"></i>
            <p class="text-secondary mt-3">Belum ada data nilai untuk Anda.</p>
        </div>
    <?php else: ?>
    <div class="row g-4">
        <?php foreach ($nilaiList as $n): ?>
        <?php
        $na = (float)($n['nilai_akhir'] ?? 0);
        $lulus = $na >= 70;
        $gradeColors = ['A'=>'#22c55e','B'=>'#6366f1','C'=>'#f59e0b','D'=>'#f97316','E'=>'#ef4444','-'=>'#64748b'];
        $gc = $gradeColors[$n['grade'] ?? '-'] ?? '#64748b';
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="glass-card h-100 position-relative overflow-hidden">
                <!-- Grade badge top right -->
                <div class="position-absolute top-0 end-0 m-3 d-flex align-items-center justify-content-center rounded-circle fw-black"
                     style="width:50px;height:50px;font-size:1.3rem;color:#fff;background:<?= $gc ?>;">
                    <?= $n['grade'] ?? '-' ?>
                </div>
                <h6 class="fw-bold text-white mb-1 pe-4"><?= esc($n['nama_kelas'] ?? '-') ?></h6>
                <span class="badge badge-gradient-primary mb-3"><?= esc($n['nama_mapel'] ?? '-') ?></span>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <small class="text-secondary d-block">Tugas</small>
                        <span class="text-white"><?= number_format($n['nilai_tugas'] ?? 0, 1) ?></span>
                    </div>
                    <div class="col-6">
                        <small class="text-secondary d-block">Kuis</small>
                        <span class="text-white"><?= number_format($n['nilai_kuis'] ?? 0, 1) ?></span>
                    </div>
                    <div class="col-6">
                        <small class="text-secondary d-block">UTS</small>
                        <span class="text-white"><?= number_format($n['nilai_uts'] ?? 0, 1) ?></span>
                    </div>
                    <div class="col-6">
                        <small class="text-secondary d-block">UAS</small>
                        <span class="text-white"><?= number_format($n['nilai_uas'] ?? 0, 1) ?></span>
                    </div>
                </div>

                <hr class="border-secondary my-2">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-secondary d-block">Nilai Akhir</small>
                        <span class="fw-black <?= $lulus ? 'text-success' : 'text-danger' ?>" style="font-size: 1.7rem;">
                            <?= number_format($na, 1) ?>
                        </span>
                    </div>
                    <div class="text-end">
                        <small class="text-secondary d-block">Ranking</small>
                        <span class="text-primary fw-bold fs-5">#<?= $n['ranking'] ?? '-' ?></span>
                    </div>
                </div>
                <?php if ($n['tahun_ajaran']): ?>
                <small class="text-secondary d-block mt-2">
                    <i class="bi bi-calendar3 me-1"></i><?= esc($n['tahun_ajaran']) ?> — <?= ucfirst($n['semester'] ?? '') ?>
                </small>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
