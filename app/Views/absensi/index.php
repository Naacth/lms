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
                        <a href="/absensi?kelas_id=<?= $kls['id'] ?>" class="btn btn-premium-outline text-start border-0 py-2 px-3 rounded-3 d-flex justify-content-between align-items-center <?= ((int)$kelas_filter === (int)$kls['id']) ? 'active bg-primary text-white' : '' ?>" style="font-size: 0.9rem;">
                            <span><?= esc($kls['nama_kelas']) ?></span>
                            <small class="opacity-50" style="font-size: 0.7rem;"><?= esc($kls['kode_mapel'] ?? '') ?></small>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Attendance List (Kanan) -->
    <div class="col-lg-9 mb-4">
        <div class="card card-premium p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h5 class="fw-bold text-white m-0">
                    <i class="bi bi-calendar-check-fill text-primary"></i> Sesi Presensi Kehadiran
                </h5>
                <div class="d-flex gap-2">
                    <?php if (session()->get('role_slug') === 'guru' && $kelas_filter): ?>
                        <a href="/absensi/rekap/kelas/<?= $kelas_filter ?>" class="btn btn-premium-outline">
                            <i class="bi bi-table"></i> Lihat Rekap Kelas
                        </a>
                        <button class="btn btn-premium" data-bs-toggle="modal" data-bs-target="#modalBukaAbsen">
                            <i class="bi bi-plus-lg"></i> Buka Absensi Baru
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (empty($absensi)): ?>
                <div class="text-center text-secondary py-5">
                    <i class="bi bi-calendar-x fs-1 text-secondary mb-3 d-block"></i>
                    <p class="mb-0">Belum ada sesi presensi untuk kelas ini.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-premium">
                        <thead>
                            <tr>
                                <th>Pertemuan</th>
                                <th>Tanggal</th>
                                <th>Materi Pokok</th>
                                <th>Status Sesi</th>
                                <?php if (session()->get('role_slug') === 'siswa'): ?>
                                    <th>Status Saya</th>
                                    <th>Jam Absen</th>
                                <?php endif; ?>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($absensi as $ab): ?>
                                <tr>
                                    <td class="fw-bold text-white">Pertemuan Ke-<?= esc($ab['pertemuan_ke']) ?></td>
                                    <td><small class="text-secondary"><?= date('d M Y', strtotime($ab['tanggal'])) ?></small></td>
                                    <td><?= esc($ab['materi_pokok']) ?></td>
                                    <td>
                                        <?php if ($ab['status'] === 'buka'): ?>
                                            <span class="badge bg-success">Terbuka / Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Ditutup</span>
                                        <?php endif; ?>
                                    </td>
                                    <?php if (session()->get('role_slug') === 'siswa'): ?>
                                        <td>
                                            <?php if ($ab['status_absen']): ?>
                                                <?php
                                                $badgeClass = 'bg-secondary';
                                                if ($ab['status_absen'] === 'hadir') $badgeClass = 'bg-success';
                                                elseif (in_array($ab['status_absen'], ['izin', 'sakit'])) $badgeClass = 'bg-warning text-dark';
                                                elseif ($ab['status_absen'] === 'alpa') $badgeClass = 'bg-danger';
                                                ?>
                                                <span class="badge <?= $badgeClass ?> text-uppercase"><?= esc($ab['status_absen']) ?></span>
                                            <?php else: ?>
                                                <?php if ($ab['status'] === 'buka'): ?>
                                                    <span class="badge bg-warning text-dark">Belum Absen</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">Alpha (Terlewat)</span>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <small class="text-secondary"><?= $ab['waktu_absen'] ? date('H:i:s', strtotime($ab['waktu_absen'])) : '-' ?></small>
                                        </td>
                                    <?php endif; ?>
                                    <td class="text-center">
                                        <?php if (session()->get('role_slug') === 'siswa'): ?>
                                            <?php if ($ab['status'] === 'buka' && !$ab['status_absen']): ?>
                                                <button class="btn btn-sm btn-premium" data-bs-toggle="modal" data-bs-target="#modalHadirSiswa<?= $ab['id'] ?>">
                                                    Isi Kehadiran
                                                </button>
                                            <?php else: ?>
                                                <a href="/absensi/detail/<?= $ab['id'] ?>" class="btn btn-sm btn-dark border-secondary"><i class="bi bi-eye-fill"></i> Detail</a>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <!-- Guru actions -->
                                            <div class="d-flex justify-content-center gap-1">
                                                <a href="/absensi/detail/<?= $ab['id'] ?>" class="btn btn-sm btn-info text-dark"><i class="bi bi-eye-fill"></i> Detail</a>
                                                <?php if ($ab['status'] === 'buka'): ?>
                                                    <form action="/absensi/tutup/<?= $ab['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menutup sesi absensi ini?')">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-lock-fill"></i> Tutup</button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                                <!-- Modal Hadir Siswa (Siswa check-in modal) -->
                                <?php if (session()->get('role_slug') === 'siswa' && $ab['status'] === 'buka' && !$ab['status_absen']): ?>
                                    <div class="modal fade" id="modalHadirSiswa<?= $ab['id'] ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-dark">
                                            <div class="modal-content border-secondary" style="background: #0f172a; color: var(--text-primary);">
                                                <div class="modal-header border-secondary">
                                                    <h5 class="modal-title fw-bold text-white"><i class="bi bi-calendar-check-fill text-primary"></i> Isi Kehadiran</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="/absensi/hadir/<?= $ab['id'] ?>" method="POST">
                                                    <?= csrf_field() ?>
                                                    <div class="modal-body">
                                                        <p class="text-secondary small mb-3">Kelas: <strong class="text-white"><?= esc($kls['nama_kelas'] ?? '') ?></strong> | Pertemuan Ke-<?= esc($ab['pertemuan_ke']) ?></p>
                                                        
                                                        <div class="mb-3">
                                                            <label for="status" class="form-label text-secondary small fw-semibold">Status Kehadiran</label>
                                                            <select name="status" class="form-select form-select-premium" required>
                                                                <option value="hadir">Hadir</option>
                                                                <option value="izin">Izin</option>
                                                                <option value="sakit">Sakit</option>
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="keterangan" class="form-label text-secondary small fw-semibold">Catatan / Keterangan (wajib diisi jika izin/sakit)</label>
                                                            <textarea name="keterangan" rows="2" class="form-control form-control-premium" placeholder="Masukkan keterangan (misal: sakit demam, izin acara keluarga)..."></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-secondary">
                                                        <button type="button" class="btn btn-sm btn-dark" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-sm btn-premium">Submit Kehadiran</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>

                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Buka Absensi Baru (Guru) -->
<?php if (session()->get('role_slug') === 'guru' && $kelas_filter): ?>
    <div class="modal fade" id="modalBukaAbsen" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dark">
            <div class="modal-content border-secondary" style="background: #0f172a; color: var(--text-primary);">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title fw-bold text-white"><i class="bi bi-calendar-plus-fill text-primary"></i> Buka Sesi Absensi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/absensi/buka" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="kelas_id" value="<?= $kelas_filter ?>">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="pertemuan_ke" class="form-label text-secondary small fw-semibold">Pertemuan Ke-</label>
                            <?php
                            $nextMeeting = count($absensi) + 1;
                            ?>
                            <input type="number" name="pertemuan_ke" class="form-control form-control-premium" required value="<?= $nextMeeting ?>" min="1">
                        </div>

                        <div class="mb-3">
                            <label for="materi_pokok" class="form-label text-secondary small fw-semibold">Materi Pokok / Pembahasan</label>
                            <input type="text" name="materi_pokok" class="form-control form-control-premium" required placeholder="Contoh: Pengenalan SPLDV, UTS Matematika">
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-sm btn-dark" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-premium">Aktifkan Sesi Absen</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
