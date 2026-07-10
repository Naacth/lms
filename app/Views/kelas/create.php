<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card card-premium p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-white m-0"><i class="bi bi-building-plus text-primary"></i> Tambah Kelas Baru</h4>
                <a href="/kelas" class="btn btn-premium-outline btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>

            <form action="/kelas/store" method="POST">
                <?= csrf_field() ?>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nama_kelas" class="form-label text-secondary small fw-semibold">Nama Kelas</label>
                        <input type="text" name="nama_kelas" id="nama_kelas" class="form-control form-control-premium" required placeholder="Contoh: XII IPA 1, X RPL 2" value="<?= old('nama_kelas') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tahun_ajaran" class="form-label text-secondary small fw-semibold">Tahun Ajaran</label>
                        <input type="text" name="tahun_ajaran" id="tahun_ajaran" class="form-control form-control-premium" required placeholder="Contoh: 2024/2025" value="<?= old('tahun_ajaran') ?>">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="mapel_id" class="form-label text-secondary small fw-semibold">Mata Pelajaran</label>
                        <select name="mapel_id" id="mapel_id" class="form-select form-select-premium" required>
                            <option value="">-- Pilih Mata Pelajaran --</option>
                            <?php foreach ($mapel as $m): ?>
                                <option value="<?= $m['id'] ?>" <?= old('mapel_id') == $m['id'] ? 'selected' : '' ?>><?= esc($m['nama_mapel']) ?> (<?= esc($m['kode_mapel']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="guru_id" class="form-label text-secondary small fw-semibold">Guru Pengampu</label>
                        <select name="guru_id" id="guru_id" class="form-select form-select-premium" required>
                            <option value="">-- Pilih Guru --</option>
                            <?php foreach ($guru as $g): ?>
                                <option value="<?= $g['id'] ?>" <?= old('guru_id') == $g['id'] ? 'selected' : '' ?>><?= esc($g['nama_lengkap']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="semester" class="form-label text-secondary small fw-semibold">Semester</label>
                        <select name="semester" id="semester" class="form-select form-select-premium" required>
                            <option value="Ganjil" <?= old('semester') === 'Ganjil' ? 'selected' : '' ?>>Ganjil</option>
                            <option value="Genap" <?= old('semester') === 'Genap' ? 'selected' : '' ?>>Genap</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label text-secondary small fw-semibold">Status Kelas</label>
                        <select name="status" id="status" class="form-select form-select-premium" required>
                            <option value="aktif" <?= old('status') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                            <option value="nonaktif" <?= old('status') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="deskripsi" class="form-label text-secondary small fw-semibold">Deskripsi Kelas</label>
                    <textarea name="deskripsi" id="deskripsi" rows="3" class="form-control form-control-premium" placeholder="Keterangan singkat kelas..."><?= old('deskripsi') ?></textarea>
                </div>

                <button type="submit" class="btn btn-premium"><i class="bi bi-save-fill"></i> Buat Kelas</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
