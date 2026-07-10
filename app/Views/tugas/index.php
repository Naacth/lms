<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Class Selector (Kiri) -->
    <div class="col-lg-3 mb-4">
        <div class="card card-premium p-3 h-100">
            <h5 class="fw-bold text-white mb-3"><i class="bi bi-filter-left text-primary"></i> Pilih Kelas</h5>
            <div class="list-group list-group-flush gap-2">
                <?php if (empty($kelas)): ?>
                    <p class="text-secondary small text-center my-3">Tidak ada kelas aktif</p>
                <?php else: ?>
                    <?php foreach ($kelas as $kls): ?>
                        <a href="/tugas?kelas_id=<?= $kls['id'] ?>" class="btn btn-premium-outline text-start border-0 py-2 px-3 rounded-3 d-flex justify-content-between align-items-center <?= ((int)$kelas_filter === (int)$kls['id']) ? 'active bg-primary text-white' : '' ?>" style="font-size: 0.9rem;">
                            <span><?= esc($kls['nama_kelas']) ?></span>
                            <small class="opacity-50" style="font-size: 0.7rem;"><?= esc($kls['kode_mapel'] ?? '') ?></small>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Tasks List (Kanan) -->
    <div class="col-lg-9 mb-4">
        <div class="card card-premium p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h5 class="fw-bold text-white m-0">
                    <i class="bi bi-clipboard-check-fill text-primary"></i> Daftar Tugas & Pekerjaan Rumah (PR)
                </h5>
                <?php if (session()->get('role_slug') === 'guru'): ?>
                    <a href="/tugas/create?kelas_id=<?= $kelas_filter ?>" class="btn btn-premium">
                        <i class="bi bi-plus-lg"></i> Buat Tugas baru
                    </a>
                <?php endif; ?>
            </div>

            <?php if (empty($tugas)): ?>
                <div class="text-center text-secondary py-5">
                    <i class="bi bi-journal-x fs-1 text-secondary mb-3 d-block"></i>
                    <p class="mb-0">Tidak ada tugas aktif kelas ini.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-premium">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul Tugas</th>
                                <th>Batas Pengumpulan</th>
                                <th>Nilai Max</th>
                                <?php if (session()->get('role_slug') === 'guru'): ?>
                                    <th>Status</th>
                                <?php else: ?>
                                    <th>Status Saya</th>
                                <?php endif; ?>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($tugas as $t): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <a href="/tugas/detail/<?= $t['id'] ?>" class="fw-semibold text-white text-decoration-none"><?= esc($t['judul']) ?></a>
                                            <small class="text-secondary block mt-1" style="font-size: 0.7rem;">
                                                <i class="bi bi-building"></i> <?= esc($t['nama_kelas'] ?? '') ?>
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        <?php
                                        $isPast = strtotime($t['deadline']) < time();
                                        ?>
                                        <small class="<?= $isPast ? 'text-danger' : 'text-warning' ?> fw-semibold">
                                            <i class="bi bi-calendar-event"></i> <?= date('d M Y H:i', strtotime($t['deadline'])) ?>
                                        </small>
                                    </td>
                                    <td><?= esc($t['nilai_max']) ?></td>
                                    <td>
                                        <?php if (session()->get('role_slug') === 'guru'): ?>
                                            <?php if ($t['status'] === 'aktif'): ?>
                                                <span class="badge bg-success">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">Draft</span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <!-- Siswa status -->
                                            <?php if ($t['sudah_kumpul']): ?>
                                                <?php if ($t['nilai'] !== null): ?>
                                                    <span class="badge bg-success">Dinilai: <?= $t['nilai'] ?></span>
                                                <?php else: ?>
                                                    <span class="badge bg-info text-dark">Dikumpulkan</span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <?php if ($isPast): ?>
                                                    <span class="badge bg-danger">Terlewat / Belum Kumpul</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Belum Dikerjakan</span>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="/tugas/detail/<?= $t['id'] ?>" class="btn btn-sm btn-info text-dark" title="Lihat Detail"><i class="bi bi-eye-fill"></i> Detail</a>
                                            
                                            <?php if (session()->get('role_slug') === 'guru'): ?>
                                                <a href="/tugas/edit/<?= $t['id'] ?>" class="btn btn-sm btn-warning text-dark" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                                <form action="/tugas/delete/<?= $t['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini?')">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash-fill"></i></button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
