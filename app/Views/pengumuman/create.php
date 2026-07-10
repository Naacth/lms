<?= $this->extend('layouts/layout') ?>
<?= $this->section('content') ?>
<div class="content-area">
    <div class="d-flex align-items-center mb-4 gap-3">
        <a href="/pengumuman" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
        <div>
            <h5 class="fw-bold text-white mb-0">Buat Pengumuman</h5>
            <small class="text-secondary">Pengumuman akan dikirim ke target yang dipilih</small>
        </div>
    </div>

    <div class="glass-card">
        <form action="/pengumuman/store" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="row g-4">
                <div class="col-md-8">
                    <label class="form-label-premium">Judul Pengumuman <span class="text-danger">*</span></label>
                    <input type="text" name="judul" class="form-control form-control-premium"
                           value="<?= old('judul') ?>" required placeholder="Judul yang jelas dan informatif">
                </div>
                <div class="col-md-4">
                    <label class="form-label-premium">Status</label>
                    <select name="status" class="form-select form-select-premium">
                        <option value="aktif" <?= old('status') === 'aktif' ? 'selected' : '' ?>>Aktif (Terbit)</option>
                        <option value="draft" <?= old('status') === 'draft' ? 'selected' : '' ?>>Draft</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label-premium">Isi Pengumuman <span class="text-danger">*</span></label>
                    <textarea name="isi" class="form-control form-control-premium" rows="6"
                              required placeholder="Tulis isi pengumuman di sini..."><?= old('isi') ?></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label-premium">Target Penerima <span class="text-danger">*</span></label>
                    <select name="target" class="form-select form-select-premium" id="targetSelect" required>
                        <option value="semua" <?= old('target') === 'semua' ? 'selected' : '' ?>>Semua Pengguna</option>
                        <option value="guru" <?= old('target') === 'guru' ? 'selected' : '' ?>>Guru</option>
                        <option value="siswa" <?= old('target') === 'siswa' ? 'selected' : '' ?>>Semua Siswa</option>
                        <option value="kelas" <?= old('target') === 'kelas' ? 'selected' : '' ?>>Kelas Tertentu</option>
                        <option value="admin" <?= old('target') === 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                </div>
                <div class="col-md-8" id="kelasSection" style="display: none;">
                    <label class="form-label-premium">Pilih Kelas</label>
                    <select name="kelas_id" class="form-select form-select-premium">
                        <option value="">-- Pilih Kelas --</option>
                        <?php foreach ($kelasList as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= old('kelas_id') == $k['id'] ? 'selected' : '' ?>>
                                <?= esc($k['nama_kelas']) ?> — <?= esc($k['nama_mapel'] ?? '') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label-premium">File Lampiran</label>
                    <input type="file" name="file_lampiran" class="form-control form-control-premium"
                           accept=".pdf,.doc,.docx,.xlsx,.jpg,.png">
                    <small class="text-secondary mt-1 d-block">PDF, Word, Excel, atau Gambar (max 5MB)</small>
                </div>
                <div class="col-md-4">
                    <label class="form-label-premium">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control form-control-premium"
                           value="<?= old('tanggal_mulai', date('Y-m-d')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label-premium">Tanggal Berakhir</label>
                    <input type="date" name="tanggal_akhir" class="form-control form-control-premium"
                           value="<?= old('tanggal_akhir') ?>">
                    <small class="text-secondary mt-1 d-block">Kosongkan jika tidak ada batas waktu</small>
                </div>
                <div class="col-12">
                    <hr class="border-secondary">
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-gradient-primary px-5">
                            <i class="bi bi-megaphone-fill me-2"></i>Terbitkan Pengumuman
                        </button>
                        <a href="/pengumuman" class="btn btn-outline-secondary px-4">Batal</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('targetSelect').addEventListener('change', function () {
    document.getElementById('kelasSection').style.display = this.value === 'kelas' ? 'block' : 'none';
});
// Init
if (document.getElementById('targetSelect').value === 'kelas') {
    document.getElementById('kelasSection').style.display = 'block';
}
</script>
<?= $this->endSection() ?>
