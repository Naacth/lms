<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<!-- Welcome Banner -->
<div class="card card-premium p-4 mb-4 border-0" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.2) 0%, rgba(236, 72, 153, 0.2) 100%), var(--bg-card);">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h3 class="fw-bold text-white mb-2">Halo, <?= esc(session()->get('user_nama')) ?>! 👋</h3>
            <p class="text-secondary mb-0">Selamat datang kembali di portal pembelajaran digital. Periksa tugas dan ujian aktif Anda di bawah ini.</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <span class="badge badge-gradient-primary py-2 px-3 fs-6 rounded-pill">Siswa Aktif</span>
        </div>
    </div>
</div>

<!-- Active Attendance Alert -->
<?php if (!empty($active_absensi)): ?>
    <?php foreach ($active_absensi as $abs): ?>
        <div class="alert alert-premium alert-premium-warning alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-calendar-check-fill text-warning fs-5"></i>
                    <div>
                        <strong>Presensi Kehadiran Terbuka:</strong> <?= esc($abs['nama_kelas']) ?> - Pertemuan <?= esc($abs['pertemuan_ke']) ?>
                    </div>
                </div>
                <div>
                    <?php if (empty($abs['status_absen'])): ?>
                        <form action="/absensi/hadir/<?= $abs['id'] ?>" method="POST" class="d-inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="status" value="hadir">
                            <button type="submit" class="btn btn-sm btn-warning fw-semibold px-3">Hadir Sekarang</button>
                        </form>
                    <?php else: ?>
                        <span class="badge bg-success py-2 px-3"><i class="bi bi-check-lg"></i> Absen tercatat: <?= esc(ucfirst($abs['status_absen'])) ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<div class="row">
    <!-- Main Column -->
    <div class="col-lg-8">
        
        <!-- Ujian Aktif -->
        <div class="card card-premium p-4 mb-4">
            <h5 class="fw-bold text-white mb-3"><i class="bi bi-patch-question-fill text-primary"></i> Ujian CBT Aktif</h5>
            <?php if (empty($ujian)): ?>
                <p class="text-secondary small my-3 text-center">Tidak ada sesi ujian yang aktif saat ini.</p>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($ujian as $uj): ?>
                        <div class="list-group-item bg-transparent border-secondary py-3 px-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <h6 class="fw-bold text-white mb-1"><?= esc($uj['judul']) ?></h6>
                                <p class="text-secondary small mb-1"><?= esc($uj['nama_mapel']) ?> | <?= esc($uj['nama_kelas']) ?></p>
                                <small class="text-danger"><i class="bi bi-stopwatch"></i> Durasi: <?= esc($uj['durasi_menit']) ?> Menit | Selesai: <?= date('d M Y H:i', strtotime($uj['waktu_selesai'])) ?></small>
                            </div>
                            <div>
                                <?php if ($uj['sudah_ikut']): ?>
                                    <span class="badge bg-success py-2 px-3">Selesai (Nilai: <?= $uj['nilai'] ?>)</span>
                                <?php else: ?>
                                    <a href="/ujian/mulai/<?= $uj['id'] ?>" class="btn btn-sm btn-premium">Kerjakan Ujian</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Tugas Aktif -->
        <div class="card card-premium p-4 mb-4">
            <h5 class="fw-bold text-white mb-3"><i class="bi bi-clipboard-check-fill text-primary"></i> Tugas Kelas & PR</h5>
            <?php if (empty($tugas)): ?>
                <p class="text-secondary small my-3 text-center">Tidak ada tugas aktif atau belum dikerjakan.</p>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($tugas as $tg): ?>
                        <div class="list-group-item bg-transparent border-secondary py-3 px-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <h6 class="fw-bold text-white mb-1"><?= esc($tg['judul']) ?></h6>
                                <p class="text-secondary small mb-1"><?= esc($tg['nama_mapel']) ?> | <?= esc($tg['nama_kelas']) ?></p>
                                <small class="text-warning"><i class="bi bi-calendar-event"></i> Batas Pengumpulan: <?= date('d M Y H:i', strtotime($tg['deadline'])) ?></small>
                            </div>
                            <div>
                                <?php if ($tg['sudah_kumpul']): ?>
                                    <?php if ($tg['nilai'] !== null): ?>
                                        <span class="badge bg-success py-2 px-3">Dinilai: <?= $tg['nilai'] ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-info py-2 px-3 text-dark">Sudah Dikumpulkan</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <a href="/tugas/detail/<?= $tg['id'] ?>" class="btn btn-sm btn-premium-secondary">Kumpulkan</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Kelas yang diikuti -->
        <div class="card card-premium p-4 mb-4">
            <h5 class="fw-bold text-white mb-3"><i class="bi bi-building-fill text-primary"></i> Kelas Diikuti</h5>
            <?php if (empty($kelas)): ?>
                <p class="text-secondary small text-center my-3">Anda belum terdaftar di kelas apa pun.</p>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($kelas as $kls): ?>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 rounded border border-secondary" style="background: rgba(255,255,255,0.015)">
                                <h6 class="fw-bold text-white mb-1"><?= esc($kls['nama_kelas']) ?></h6>
                                <p class="text-secondary small mb-2"><?= esc($kls['nama_mapel']) ?></p>
                                <small class="text-secondary block"><i class="bi bi-person-badge-fill me-1"></i> Guru: <?= esc($kls['nama_guru']) ?></small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <!-- Right Sidebar (Announcements) -->
    <div class="col-lg-4">
        <div class="card card-premium p-4">
            <h5 class="fw-bold text-white mb-3"><i class="bi bi-megaphone-fill text-primary"></i> Pengumuman</h5>
            <div class="d-flex flex-column gap-3 overflow-auto" style="max-height: 500px;">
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
