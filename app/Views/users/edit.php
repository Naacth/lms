<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card card-premium p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-white m-0"><i class="bi bi-person-fill-gear text-primary"></i> Edit Pengguna</h4>
                <a href="/users" class="btn btn-premium-outline btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>

            <form action="/users/update/<?= $user['id'] ?>" method="POST">
                <?= csrf_field() ?>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nama_lengkap" class="form-label text-secondary small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control form-control-premium" required value="<?= old('nama_lengkap', $user['nama_lengkap']) ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label text-secondary small fw-semibold">Alamat Email</label>
                        <input type="email" name="email" id="email" class="form-control form-control-premium" required value="<?= old('email', $user['email']) ?>">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label text-secondary small fw-semibold">Kata Sandi Baru (Kosongkan jika tidak diganti)</label>
                        <input type="password" name="password" id="password" class="form-control form-control-premium" placeholder="Min. 6 karakter">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="role_id" class="form-label text-secondary small fw-semibold">Role / Hak Akses</label>
                        <select name="role_id" id="role_id" class="form-select form-select-premium" required>
                            <?php foreach ($roles as $r): ?>
                                <option value="<?= $r['id'] ?>" <?= old('role_id', $user['role_id']) == $r['id'] ? 'selected' : '' ?>><?= esc($r['nama_role']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nis_nip" class="form-label text-secondary small fw-semibold">NIS / NIP</label>
                        <input type="text" name="nis_nip" id="nis_nip" class="form-control form-control-premium" value="<?= old('nis_nip', $user['nis_nip']) ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="no_telepon" class="form-label text-secondary small fw-semibold">No. Telepon / HP</label>
                        <input type="text" name="no_telepon" id="no_telepon" class="form-control form-control-premium" value="<?= old('no_telepon', $user['no_telepon']) ?>">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="jenis_kelamin" class="form-label text-secondary small fw-semibold">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="jenis_kelamin" class="form-select form-select-premium">
                            <option value="">-- Pilih --</option>
                            <option value="L" <?= old('jenis_kelamin', $user['jenis_kelamin']) === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                            <option value="P" <?= old('jenis_kelamin', $user['jenis_kelamin']) === 'P' ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_lahir" class="form-label text-secondary small fw-semibold">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control form-control-premium" value="<?= old('tanggal_lahir', $user['tanggal_lahir']) ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label text-secondary small fw-semibold">Alamat Rumah</label>
                    <textarea name="alamat" id="alamat" rows="3" class="form-control form-control-premium"><?= old('alamat', $user['alamat']) ?></textarea>
                </div>

                <div class="mb-4">
                    <label for="status" class="form-label text-secondary small fw-semibold">Status Akun</label>
                    <select name="status" id="status" class="form-select form-select-premium" required>
                        <option value="aktif" <?= old('status', $user['status']) === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="nonaktif" <?= old('status', $user['status']) === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-premium"><i class="bi bi-save-fill"></i> Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
