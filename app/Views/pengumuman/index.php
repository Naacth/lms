<?= $this->extend('layouts/layout') ?>
<?= $this->section('content') ?>
<div class="content-area">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold text-white mb-1">Pengumuman</h5>
            <small class="text-secondary">Informasi dan pengumuman terkini</small>
        </div>
        <?php if (in_array($role, ['admin','guru'])): ?>
        <a href="/pengumuman/create" class="btn btn-gradient-primary">
            <i class="bi bi-plus-lg me-2"></i>Buat Pengumuman
        </a>
        <?php endif; ?>
    </div>

    <?php if (empty($pengumumanList)): ?>
        <div class="glass-card text-center py-5">
            <i class="bi bi-megaphone text-secondary" style="font-size: 3rem;"></i>
            <p class="text-secondary mt-3">Tidak ada pengumuman saat ini.</p>
        </div>
    <?php else: ?>
    <div class="row g-4">
        <?php foreach ($pengumumanList as $p): ?>
        <?php
        $statusColor = $p['status'] === 'aktif' ? 'success' : 'secondary';
        $targetColors = ['semua'=>'primary','guru'=>'info','siswa'=>'warning','kelas'=>'purple','admin'=>'danger'];
        $tc = $targetColors[$p['target']] ?? 'secondary';
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="glass-card h-100 d-flex flex-column">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="stat-icon-box" style="width:44px;height:44px;font-size:1.2rem;flex-shrink:0;">
                        <i class="bi bi-megaphone-fill"></i>
                    </div>
                    <div class="d-flex gap-1">
                        <span class="badge bg-<?= $statusColor ?>"><?= ucfirst($p['status']) ?></span>
                        <span class="badge bg-<?= $tc ?> bg-opacity-20 text-<?= $tc ?>"><?= ucfirst($p['target']) ?></span>
                    </div>
                </div>
                <h6 class="fw-bold text-white mb-2"><?= esc($p['judul']) ?></h6>
                <p class="text-secondary small mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                    <?= esc(strip_tags($p['isi'])) ?>
                </p>
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <small class="text-secondary">
                        <i class="bi bi-person-fill me-1"></i><?= esc($p['nama_pembuat'] ?? '-') ?>
                    </small>
                    <small class="text-secondary">
                        <?= date('d M Y', strtotime($p['created_at'])) ?>
                    </small>
                </div>
                <?php if ($p['file_lampiran']): ?>
                <a href="/uploads/pengumuman/<?= esc($p['file_lampiran']) ?>" target="_blank"
                   class="btn btn-sm btn-outline-info mb-2">
                    <i class="bi bi-paperclip me-1"></i>Lampiran
                </a>
                <?php endif; ?>
                <div class="d-flex gap-2">
                    <a href="/pengumuman/detail/<?= $p['id'] ?>" class="btn btn-sm btn-gradient-primary flex-grow-1">
                        <i class="bi bi-eye me-1"></i>Baca
                    </a>
                    <?php if (in_array($role, ['admin','guru']) && ($role === 'admin' || $p['user_id'] == session()->get('user_id'))): ?>
                    <a href="/pengumuman/edit/<?= $p['id'] ?>" class="btn btn-sm btn-outline-warning">
                        <i class="bi bi-pencil-square"></i>
                    </a>
                    <form action="/pengumuman/delete/<?= $p['id'] ?>" method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus pengumuman ini?')">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash3"></i></button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
