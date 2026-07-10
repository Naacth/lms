<?= $this->extend('layouts/layout') ?>
<?= $this->section('content') ?>
<div class="content-area">
    <div class="d-flex align-items-center mb-4 gap-3">
        <a href="/nilai" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
        <div class="flex-grow-1">
            <h5 class="fw-bold text-white mb-0">Nilai Kelas: <?= esc($kelas['nama_kelas']) ?></h5>
            <small class="text-secondary"><?= esc($kelas['nama_mapel'] ?? '') ?> &bull; <?= esc($kelas['nama_guru'] ?? '') ?></small>
        </div>
        <div class="d-flex gap-2">
            <!-- Hitung Nilai -->
            <button type="button" class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#hitungModal">
                <i class="bi bi-calculator me-1"></i>Hitung Nilai Akhir
            </button>
            <a href="/nilai/export/<?= $kelas['id'] ?>" class="btn btn-outline-success btn-sm">
                <i class="bi bi-download me-1"></i>Export CSV
            </a>
        </div>
    </div>

    <!-- Grade Info -->
    <div class="glass-card mb-4" style="background: rgba(99,102,241,0.08);">
        <div class="row g-2 text-center">
            <div class="col">
                <small class="text-secondary d-block">Formula Nilai Akhir</small>
                <span class="text-white small fw-semibold">Tugas 30% + Kuis 10% + UTS 25% + UAS 35%</span>
            </div>
        </div>
    </div>

    <!-- Nilai Table -->
    <div class="glass-card">
        <div class="table-responsive">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th class="text-center">Tugas (30%)</th>
                        <th class="text-center">Kuis (10%)</th>
                        <th class="text-center">UTS (25%)</th>
                        <th class="text-center">UAS (35%)</th>
                        <th class="text-center fw-bold">Nilai Akhir</th>
                        <th class="text-center">Grade</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($siswaList)): ?>
                    <tr><td colspan="10" class="text-center text-secondary py-4">Belum ada siswa di kelas ini.</td></tr>
                    <?php else: ?>
                    <?php foreach ($siswaList as $i => $siswa): ?>
                    <?php $nilai = $nilaiMap[$siswa['siswa_id']] ?? null; ?>
                    <tr>
                        <td>
                            <?php if ($nilai && $nilai['ranking'] <= 3): ?>
                                <?php $m = ['🥇','🥈','🥉']; echo $m[$nilai['ranking']-1]; ?>
                            <?php else: ?>
                                <span class="text-secondary"><?= $nilai['ranking'] ?? '-' ?></span>
                            <?php endif; ?>
                        </td>
                        <td><small class="text-secondary"><?= esc($siswa['nis_nip'] ?? '-') ?></small></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="<?= $siswa['foto'] ? '/uploads/profiles/'.$siswa['foto'] : 'https://api.dicebear.com/7.x/adventurer/svg?seed='.urlencode($siswa['nama_lengkap']) ?>"
                                     class="rounded-circle" style="width:28px;height:28px;object-fit:cover;">
                                <span class="text-white"><?= esc($siswa['nama_lengkap']) ?></span>
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="<?= ($nilai['nilai_tugas'] ?? 0) >= 70 ? 'text-success' : 'text-warning' ?>">
                                <?= number_format($nilai['nilai_tugas'] ?? 0, 1) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="<?= ($nilai['nilai_kuis'] ?? 0) >= 70 ? 'text-success' : 'text-warning' ?>">
                                <?= number_format($nilai['nilai_kuis'] ?? 0, 1) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="<?= ($nilai['nilai_uts'] ?? 0) >= 70 ? 'text-success' : 'text-warning' ?>">
                                <?= number_format($nilai['nilai_uts'] ?? 0, 1) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="<?= ($nilai['nilai_uas'] ?? 0) >= 70 ? 'text-success' : 'text-warning' ?>">
                                <?= number_format($nilai['nilai_uas'] ?? 0, 1) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <?php if ($nilai): ?>
                            <span class="fw-black fs-5 <?= $nilai['nilai_akhir'] >= 70 ? 'text-success' : 'text-danger' ?>">
                                <?= number_format($nilai['nilai_akhir'], 1) ?>
                            </span>
                            <?php else: ?>
                                <span class="text-secondary">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php
                            $gradeColors = ['A'=>'success','B'=>'primary','C'=>'warning','D'=>'orange','E'=>'danger'];
                            $g = $nilai['grade'] ?? '-';
                            $gc = $gradeColors[$g] ?? 'secondary';
                            ?>
                            <span class="badge bg-<?= $gc ?> fs-6 px-3"><?= $g ?></span>
                        </td>
                        <td class="text-center">
                            <a href="/nilai/transkrip/<?= $siswa['siswa_id'] ?>" class="btn btn-sm btn-outline-primary" title="Transkrip">
                                <i class="bi bi-file-person"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Hitung Nilai -->
<div class="modal fade" id="hitungModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background: #0f172a; border: 1px solid rgba(255,255,255,0.1);">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-white">
                    <i class="bi bi-calculator-fill text-primary me-2"></i>Hitung Nilai Akhir
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="/nilai/hitung/<?= $kelas['id'] ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <p class="text-secondary">Sistem akan menghitung nilai akhir otomatis berdasarkan data tugas dan ujian yang ada.</p>
                    <div class="mb-3">
                        <label class="form-label-premium">Tahun Ajaran</label>
                        <input type="text" name="tahun_ajaran" class="form-control form-control-premium"
                               value="<?= date('Y') . '/' . (date('Y') + 1) ?>" placeholder="2024/2025">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-premium">Semester</label>
                        <select name="semester" class="form-select form-select-premium">
                            <option value="ganjil">Ganjil</option>
                            <option value="genap">Genap</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-gradient-primary">
                        <i class="bi bi-calculator me-2"></i>Hitung Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
