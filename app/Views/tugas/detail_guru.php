<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Rincian Tugas (Kiri) -->
    <div class="col-lg-4 mb-4">
        <div class="card card-premium p-4">
            <h5 class="fw-bold text-white mb-3"><i class="bi bi-info-circle-fill text-primary"></i> Detail Tugas</h5>
            
            <div class="mb-3">
                <span class="text-secondary small d-block">Judul Tugas</span>
                <strong class="text-white fs-5"><?= esc($tugas['judul']) ?></strong>
            </div>

            <div class="mb-3">
                <span class="text-secondary small d-block">Kelas / Mapel</span>
                <strong class="text-white"><?= esc($tugas['nama_kelas']) ?> - <?= esc($tugas['nama_mapel']) ?></strong>
            </div>

            <div class="mb-3">
                <span class="text-secondary small d-block">Batas Waktu Pengumpulan</span>
                <strong class="text-warning"><i class="bi bi-calendar-event me-1"></i> <?= date('d M Y - H:i', strtotime($tugas['deadline'])) ?></strong>
            </div>

            <div class="mb-3">
                <span class="text-secondary small d-block">Nilai Maksimal</span>
                <strong class="text-white"><?= esc($tugas['nilai_max']) ?> Poin</strong>
            </div>

            <?php if (!empty($tugas['file_lampiran'])): ?>
                <div class="mb-3">
                    <span class="text-secondary small d-block">Lampiran Aktif</span>
                    <a href="/uploads/tugas/<?= $tugas['file_lampiran'] ?>" target="_blank" class="text-primary text-decoration-none fw-semibold">
                        <i class="bi bi-file-earmark-check"></i> <?= esc($tugas['file_lampiran']) ?>
                    </a>
                </div>
            <?php endif; ?>

            <div class="mb-0">
                <span class="text-secondary small d-block">Keterangan / Panduan</span>
                <p class="text-white small m-0" style="white-space: pre-line;"><?= esc($tugas['deskripsi'] ?: '-') ?></p>
            </div>
            
            <hr class="border-secondary my-3">
            
            <a href="/tugas?kelas_id=<?= $tugas['kelas_id'] ?>" class="btn btn-premium-outline w-100"><i class="bi bi-arrow-left"></i> Kembali ke Daftar</a>
        </div>
    </div>

    <!-- Roster Siswa & Penyerahan Tugas (Kanan) -->
    <div class="col-lg-8 mb-4">
        <div class="card card-premium p-4">
            <h5 class="fw-bold text-white mb-4"><i class="bi bi-people-fill text-primary"></i> Pengumpulan Siswa</h5>
            
            <div class="table-responsive">
                <table class="table table-premium">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Status Kumpul</th>
                            <th>Nilai</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($students)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-4 small">Belum ada siswa terdaftar di kelas ini.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($students as $st): 
                                $sub = $submissions[$st['siswa_id']] ?? null;
                            ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="<?= $st['foto'] ? '/uploads/profiles/' . $st['foto'] : 'https://api.dicebear.com/7.x/adventurer/svg?seed=' . urlencode($st['nama_lengkap']) ?>" 
                                                 alt="Avatar" class="rounded-circle border border-secondary" style="width: 32px; height: 32px; object-fit: cover;">
                                            <div>
                                                <span class="fw-semibold text-white d-block"><?= esc($st['nama_lengkap']) ?></span>
                                                <small class="text-secondary" style="font-size: 0.7rem;">NIS: <?= esc($st['nis_nip'] ?: '-') ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($sub): ?>
                                            <div class="d-flex flex-column gap-1">
                                                <span class="badge bg-success w-fit">Sudah Mengumpulkan</span>
                                                <?php if ($sub['terlambat']): ?>
                                                    <span class="badge bg-danger w-fit"><i class="bi bi-alarm-fill"></i> Terlambat</span>
                                                <?php endif; ?>
                                                <small class="text-secondary" style="font-size: 0.65rem;"><?= date('d M H:i', strtotime($sub['waktu_kumpul'])) ?></small>
                                            </div>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Belum Mengumpulkan</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($sub && $sub['nilai'] !== null): ?>
                                            <strong class="text-success fs-5"><?= $sub['nilai'] ?></strong>
                                        <?php else: ?>
                                            <span class="text-secondary">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($sub): ?>
                                            <button class="btn btn-sm btn-premium" data-bs-toggle="modal" data-bs-target="#modalNilai<?= $sub['id'] ?>">
                                                <i class="bi bi-award"></i> <?= ($sub['nilai'] !== null) ? 'Ubah Nilai' : 'Beri Nilai' ?>
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-dark border-secondary" disabled>
                                                <i class="bi bi-slash-circle"></i> Tidak ada file
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                                <!-- Modal Penilaian -->
                                <?php if ($sub): ?>
                                    <div class="modal fade" id="modalNilai<?= $sub['id'] ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-dark">
                                            <div class="modal-content border-secondary" style="background: #0f172a; color: var(--text-primary);">
                                                <div class="modal-header border-secondary">
                                                    <h5 class="modal-title fw-bold text-white"><i class="bi bi-award-fill text-primary"></i> Penilaian Tugas</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="/tugas/nilai/<?= $sub['id'] ?>" method="POST">
                                                    <?= csrf_field() ?>
                                                    <div class="modal-body">
                                                        <p class="text-secondary small mb-3">Siswa: <strong class="text-white"><?= esc($st['nama_lengkap']) ?></strong></p>

                                                        <!-- File / URL Link Jawaban -->
                                                        <div class="mb-3 p-3 rounded bg-black border border-secondary">
                                                            <span class="text-secondary small d-block mb-1">Hasil Pekerjaan Siswa:</span>
                                                            <?php if (!empty($sub['file_jawaban'])): ?>
                                                                <a href="/uploads/submissions/<?= $sub['file_jawaban'] ?>" target="_blank" class="btn btn-sm btn-success mb-2 d-inline-block">
                                                                    <i class="bi bi-download"></i> Unduh File Jawaban
                                                                </a>
                                                            <?php endif; ?>
                                                            <?php if (!empty($sub['link_jawaban'])): ?>
                                                                <a href="<?= esc($sub['link_jawaban']) ?>" target="_blank" class="btn btn-sm btn-premium d-inline-block">
                                                                    <i class="bi bi-box-arrow-up-right"></i> Buka Tautan Jawaban
                                                                </a>
                                                            <?php endif; ?>
                                                            <?php if (!empty($sub['catatan'])): ?>
                                                                <div class="mt-2 border-top border-secondary pt-2">
                                                                    <small class="text-secondary d-block">Catatan Siswa:</small>
                                                                    <span class="text-white small"><?= esc($sub['catatan']) ?></span>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="nilai" class="form-label text-secondary small fw-semibold">Nilai (Maks. <?= $tugas['nilai_max'] ?>)</label>
                                                            <input type="number" name="nilai" class="form-control form-control-premium" required min="0" max="<?= $tugas['nilai_max'] ?>" value="<?= $sub['nilai'] ?>" placeholder="Masukkan nilai">
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="komentar_guru" class="form-label text-secondary small fw-semibold">Komentar / Feedback Guru</label>
                                                            <textarea name="komentar_guru" rows="3" class="form-control form-control-premium" placeholder="Tulis feedback pendukung..."><?= esc($sub['komentar_guru']) ?></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-secondary">
                                                        <button type="button" class="btn btn-sm btn-dark" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-sm btn-premium">Simpan Nilai</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>

                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
