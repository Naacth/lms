<?= $this->extend('layouts/layout') ?>

<?= $this->section('styles') ?>
<style>
/* Exam Interface */
.exam-wrapper {
    max-width: 900px;
    margin: 0 auto;
}
.exam-header {
    position: sticky;
    top: 0;
    z-index: 100;
    background: rgba(2,6,23,0.95);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(255,255,255,0.08);
    padding: 1rem 0;
    margin-bottom: 1.5rem;
}
.timer-display {
    font-size: 2rem;
    font-weight: 800;
    font-family: 'Courier New', monospace;
    letter-spacing: 0.1em;
}
.timer-warning { color: #f59e0b !important; animation: pulse 1s infinite; }
.timer-danger  { color: #ef4444 !important; animation: pulse 0.5s infinite; }
@keyframes pulse { 0%,100%{opacity:1;} 50%{opacity:0.6;} }

.soal-block {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 16px;
    padding: 1.75rem;
    margin-bottom: 1.5rem;
    transition: border-color 0.2s;
}
.soal-block.answered {
    border-color: rgba(99,102,241,0.4);
    background: rgba(99,102,241,0.05);
}
.soal-number-badge {
    background: var(--gradient-primary);
    color: white;
    border-radius: 8px;
    padding: 4px 12px;
    font-weight: 700;
    font-size: 0.85rem;
}
.pilihan-option {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    border-radius: 10px;
    border: 1px solid rgba(255,255,255,0.08);
    cursor: pointer;
    transition: all 0.2s;
    margin-bottom: 0.5rem;
}
.pilihan-option:hover {
    background: rgba(99,102,241,0.1);
    border-color: rgba(99,102,241,0.4);
}
.pilihan-option input[type="radio"] { display: none; }
.pilihan-option.selected {
    background: rgba(99,102,241,0.15);
    border-color: var(--primary);
}
.pilihan-label {
    width: 32px; height: 32px;
    border-radius: 50%;
    background: rgba(255,255,255,0.1);
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 0.85rem;
    flex-shrink: 0;
    transition: 0.2s;
}
.pilihan-option.selected .pilihan-label {
    background: var(--gradient-primary);
    color: white;
}

/* Navigator dots */
.soal-nav {
    display: flex; flex-wrap: wrap; gap: 6px;
}
.soal-nav-dot {
    width: 34px; height: 34px;
    border-radius: 8px;
    border: 1px solid rgba(255,255,255,0.15);
    background: transparent;
    color: rgba(255,255,255,0.5);
    font-size: 0.75rem; font-weight: 700;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
    display: flex; align-items: center; justify-content: center;
}
.soal-nav-dot.answered {
    background: rgba(99,102,241,0.3);
    border-color: var(--primary);
    color: #a5b4fc;
}
.soal-nav-dot:hover {
    background: rgba(99,102,241,0.2);
    border-color: var(--primary);
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="content-area">
<div class="exam-wrapper">

    <!-- Exam Header -->
    <div class="exam-header">
        <div class="d-flex justify-content-between align-items-center px-2">
            <div>
                <h5 class="fw-bold text-white mb-0"><?= esc($ujian['judul']) ?></h5>
                <small class="text-secondary">Kerjakan dengan jujur dan penuh semangat!</small>
            </div>
            <div class="text-end">
                <div class="timer-display text-primary" id="timerDisplay">--:--</div>
                <small class="text-secondary">Waktu Tersisa</small>
            </div>
        </div>
    </div>

    <!-- Progress -->
    <div class="glass-card mb-4">
        <div class="d-flex justify-content-between mb-2">
            <small class="text-secondary">Progress Jawaban</small>
            <small class="text-primary fw-semibold" id="progressText">
                <?= count($jawabanMap) ?>/<?= count($soalList) ?> terjawab
            </small>
        </div>
        <div class="progress" style="height: 6px; background: rgba(255,255,255,0.08); border-radius: 6px;">
            <div class="progress-bar" id="progressBar" role="progressbar"
                 style="width: <?= count($soalList) > 0 ? round((count($jawabanMap)/count($soalList))*100) : 0 ?>%;
                        background: var(--gradient-primary); border-radius: 6px;">
            </div>
        </div>
    </div>

    <!-- Soal Navigator -->
    <div class="glass-card mb-4">
        <small class="text-secondary d-block mb-2">Navigasi Soal</small>
        <div class="soal-nav" id="soalNav">
            <?php foreach ($soalList as $i => $soal): ?>
                <a href="#soal-<?= $soal['id'] ?>" class="soal-nav-dot <?= isset($jawabanMap[$soal['id']]) ? 'answered' : '' ?>"
                   id="nav-<?= $soal['id'] ?>">
                    <?= $i + 1 ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Deskripsi Ujian -->
    <?php if ($ujian['deskripsi']): ?>
    <div class="glass-card mb-4" style="border-left: 3px solid var(--primary);">
        <small class="text-secondary d-block mb-1"><i class="bi bi-info-circle me-1"></i>Petunjuk Ujian</small>
        <p class="text-white mb-0"><?= esc($ujian['deskripsi']) ?></p>
    </div>
    <?php endif; ?>

    <!-- Soal List -->
    <form id="examForm">
        <?php foreach ($soalList as $i => $soal): ?>
        <div class="soal-block <?= isset($jawabanMap[$soal['id']]) ? 'answered' : '' ?>"
             id="soal-<?= $soal['id'] ?>">
            <div class="d-flex align-items-start gap-3 mb-3">
                <span class="soal-number-badge"><?= $i + 1 ?></span>
                <p class="text-white mb-0 flex-grow-1" style="line-height: 1.7;">
                    <?= esc($soal['pertanyaan']) ?>
                </p>
            </div>

            <?php if ($soal['jenis'] === 'pilihan_ganda'): ?>
                <?php
                $pilihanKeys = ['a','b','c','d','e'];
                // Optionally shuffle if enabled
                if ($ujian['acak_jawaban']) shuffle($pilihanKeys);
                ?>
                <?php foreach ($pilihanKeys as $opt):
                    if (empty($soal["pilihan_{$opt}"])) continue;
                    $isSelected = ($jawabanMap[$soal['id']] ?? '') === $opt;
                ?>
                <label class="pilihan-option <?= $isSelected ? 'selected' : '' ?>"
                       id="label-<?= $soal['id'] ?>-<?= $opt ?>"
                       onclick="pilihJawaban(<?= $soal['id'] ?>, '<?= $opt ?>', this)">
                    <input type="radio" name="jawaban[<?= $soal['id'] ?>]" value="<?= $opt ?>"
                           <?= $isSelected ? 'checked' : '' ?>>
                    <span class="pilihan-label"><?= strtoupper($opt) ?></span>
                    <span class="text-white" style="font-size: 0.9rem;"><?= esc($soal["pilihan_{$opt}"]) ?></span>
                </label>
                <?php endforeach; ?>
            <?php else: ?>
                <textarea name="esai[<?= $soal['id'] ?>]" class="form-control form-control-premium"
                          rows="4" placeholder="Tulis jawaban Anda di sini..."
                          onchange="simpanJawabanEsai(<?= $soal['id'] ?>, this.value)"><?= esc($jawabanMap[$soal['id']] ?? '') ?></textarea>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </form>

    <!-- Submit Button -->
    <div class="glass-card text-center py-4">
        <p class="text-secondary mb-3">
            Pastikan semua soal telah dijawab sebelum mengakhiri ujian.
        </p>
        <form action="/ujian/selesai/<?= $ujian['id'] ?>" method="POST" id="submitForm"
              onsubmit="return confirm('Yakin ingin mengakhiri ujian? Jawaban tidak dapat diubah setelah ini.')">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-gradient-primary px-5 py-3" style="font-size: 1rem;">
                <i class="bi bi-check2-all me-2"></i>Selesai & Kumpulkan Jawaban
            </button>
        </form>
    </div>

</div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// ---- Timer ----
let sisaDetik = <?= (int)$sisaDetik ?>;
const timerEl = document.getElementById('timerDisplay');

function updateTimer() {
    if (sisaDetik <= 0) {
        timerEl.textContent = '00:00';
        timerEl.className = 'timer-display timer-danger';
        document.getElementById('submitForm').submit();
        return;
    }
    const m = Math.floor(sisaDetik / 60).toString().padStart(2, '0');
    const s = (sisaDetik % 60).toString().padStart(2, '0');
    timerEl.textContent = `${m}:${s}`;

    if (sisaDetik <= 60) {
        timerEl.className = 'timer-display timer-danger';
    } else if (sisaDetik <= 300) {
        timerEl.className = 'timer-display timer-warning';
    } else {
        timerEl.className = 'timer-display text-primary';
    }

    sisaDetik--;
}
setInterval(updateTimer, 1000);
updateTimer();

// ---- Pilih Jawaban (PG) ----
let jawabanMap = <?= json_encode($jawabanMap) ?>;
const totalSoal = <?= count($soalList) ?>;

function pilihJawaban(soalId, jawaban, clickedLabel) {
    // Update visual
    const container = document.getElementById(`soal-${soalId}`);
    container.querySelectorAll('.pilihan-option').forEach(el => el.classList.remove('selected'));
    clickedLabel.classList.add('selected');

    // Mark card as answered
    container.classList.add('answered');
    document.getElementById(`nav-${soalId}`).classList.add('answered');

    // Save answer via AJAX
    jawabanMap[soalId] = jawaban;
    updateProgress();

    fetch(`/ujian/jawab/<?= $ujian['id'] ?>`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: `soal_id=${soalId}&jawaban=${jawaban}&<?= csrf_token() ?>=<?= csrf_hash() ?>`
    }).catch(err => console.error('Gagal menyimpan jawaban:', err));
}

function simpanJawabanEsai(soalId, nilai) {
    if (!nilai.trim()) return;
    const container = document.getElementById(`soal-${soalId}`);
    container.classList.add('answered');
    document.getElementById(`nav-${soalId}`).classList.add('answered');
    jawabanMap[soalId] = nilai;
    updateProgress();

    fetch(`/ujian/jawab/<?= $ujian['id'] ?>`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: `soal_id=${soalId}&jawaban=${encodeURIComponent(nilai)}&<?= csrf_token() ?>=<?= csrf_hash() ?>`
    }).catch(err => console.error(err));
}

function updateProgress() {
    const count = Object.keys(jawabanMap).length;
    const pct = totalSoal > 0 ? Math.round((count/totalSoal)*100) : 0;
    document.getElementById('progressBar').style.width = pct + '%';
    document.getElementById('progressText').textContent = `${count}/${totalSoal} terjawab`;
}
</script>
<?= $this->endSection() ?>
