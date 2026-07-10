<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'LMS' ?> - Learning Management System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Custom Premium Styles -->
    <link href="/assets/css/style.css" rel="stylesheet">
    <!-- Extra styles -->
    <?= $this->renderSection('styles') ?>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar-wrapper" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand-icon">
                <i class="bi bi-rocket-takeoff-fill"></i>
            </div>
            <div>
                <h5 class="m-0 fw-bold text-white">LMS CBT</h5>
                <span class="badge badge-gradient-primary" style="font-size: 0.65rem; text-transform: uppercase;">
                    <?= session()->get('role_nama') ?? 'User' ?>
                </span>
            </div>
        </div>
        
        <div class="sidebar-menu">
            <a href="/dashboard" class="nav-link-premium <?= (uri_string() == 'dashboard') ? 'active' : '' ?>">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>

            <?php 
            $role = session()->get('role_slug');
            ?>

            <!-- ADMIN MENU -->
            <?php if ($role === 'admin'): ?>
                <div class="nav-item-header">Data Master</div>
                <a href="/users" class="nav-link-premium <?= (strpos(uri_string(), 'users') === 0) ? 'active' : '' ?>">
                    <i class="bi bi-people-fill"></i> Manajemen User
                </a>
                <a href="/mapel" class="nav-link-premium <?= (strpos(uri_string(), 'mapel') === 0) ? 'active' : '' ?>">
                    <i class="bi bi-journal-bookmark-fill"></i> Mata Pelajaran
                </a>
                <a href="/kelas" class="nav-link-premium <?= (strpos(uri_string(), 'kelas') === 0) ? 'active' : '' ?>">
                    <i class="bi bi-building-fill"></i> Kelas
                </a>
                <a href="/banksoal" class="nav-link-premium <?= (strpos(uri_string(), 'banksoal') === 0) ? 'active' : '' ?>">
                    <i class="bi bi-database-fill-gear"></i> Bank Soal
                </a>
                <a href="/pengumuman" class="nav-link-premium <?= (strpos(uri_string(), 'pengumuman') === 0) ? 'active' : '' ?>">
                    <i class="bi bi-megaphone-fill"></i> Pengumuman
                </a>
                <a href="/laporan" class="nav-link-premium <?= (strpos(uri_string(), 'laporan') === 0) ? 'active' : '' ?>">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan
                </a>
            <?php endif; ?>

            <!-- GURU MENU -->
            <?php if ($role === 'guru'): ?>
                <div class="nav-item-header">Akademik</div>
                <a href="/kelas" class="nav-link-premium <?= (strpos(uri_string(), 'kelas') === 0) ? 'active' : '' ?>">
                    <i class="bi bi-building-fill"></i> Kelas & Siswa
                </a>
                <a href="/materi" class="nav-link-premium <?= (strpos(uri_string(), 'materi') === 0) ? 'active' : '' ?>">
                    <i class="bi bi-file-earmark-pdf-fill"></i> Materi Belajar
                </a>
                <a href="/tugas" class="nav-link-premium <?= (strpos(uri_string(), 'tugas') === 0) ? 'active' : '' ?>">
                    <i class="bi bi-clipboard-check-fill"></i> Tugas & Penilaian
                </a>
                <a href="/absensi" class="nav-link-premium <?= (strpos(uri_string(), 'absensi') === 0) ? 'active' : '' ?>">
                    <i class="bi bi-calendar-check-fill"></i> Presensi Kehadiran
                </a>
                <a href="/ujian" class="nav-link-premium <?= (strpos(uri_string(), 'ujian') === 0) ? 'active' : '' ?>">
                    <i class="bi bi-patch-question-fill"></i> Ujian CBT
                </a>
                <a href="/banksoal" class="nav-link-premium <?= (strpos(uri_string(), 'banksoal') === 0) ? 'active' : '' ?>">
                    <i class="bi bi-database-fill-gear"></i> Bank Soal
                </a>
                <a href="/nilai" class="nav-link-premium <?= (strpos(uri_string(), 'nilai') === 0) ? 'active' : '' ?>">
                    <i class="bi bi-award-fill"></i> Rekap Nilai
                </a>
                <a href="/pengumuman" class="nav-link-premium <?= (strpos(uri_string(), 'pengumuman') === 0) ? 'active' : '' ?>">
                    <i class="bi bi-megaphone-fill"></i> Pengumuman
                </a>
                <a href="/laporan" class="nav-link-premium <?= (strpos(uri_string(), 'laporan') === 0) ? 'active' : '' ?>">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan
                </a>
            <?php endif; ?>

            <!-- SISWA MENU -->
            <?php if ($role === 'siswa'): ?>
                <div class="nav-item-header">Menu Belajar</div>
                <a href="/materi" class="nav-link-premium <?= (strpos(uri_string(), 'materi') === 0) ? 'active' : '' ?>">
                    <i class="bi bi-file-earmark-pdf-fill"></i> Materi Belajar
                </a>
                <a href="/tugas" class="nav-link-premium <?= (strpos(uri_string(), 'tugas') === 0) ? 'active' : '' ?>">
                    <i class="bi bi-clipboard-check-fill"></i> Tugas Kelas
                </a>
                <a href="/absensi" class="nav-link-premium <?= (strpos(uri_string(), 'absensi') === 0) ? 'active' : '' ?>">
                    <i class="bi bi-calendar-check-fill"></i> Presensi Kehadiran
                </a>
                <a href="/ujian" class="nav-link-premium <?= (strpos(uri_string(), 'ujian') === 0) ? 'active' : '' ?>">
                    <i class="bi bi-patch-question-fill"></i> Ujian CBT
                </a>
                <a href="/nilai" class="nav-link-premium <?= (strpos(uri_string(), 'nilai') === 0) ? 'active' : '' ?>">
                    <i class="bi bi-award-fill"></i> Laporan Hasil Belajar
                </a>
                <a href="/pengumuman" class="nav-link-premium <?= (strpos(uri_string(), 'pengumuman') === 0) ? 'active' : '' ?>">
                    <i class="bi bi-megaphone-fill"></i> Pengumuman
                </a>
            <?php endif; ?>

        </div>
        
        <!-- User profile in sidebar bottom -->
        <div class="sidebar-user">
            <div class="d-flex align-items-center gap-3">
                <img src="<?= session()->get('user_foto') ? '/uploads/profiles/' . session()->get('user_foto') : 'https://api.dicebear.com/7.x/adventurer/svg?seed=' . urlencode(session()->get('user_nama') ?? 'User') ?>" 
                     alt="Foto Profil" 
                     class="rounded-circle border border-2 border-primary" 
                     style="width: 42px; height: 42px; object-fit: cover;">
                <div class="overflow-hidden flex-grow-1">
                    <h6 class="m-0 fw-bold text-white text-truncate"><?= session()->get('user_nama') ?? 'User' ?></h6>
                    <small class="text-secondary text-truncate d-block" style="font-size: 0.75rem;"><?= session()->get('user_email') ?></small>
                </div>
            </div>
            <div class="d-flex justify-content-between mt-3">
                <a href="/profil" class="btn btn-sm btn-dark w-75 me-2 border-secondary" style="font-size: 0.8rem;">
                    <i class="bi bi-gear-fill"></i> Profil
                </a>
                <a href="/logout" class="btn btn-sm btn-outline-danger w-25">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Top Navbar -->
        <nav class="navbar-top">
            <div class="d-flex align-items-center">
                <button class="btn btn-dark d-lg-none me-3 border-secondary" id="sidebar-toggle">
                    <i class="bi bi-list"></i>
                </button>
                <h4 class="m-0 fw-bold text-white text-gradient-primary d-none d-sm-block"><?= $page_title ?? 'Dashboard' ?></h4>
            </div>
            
            <div class="d-flex align-items-center gap-3">
                <!-- Notifications Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-dark position-relative border-secondary rounded-circle" type="button" id="notifDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-bell-fill text-white"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light" id="notif-count" style="display: none;">
                            0
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark p-2 border-secondary" aria-labelledby="notifDropdown" style="width: 320px; border-radius: 12px; background: #0f172a;" id="notif-list">
                        <li><h6 class="dropdown-header text-secondary">Notifikasi</h6></li>
                        <li><hr class="dropdown-divider border-secondary"></li>
                        <div id="notif-items">
                            <li><span class="dropdown-item-text text-secondary small text-center">Tidak ada notifikasi baru</span></li>
                        </div>
                        <li><hr class="dropdown-divider border-secondary"></li>
                        <li>
                            <button onclick="bacaSemuaNotif()" class="dropdown-item text-center text-primary small fw-semibold" style="background: transparent; border: none; width: 100%;">
                                Tandai Semua Telah Dibaca
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="d-none d-md-block text-end">
                    <small class="text-secondary d-block" style="font-size: 0.7rem;">Tanggal & Waktu</small>
                    <span class="fw-medium text-white small" id="current-time"></span>
                </div>
            </div>
        </nav>

        <!-- Flash messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-premium alert-premium-success alert-dismissible fade show mb-4" role="alert">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill text-success fs-5"></i>
                    <div><?= session()->getFlashdata('success') ?></div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-premium alert-premium-danger alert-dismissible fade show mb-4" role="alert">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
                    <div><?= session()->getFlashdata('error') ?></div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Main Content -->
        <?= $this->renderSection('content') ?>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Layout Script -->
    <script>
        // Sidebar Toggle for Mobile
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebar-toggle');
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('show');
            });
        }

        // Live Clock
        function updateClock() {
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
            document.getElementById('current-time').textContent = now.toLocaleDateString('id-ID', options);
        }
        setInterval(updateClock, 1000);
        updateClock();

        // AJAX Load Notifications
        function loadNotifications() {
            fetch('/notifikasi')
                .then(res => res.json())
                .then(data => {
                    const countBadge = document.getElementById('notif-count');
                    const itemsContainer = document.getElementById('notif-items');
                    
                    if (data.unread_count > 0) {
                        countBadge.textContent = data.unread_count;
                        countBadge.style.display = 'block';
                    } else {
                        countBadge.style.display = 'none';
                    }

                    if (data.notifications && data.notifications.length > 0) {
                        itemsContainer.innerHTML = data.notifications.map(n => `
                            <li>
                                <div class="dropdown-item py-2 border-bottom border-dark" style="white-space: normal; cursor: pointer;" onclick="bacaNotif(${n.id}, '${n.url}')">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <strong class="${n.is_read == 0 ? 'text-primary' : 'text-secondary'}">${escapeHtml(n.judul)}</strong>
                                        <small class="text-secondary" style="font-size: 0.65rem;">${formatTime(n.created_at)}</small>
                                    </div>
                                    <p class="m-0 text-secondary small mt-1">${escapeHtml(n.pesan)}</p>
                                </div>
                            </li>
                        `).join('');
                    } else {
                        itemsContainer.innerHTML = '<li><span class="dropdown-item-text text-secondary small text-center">Tidak ada notifikasi baru</span></li>';
                    }
                })
                .catch(err => console.error(err));
        }

        function escapeHtml(text) {
            const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
            return text.replace(/[&<>"']/g, m => map[m]);
        }

        function formatTime(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        }

        function bacaNotif(id, url) {
            fetch(`/notifikasi/baca/${id}`, { method: 'POST' })
                .then(() => {
                    if (url) window.location.href = url;
                    else loadNotifications();
                });
        }

        function bacaSemuaNotif() {
            fetch('/notifikasi/baca-semua', { method: 'POST' })
                .then(() => loadNotifications());
        }

        // Check notifications on load and every 30 seconds
        loadNotifications();
        setInterval(loadNotifications, 30000);
    </script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
