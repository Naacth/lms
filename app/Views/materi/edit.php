<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-premium p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-white m-0"><i class="bi bi-pencil-fill text-primary"></i> Edit Materi Belajar</h4>
                <a href="/materi?kelas_id=<?= $materi['kelas_id'] ?>" class="btn btn-premium-outline btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>

            <form action="/materi/update/<?= $materi['id'] ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                
                <div class="mb-3">
                    <label for="kelas_id" class="form-label text-secondary small fw-semibold">Pilih Kelas</label>
                    <select name="kelas_id" id="kelas_id" class="form-select form-select-premium" required>
                        <?php foreach ($kelas as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= ($materi['kelas_id'] == $k['id']) ? 'selected' : '' ?>><?= esc($k['nama_kelas']) ?> (<?= esc($k['nama_mapel']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="judul" class="form-label text-secondary small fw-semibold">Judul Materi</label>
                    <input type="text" name="judul" id="judul" class="form-control form-control-premium" required value="<?= old('judul', $materi['judul']) ?>">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="jenis" class="form-label text-secondary small fw-semibold">Jenis / Tipe Materi</label>
                        <select name="jenis" id="jenis" class="form-select form-select-premium" required onchange="toggleMateriFields()">
                            <option value="pdf" <?= ($materi['jenis'] === 'pdf') ? 'selected' : '' ?>>PDF File</option>
                            <option value="docx" <?= ($materi['jenis'] === 'docx') ? 'selected' : '' ?>>Word File (DOCX)</option>
                            <option value="ppt" <?= ($materi['jenis'] === 'ppt') ? 'selected' : '' ?>>PowerPoint (PPT)</option>
                            <option value="video" <?= ($materi['jenis'] === 'video') ? 'selected' : '' ?>>Video Lokal</option>
                            <option value="youtube" <?= ($materi['jenis'] === 'youtube') ? 'selected' : '' ?>>Embed YouTube Video</option>
                            <option value="link" <?= ($materi['jenis'] === 'link') ? 'selected' : '' ?>>Tautan Eksternal (URL)</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="urutan" class="form-label text-secondary small fw-semibold">Urutan Urutan Tampil</label>
                        <input type="number" name="urutan" id="urutan" class="form-control form-control-premium" value="<?= old('urutan', $materi['urutan']) ?>">
                    </div>
                </div>

                <!-- File upload field -->
                <div class="mb-3" id="file-field">
                    <label for="file_materi" class="form-label text-secondary small fw-semibold">Ganti File Materi (Maks. 20MB, biarkan kosong jika tidak ganti)</label>
                    <input type="file" name="file_materi" id="file_materi" class="form-control form-control-premium">
                    <?php if (!empty($materi['file_path'])): ?>
                        <small class="text-info d-block mt-1">File saat ini: <a href="/materi/download/<?= $materi['id'] ?>" class="text-primary text-decoration-none fw-semibold"><i class="bi bi-file-earmark-check"></i> <?= esc($materi['file_path']) ?></a></small>
                    <?php endif; ?>
                </div>

                <!-- URL link input -->
                <div class="mb-3" id="url-field" style="display: none;">
                    <label for="url" class="form-label text-secondary small fw-semibold">Tautan URL / Link Video YouTube</label>
                    <input type="url" name="url" id="url" class="form-control form-control-premium" value="<?= old('url', $materi['url']) ?>" placeholder="https://youtube.com/watch?v=... atau https://external-link.com">
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label text-secondary small fw-semibold">Deskripsi / Catatan Tambahan</label>
                    <textarea name="deskripsi" id="deskripsi" rows="3" class="form-control form-control-premium"><?= old('deskripsi', $materi['deskripsi']) ?></textarea>
                </div>

                <div class="mb-4">
                    <label for="status" class="form-label text-secondary small fw-semibold">Status Penerbitan</label>
                    <select name="status" id="status" class="form-select form-select-premium" required>
                        <option value="aktif" <?= ($materi['status'] === 'aktif') ? 'selected' : '' ?>>Aktif</option>
                        <option value="draft" <?= ($materi['status'] === 'draft') ? 'selected' : '' ?>>Draft</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-premium"><i class="bi bi-save-fill"></i> Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function toggleMateriFields() {
        const jenis = document.getElementById('jenis').value;
        const fileField = document.getElementById('file-field');
        const urlField = document.getElementById('url-field');

        if (jenis === 'youtube' || jenis === 'link') {
            fileField.style.display = 'none';
            urlField.style.display = 'block';
        } else {
            fileField.style.display = 'block';
            urlField.style.display = 'none';
        }
    }
    toggleMateriFields();
</script>
<?= $this->endSection() ?>
