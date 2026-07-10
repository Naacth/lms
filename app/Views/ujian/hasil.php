<?= $this->extend('layouts/layout') ?>
<?= $this->section('content') ?>
<div class="content-area">
    <div class="d-flex align-items-center mb-4 gap-3">
        <a href="/ujian" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
        <div>
            <h5 class="fw-bold text-white mb-0">Hasil Ujian</h5>
            <small class="text-secondary"><?= esc($ujian['judul']) ?></small>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon-box"><i class="bi bi-people-fill"></i></div>
                <div class="stat-value"><?= count($hasilList) ?></div>
                <div class="stat-label">Total Peserta</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon-box"><i class="bi bi-check-circle-fill"></i></div>
                <div class="stat-value text-success"><?= count(array_filter($hasilList, fn($h) => $h['lulus'])) ?></div>
                <div class="stat-label">Lulus</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon-box"><i class="bi bi-x-circle-fill"></i></div>
                <div class="stat-value text-danger"><?= count(array_filter($hasilList, fn($h) => !$h['lulus'])) ?></div>
                <div class="stat-label">Tidak Lulus</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon-box"><i class="bi bi-bar-chart-fill"></i></div>
                <div class="stat-value text-warning">
                    <?= count($hasilList) > 0 ? number_format(array_sum(array_column($hasilList, 'nilai')) / count($hasilList), 1) : '0.0' ?>
                </div>
                <div class="stat-label">Rata-rata Nilai</div>
            </div>
        </div>
    </div>

    <!-- Results Table -->
    <div class="glass-card">
        <h6 class="fw-semibold text-white mb-4">
            <i class="bi bi-table text-primary me-2"></i>Rekap Nilai Peserta
        </h6>
        <?php if (empty($hasilList)): ?>
            <div class="text-center py-5">
                <i class="bi bi-clipboard2-x text-secondary" style="font-size: 2.5rem;"></i>
                <p class="text-secondary mt-3">Belum ada peserta yang mengerjakan ujian.</p>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Peringkat</th>
                        <th>Nama Siswa</th>
                        <th>NIS</th>
                        <th>Nilai</th>
                        <th>Benar</th>
                        <th>Salah</th>
                        <th>Status</th>
                        <th>Selesai</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($hasilList as $i => $h): ?>
                    <tr>
                        <td>
                            <?php if ($i < 3): ?>
                                <?php $medals = ['🥇','🥈','🥉']; ?>
                                <span style="font-size: 1.3rem;"><?= $medals[$i] ?></span>
                            <?php else: ?>
                                <span class="text-secondary"><?= $i + 1 ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-white fw-semibold"><?= esc($h['nama_lengkap']) ?></td>
                        <td><small class="text-secondary"><?= esc($h['nis_nip'] ?? '-') ?></small></td>
                        <td>
                            <span class="fw-bold fs-5 <?= $h['lulus'] ? 'text-success' : 'text-danger' ?>">
                                <?= number_format($h['nilai'], 1) ?>
                            </span>
                            <small class="text-secondary">/ <?= $ujian['nilai_max'] ?></small>
                        </td>
                        <td><span class="text-success"><?= $h['total_benar'] ?></span></td>
                        <td><span class="text-danger"><?= $h['total_salah'] ?></span></td>
                        <td>
                            <?php if ($h['lulus']): ?>
                                <span class="badge bg-success">Lulus</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Tidak Lulus</span>
                            <?php endif; ?>
                        </td>
                        <td><small class="text-secondary"><?= $h['waktu_selesai'] ? date('d/m H:i', strtotime($h['waktu_selesai'])) : '-' ?></small></td>
                        <td class="text-center">
                            <a href="/ujian/hasil/detail/<?= $h['id'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye me-1"></i>Review
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
