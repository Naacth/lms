<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Rincian Tugas (Kiri) -->
    <div class="col-lg-6 mb-4">
        <div class="card card-premium p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="badge badge-gradient-primary">Tugas Kelas</span>
                <small class="text-secondary">TA: <?= esc($tugas['tahun_ajaran']) ?></small>
            </div>
            
            <h3 class="fw-bold text-white mb-1"><?= esc($tugas['judul']) ?></h3>
            <p class="text-secondary small mb-3"><i class="bi bi-building"></i> <?= esc($tugas['nama_kelas']) ?> | <i class="bi bi-person"></i> Oleh: <?= esc($tugas['nama_guru']) ?></p>

            <hr class="border-secondary my-3">

            <div class="mb-3">
                <span class="text-secondary small d-block">Batas Waktu Pengumpulan (Deadline)</span>
                <?php $isPast = strtotime($tugas['deadline']) < time(); ?>
                <strong class="<?= $isPast ? 'text-danger' : 'text-warning' ?>">
                    <i class="bi bi-calendar-event me-1"></i> <?= date('d F Y - H:i \W\I\B', strtotime($tugas['deadline'])) ?>
                </strong>
            </div>

            <div class="mb-3">
                <span class="text-secondary small d-block">Nilai Maksimal Yang Dapat Diperoleh</span>
                <strong class="text-white"><?= esc($tugas['nilai_max']) ?> Poin</strong>
            </div>

            <?php if (!empty($tugas['file_lampiran'])): ?>
                <div class="mb-4 p-3 rounded border border-secondary" style="background: rgba(255,255,255,0.015)">
                    <span class="text-secondary small d-block mb-2">Lampiran Pendukung Dari Guru</span>
                    <a href="/uploads/tugas/<?= $tugas['file_lampiran'] ?>" target="_blank" class="btn btn-sm btn-premium-outline">
                        <i class="bi bi-file-earmark-arrow-down-fill"></i> Unduh Lampiran
                    </a>
                </div>
            <?php endif; ?>

            <div class="mb-0">
                <span class="text-secondary small d-block mb-2">Instruksi Tugas:</span>
                <p class="text-secondary small m-0" style="line-height: 1.6; white-space: pre-line;"><?= esc($tugas['deskripsi'] ?: 'Tidak ada instruksi khusus.') ?></p>
            </div>
        </div>
    </div>

    <!-- Panel Pengumpulan / Nilai (Kanan) -->
    <div class="col-lg-6 mb-4">
        <!-- Jika sudah dinilai -->
        <?php if ($submission && $submission['nilai'] !== null): ?>
            <div class="card card-premium p-4 mb-4 text-center border-success" style="background: rgba(20, 184, 166, 0.05);">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white mx-auto mb-3" style="width: 80px; height: 80px; background: var(--accent-gradient); box-shadow: 0 10px 20px rgba(20, 184, 166, 0.25);">
                    <h2 class="m-0 fw-bold"><?= $submission['nilai'] ?></h2>
                </div>
                <h4 class="fw-bold text-white">Tugas Selesai Dinilai</h4>
                <p class="text-secondary small mb-3">Tugas Anda telah diperiksa dan dinilai oleh Guru pengampu.</p>
                
                <hr class="border-secondary my-3">
                
                <div class="text-start">
                    <span class="text-secondary small d-block">Catatan Guru:</span>
                    <p class="text-white small m-0 bg-dark p-3 rounded border border-secondary"><?= esc($submission['komentar_guru'] ?: 'Tidak ada komentar dari Guru.') ?></p>
                    <small class="text-secondary d-block mt-2 text-end">Dinilai pada: <?= date('d M Y H:i', strtotime($submission['dinilai_pada'])) ?></small>
                </div>
            </div>
        <?php endif; ?>

        <!-- Form Pengumpulan / Jawaban Saya -->
        <div class="card card-premium p-4 h-100">
            <h4 class="fw-bold text-white mb-3"><i class="bi bi-cloud-arrow-up-fill text-primary"></i> Lembar Jawaban Saya</h4>
            
            <?php if ($submission): ?>
                <div class="mb-4 p-3 rounded border border-secondary" style="background: rgba(0,0,0,0.2)">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-success">Telah Dikumpulkan</span>
                        <small class="text-secondary" style="font-size: 0.75rem;">Kumpul: <?= date('d M Y H:i', strtotime($submission['waktu_kumpul'])) ?></small>
                    </div>
                    <?php if ($submission['terlambat']): ?>
                        <span class="badge bg-danger mb-2"><i class="bi bi-clock-fill"></i> Dikumpulkan Terlambat</span>
                    <?php endif; ?>

                    <?php if (!empty($submission['file_jawaban'])): ?>
                        <div class="mt-2">
                            <span class="text-secondary small d-block">File Jawaban:</span>
                            <a href="/uploads/submissions/<?= $submission['file_jawaban'] ?>" target="_blank" class="text-primary text-decoration-none fw-semibold">
                                <i class="bi bi-file-earmark-check"></i> <?= esc($submission['file_jawaban']) ?>
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($submission['link_jawaban'])): ?>
                        <div class="mt-2">
                            <span class="text-secondary small d-block">Tautan Tautan:</span>
                            <a href="<?= esc($submission['link_jawaban']) ?>" target="_blank" class="text-primary text-decoration-none fw-semibold">
                                <i class="bi bi-box-arrow-up-right"></i> <?= esc($submission['link_jawaban']) ?>
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($submission['catatan'])): ?>
                        <div class="mt-2">
                            <span class="text-secondary small d-block">Catatan Anda:</span>
                            <p class="text-white small m-0 bg-dark p-2 rounded"><?= esc($submission['catatan']) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Form upload / edit submission (jika belum dinilai) -->
            <?php if (!$submission || $submission['nilai'] === null): ?>
                <?php if ($isPast && !$submission): ?>
                    <div class="alert bg-danger border-0 text-white p-3 mb-0" role="alert">
                        <i class="bi bi-exclamation-octagon-fill me-2"></i> Batas waktu pengumpulan telah berakhir. Anda tidak dapat menyerahkan tugas ini lagi.
                    </div>
                <?php else: ?>
                    <form action="/tugas/kumpulkan/<?= $tugas['id'] ?>" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        
                        <div class="mb-3">
                            <label for="file_jawaban" class="form-label text-secondary small fw-semibold">Unggah File Jawaban (PDF, ZIP, DOCX, dll - Maks 15MB)</label>
                            <input type="file" name="file_jawaban" id="file_jawaban" class="form-control form-control-premium" <?= !$submission ? 'required' : '' ?>>
                        </div>

                        <div class="mb-3">
                            <label for="link_jawaban" class="form-label text-secondary small fw-semibold">Tautan Dokumen / Github / Drive (Opsional)</label>
                            <input type="url" name="link_jawaban" id="link_jawaban" class="form-control form-control-premium" placeholder="https://..." value="<?= old('link_jawaban', $submission['link_jawaban'] ?? '') ?>">
                        </div>

                        <div class="mb-4">
                            <label for="catatan" class="form-label text-secondary small fw-semibold">Catatan Tambahan untuk Guru (Opsional)</label>
                            <textarea name="catatan" id="catatan" rows="3" class="form-control form-control-premium" placeholder="Catatan atau komentar..."><?= old('catatan', $submission['catatan'] ?? '') ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-premium w-100 py-3">
                            <i class="bi bi-cloud-arrow-up-fill"></i> <?= $submission ? 'Perbarui Jawaban' : 'Kumpulkan Tugas' ?>
                        </button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
