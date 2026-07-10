<?= $this->extend('layouts/layout') ?>
<?= $this->section('content') ?>
<div class="content-area">
    <div class="d-flex align-items-center mb-4 gap-3">
        <a href="/pengumuman" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
        <h5 class="fw-bold text-white mb-0">Edit Pengumuman</h5>
    </div>

    <div class="glass-card">
        <form action="/pengumuman/update/<?= $pengumuman['id'] ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="row g-4">
                <div class="col-md-8">
                    <label class="form-label-premium">Judul</label>
                    <input type="text" name="judul" class="form-control form-control-premium"
                           value="<?= esc($pengumuman['judul']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label-premium">Status</label>
                    <select name="status" class="form-select form-select-premium">
                        <option value="aktif" <?= $pengumuman['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="draft" <?= $pengumuman['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label-premium">Isi</label>
                    <textarea name="isi" class="form-control form-control-premium" rows="6" required><?= esc($pengumuman['isi']) ?></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label-premium">Target</label>
                    <select name="target" class="form-select form-select-premium" id="targetSelect">
                        <?php foreach (['semua','guru','siswa','kelas','admin'] as $t): ?>
                            <option value="<?= $t ?>" <?= $pengumuman['target'] === $t ? 'selected' : '' ?>><?= ucfirst($t) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-8" id="kelasSection" style="display: <?= $pengumuman['target'] === 'kelas' ? 'block' : 'none' ?>;">
                    <label class="form-label-premium">Kelas</label>
                    <select name="kelas_id" class="form-select form-select-premium">
                        <option value="">-- Pilih Kelas --</option>
                        <?php foreach ($kelasList as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= $pengumuman['kelas_id'] == $k['id'] ? 'selected' : '' ?>>
                                <?= esc($k['nama_kelas']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label-premium">File Lampiran Baru</label>
                    <input type="file" name="file_lampiran" class="form-control form-control-premium">
                    <?php if ($pengumuman['file_lampiran']): ?>
                        <small class="text-success mt-1 d-block">
                            <i class="bi bi-paperclip me-1"></i>File terlampir: <?= esc($pengumuman['file_lampiran']) ?>
                        </small>
                    <?php endif; ?>
                </div>
                <div class="col-md-4">
                    <label class="form-label-premium">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control form-control-premium"
                           value="<?= $pengumuman['tanggal_mulai'] ? date('Y-m-d', strtotime($pengumuman['tanggal_mulai'])) : '' ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label-premium">Tanggal Berakhir</label>
                    <input type="date" name="tanggal_akhir" class="form-control form-control-premium"
                           value="<?= $pengumuman['tanggal_akhir'] ? date('Y-m-d', strtotime($pengumuman['tanggal_akhir'])) : '' ?>">
                </div>
                <div class="col-12">
                    <hr class="border-secondary">
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-gradient-primary px-5">
                            <i class="bi bi-check-lg me-2"></i>Simpan Perubahan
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
</script>
<?= $this->endSection() ?>
