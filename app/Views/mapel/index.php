<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<div class="card card-premium p-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h4 class="fw-bold text-white m-0"><i class="bi bi-journal-bookmark-fill text-primary"></i> Daftar Mata Pelajaran</h4>
        <a href="/mapel/create" class="btn btn-premium">
            <i class="bi bi-plus-lg"></i> Tambah Mapel
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-premium">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Mapel</th>
                    <th>Nama Mata Pelajaran</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($mapel)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-secondary small">Belum ada data mata pelajaran</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($mapel as $m): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><span class="badge bg-primary text-uppercase"><?= esc($m['kode_mapel']) ?></span></td>
                            <td class="fw-semibold text-white"><?= esc($m['nama_mapel']) ?></td>
                            <td><small class="text-secondary"><?= esc($m['deskripsi'] ?: '-') ?></small></td>
                            <td class="text-center">
                                <a href="/mapel/edit/<?= $m['id'] ?>" class="btn btn-sm btn-warning text-dark" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                
                                <form action="/mapel/delete/<?= $m['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus mata pelajaran ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash-fill"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
