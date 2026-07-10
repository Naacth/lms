<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-premium p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-white m-0"><i class="bi bi-person-badge-fill text-primary"></i> Detail Pengguna</h4>
                <a href="/users" class="btn btn-premium-outline btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>

            <div class="text-center mb-4">
                <img src="<?= $user['foto'] ? '/uploads/profiles/' . $user['foto'] : 'https://api.dicebear.com/7.x/adventurer/svg?seed=' . urlencode($user['nama_lengkap']) ?>" 
                     alt="Foto Profil" 
                     class="rounded-circle border border-4 border-primary mb-3" 
                     style="width: 140px; height: 140px; object-fit: cover;">
                <h4 class="fw-bold text-white mb-1"><?= esc($user['nama_lengkap']) ?></h4>
                <span class="badge badge-gradient-primary" style="text-transform: uppercase;">
                    <?= esc($user['nama_role']) ?>
                </span>
            </div>

            <hr class="border-secondary my-4">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <span class="text-secondary small d-block">Alamat Email</span>
                    <strong class="text-white"><?= esc($user['email']) ?></strong>
                </div>
                <div class="col-md-6 mb-3">
                    <span class="text-secondary small d-block">NIS / NIP</span>
                    <strong class="text-white"><?= esc($user['nis_nip'] ?: '-') ?></strong>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <span class="text-secondary small d-block">No. Telepon / HP</span>
                    <strong class="text-white"><?= esc($user['no_telepon'] ?: '-') ?></strong>
                </div>
                <div class="col-md-6 mb-3">
                    <span class="text-secondary small d-block">Jenis Kelamin</span>
                    <strong class="text-white">
                        <?= $user['jenis_kelamin'] === 'L' ? 'Laki-laki' : ($user['jenis_kelamin'] === 'P' ? 'Perempuan' : '-') ?>
                    </strong>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <span class="text-secondary small d-block">Tanggal Lahir</span>
                    <strong class="text-white">
                        <?= $user['tanggal_lahir'] ? date('d F Y', strtotime($user['tanggal_lahir'])) : '-' ?>
                    </strong>
                </div>
                <div class="col-md-6 mb-3">
                    <span class="text-secondary small d-block">Status Akun</span>
                    <strong class="text-white">
                        <?php if ($user['status'] === 'aktif'): ?>
                            <span class="badge bg-success">Aktif</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Nonaktif</span>
                        <?php endif; ?>
                    </strong>
                </div>
            </div>

            <div class="mb-3">
                <span class="text-secondary small d-block">Alamat Lengkap</span>
                <strong class="text-white"><?= nl2br(esc($user['alamat'] ?: '-')) ?></strong>
            </div>

            <div class="row mt-3">
                <div class="col-md-6 mb-3">
                    <span class="text-secondary small d-block">Tanggal Terdaftar</span>
                    <strong class="text-white"><?= $user['created_at'] ? date('d M Y H:i', strtotime($user['created_at'])) : '-' ?></strong>
                </div>
                <div class="col-md-6 mb-3">
                    <span class="text-secondary small d-block">Login Terakhir</span>
                    <strong class="text-white"><?= $user['last_login'] ? date('d M Y H:i', strtotime($user['last_login'])) : '-' ?></strong>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <a href="/users/edit/<?= $user['id'] ?>" class="btn btn-warning text-dark px-4"><i class="bi bi-pencil-fill"></i> Edit Pengguna</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
