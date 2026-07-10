<?= $this->extend('layouts/layout') ?>
<?= $this->section('styles') ?>
<style>
.pilihan-section { display: none; }
.pilihan-section.show { display: block; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="content-area">
    <div class="d-flex align-items-center mb-4 gap-3">
        <a href="/banksoal" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
        <div>
            <h5 class="fw-bold text-white mb-0">Edit Soal Bank</h5>
            <small class="text-secondary">Perbarui pertanyaan dan jawaban di bank soal</small>
        </div>
    </div>

    <div class="glass-card">
        <form action="/banksoal/update/<?= $soal['id'] ?>" method="POST">
            <?= csrf_field() ?>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label-premium">Mata Pelajaran</label>
                    <select name="mapel_id" class="form-select form-select-premium" required>
                        <option value="">-- Pilih Mapel --</option>
                        <?php foreach ($mapelList as $m): ?>
                            <option value="<?= $m['id'] ?>" <?= $soal['mapel_id'] == $m['id'] ? 'selected' : '' ?>>
                                <?= esc($m['nama_mapel']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label-premium">Jenis Soal</label>
                    <select name="jenis" class="form-select form-select-premium" id="jenisSelect" required>
                        <option value="pilihan_ganda" <?= $soal['jenis'] === 'pilihan_ganda' ? 'selected' : '' ?>>Pilihan Ganda</option>
                        <option value="esai" <?= $soal['jenis'] === 'esai' ? 'selected' : '' ?>>Esai</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label-premium">Bobot</label>
                    <input type="number" name="bobot" class="form-control form-control-premium"
                           value="<?= $soal['bobot'] ?>" min="1" max="100">
                </div>
                <div class="col-md-6">
                    <label class="form-label-premium">Kategori/Tag</label>
                    <input type="text" name="kategori" class="form-control form-control-premium"
                           value="<?= esc($soal['kategori']) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label-premium">Pertanyaan</label>
                    <textarea name="pertanyaan" class="form-control form-control-premium" rows="4" required><?= esc($soal['pertanyaan']) ?></textarea>
                </div>

                <div class="col-12 pilihan-section <?= $soal['jenis'] === 'pilihan_ganda' ? 'show' : '' ?>" id="pilihanSection">
                    <label class="form-label-premium mb-3">Pilihan Jawaban</label>
                    <div class="row g-3">
                        <?php foreach (['a','b','c','d','e'] as $opt): ?>
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-secondary text-primary fw-bold" style="min-width: 42px;"><?= strtoupper($opt) ?></span>
                                <input type="text" name="pilihan_<?= $opt ?>"
                                       class="form-control form-control-premium"
                                       value="<?= esc($soal["pilihan_{$opt}"] ?? '') ?>">
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <div class="col-md-4">
                            <label class="form-label-premium">Jawaban Benar</label>
                            <select name="jawaban_benar" class="form-select form-select-premium">
                                <?php foreach (['a','b','c','d','e'] as $opt): ?>
                                    <option value="<?= $opt ?>" <?= $soal['jawaban_benar'] === $opt ? 'selected' : '' ?>>
                                        Pilihan <?= strtoupper($opt) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label-premium">Pembahasan</label>
                    <textarea name="pembahasan" class="form-control form-control-premium" rows="3"><?= esc($soal['pembahasan']) ?></textarea>
                </div>

                <div class="col-12">
                    <hr class="border-secondary">
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-gradient-primary px-5">
                            <i class="bi bi-check-lg me-2"></i>Simpan Perubahan
                        </button>
                        <a href="/banksoal" class="btn btn-outline-secondary px-4">Batal</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('jenisSelect').addEventListener('change', function () {
    document.getElementById('pilihanSection').classList.toggle('show', this.value === 'pilihan_ganda');
});
</script>
<?= $this->endSection() ?>
