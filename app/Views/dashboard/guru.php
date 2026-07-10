<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<!-- Counter Cards Grid -->
<div class="row mb-4">
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card card-premium p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-bold">Kelas Diajar</span>
                    <h2 class="text-white fw-extrabold m-0 mt-1"><?= $stats['total_kelas'] ?></h2>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 50px; height: 50px; background: var(--primary-gradient);">
                    <i class="bi bi-building-fill fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card card-premium p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-bold">Materi Belajar</span>
                    <h2 class="text-white fw-extrabold m-0 mt-1"><?= $stats['total_materi'] ?></h2>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 50px; height: 50px; background: var(--accent-gradient);">
                    <i class="bi bi-file-earmark-pdf-fill fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card card-premium p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-bold">Perlu Dinilai</span>
                    <h2 class="text-white fw-extrabold m-0 mt-1"><?= $stats['pending_grading'] ?></h2>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 50px; height: 50px; background: var(--danger-gradient);">
                    <i class="bi bi-exclamation-octagon-fill fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card card-premium p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-bold">Ujian CBT</span>
                    <h2 class="text-white fw-extrabold m-0 mt-1"><?= $stats['total_ujian'] ?></h2>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 50px; height: 50px; background: var(--secondary-gradient);">
                    <i class="bi bi-patch-question-fill fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Active Attendance Tracker -->
<?php if (!empty($active_absensi)): ?>
    <?php foreach ($active_absensi as $abs): ?>
        <div class="alert alert-premium alert-premium-warning alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-calendar-check-fill text-warning fs-5"></i>
                    <div>
                        <strong>Sesi Absensi Aktif:</strong> <?= esc($abs['nama_kelas']) ?> - Pertemuan <?= esc($abs['pertemuan_ke']) ?> (<?= esc($abs['materi_pokok']) ?>)
                    </div>
                </div>
                <div>
                    <a href="/absensi/detail/<?= $abs['id'] ?>" class="btn btn-sm btn-dark me-2">Detail & Rekap</a>
                    <form action="/absensi/tutup/<?= $abs['id'] ?>" method="POST" class="d-inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-danger">Tutup Absen</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<div class="row">
    <!-- List Kelas -->
    <div class="col-lg-8 mb-4">
        <div class="card card-premium p-4 h-100">
            <h5 class="fw-bold text-white mb-3"><i class="bi bi-mortarboard-fill text-primary"></i> Kelas Diajar</h5>
            
            <?php if (empty($kelas)): ?>
                <div class="text-center text-secondary py-5">
                    <i class="bi bi-building fs-1 d-block mb-3 text-secondary"></i>
                    <p class="mb-0">Anda belum mengampu kelas apa pun.</p>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($kelas as $kls): ?>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 rounded border border-secondary h-100 d-flex flex-column justify-content-between" style="background: rgba(255,255,255,0.015)">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-primary"><?= esc($kls['kode_mapel']) ?></span>
                                        <span class="badge bg-secondary"><?= esc($kls['semester']) ?></span>
                                    </div>
                                    <h5 class="fw-bold text-white mb-1"><?= esc($kls['nama_kelas']) ?></h5>
                                    <p class="text-secondary small mb-2"><?= esc($kls['nama_mapel']) ?></p>
                                    <small class="text-secondary block"><i class="bi bi-calendar3 me-1"></i> TA: <?= esc($kls['tahun_ajaran']) ?></small>
                                </div>
                                <div class="mt-3">
                                    <a href="/kelas/detail/<?= $kls['id'] ?>" class="btn btn-sm btn-premium w-100">
                                        <i class="bi bi-eye-fill"></i> Kelola Kelas
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Announcements -->
    <div class="col-lg-4 mb-4">
        <div class="card card-premium p-4 h-100">
            <h5 class="fw-bold text-white mb-3"><i class="bi bi-megaphone-fill text-primary"></i> Pengumuman</h5>
            <div class="d-flex flex-column gap-3 overflow-auto" style="max-height: 400px;">
                <?php if (empty($announcements)): ?>
                    <p class="text-secondary text-center small my-4">Tidak ada pengumuman aktif</p>
                <?php else: ?>
                    <?php foreach ($announcements as $ann): ?>
                        <div class="p-3 rounded border border-secondary" style="background: rgba(255,255,255,0.02)">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge badge-gradient-secondary" style="font-size: 0.65rem;"><?= esc($ann['target']) ?></span>
                                <small class="text-secondary" style="font-size: 0.7rem;"><?= date('d M Y', strtotime($ann['created_at'])) ?></small>
                            </div>
                            <h6 class="fw-bold text-white m-0 mb-2"><?= esc($ann['judul']) ?></h6>
                            <p class="text-secondary small m-0 text-truncate-2"><?= esc($ann['isi']) ?></p>
                            <a href="/pengumuman/detail/<?= $ann['id'] ?>" class="btn btn-sm btn-link text-primary p-0 mt-2 text-decoration-none">
                                Baca Selengkapnya <i class="bi bi-arrow-right-short"></i>
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
