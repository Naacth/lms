<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<div class="content-area">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold text-white mb-1">Bank Soal</h5>
            <small class="text-secondary">Kelola koleksi soal yang dapat digunakan untuk berbagai ujian</small>
        </div>
        <a href="/banksoal/create" class="btn btn-gradient-primary">
            <i class="bi bi-plus-lg me-2"></i>Tambah Soal
        </a>
    </div>

    <!-- Filter -->
    <div class="glass-card mb-4">
        <form method="GET" action="/banksoal" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label-premium">Filter Mata Pelajaran</label>
                <select name="mapel_id" class="form-select form-select-premium">
                    <option value="">-- Semua Mapel --</option>
                    <?php foreach ($mapelList as $m): ?>
                        <option value="<?= $m['id'] ?>" <?= $mapelId == $m['id'] ? 'selected' : '' ?>>
                            <?= esc($m['nama_mapel']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-gradient-primary w-100">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="glass-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-semibold text-white m-0">
                <i class="bi bi-database-fill-gear text-primary me-2"></i>
                Daftar Soal (<?= count($soalList) ?>)
            </h6>
        </div>
        <?php if (empty($soalList)): ?>
            <div class="text-center py-5">
                <i class="bi bi-journal-x text-secondary" style="font-size: 3rem;"></i>
                <p class="text-secondary mt-3">Belum ada soal di bank soal.</p>
                <a href="/banksoal/create" class="btn btn-gradient-primary mt-2">Tambah Soal Pertama</a>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pertanyaan</th>
                        <th>Mata Pelajaran</th>
                        <th>Jenis</th>
                        <th>Kategori</th>
                        <th>Bobot</th>
                        <?php if (session()->get('role_slug') === 'admin'): ?>
                        <th>Guru</th>
                        <?php endif; ?>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($soalList as $i => $soal): ?>
                    <tr>
                        <td class="text-secondary"><?= $i + 1 ?></td>
                        <td>
                            <div style="max-width: 350px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= esc($soal['pertanyaan']) ?>">
                                <?= esc($soal['pertanyaan']) ?>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-gradient-primary"><?= esc($soal['nama_mapel'] ?? '-') ?></span>
                        </td>
                        <td>
                            <?php if ($soal['jenis'] === 'pilihan_ganda'): ?>
                                <span class="badge bg-info bg-opacity-20 text-info border border-info border-opacity-25">
                                    <i class="bi bi-list-ul me-1"></i>PG
                                </span>
                            <?php else: ?>
                                <span class="badge bg-warning bg-opacity-20 text-warning border border-warning border-opacity-25">
                                    <i class="bi bi-pencil me-1"></i>Esai
                                </span>
                            <?php endif; ?>
                        </td>
                        <td><small class="text-secondary"><?= esc($soal['kategori'] ?: '-') ?></small></td>
                        <td><span class="text-primary fw-bold"><?= $soal['bobot'] ?></span></td>
                        <?php if (session()->get('role_slug') === 'admin'): ?>
                        <td><small class="text-secondary"><?= esc($soal['nama_guru'] ?? '-') ?></small></td>
                        <?php endif; ?>
                        <td class="text-center">
                            <a href="/banksoal/edit/<?= $soal['id'] ?>" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="/banksoal/delete/<?= $soal['id'] ?>" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus soal ini dari bank soal?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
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
