<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-premium p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-white m-0"><i class="bi bi-journal-plus text-primary"></i> Tambah Mata Pelajaran</h4>
                <a href="/mapel" class="btn btn-premium-outline btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>

            <form action="/mapel/store" method="POST">
                <?= csrf_field() ?>
                
                <div class="mb-3">
                    <label for="kode_mapel" class="form-label text-secondary small fw-semibold">Kode Mata Pelajaran</label>
                    <input type="text" name="kode_mapel" id="kode_mapel" class="form-control form-control-premium" required placeholder="Contoh: BIND, MTK, IPA" value="<?= old('kode_mapel') ?>">
                    <small class="text-secondary">Kode unik singkat mata pelajaran (misal: MTK untuk Matematika).</small>
                </div>

                <div class="mb-3">
                    <label for="nama_mapel" class="form-label text-secondary small fw-semibold">Nama Mata Pelajaran</label>
                    <input type="text" name="nama_mapel" id="nama_mapel" class="form-control form-control-premium" required placeholder="Contoh: Matematika Wajib" value="<?= old('nama_mapel') ?>">
                </div>

                <div class="mb-4">
                    <label for="deskripsi" class="form-label text-secondary small fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control form-control-premium" placeholder="Keterangan mata pelajaran..."><?= old('deskripsi') ?></textarea>
                </div>

                <button type="submit" class="btn btn-premium"><i class="bi bi-save-fill"></i> Tambah Mapel</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
