<?= $this->extend('layouts/layout') ?>
<?= $this->section('content') ?>
<div class="content-area">
    <div class="d-flex align-items-center mb-4 gap-3">
        <a href="/nilai" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
        <h5 class="fw-bold text-white mb-0">Transkrip Nilai — <?= esc($siswa['nama_lengkap']) ?></h5>
    </div>

    <!-- Siswa Info -->
    <div class="glass-card mb-4">
        <div class="d-flex align-items-center gap-4">
            <img src="<?= $siswa['foto'] ? '/uploads/profiles/'.$siswa['foto'] : 'https://api.dicebear.com/7.x/adventurer/svg?seed='.urlencode($siswa['nama_lengkap']) ?>"
                 class="rounded-circle border border-2 border-primary" style="width:72px;height:72px;object-fit:cover;">
            <div>
                <h5 class="fw-bold text-white mb-1"><?= esc($siswa['nama_lengkap']) ?></h5>
                <p class="text-secondary mb-0">NIS: <?= esc($siswa['nis_nip'] ?? '-') ?> &bull; <?= esc($siswa['email']) ?></p>
            </div>
        </div>
    </div>

    <!-- Nilai List -->
    <?php if (empty($nilaiList)): ?>
        <div class="glass-card text-center py-5">
            <i class="bi bi-clipboard2-x text-secondary" style="font-size: 2.5rem;"></i>
            <p class="text-secondary mt-3">Belum ada data nilai.</p>
        </div>
    <?php else: ?>
    <div class="glass-card">
        <div class="table-responsive">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Tahun Ajaran</th>
                        <th>Semester</th>
                        <th class="text-center">Tugas</th>
                        <th class="text-center">Kuis</th>
                        <th class="text-center">UTS</th>
                        <th class="text-center">UAS</th>
                        <th class="text-center">Nilai Akhir</th>
                        <th class="text-center">Grade</th>
                        <th class="text-center">Ranking</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nilaiList as $n): ?>
                    <tr>
                        <td class="text-white"><?= esc($n['nama_kelas'] ?? '-') ?></td>
                        <td><span class="badge badge-gradient-primary"><?= esc($n['nama_mapel'] ?? '-') ?></span></td>
                        <td><small class="text-secondary"><?= esc($n['tahun_ajaran'] ?? '-') ?></small></td>
                        <td><small class="text-secondary"><?= ucfirst($n['semester'] ?? '-') ?></small></td>
                        <td class="text-center"><?= number_format($n['nilai_tugas'] ?? 0, 1) ?></td>
                        <td class="text-center"><?= number_format($n['nilai_kuis'] ?? 0, 1) ?></td>
                        <td class="text-center"><?= number_format($n['nilai_uts'] ?? 0, 1) ?></td>
                        <td class="text-center"><?= number_format($n['nilai_uas'] ?? 0, 1) ?></td>
                        <td class="text-center fw-bold <?= ($n['nilai_akhir'] ?? 0) >= 70 ? 'text-success' : 'text-danger' ?>">
                            <?= number_format($n['nilai_akhir'] ?? 0, 1) ?>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-primary"><?= $n['grade'] ?? '-' ?></span>
                        </td>
                        <td class="text-center text-primary fw-bold"><?= $n['ranking'] ?? '-' ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
