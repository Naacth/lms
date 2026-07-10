<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-premium p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-white m-0"><i class="bi bi-cloud-upload-fill text-primary"></i> Unggah Materi Belajar</h4>
                <a href="/materi" class="btn btn-premium-outline btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>

            <form action="/materi/store" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                
                <div class="mb-3">
                    <label for="kelas_id" class="form-label text-secondary small fw-semibold">Pilih Kelas</label>
                    <select name="kelas_id" id="kelas_id" class="form-select form-select-premium" required>
                        <?php foreach ($kelas as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= ($kelas_filter == $k['id']) ? 'selected' : '' ?>><?= esc($k['nama_kelas']) ?> (<?= esc($k['nama_mapel']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="judul" class="form-label text-secondary small fw-semibold">Judul Materi</label>
                    <input type="text" name="judul" id="judul" class="form-control form-control-premium" required placeholder="Contoh: Pertemuan 1 - Aljabar Linier" value="<?= old('judul') ?>">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="jenis" class="form-label text-secondary small fw-semibold">Jenis / Tipe Materi</label>
                        <select name="jenis" id="jenis" class="form-select form-select-premium" required onchange="toggleMateriFields()">
                            <option value="pdf">PDF File</option>
                            <option value="docx">Word File (DOCX)</option>
                            <option value="ppt">PowerPoint (PPT)</option>
                            <option value="video">Video Lokal</option>
                            <option value="youtube">Embed YouTube Video</option>
                            <option value="link">Tautan Eksternal (URL)</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="urutan" class="form-label text-secondary small fw-semibold">Urutan Urutan Tampil</label>
                        <input type="number" name="urutan" id="urutan" class="form-control form-control-premium" value="0" placeholder="0">
                    </div>
                </div>

                <!-- File upload (Hidden dynamically if Youtube/Link selected) -->
                <div class="mb-3" id="file-field">
                    <label for="file_materi" class="form-label text-secondary small fw-semibold">Unggah File Materi (Maks. 20MB)</label>
                    <input type="file" name="file_materi" id="file_materi" class="form-control form-control-premium">
                </div>

                <!-- URL link input (Hidden dynamically if File selected) -->
                <div class="mb-3" id="url-field" style="display: none;">
                    <label for="url" class="form-label text-secondary small fw-semibold">Tautan URL / Link Video YouTube</label>
                    <input type="url" name="url" id="url" class="form-control form-control-premium" placeholder="https://youtube.com/watch?v=... atau https://external-link.com">
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label text-secondary small fw-semibold">Deskripsi / Catatan Tambahan</label>
                    <textarea name="deskripsi" id="deskripsi" rows="3" class="form-control form-control-premium" placeholder="Tulis instruksi atau deskripsi singkat materi..."><?= old('deskripsi') ?></textarea>
                </div>

                <div class="mb-4">
                    <label for="status" class="form-label text-secondary small fw-semibold">Status Penerbitan</label>
                    <select name="status" id="status" class="form-select form-select-premium" required>
                        <option value="aktif">Aktif (Langsung dipublish ke Siswa)</option>
                        <option value="draft">Draft (Simpan sementara)</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-premium"><i class="bi bi-cloud-arrow-up-fill"></i> Simpan & Publish</button>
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
        const fileInput = document.getElementById('file_materi');

        if (jenis === 'youtube' || jenis === 'link') {
            fileField.style.display = 'none';
            fileInput.required = false;
            urlField.style.display = 'block';
        } else {
            fileField.style.display = 'block';
            urlField.style.display = 'none';
        }
    }
    toggleMateriFields();
</script>
<?= $this->endSection() ?>
