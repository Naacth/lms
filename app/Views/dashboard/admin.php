<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<!-- Counter Cards Grid -->
<div class="row mb-4">
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card card-premium p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-bold">Total Guru</span>
                    <h2 class="text-white fw-extrabold m-0 mt-1"><?= $stats['total_guru'] ?></h2>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 50px; height: 50px; background: var(--primary-gradient);">
                    <i class="bi bi-people-fill fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card card-premium p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-bold">Total Siswa</span>
                    <h2 class="text-white fw-extrabold m-0 mt-1"><?= $stats['total_siswa'] ?></h2>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 50px; height: 50px; background: var(--secondary-gradient);">
                    <i class="bi bi-person-fill-check fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card card-premium p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-bold">Mata Pelajaran</span>
                    <h2 class="text-white fw-extrabold m-0 mt-1"><?= $stats['total_mapel'] ?></h2>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 50px; height: 50px; background: var(--accent-gradient);">
                    <i class="bi bi-journal-bookmark-fill fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card card-premium p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-bold">Total Kelas</span>
                    <h2 class="text-white fw-extrabold m-0 mt-1"><?= $stats['total_kelas'] ?></h2>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 50px; height: 50px; background: var(--warning-gradient);">
                    <i class="bi bi-building-fill fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Logs -->
    <div class="col-lg-8 mb-4">
        <div class="card card-premium p-4 h-100">
            <h5 class="fw-bold text-white mb-3"><i class="bi bi-activity text-primary"></i> Log Aktivitas Sistem</h5>
            <div class="table-responsive">
                <table class="table table-premium">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Aktivitas</th>
                            <th>Modul</th>
                            <th>Waktu</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_logs)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-secondary small">Belum ada log aktivitas</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recent_logs as $log): ?>
                                <tr>
                                    <td class="fw-semibold"><?= esc($log['nama_lengkap'] ?: 'System') ?></td>
                                    <td>
                                        <span class="badge bg-dark border border-secondary text-light"><?= esc($log['aktivitas']) ?></span>
                                    </td>
                                    <td><small class="text-secondary"><?= esc($log['modul']) ?></small></td>
                                    <td><small class="text-secondary"><?= date('d M H:i:s', strtotime($log['created_at'])) ?></small></td>
                                    <td><small class="text-secondary"><?= esc($log['ip_address']) ?></small></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Announcements -->
    <div class="col-lg-4 mb-4">
        <div class="card card-premium p-4 h-100">
            <h5 class="fw-bold text-white mb-3"><i class="bi bi-megaphone-fill text-primary"></i> Pengumuman Terbaru</h5>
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
