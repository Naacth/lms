<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<div class="card card-premium p-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h4 class="fw-bold text-white m-0"><i class="bi bi-building-fill text-primary"></i> Daftar Kelas Akademik</h4>
        <?php if (session()->get('role_slug') === 'admin'): ?>
            <a href="/kelas/create" class="btn btn-premium">
                <i class="bi bi-plus-lg"></i> Tambah Kelas
            </a>
        <?php endif; ?>
    </div>

    <div class="table-responsive">
        <table class="table table-premium">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kelas</th>
                    <th>Mata Pelajaran</th>
                    <th>Guru Pengampu</th>
                    <th>Tahun Ajaran</th>
                    <th>Semester</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($kelas)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-secondary small">Belum ada kelas terdaftar</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($kelas as $k): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="fw-semibold text-white"><?= esc($k['nama_kelas']) ?></td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="text-white"><?= esc($k['nama_mapel']) ?></span>
                                    <small class="text-secondary text-uppercase" style="font-size: 0.75rem;"><?= esc($k['kode_mapel']) ?></small>
                                </div>
                            </td>
                            <td><?= esc($k['nama_guru']) ?></td>
                            <td><?= esc($k['tahun_ajaran']) ?></td>
                            <td>
                                <span class="badge bg-dark border border-secondary text-light"><?= esc($k['semester']) ?></span>
                            </td>
                            <td>
                                <?php if ($k['status'] === 'aktif'): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="/kelas/detail/<?= $k['id'] ?>" class="btn btn-sm btn-info text-dark" title="Kelola / Detail"><i class="bi bi-eye-fill"></i> Kelola</a>
                                
                                <?php if (session()->get('role_slug') === 'admin'): ?>
                                    <a href="/kelas/edit/<?= $k['id'] ?>" class="btn btn-sm btn-warning text-dark" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                    
                                    <form action="/kelas/delete/<?= $k['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash-fill"></i></button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
