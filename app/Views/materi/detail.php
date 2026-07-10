<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card card-premium p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div>
                    <h3 class="fw-bold text-white m-0"><?= esc($materi['judul']) ?></h3>
                    <small class="text-secondary"><i class="bi bi-building"></i> Kelas: <?= esc($materi['nama_kelas']) ?> | <i class="bi bi-person"></i> Oleh: <?= esc($materi['nama_guru']) ?></small>
                </div>
                <a href="/materi?kelas_id=<?= $materi['kelas_id'] ?>" class="btn btn-premium-outline btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>

            <!-- Media Render Section -->
            <div class="mb-4 rounded-3 overflow-hidden border border-secondary" style="background: rgba(0,0,0,0.3);">
                <?php if ($materi['jenis'] === 'youtube'): ?>
                    <?php
                    $youtube_id = '';
                    if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/', $materi['url'], $match)) {
                        $youtube_id = $match[1];
                    }
                    ?>
                    <?php if (!empty($youtube_id)): ?>
                        <div class="ratio ratio-16x9">
                            <iframe src="https://www.youtube.com/embed/<?= $youtube_id ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                        </div>
                    <?php else: ?>
                        <div class="p-5 text-center">
                            <i class="bi bi-youtube text-danger fs-1 mb-2"></i>
                            <p class="text-white">Video YouTube tidak dapat diputar. Silakan buka tautan langsung:</p>
                            <a href="<?= esc($materi['url']) ?>" target="_blank" class="btn btn-premium-secondary"><i class="bi bi-box-arrow-up-right"></i> Buka Tautan YouTube</a>
                        </div>
                    <?php endif; ?>
                
                <?php elseif ($materi['jenis'] === 'pdf' && !empty($materi['file_path'])): ?>
                    <iframe src="/uploads/materi/<?= $materi['file_path'] ?>" width="100%" height="600px" style="border: none;"></iframe>
                    <div class="p-3 border-top border-secondary text-end">
                        <a href="/materi/download/<?= $materi['id'] ?>" class="btn btn-success"><i class="bi bi-download"></i> Unduh File PDF</a>
                    </div>
                
                <?php elseif ($materi['jenis'] === 'video' && !empty($materi['file_path'])): ?>
                    <video controls class="w-100" style="max-height: 500px;">
                        <source src="/uploads/materi/<?= $materi['file_path'] ?>" type="video/mp4">
                        Browser Anda tidak mendukung tag video HTML5.
                    </video>
                    <div class="p-3 border-top border-secondary text-end">
                        <a href="/materi/download/<?= $materi['id'] ?>" class="btn btn-success"><i class="bi bi-download"></i> Unduh Video</a>
                    </div>

                <?php elseif ($materi['jenis'] === 'link' && !empty($materi['url'])): ?>
                    <div class="p-5 text-center">
                        <i class="bi bi-link-45deg text-primary fs-1 mb-2"></i>
                        <h5 class="text-white mb-3">Tautan Eksternal</h5>
                        <p class="text-secondary small mb-4">Materi ini merujuk ke tautan eksternal di luar LMS.</p>
                        <a href="<?= esc($materi['url']) ?>" target="_blank" class="btn btn-premium px-4 py-2"><i class="bi bi-box-arrow-up-right"></i> Kunjungi Tautan</a>
                    </div>

                <?php else: ?>
                    <!-- DOCX, PPT, dll -->
                    <div class="p-5 text-center">
                        <i class="bi bi-file-earmark-arrow-down-fill text-info fs-1 mb-2"></i>
                        <h5 class="text-white mb-2">File Dokumen Tersedia</h5>
                        <p class="text-secondary small mb-4">Materi dalam format file dokumen (<?= esc(strtoupper($materi['jenis'])) ?>) untuk diunduh dan dipelajari mandiri.</p>
                        <a href="/materi/download/<?= $materi['id'] ?>" class="btn btn-premium px-4 py-2"><i class="bi bi-download"></i> Unduh Materi</a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Deskripsi Materi -->
            <div class="card bg-dark border-secondary p-4 text-white">
                <h5 class="fw-bold mb-3"><i class="bi bi-card-text text-primary"></i> Deskripsi & Petunjuk Belajar</h5>
                <p class="m-0 text-secondary" style="line-height: 1.6; font-size: 0.95rem; white-space: pre-line;">
                    <?= esc($materi['deskripsi'] ?: 'Tidak ada deskripsi tambahan untuk materi ini.') ?>
                </p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
