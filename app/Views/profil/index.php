<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Profil Card (Kiri) -->
    <div class="col-lg-4 mb-4">
        <div class="card card-premium text-center p-4">
            <div class="position-relative d-inline-block mx-auto mb-3">
                <img src="<?= $user['foto'] ? '/uploads/profiles/' . $user['foto'] : 'https://api.dicebear.com/7.x/adventurer/svg?seed=' . urlencode($user['nama_lengkap']) ?>" 
                     alt="Foto Profil" 
                     class="rounded-circle border border-4 border-primary" 
                     style="width: 140px; height: 140px; object-fit: cover;">
            </div>
            <h4 class="fw-bold text-white mb-1"><?= esc($user['nama_lengkap']) ?></h4>
            <span class="badge badge-gradient-primary mb-3" style="text-transform: uppercase;">
                <?= session()->get('role_nama') ?>
            </span>
            <hr class="border-secondary my-3">
            <div class="text-start">
                <p class="text-secondary small mb-2"><i class="bi bi-envelope-fill me-2 text-primary"></i> <?= esc($user['email']) ?></p>
                <p class="text-secondary small mb-2"><i class="bi bi-hash me-2 text-primary"></i> <?= esc($user['nis_nip'] ?: '-') ?> (NIS/NIP)</p>
                <p class="text-secondary small mb-0"><i class="bi bi-clock-history me-2 text-primary"></i> Last Login: <br><span class="text-white"><?= $user['last_login'] ? date('d M Y H:i', strtotime($user['last_login'])) : '-' ?></span></p>
            </div>
        </div>
    </div>

    <!-- Edit Profil Form (Kanan) -->
    <div class="col-lg-8">
        <div class="card card-premium p-4 mb-4">
            <h4 class="fw-bold text-white mb-4"><i class="bi bi-person-fill-gear text-primary"></i> Detail Akun</h4>
            
            <form action="/profil/update" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nama_lengkap" class="form-label text-secondary small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control form-control-premium" value="<?= esc($user['nama_lengkap']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-semibold">Alamat Email (Tidak dapat diubah)</label>
                        <input type="email" class="form-control form-control-premium text-secondary" value="<?= esc($user['email']) ?>" readonly disabled>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="no_telepon" class="form-label text-secondary small fw-semibold">No. Telepon / HP</label>
                        <input type="text" name="no_telepon" id="no_telepon" class="form-control form-control-premium" value="<?= esc($user['no_telepon']) ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="foto" class="form-label text-secondary small fw-semibold">Ganti Foto Profil (Maks. 2MB, JPG/PNG)</label>
                        <input type="file" name="foto" id="foto" class="form-control form-control-premium">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="jenis_kelamin" class="form-label text-secondary small fw-semibold">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="jenis_kelamin" class="form-select form-select-premium">
                            <option value="">-- Pilih --</option>
                            <option value="L" <?= $user['jenis_kelamin'] === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                            <option value="P" <?= $user['jenis_kelamin'] === 'P' ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_lahir" class="form-label text-secondary small fw-semibold">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control form-control-premium" value="<?= esc($user['tanggal_lahir']) ?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="alamat" class="form-label text-secondary small fw-semibold">Alamat Rumah</label>
                    <textarea name="alamat" id="alamat" rows="3" class="form-control form-control-premium"><?= esc($user['alamat']) ?></textarea>
                </div>

                <button type="submit" class="btn btn-premium"><i class="bi bi-save-fill"></i> Simpan Perubahan</button>
            </form>
        </div>

        <!-- Ubah Password -->
        <div class="card card-premium p-4">
            <h4 class="fw-bold text-white mb-4"><i class="bi bi-key-fill text-primary"></i> Ubah Kata Sandi</h4>
            
            <form action="/profil/password" method="POST">
                <?= csrf_field() ?>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="old_password" class="form-label text-secondary small fw-semibold">Kata Sandi Lama</label>
                        <input type="password" name="old_password" id="old_password" class="form-control form-control-premium" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="new_password" class="form-label text-secondary small fw-semibold">Kata Sandi Baru</label>
                        <input type="password" name="new_password" id="new_password" class="form-control form-control-premium" placeholder="Min. 6 karakter" required>
                    </div>
                    <div class="col-md-4 mb-4">
                        <label for="confirm_password" class="form-label text-secondary small fw-semibold">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" name="confirm_password" id="confirm_password" class="form-control form-control-premium" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-premium-secondary"><i class="bi bi-shield-lock-fill"></i> Perbarui Kata Sandi</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
