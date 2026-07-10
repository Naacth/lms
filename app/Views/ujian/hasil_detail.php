<?= $this->extend('layouts/layout') ?>
<?= $this->section('styles') ?>
<style>
.review-soal {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 16px;
    padding: 1.5rem;
    margin-bottom: 1.25rem;
}
.review-soal.benar   { border-color: rgba(34,197,94,0.4);  background: rgba(34,197,94,0.05); }
.review-soal.salah   { border-color: rgba(239,68,68,0.4);   background: rgba(239,68,68,0.05); }
.review-soal.kosong  { border-color: rgba(234,179,8,0.3);   background: rgba(234,179,8,0.03); }
.pilihan-review {
    padding: 0.5rem 0.75rem;
    border-radius: 8px;
    margin-bottom: 0.4rem;
    display: flex; align-items: center; gap: 0.6rem;
    font-size: 0.9rem;
}
.pilihan-review.benar-label { background: rgba(34,197,94,0.15); color: #86efac; }
.pilihan-review.salah-label { background: rgba(239,68,68,0.15);  color: #fca5a5; }
.pilihan-review.jawaban-saya { outline: 2px solid rgba(99,102,241,0.6); }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="content-area">
    <div class="d-flex align-items-center mb-4 gap-3">
        <a href="/ujian" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
        <div>
            <h5 class="fw-bold text-white mb-0">Review Jawaban</h5>
            <small class="text-secondary"><?= esc($hasil['judul']) ?> &bull; <?= esc($hasil['nama_lengkap']) ?></small>
        </div>
    </div>

    <!-- Score Summary -->
    <div class="glass-card mb-4">
        <div class="row g-3 text-center">
            <div class="col-md-3">
                <small class="text-secondary d-block">Nilai</small>
                <span class="fw-black <?= $hasil['lulus'] ? 'text-success' : 'text-danger' ?>" style="font-size: 2rem;">
                    <?= number_format($hasil['nilai'], 1) ?>
                </span>
            </div>
            <div class="col-md-3">
                <small class="text-secondary d-block">Status</small>
                <?php if ($hasil['lulus']): ?>
                    <span class="badge bg-success mt-1">Lulus</span>
                <?php else: ?>
                    <span class="badge bg-danger mt-1">Tidak Lulus</span>
                <?php endif; ?>
            </div>
            <div class="col-md-3">
                <small class="text-secondary d-block">Benar / Salah</small>
                <span class="text-success fw-bold"><?= $hasil['total_benar'] ?></span>
                <span class="text-secondary"> / </span>
                <span class="text-danger fw-bold"><?= $hasil['total_salah'] ?></span>
            </div>
            <div class="col-md-3">
                <small class="text-secondary d-block">Passing Grade</small>
                <span class="text-warning fw-bold"><?= $hasil['passing_grade'] ?></span>
            </div>
        </div>
    </div>

    <!-- Soal Review -->
    <?php foreach ($soalList as $i => $soal): ?>
    <?php
        $jawabanSiswa = $jawabanMap[$soal['id']] ?? null;
        $isBenar = ($soal['jenis'] === 'pilihan_ganda') && $jawabanSiswa === $soal['jawaban_benar'];
        $isSalah = ($soal['jenis'] === 'pilihan_ganda') && $jawabanSiswa && !$isBenar;
        $statusClass = $isBenar ? 'benar' : ($isSalah ? 'salah' : 'kosong');
    ?>
    <div class="review-soal <?= $statusClass ?>">
        <div class="d-flex gap-3 mb-3">
            <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
                 style="width:36px;height:36px;font-weight:800;font-size:0.85rem;
                 background: <?= $isBenar ? 'rgba(34,197,94,0.25)' : ($isSalah ? 'rgba(239,68,68,0.25)' : 'rgba(234,179,8,0.2)') ?>;
                 color: <?= $isBenar ? '#22c55e' : ($isSalah ? '#ef4444' : '#eab308') ?>;">
                <?= $i+1 ?>
            </div>
            <p class="text-white mb-0 flex-grow-1" style="line-height: 1.7;"><?= esc($soal['pertanyaan']) ?></p>
            <div class="flex-shrink-0">
                <?php if ($isBenar): ?>
                    <i class="bi bi-check-circle-fill text-success fs-5"></i>
                <?php elseif ($isSalah): ?>
                    <i class="bi bi-x-circle-fill text-danger fs-5"></i>
                <?php else: ?>
                    <i class="bi bi-dash-circle text-warning fs-5"></i>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($soal['jenis'] === 'pilihan_ganda'): ?>
        <?php foreach (['a','b','c','d','e'] as $opt):
            if (empty($soal["pilihan_{$opt}"])) continue;
            $isJawabanBenar = $soal['jawaban_benar'] === $opt;
            $isJawabanSiswa = $jawabanSiswa === $opt;
            $cls = '';
            if ($isJawabanBenar) $cls = 'benar-label';
            elseif ($isJawabanSiswa) $cls = 'salah-label';
            $siswaKls = $isJawabanSiswa ? 'jawaban-saya' : '';
        ?>
        <div class="pilihan-review <?= $cls ?> <?= $siswaKls ?>">
            <span style="width:24px;height:24px;border-radius:50%;background:rgba(255,255,255,0.1);
                  display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.8rem;flex-shrink:0;">
                <?= strtoupper($opt) ?>
            </span>
            <span><?= esc($soal["pilihan_{$opt}"]) ?></span>
            <?php if ($isJawabanBenar): ?>
                <i class="bi bi-check2 ms-auto text-success fw-bold"></i>
            <?php endif; ?>
            <?php if ($isJawabanSiswa && !$isJawabanBenar): ?>
                <small class="ms-auto text-danger">Jawaban Anda</small>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>

        <?php if ($soal['pembahasan']): ?>
        <div class="mt-3 p-3 rounded" style="background: rgba(99,102,241,0.1); border: 1px solid rgba(99,102,241,0.2);">
            <small class="text-primary fw-semibold d-block mb-1"><i class="bi bi-lightbulb-fill me-1"></i>Pembahasan</small>
            <small class="text-secondary"><?= esc($soal['pembahasan']) ?></small>
        </div>
        <?php endif; ?>

        <?php else: ?>
        <!-- Esai -->
        <div class="mt-2">
            <small class="text-secondary d-block mb-1">Jawaban Anda:</small>
            <div class="p-3 rounded" style="background: rgba(255,255,255,0.05);">
                <p class="text-white mb-0 small"><?= $jawabanSiswa ? esc($jawabanSiswa) : '<em class="text-secondary">Tidak dijawab</em>' ?></p>
            </div>
        </div>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>

    <div class="text-center mt-4">
        <a href="/ujian" class="btn btn-gradient-primary px-5">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>
<?= $this->endSection() ?>
