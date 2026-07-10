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
                        <a href="/materi?kelas_id=<?= $kls['id'] ?>" class="btn btn-premium-outline text-start border-0 py-2 px-3 rounded-3 d-flex justify-content-between align-items-center <?= ((int)$kelas_filter === (int)$kls['id']) ? 'active bg-primary text-white' : '' ?>" style="font-size: 0.9rem;">
                            <span><?= esc($kls['nama_kelas']) ?></span>
                            <small class="opacity-50" style="font-size: 0.7rem;"><?= esc($kls['kode_mapel'] ?? '') ?></small>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Materials List (Kanan) -->
    <div class="col-lg-9 mb-4">
        <div class="card card-premium p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h5 class="fw-bold text-white m-0">
                    <i class="bi bi-file-earmark-pdf-fill text-primary"></i> Daftar Materi Belajar
                </h5>
                <?php if (session()->get('role_slug') === 'guru'): ?>
                    <a href="/materi/create?kelas_id=<?= $kelas_filter ?>" class="btn btn-premium">
                        <i class="bi bi-cloud-upload-fill"></i> Unggah Materi
                    </a>
                <?php endif; ?>
            </div>

            <?php if (empty($materi)): ?>
                <div class="text-center text-secondary py-5">
                    <i class="bi bi-file-earmark-lock fs-1 text-secondary mb-3 d-block"></i>
                    <p class="mb-0">Tidak ada materi belajar aktif untuk kelas ini.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-premium">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul Materi</th>
                                <th>Tipe</th>
                                <th>Deskripsi</th>
                                <?php if (session()->get('role_slug') === 'guru'): ?>
                                    <th>Status</th>
                                <?php endif; ?>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($materi as $m): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <a href="/materi/detail/<?= $m['id'] ?>" class="fw-semibold text-white text-decoration-none"><?= esc($m['judul']) ?></a>
                                            <small class="text-secondary block mt-1" style="font-size: 0.7rem;"><i class="bi bi-person"></i> <?= esc($m['nama_guru'] ?? '') ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-dark border border-secondary text-light text-uppercase" style="font-size: 0.75rem;">
                                            <?php if ($m['jenis'] === 'youtube'): ?>
                                                <i class="bi bi-youtube text-danger me-1"></i> YouTube
                                            <?php elseif ($m['jenis'] === 'pdf'): ?>
                                                <i class="bi bi-file-pdf text-danger me-1"></i> PDF
                                            <?php elseif ($m['jenis'] === 'video'): ?>
                                                <i class="bi bi-play-circle text-info me-1"></i> Video
                                            <?php else: ?>
                                                <i class="bi bi-link-45deg text-success me-1"></i> Link / Doc
                                            <?php endif; ?>
                                            <?= esc($m['jenis']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-secondary text-truncate d-block" style="max-width: 250px;"><?= esc($m['deskripsi'] ?: '-') ?></small>
                                    </td>
                                    <?php if (session()->get('role_slug') === 'guru'): ?>
                                        <td>
                                            <?php if ($m['status'] === 'aktif'): ?>
                                                <span class="badge bg-success">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">Draft</span>
                                            <?php endif; ?>
                                        </td>
                                    <?php endif; ?>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="/materi/detail/<?= $m['id'] ?>" class="btn btn-sm btn-info text-dark" title="Buka / Preview"><i class="bi bi-eye-fill"></i></a>
                                            <?php if (!empty($m['file_path'])): ?>
                                                <a href="/materi/download/<?= $m['id'] ?>" class="btn btn-sm btn-success" title="Download File"><i class="bi bi-download"></i></a>
                                            <?php endif; ?>
                                            
                                            <?php if (session()->get('role_slug') === 'guru'): ?>
                                                <a href="/materi/edit/<?= $m['id'] ?>" class="btn btn-sm btn-warning text-dark" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                                <form action="/materi/delete/<?= $m['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus materi ini?')">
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
