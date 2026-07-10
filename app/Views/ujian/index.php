<?= $this->extend('layouts/layout') ?>
<?= $this->section('content') ?>
<div class="content-area">

    <?php if ($role === 'siswa'): ?>
    <!-- SISWA VIEW -->
    <div class="mb-4">
        <h5 class="fw-bold text-white mb-1">Ujian CBT</h5>
        <small class="text-secondary">Ujian yang tersedia dan riwayat ujian Anda</small>
    </div>

    <!-- Ujian Aktif -->
    <h6 class="text-secondary fw-semibold mb-3 text-uppercase" style="letter-spacing: 0.07em; font-size: 0.75rem;">
        <i class="bi bi-play-circle-fill text-success me-2"></i>Ujian Aktif
    </h6>
    <?php if (empty($ujianList)): ?>
        <div class="glass-card text-center py-5 mb-4">
            <i class="bi bi-patch-question text-secondary" style="font-size: 3rem;"></i>
            <p class="text-secondary mt-3 mb-0">Tidak ada ujian aktif saat ini.</p>
        </div>
    <?php else: ?>
    <div class="row g-4 mb-4">
        <?php foreach ($ujianList as $u): ?>
        <div class="col-md-6 col-lg-4">
            <div class="glass-card h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 end-0 m-3">
                    <?php if ($u['sudah_ikut']): ?>
                        <span class="badge bg-success">Selesai</span>
                    <?php else: ?>
                        <span class="badge badge-gradient-primary">Aktif</span>
                    <?php endif; ?>
                </div>
                <div class="mb-3">
                    <div class="stat-icon-box mb-3" style="width:52px;height:52px;font-size:1.5rem;">
                        <i class="bi bi-file-earmark-check-fill"></i>
                    </div>
                    <h6 class="fw-bold text-white"><?= esc($u['judul']) ?></h6>
                    <span class="badge bg-secondary bg-opacity-50 text-light mb-2"><?= esc($u['nama_mapel'] ?? '-') ?></span>
                    <br><span class="badge bg-info bg-opacity-20 text-info"><?= esc($u['nama_kelas'] ?? '-') ?></span>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <small class="text-secondary d-block">Durasi</small>
                        <span class="text-white fw-semibold"><?= $u['durasi_menit'] ?> menit</span>
                    </div>
                    <div class="col-6">
                        <small class="text-secondary d-block">Passing Grade</small>
                        <span class="text-warning fw-semibold"><?= $u['passing_grade'] ?></span>
                    </div>
                    <div class="col-12">
                        <small class="text-secondary d-block">Berakhir</small>
                        <span class="text-danger small"><?= date('d M Y H:i', strtotime($u['waktu_selesai'])) ?></span>
                    </div>
                </div>
                <?php if ($u['sudah_ikut']): ?>
                    <a href="/ujian/hasil/<?= $u['sudah_ikut'] ?>" class="btn btn-outline-success w-100">
                        <i class="bi bi-bar-chart-fill me-2"></i>Lihat Hasil
                    </a>
                <?php else: ?>
                    <a href="/ujian/mulai/<?= $u['id'] ?>" class="btn btn-gradient-primary w-100"
                       onclick="return confirm('Mulai ujian sekarang? Pastikan Anda siap!')">
                        <i class="bi bi-play-fill me-2"></i>Mulai Ujian
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Riwayat Ujian -->
    <?php if (!empty($hasilList)): ?>
    <h6 class="text-secondary fw-semibold mb-3 text-uppercase" style="letter-spacing: 0.07em; font-size: 0.75rem;">
        <i class="bi bi-clock-history text-primary me-2"></i>Riwayat Ujian
    </h6>
    <div class="glass-card">
        <div class="table-responsive">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Ujian</th>
                        <th>Mata Pelajaran</th>
                        <th>Nilai</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($hasilList as $h): ?>
                    <tr>
                        <td class="text-white fw-semibold"><?= esc($h['judul']) ?></td>
                        <td><span class="badge bg-secondary bg-opacity-50"><?= esc($h['nama_mapel'] ?? '-') ?></span></td>
                        <td>
                            <span class="fw-bold <?= $h['nilai'] >= $h['passing_grade'] ? 'text-success' : 'text-danger' ?>" style="font-size: 1.1rem;">
                                <?= number_format($h['nilai'], 1) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($h['lulus']): ?>
                                <span class="badge bg-success">Lulus</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Tidak Lulus</span>
                            <?php endif; ?>
                        </td>
                        <td><small class="text-secondary"><?= date('d M Y', strtotime($h['created_at'])) ?></small></td>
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
    </div>
    <?php endif; ?>

    <?php else: ?>
    <!-- GURU / ADMIN VIEW -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold text-white mb-1">Manajemen Ujian CBT</h5>
            <small class="text-secondary">Buat, kelola soal, dan pantau hasil ujian siswa</small>
        </div>
        <a href="/ujian/create" class="btn btn-gradient-primary">
            <i class="bi bi-plus-lg me-2"></i>Buat Ujian
        </a>
    </div>

    <?php if (empty($ujianList)): ?>
        <div class="glass-card text-center py-5">
            <i class="bi bi-patch-question text-secondary" style="font-size: 3rem;"></i>
            <p class="text-secondary mt-3">Belum ada ujian yang dibuat.</p>
            <a href="/ujian/create" class="btn btn-gradient-primary mt-2">Buat Ujian Pertama</a>
        </div>
    <?php else: ?>
    <div class="glass-card">
        <div class="table-responsive">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Judul Ujian</th>
                        <th>Kelas</th>
                        <th>Mapel</th>
                        <th>Jenis</th>
                        <th>Durasi</th>
                        <th>Waktu Mulai</th>
                        <th>Status</th>
                        <th>Soal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ujianList as $u): ?>
                    <?php
                        $now = time();
                        $mulai = strtotime($u['waktu_mulai']);
                        $selesai = strtotime($u['waktu_selesai']);
                        $isPast = $selesai < $now;
                    ?>
                    <tr>
                        <td>
                            <span class="text-white fw-semibold"><?= esc($u['judul']) ?></span>
                        </td>
                        <td><small><?= esc($u['nama_kelas'] ?? '-') ?></small></td>
                        <td><small><?= esc($u['nama_mapel'] ?? '-') ?></small></td>
                        <td>
                            <span class="badge bg-info bg-opacity-20 text-info border border-info border-opacity-25">
                                <?= ucfirst($u['jenis']) ?>
                            </span>
                        </td>
                        <td><?= $u['durasi_menit'] ?>m</td>
                        <td><small class="text-secondary"><?= date('d/m/Y H:i', strtotime($u['waktu_mulai'])) ?></small></td>
                        <td>
                            <?php
                            $badges = [
                                'draft'  => ['bg-secondary','Draft'],
                                'aktif'  => ['badge-gradient-primary','Aktif'],
                                'selesai'=> ['bg-success','Selesai'],
                            ];
                            $b = $badges[$u['status']] ?? ['bg-secondary','?'];
                            ?>
                            <span class="badge <?= $b[0] ?>"><?= $b[1] ?></span>
                        </td>
                        <td>
                            <?php
                            $jumlahSoal = (new \App\Models\UjianModel())->countSoal($u['id']);
                            ?>
                            <span class="badge bg-primary bg-opacity-20 text-primary"><?= $jumlahSoal ?> soal</span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="/ujian/soal/<?= $u['id'] ?>" class="btn btn-outline-primary" title="Kelola Soal">
                                    <i class="bi bi-list-check"></i>
                                </a>
                                <a href="/ujian/hasil/<?= $u['id'] ?>" class="btn btn-outline-info" title="Hasil">
                                    <i class="bi bi-bar-chart-fill"></i>
                                </a>
                                <a href="/ujian/edit/<?= $u['id'] ?>" class="btn btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="/ujian/delete/<?= $u['id'] ?>" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus ujian ini?')">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-outline-danger" title="Hapus"><i class="bi bi-trash3"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>

</div>
<?= $this->endSection() ?>
