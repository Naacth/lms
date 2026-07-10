<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<div class="card card-premium p-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h4 class="fw-bold text-white m-0"><i class="bi bi-people-fill text-primary"></i> Daftar Pengguna</h4>
        <a href="/users/create" class="btn btn-premium">
            <i class="bi bi-person-plus-fill"></i> Tambah Pengguna
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-premium">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>NIS/NIP</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-secondary small">Belum ada data pengguna</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($users as $u): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="<?= $u['foto'] ? '/uploads/profiles/' . $u['foto'] : 'https://api.dicebear.com/7.x/adventurer/svg?seed=' . urlencode($u['nama_lengkap']) ?>" 
                                         alt="Avatar" class="rounded-circle border border-secondary" style="width: 32px; height: 32px; object-fit: cover;">
                                    <span class="fw-semibold text-white"><?= esc($u['nama_lengkap']) ?></span>
                                </div>
                            </td>
                            <td><?= esc($u['email']) ?></td>
                            <td><?= esc($u['nis_nip'] ?: '-') ?></td>
                            <td>
                                <span class="badge bg-dark border border-primary text-primary"><?= esc(ucfirst($u['nama_role'])) ?></span>
                            </td>
                            <td>
                                <?php if ($u['status'] === 'aktif'): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="/users/detail/<?= $u['id'] ?>" class="btn btn-sm btn-info text-dark" title="Detail"><i class="bi bi-eye-fill"></i></a>
                                <a href="/users/edit/<?= $u['id'] ?>" class="btn btn-sm btn-warning text-dark" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                
                                <form action="/users/delete/<?= $u['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash-fill"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
