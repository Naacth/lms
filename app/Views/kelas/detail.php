<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Informasi Kelas -->
    <div class="col-lg-4 mb-4">
        <div class="card card-premium p-4 mb-4">
            <h5 class="fw-bold text-white mb-3"><i class="bi bi-info-circle-fill text-primary"></i> Informasi Kelas</h5>
            
            <div class="mb-3">
                <span class="text-secondary small d-block">Nama Kelas</span>
                <strong class="text-white fs-5"><?= esc($kelas['nama_kelas']) ?></strong>
            </div>

            <div class="mb-3">
                <span class="text-secondary small d-block">Mata Pelajaran</span>
                <strong class="text-white"><?= esc($kelas['nama_mapel']) ?> (<?= esc($kelas['kode_mapel']) ?>)</strong>
            </div>

            <div class="mb-3">
                <span class="text-secondary small d-block">Guru Pengampu</span>
                <strong class="text-white"><?= esc($kelas['nama_guru']) ?></strong>
            </div>

            <div class="row">
                <div class="col-6 mb-3">
                    <span class="text-secondary small d-block">Tahun Ajaran</span>
                    <strong class="text-white"><?= esc($kelas['tahun_ajaran']) ?></strong>
                </div>
                <div class="col-6 mb-3">
                    <span class="text-secondary small d-block">Semester</span>
                    <strong class="text-white"><?= esc($kelas['semester']) ?></strong>
                </div>
            </div>

            <div class="mb-3">
                <span class="text-secondary small d-block">Status Kelas</span>
                <strong class="text-white">
                    <?php if ($kelas['status'] === 'aktif'): ?>
                        <span class="badge bg-success">Aktif</span>
                    <?php else: ?>
                        <span class="badge bg-danger">Nonaktif</span>
                    <?php endif; ?>
                </strong>
            </div>

            <div class="mb-0">
                <span class="text-secondary small d-block">Keterangan / Deskripsi</span>
                <p class="text-white small m-0"><?= esc($kelas['deskripsi'] ?: '-') ?></p>
            </div>
        </div>

        <!-- Tambah Siswa Form (Hanya untuk Admin / Guru Pengampu) -->
        <div class="card card-premium p-4">
            <h5 class="fw-bold text-white mb-3"><i class="bi bi-person-plus-fill text-primary"></i> Daftarkan Siswa Baru</h5>
            
            <?php if (empty($siswa_tersedia)): ?>
                <p class="text-secondary small m-0 text-center py-2">Semua siswa aktif sudah terdaftar di kelas ini.</p>
            <?php else: ?>
                <form action="/kelas/siswa/add" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="kelas_id" value="<?= $kelas['id'] ?>">
                    
                    <div class="mb-3">
                        <label for="siswa_id" class="form-label text-secondary small fw-semibold">Pilih Siswa</label>
                        <select name="siswa_id" id="siswa_id" class="form-select form-select-premium" required>
                            <option value="">-- Pilih Siswa --</option>
                            <?php foreach ($siswa_tersedia as $s): ?>
                                <option value="<?= $s['id'] ?>"><?= esc($s['nama_lengkap']) ?> (NIS: <?= esc($s['nis_nip'] ?: '-') ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-premium w-100"><i class="bi bi-plus-lg"></i> Daftarkan Siswa</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <!-- Roster Siswa Terdaftar -->
    <div class="col-lg-8 mb-4">
        <div class="card card-premium p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h5 class="fw-bold text-white m-0"><i class="bi bi-people-fill text-primary"></i> Siswa Terdaftar (Total: <?= count($siswa_terdaftar) ?>)</h5>
                <a href="/kelas" class="btn btn-premium-outline btn-sm"><i class="bi bi-arrow-left"></i> Daftar Kelas</a>
            </div>

            <div class="table-responsive">
                <table class="table table-premium">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama Siswa</th>
                            <th>NIS</th>
                            <th>Tanggal Bergabung</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($siswa_terdaftar)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-4 small">Belum ada siswa terdaftar di kelas ini</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($siswa_terdaftar as $st): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <img src="<?= $st['foto'] ? '/uploads/profiles/' . $st['foto'] : 'https://api.dicebear.com/7.x/adventurer/svg?seed=' . urlencode($st['nama_lengkap']) ?>" 
                                             alt="Avatar" class="rounded-circle border border-secondary" style="width: 36px; height: 36px; object-fit: cover;">
                                    </td>
                                    <td class="fw-semibold text-white"><?= esc($st['nama_lengkap']) ?></td>
                                    <td><?= esc($st['nis_nip'] ?: '-') ?></td>
                                    <td><small class="text-secondary"><?= date('d M Y', strtotime($st['tanggal_bergabung'])) ?></small></td>
                                    <td class="text-center">
                                        <form action="/kelas/siswa/remove" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin mengeluarkan siswa ini dari kelas?')">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="kelas_id" value="<?= $kelas['id'] ?>">
                                            <input type="hidden" name="siswa_id" value="<?= $st['siswa_id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Keluarkan dari kelas">
                                                <i class="bi bi-x-lg"></i> Keluarkan
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
