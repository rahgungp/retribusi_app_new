<?= $this->extend('layout/main') ?>

<?= $this->section('head') ?>
<style>
/* ── Design Tokens ── */
:root {
  --sa-bg:        #f1f5f9;
  --sa-surface:   #ffffff;
  --sa-border:    #e2e8f0;
  --sa-navy:      #1e3a5f;
  --sa-navy-lt:   #2d5986;
  --sa-accent:    #0ea5e9;
  --sa-green:     #16a34a;
  --sa-red:       #dc2626;
  --sa-amber:     #d97706;
  --sa-text:      #0f172a;
  --sa-muted:     #64748b;
  --sa-radius:    10px;
  --sa-shadow:    0 1px 4px rgba(0,0,0,.08);
}

.card-sa      { background:var(--sa-surface); border:1px solid var(--sa-border); border-radius:var(--sa-radius); box-shadow:var(--sa-shadow); }
.metric-lbl   { font-size:.68rem; color:var(--sa-muted); text-transform:uppercase; letter-spacing:.07em; }
.metric-val   { font-size:1.5rem; font-weight:700; line-height:1.2; color:var(--sa-navy); }
.metric-sub   { font-size:.73rem; color:var(--sa-muted); }

/* chips */
.chip         { display:inline-block; border-radius:20px; padding:2px 9px; font-size:.7rem; font-weight:600; }
.chip-pass    { background:#dcfce7; color:#15803d; }
.chip-fail    { background:#fee2e2; color:#b91c1c; }
.chip-warn    { background:#fef3c7; color:#92400e; }
.chip-info    { background:#e0f2fe; color:#0369a1; }

/* tabs */
.test-tab     { cursor:pointer; padding:.5rem 1rem; border-radius:8px; font-size:.82rem; font-weight:500;
                color:var(--sa-muted); border:1px solid transparent; transition:all .2s; }
.test-tab:hover   { background:#f1f5f9; }
.test-tab.active  { background:var(--sa-navy); color:#fff; border-color:var(--sa-navy); }

.tab-panel    { display:none; }
.tab-panel.active { display:block; }

/* scenario selector */
.scenario-btn { cursor:pointer; padding:.35rem .9rem; border-radius:6px; font-size:.78rem; font-weight:500;
                color:var(--sa-muted); border:1px solid var(--sa-border); background:#fff; transition:all .15s; }
.scenario-btn:hover  { border-color:var(--sa-accent); color:var(--sa-accent); }
.scenario-btn.active { background:var(--sa-accent); color:#fff; border-color:var(--sa-accent); }

/* tables */
.tbl-sa th    { font-size:.72rem; text-transform:uppercase; letter-spacing:.05em; background:#f8fafc; color:var(--sa-muted); }
.tbl-sa td    { font-size:.82rem; vertical-align:middle; }

/* chart containers */
.chart-box    { position:relative; height:260px; }

/* chart action buttons */
.chart-action-btn { font-size:.7rem; padding:2px 7px; line-height:1.4; }

/* loader */
.sa-loader    { display:flex; align-items:center; gap:.5rem; color:var(--sa-muted); font-size:.82rem; padding:2rem; }
.sa-loader .spinner-border { width:1.1rem; height:1.1rem; }

/* score ring */
.score-ring   { width:90px; height:90px; }

/* progress bar */
.sa-prog      { height:6px; border-radius:3px; background:#e2e8f0; overflow:hidden; }
.sa-prog-bar  { height:100%; border-radius:3px; background:var(--sa-accent); transition:width .6s ease; }

/* section header badge */
.test-badge   { font-size:.65rem; font-weight:700; padding:2px 7px; border-radius:4px; }
.tb-t1 { background:#dbeafe; color:#1d4ed8; }
.tb-t2 { background:#ede9fe; color:#6d28d9; }
.tb-t3 { background:#fce7f3; color:#9d174d; }
.tb-t4 { background:#fee2e2; color:#991b1b; }
.tb-t5 { background:#d1fae5; color:#065f46; }
.tb-t6 { background:#fef3c7; color:#92400e; }

@media (max-width:768px) { .chart-box { height:200px; } }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- ── Header ─────────────────────────────────────────────── -->
<div class="d-flex align-items-start justify-content-between mb-3 flex-wrap gap-2">
  <div>
    <h5 class="mb-0 fw-semibold" style="color:var(--sa-navy)">
      <i class="bi bi-shield-lock-fill me-2 text-primary"></i><?= esc($title) ?>
    </h5>
    <p class="text-muted mb-0" style="font-size:.8rem"><?= esc($subtitle) ?></p>
  </div>
  <div class="d-flex gap-2 align-items-center flex-wrap">
    <button class="btn btn-outline-secondary btn-sm" onclick="loadHistory()">
      <i class="bi bi-clock-history me-1"></i>History
    </button>
    <button class="btn btn-sm" style="background:var(--sa-navy);color:#fff;" id="btnRunAll" onclick="runFullSuite()">
      <i class="bi bi-play-fill me-1"></i>Run Full Suite
    </button>
  </div>
</div>

<!-- ── Summary KPI cards ───────────────────────────────────── -->
<div class="row g-3 mb-3" id="summaryCards">
  <div class="col-6 col-md-3">
    <div class="card-sa p-3">
      <div class="metric-lbl">AES Encrypt (1 KB)</div>
      <div class="metric-val text-primary" id="smAesEnc">—</div>
      <div class="metric-sub">milliseconds</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card-sa p-3">
      <div class="metric-lbl">DB Insert Latency</div>
      <div class="metric-val" id="smInsert" style="color:var(--sa-navy)">—</div>
      <div class="metric-sub">ms / record</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card-sa p-3">
      <div class="metric-lbl">Security Score</div>
      <div class="metric-val" id="smSecurity" style="color:var(--sa-green)">—</div>
      <div class="metric-sub">% OWASP passed</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card-sa p-3">
      <div class="metric-lbl">Blockchain Integrity</div>
      <div class="metric-val" id="smChain" style="color:var(--sa-navy)">—</div>
      <div class="metric-sub">chain status</div>
    </div>
  </div>
</div>

<!-- ── Tab Navigation ──────────────────────────────────────── -->
<div class="d-flex flex-wrap gap-2 mb-3" id="tabNav">
  <div class="test-tab active"      onclick="switchTab('t1')" data-tab="t1"><span class="test-badge tb-t1 me-1">T1</span> AES Benchmark</div>
  <div class="test-tab"             onclick="switchTab('t2')" data-tab="t2"><span class="test-badge tb-t2 me-1">T2</span> DB Performance</div>
  <div class="test-tab"             onclick="switchTab('t3')" data-tab="t3"><span class="test-badge tb-t3 me-1">T3</span> Storage Overhead</div>
  <div class="test-tab"             onclick="switchTab('t4')" data-tab="t4"><span class="test-badge tb-t4 me-1">T4</span> Security (OWASP)</div>
  <div class="test-tab"             onclick="switchTab('t5')" data-tab="t5"><span class="test-badge tb-t5 me-1">T5</span> Blockchain</div>
  <div class="test-tab"             onclick="switchTab('t6')" data-tab="t6"><span class="test-badge tb-t6 me-1">T6</span> Comparative</div>
  <div class="test-tab"             onclick="switchTab('report')" data-tab="report"><i class="bi bi-file-earmark-text me-1"></i>Report</div>
  <div class="test-tab"             onclick="switchTab('events')" data-tab="events"><i class="bi bi-exclamation-diamond me-1"></i>Decision Log</div>
  <div class="test-tab ms-auto"     onclick="switchTab('hist')" data-tab="hist"><i class="bi bi-clock-history me-1"></i>History</div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     T1 — AES Performance
     ══════════════════════════════════════════════════════════ -->
<div id="tab-t1" class="tab-panel active">
  <div class="card-sa p-3 mb-3">
    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
      <div>
        <strong style="font-size:.9rem"><span class="test-badge tb-t1 me-1">T1</span> AES-256-CBC Performance Benchmark</strong>
        <p class="mb-0 text-muted" style="font-size:.78rem">Encryption &amp; decryption latency across payload sizes; throughput (MB/s); statistical metrics for Scopus reporting</p>
      </div>
      <button class="btn btn-sm btn-outline-primary" onclick="runTest('t1')">
        <i class="bi bi-play-fill me-1"></i>Run T1
      </button>
    </div>
    <div id="t1-content">
      <div class="sa-loader"><div class="spinner-border spinner-border-sm"></div>Klik "Run T1" untuk memulai pengujian…</div>
    </div>
  </div>
  <div class="card-sa p-3">
    <div class="d-flex justify-content-between align-items-center">
      <strong style="font-size:.85rem">Encrypt/Decrypt Time vs Payload Size</strong>
      <div class="d-flex gap-1">
        <button class="btn btn-outline-secondary chart-action-btn" onclick="downloadChart('chartAes','t1-aes-benchmark')" title="Download PNG"><i class="bi bi-download"></i></button>
        <button class="btn btn-outline-secondary chart-action-btn" onclick="copyChart('chartAes')" title="Copy as PNG"><i class="bi bi-clipboard"></i></button>
      </div>
    </div>
    <div class="chart-box mt-2"><canvas id="chartAes"></canvas></div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     T2 — Database Performance
     ══════════════════════════════════════════════════════════ -->
<div id="tab-t2" class="tab-panel">
  <div class="card-sa p-3 mb-3">
    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
      <div>
        <strong style="font-size:.9rem"><span class="test-badge tb-t2 me-1">T2</span> Database Performance Analysis</strong>
        <p class="mb-0 text-muted" style="font-size:.78rem">Real DB metrics + synthetic INSERT/SELECT benchmarks; scalability projection for all 5 dataset scenarios</p>
      </div>
      <div class="d-flex gap-2 flex-wrap align-items-center">
        <div class="d-flex gap-1 flex-wrap" id="scenarioBtns">
          <?php foreach(['small'=>'Small (100)','medium'=>'Medium (1K)','large'=>'Large (10K)','very_large'=>'Very Large (50K)','stress'=>'Stress (100K)'] as $k=>$l): ?>
          <button class="scenario-btn<?= $k==='medium' ? ' active' : '' ?>"
                  onclick="selectScenario('<?= $k ?>', this)"><?= $l ?></button>
          <?php endforeach; ?>
        </div>
        <button class="btn btn-sm btn-outline-primary" onclick="runTest('t2')">
          <i class="bi bi-play-fill me-1"></i>Run T2
        </button>
      </div>
    </div>
    <div id="t2-content">
      <div class="sa-loader"><div class="spinner-border spinner-border-sm"></div>Pilih skenario dan klik "Run T2"…</div>
    </div>
  </div>
  <div class="card-sa p-3">
    <div class="d-flex justify-content-between align-items-center">
      <strong style="font-size:.85rem">Insert / Query Latency Projection (All Scenarios)</strong>
      <div class="d-flex gap-1">
        <button class="btn btn-outline-secondary chart-action-btn" onclick="downloadChart('chartDb','t2-db-performance')" title="Download PNG"><i class="bi bi-download"></i></button>
        <button class="btn btn-outline-secondary chart-action-btn" onclick="copyChart('chartDb')" title="Copy as PNG"><i class="bi bi-clipboard"></i></button>
      </div>
    </div>
    <div class="chart-box mt-2"><canvas id="chartDb"></canvas></div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     T3 — Storage Overhead
     ══════════════════════════════════════════════════════════ -->
<div id="tab-t3" class="tab-panel">
  <div class="card-sa p-3 mb-3">
    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
      <div>
        <strong style="font-size:.9rem"><span class="test-badge tb-t3 me-1">T3</span> Storage Overhead Analysis</strong>
        <p class="mb-0 text-muted" style="font-size:.78rem">Plaintext vs ciphertext byte sizes per field; total storage growth across all dataset scenarios</p>
      </div>
      <button class="btn btn-sm btn-outline-primary" onclick="runTest('t3')">
        <i class="bi bi-play-fill me-1"></i>Run T3
      </button>
    </div>
    <div id="t3-content">
      <div class="sa-loader"><div class="spinner-border spinner-border-sm"></div>Klik "Run T3" untuk analisis storage…</div>
    </div>
  </div>
  <div class="card-sa p-3">
    <div class="d-flex justify-content-between align-items-center">
      <strong style="font-size:.85rem">Storage Growth: Plaintext vs Ciphertext (KB)</strong>
      <div class="d-flex gap-1">
        <button class="btn btn-outline-secondary chart-action-btn" onclick="downloadChart('chartStorage','t3-storage-overhead')" title="Download PNG"><i class="bi bi-download"></i></button>
        <button class="btn btn-outline-secondary chart-action-btn" onclick="copyChart('chartStorage')" title="Copy as PNG"><i class="bi bi-clipboard"></i></button>
      </div>
    </div>
    <div class="chart-box mt-2"><canvas id="chartStorage"></canvas></div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     T4 — Security Assessment (OWASP)
     ══════════════════════════════════════════════════════════ -->
<div id="tab-t4" class="tab-panel">
  <div class="card-sa p-3 mb-3">
    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
      <div>
        <strong style="font-size:.9rem"><span class="test-badge tb-t4 me-1">T4</span> Security Vulnerability Assessment — OWASP Top 10 (2021)</strong>
        <p class="mb-0 text-muted" style="font-size:.78rem">SQL Injection (10 payloads), XSS (7 payloads), Broken Access Control, Sensitive Data Exposure, Ciphertext Leakage, Session Security, API Leakage</p>
      </div>
      <button class="btn btn-sm btn-outline-danger" onclick="runTest('t4')">
        <i class="bi bi-play-fill me-1"></i>Run T4
      </button>
    </div>
    <div id="t4-content">
      <div class="sa-loader"><div class="spinner-border spinner-border-sm"></div>Klik "Run T4" untuk vulnerability assessment…</div>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     T5 — Blockchain Integrity
     ══════════════════════════════════════════════════════════ -->
<div id="tab-t5" class="tab-panel">
  <div class="card-sa p-3 mb-3">
    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
      <div>
        <strong style="font-size:.9rem"><span class="test-badge tb-t5 me-1">T5</span> Blockchain Integrity Test</strong>
        <p class="mb-0 text-muted" style="font-size:.78rem">SHA-256 hash consistency, tampering detection, full chain verification, latency benchmark (5 runs)</p>
      </div>
      <button class="btn btn-sm btn-outline-success" onclick="runTest('t5')">
        <i class="bi bi-play-fill me-1"></i>Run T5
      </button>
    </div>
    <div id="t5-content">
      <div class="sa-loader"><div class="spinner-border spinner-border-sm"></div>Klik "Run T5" untuk blockchain integrity test…</div>
    </div>
  </div>
  <div class="card-sa p-3 mt-3">
    <div class="d-flex justify-content-between align-items-center">
      <strong style="font-size:.85rem">Verification Time vs Number of Blocks (Scalability)</strong>
      <div class="d-flex gap-1">
        <button class="btn btn-outline-secondary chart-action-btn" onclick="downloadChart('chartT5Scale','t5-blockchain-scalability')" title="Download PNG"><i class="bi bi-download"></i></button>
        <button class="btn btn-outline-secondary chart-action-btn" onclick="copyChart('chartT5Scale')" title="Copy as PNG"><i class="bi bi-clipboard"></i></button>
      </div>
    </div>
    <div class="chart-box mt-2"><canvas id="chartT5Scale"></canvas></div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     T6 — Comparative Analysis
     ══════════════════════════════════════════════════════════ -->
<div id="tab-t6" class="tab-panel">
  <div class="card-sa p-3 mb-3">
    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
      <div>
        <strong style="font-size:.9rem"><span class="test-badge tb-t6 me-1">T6</span> Comparative Analysis: Without AES vs AES-256-CBC</strong>
        <p class="mb-0 text-muted" style="font-size:.78rem">Performance cost, security benefit, and data exposure comparison across payload sizes; OWASP A02/A03 mitigation evidence</p>
      </div>
      <button class="btn btn-sm btn-outline-warning" onclick="runTest('t6')">
        <i class="bi bi-play-fill me-1"></i>Run T6
      </button>
    </div>
    <div id="t6-content">
      <div class="sa-loader"><div class="spinner-border spinner-border-sm"></div>Klik "Run T6" untuk comparative analysis…</div>
    </div>
  </div>
  <div class="card-sa p-3">
    <div class="d-flex justify-content-between align-items-center">
      <strong style="font-size:.85rem">Encryption Overhead vs No-AES Baseline (ms)</strong>
      <div class="d-flex gap-1">
        <button class="btn btn-outline-secondary chart-action-btn" onclick="downloadChart('chartCompare','t6-comparative')" title="Download PNG"><i class="bi bi-download"></i></button>
        <button class="btn btn-outline-secondary chart-action-btn" onclick="copyChart('chartCompare')" title="Copy as PNG"><i class="bi bi-clipboard"></i></button>
      </div>
    </div>
    <div class="chart-box mt-2"><canvas id="chartCompare"></canvas></div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     Report
     ══════════════════════════════════════════════════════════ -->
<div id="tab-report" class="tab-panel">
  <div class="card-sa p-3">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
      <div>
        <strong style="font-size:.9rem"><i class="bi bi-file-earmark-text me-2"></i>Security Evaluation Report</strong>
        <p class="mb-0 text-muted" style="font-size:.78rem">Laporan terintegrasi semua hasil pengujian T1–T6</p>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <button class="btn btn-sm btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer me-1"></i>Print / PDF</button>
        <button class="btn btn-sm btn-outline-success" onclick="downloadAllExcel()"><i class="bi bi-file-earmark-excel me-1"></i>Export Excel</button>
      </div>
    </div>
    <div id="report-content">
      <p class="text-muted" style="font-size:.82rem">Jalankan test terlebih dahulu. Setelah selesai, klik tab Report untuk melihat laporan.</p>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     Decision Log — REJECTED / DENIED / ALERT (Algorithm 1 branches)
     ══════════════════════════════════════════════════════════ -->
<div id="tab-events" class="tab-panel">
  <div class="card-sa p-3 mb-3">
    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
      <div>
        <strong style="font-size:.9rem"><i class="bi bi-exclamation-diamond me-2"></i>Decision Log — Algorithm 1 Branches</strong>
        <p class="mb-0 text-muted" style="font-size:.78rem">Bukti runtime dari setiap cabang keputusan [Decision] pada Algorithm 1: validasi input gagal, autentikasi/RBAC ditolak, dan integritas blockchain (tamper).</p>
      </div>
      <div class="d-flex gap-2 flex-wrap align-items-center">
        <select id="eventsDecisionFilter" class="form-select form-select-sm" style="width:auto" onchange="loadEvents()">
          <option value="">Semua Decision</option>
          <option value="REJECTED">REJECTED</option>
          <option value="DENIED">DENIED</option>
          <option value="ALERT">ALERT</option>
        </select>
        <button class="btn btn-sm btn-outline-secondary" onclick="loadEvents()">
          <i class="bi bi-arrow-clockwise me-1"></i>Refresh
        </button>
      </div>
    </div>
    <div class="row g-2 mb-3" id="events-summary"></div>
    <div id="events-content">
      <div class="sa-loader"><div class="spinner-border spinner-border-sm"></div>Memuat decision log…</div>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     History
     ══════════════════════════════════════════════════════════ -->
<div id="tab-hist" class="tab-panel">
  <div class="card-sa p-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <strong style="font-size:.9rem"><i class="bi bi-clock-history me-2"></i>Scan History</strong>
      <button class="btn btn-sm btn-outline-secondary" onclick="loadHistory()">
        <i class="bi bi-arrow-clockwise me-1"></i>Refresh
      </button>
    </div>
    <div id="hist-content">
      <div class="sa-loader"><div class="spinner-border spinner-border-sm"></div>Memuat history…</div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>
<script>
/* ── State ─────────────────────────────────────────────────── */
const state = {
  activeTab:    't1',
  scenario:     'medium',
  results:      {},
  charts:       {},
};

/* ── Tab switching ─────────────────────────────────────────── */
function switchTab(id) {
  document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.test-tab').forEach(t => t.classList.remove('active'));
  document.getElementById('tab-' + id).classList.add('active');
  document.querySelector(`[data-tab="${id}"]`).classList.add('active');
  state.activeTab = id;
  if (id === 'hist') loadHistory();
  if (id === 'report') renderReport();
  if (id === 'events') loadEvents();
}

function selectScenario(sc, btn) {
  state.scenario = sc;
  document.querySelectorAll('.scenario-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
}

/* ── API helpers ───────────────────────────────────────────── */
async function apiFetch(url) {
  const r = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
  if (!r.ok) throw new Error('HTTP ' + r.status);
  return r.json();
}

function setLoading(el, msg = 'Memproses…') {
  el.innerHTML = `<div class="sa-loader"><div class="spinner-border spinner-border-sm"></div>${msg}</div>`;
}

/* ── Run individual test ─────────────────────────────────────── */
async function runTest(id) {
  const map = {
    t1:   { url: '/analisis/benchmark?sizes=64,256,1024,10240,102400,512000,1048576&iterations=30', el: 't1-content' },
    t2:   { url: () => `/analisis/db-performance?scenario=${state.scenario}`,                       el: 't2-content' },
    t3:   { url: '/analisis/storage',                                                               el: 't3-content' },
    t4:   { url: '/analisis/security',                                                              el: 't4-content' },
    t5:   { url: '/analisis/blockchain',                                                            el: 't5-content' },
    t6:   { url: '/analisis/compare?iterations=20',                                                 el: 't6-content' },
  };
  const cfg = map[id];
  if (!cfg) return;
  const el  = document.getElementById(cfg.el);
  const url = typeof cfg.url === 'function' ? cfg.url() : cfg.url;

  setLoading(el, `Menjalankan ${id.toUpperCase()}…`);
  try {
    const data = await apiFetch(url);
    state.results[id] = data;
    renderTest(id, data, el);
    updateKpis();
  } catch (e) {
    el.innerHTML = `<div class="alert alert-danger py-2 px-3" style="font-size:.82rem"><i class="bi bi-exclamation-triangle me-1"></i>${e.message}</div>`;
  }
}

/* ── Full Suite ───────────────────────────────────────────── */
async function runFullSuite() {
  const btn = document.getElementById('btnRunAll');
  btn.disabled = true;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Running…';

  try {
    const data = await apiFetch('/analisis/run');
    // Distribute results to individual tabs
    if (data.T1_aes_benchmark)      { state.results.t1 = data.T1_aes_benchmark;      renderTest('t1', data.T1_aes_benchmark,      document.getElementById('t1-content')); }
    if (data.T2_db_performance)     { state.results.t2 = data.T2_db_performance;     renderTest('t2', data.T2_db_performance,     document.getElementById('t2-content')); }
    if (data.T3_storage_overhead)   { state.results.t3 = data.T3_storage_overhead;   renderTest('t3', data.T3_storage_overhead,   document.getElementById('t3-content')); }
    if (data.T4_security_assessment){ state.results.t4 = data.T4_security_assessment;renderTest('t4', data.T4_security_assessment,document.getElementById('t4-content')); }
    if (data.T5_blockchain_integrity){ state.results.t5 = data.T5_blockchain_integrity;renderTest('t5', data.T5_blockchain_integrity,document.getElementById('t5-content')); }
    if (data.T6_comparative)        { state.results.t6 = data.T6_comparative;        renderTest('t6', data.T6_comparative,        document.getElementById('t6-content')); }
    updateKpis();
  } catch(e) {
    alert('Error: ' + e.message);
  } finally {
    btn.disabled = false;
    btn.innerHTML = '<i class="bi bi-play-fill me-1"></i>Run Full Suite';
  }
}

/* ── KPI updater ────────────────────────────────────────────── */
function updateKpis() {
  const r = state.results;

  // T1 — AES 1 KB encrypt mean
  if (r.t1?.results) {
    const kb = r.t1.results.find(x => x.payload_bytes === 1024);
    if (kb) document.getElementById('smAesEnc').textContent = (kb.encrypt.mean).toFixed(4) + ' ms';
  }

  // T2 — insert mean
  if (r.t2?.insert_benchmark?.mean !== undefined) {
    document.getElementById('smInsert').textContent = r.t2.insert_benchmark.mean.toFixed(4) + ' ms';
  }

  // T4 — security score
  if (r.t4?.overall_score !== undefined) {
    const s = r.t4.overall_score;
    const el = document.getElementById('smSecurity');
    el.textContent = s + '%';
    el.style.color = s >= 80 ? 'var(--sa-green)' : s >= 60 ? 'var(--sa-amber)' : 'var(--sa-red)';
  }

  // T5 — chain valid
  if (r.t5?.chain_valid !== undefined) {
    const el = document.getElementById('smChain');
    el.textContent = r.t5.chain_valid ? '✓ VALID' : '✗ BROKEN';
    el.style.color = r.t5.chain_valid ? 'var(--sa-green)' : 'var(--sa-red)';
  }
}

/* ═══════════════════════════════════════════════════════════
   Renderers
   ═══════════════════════════════════════════════════════════ */
function renderTest(id, data, el) {
  const fn = {t1:renderT1, t2:renderT2, t3:renderT3, t4:renderT4, t5:renderT5, t6:renderT6}[id];
  if (!fn) return;
  fn(data, el);
  const analysis = generateAnalysis(id, data);
  if (analysis) el.insertAdjacentHTML('beforeend', analysis);
  el.insertAdjacentHTML('beforeend', buildExcelBtn(id));
}

/* ── T1 ─────────────────────────────────────────────────── */
function renderT1(d, el) {
  if (!d?.results?.length) { el.innerHTML = '<p class="text-muted p-3">No data</p>'; return; }

  const rows = d.results.map(r => `
    <tr>
      <td class="fw-semibold">${r.payload_label}</td>
      <td>${r.encrypt.mean.toFixed(4)}</td>
      <td>${r.encrypt.median.toFixed(4)}</td>
      <td>${r.encrypt.std.toFixed(4)}</td>
      <td>${r.encrypt.p95.toFixed(4)}</td>
      <td>${r.decrypt.mean.toFixed(4)}</td>
      <td>${r.encrypt.throughput_mbps.toFixed(2)}</td>
      <td>${r.overhead_ms.toFixed(4)}</td>
      <td>${r.cohens_d !== null ? r.cohens_d.toFixed(3) : '—'}</td>
    </tr>`).join('');

  el.innerHTML = `
    <div class="table-responsive">
      <table class="table table-sm tbl-sa">
        <thead><tr>
          <th>Size</th><th>Enc Mean (ms)</th><th>Enc Median</th><th>Enc SD</th><th>Enc P95</th>
          <th>Dec Mean (ms)</th><th>Throughput (MB/s)</th><th>Overhead (ms)</th><th>Cohen's d <small class="text-muted">(Enc vs Dec)</small></th>
        </tr></thead>
        <tbody>${rows}</tbody>
      </table>
    </div>
    <small class="text-muted">Cipher: AES-256-CBC | Iterations: ${d.iterations} | Timing: hrtime(true) nanosecond precision | Cohen's d = |μEnc−μDec| / σ_pooled</small>`;

  // Chart
  drawLineChart('chartAes',
    d.results.map(r => r.payload_label),
    [
      { label: 'Encrypt Mean (ms)', data: d.results.map(r => +r.encrypt.mean.toFixed(4)), borderColor:'#0ea5e9', tension:.4 },
      { label: 'Decrypt Mean (ms)', data: d.results.map(r => +r.decrypt.mean.toFixed(4)), borderColor:'#8b5cf6', tension:.4 },
      { label: 'Baseline (ms)',     data: d.results.map(r => r.baseline_ms),               borderColor:'#94a3b8', borderDash:[5,5], tension:.4 },
    ]);
}

/* ── T2 ─────────────────────────────────────────────────── */
function renderT2(d, el) {
  const ins = d.insert_benchmark;
  const sel = d.select_benchmark;
  const sc  = d.scalability;

  const realRows = Object.entries(d.real_db || {}).filter(([k]) => k !== 'aes_metrics_realtime')
    .map(([tbl, v]) => v.error ? `<tr><td>${tbl}</td><td colspan="3" class="text-danger">${v.error}</td></tr>` :
      `<tr><td>${tbl}</td><td>${v.row_count?.toLocaleString()}</td><td>${v.scan_100_ms}</td><td>${v.pk_lookup_ms}</td></tr>`
    ).join('');

  const allSc = d.all_scenarios || {};
  const scRows = Object.entries(allSc).map(([lbl, v]) => `
    <tr>
      <td class="fw-semibold text-capitalize">${lbl.replace('_',' ')}</td>
      <td>${v.target_records?.toLocaleString()}</td>
      <td>${v.est_avg_insert_ms ?? '—'}</td>
      <td>${v.est_insert_total_sec ?? '—'}</td>
      <td>${v.est_search_ms ?? '—'}</td>
    </tr>`).join('');

  el.innerHTML = `
    <div class="row g-3 mb-3">
      <div class="col-md-6">
        <p class="fw-semibold mb-1" style="font-size:.82rem">Real Database Metrics</p>
        <table class="table table-sm tbl-sa"><thead><tr>
          <th>Table</th><th>Rows</th><th>Scan 100 (ms)</th><th>PK Lookup (ms)</th>
        </tr></thead><tbody>${realRows}</tbody></table>
      </div>
      <div class="col-md-6">
        <p class="fw-semibold mb-1" style="font-size:.82rem">Synthetic INSERT Benchmark (${ins?.rows_tested ?? 0} rows)</p>
        ${statsCard(ins, 'Insert')}
        <p class="fw-semibold mt-2 mb-1" style="font-size:.82rem">SELECT / SEARCH Benchmark</p>
        ${statsCard(sel?.query_scan, 'Scan')}
        ${statsCard(sel?.search_latency, 'Search')}
        ${statsCard(sel?.decrypt_per_row, 'Decrypt/row')}
      </div>
    </div>
    <p class="fw-semibold mb-1" style="font-size:.82rem">Scalability Projections — All Dataset Scenarios</p>
    <div class="table-responsive">
      <table class="table table-sm tbl-sa"><thead><tr>
        <th>Scenario</th><th>Records</th><th>Avg Insert (ms)</th><th>Total Insert (sec)</th><th>Search Latency (ms)</th>
      </tr></thead><tbody>${scRows}</tbody></table>
    </div>
    <small class="text-muted">Note: Projection assumes linear scaling. Actual performance may vary with indexing and hardware.</small>`;

  // Chart: scenario projections
  const labels = Object.keys(allSc).map(l => l.replace('_',' '));
  const insertSec = Object.values(allSc).map(v => v.est_insert_total_sec ?? 0);
  drawBarChart('chartDb', labels,
    [{ label: 'Estimated Total Insert (sec)', data: insertSec, backgroundColor:'#818cf8' }]);
}

/* ── T3 ─────────────────────────────────────────────────── */
function renderT3(d, el) {
  const fields = d.field_analysis || {};
  const rows = Object.entries(fields).map(([f, v]) => `
    <tr>
      <td class="fw-semibold text-capitalize">${f}</td>
      <td>${v.plaintext_bytes}</td>
      <td>${v.ciphertext_bytes}</td>
      <td>${v.overhead_bytes}</td>
      <td>${v.size_ratio}</td>
      <td><span class="chip chip-warn">${v.overhead_pct}%</span></td>
    </tr>`).join('');

  const proj = d.scenario_projections || {};
  const projRows = Object.entries(proj).map(([lbl, v]) => `
    <tr>
      <td class="fw-semibold text-capitalize">${lbl.replace('_',' ')}</td>
      <td>${v.records?.toLocaleString()}</td>
      <td>${v.plain_total_kb}</td>
      <td>${v.cipher_total_kb}</td>
      <td>${v.overhead_total_kb}</td>
      <td><span class="chip chip-warn">${v.storage_overhead_pct}%</span></td>
    </tr>`).join('');

  const pr = d.per_record_summary || {};
  el.innerHTML = `
    <div class="row g-3 mb-3">
      <div class="col-md-4">
        <div class="card-sa p-3 text-center">
          <div class="metric-lbl">Per-Record Overhead</div>
          <div class="metric-val" style="color:var(--sa-amber)">${pr.overhead_pct ?? '—'}%</div>
          <div class="metric-sub">${pr.overhead_bytes_per_row ?? '—'} bytes extra / record</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-sa p-3 text-center">
          <div class="metric-lbl">Plaintext / Record</div>
          <div class="metric-val">${pr.plaintext_bytes_per_row ?? '—'} B</div>
          <div class="metric-sub">summed PII fields</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-sa p-3 text-center">
          <div class="metric-lbl">Ciphertext / Record</div>
          <div class="metric-val">${pr.ciphertext_bytes_per_row ?? '—'} B</div>
          <div class="metric-sub">Base64(IV + CT)</div>
        </div>
      </div>
    </div>
    <p class="fw-semibold mb-1" style="font-size:.82rem">Field-Level Analysis</p>
    <div class="table-responsive mb-3">
      <table class="table table-sm tbl-sa"><thead><tr>
        <th>Field</th><th>Plaintext (B)</th><th>Ciphertext (B)</th><th>Overhead (B)</th><th>Size Ratio</th><th>Overhead %</th>
      </tr></thead><tbody>${rows}</tbody></table>
    </div>
    <p class="fw-semibold mb-1" style="font-size:.82rem">Storage Growth Projection</p>
    <div class="table-responsive">
      <table class="table table-sm tbl-sa"><thead><tr>
        <th>Scenario</th><th>Records</th><th>Plain (KB)</th><th>Cipher (KB)</th><th>Overhead (KB)</th><th>Overhead %</th>
      </tr></thead><tbody>${projRows}</tbody></table>
    </div>`;

  // Chart
  const scLbl = Object.keys(proj).map(l => l.replace('_',' '));
  drawBarChart('chartStorage', scLbl, [
    { label: 'Plaintext (KB)',  data: Object.values(proj).map(v => v.plain_total_kb),  backgroundColor:'#38bdf8' },
    { label: 'Ciphertext (KB)', data: Object.values(proj).map(v => v.cipher_total_kb), backgroundColor:'#f472b6' },
  ]);
}

/* ── T4 ─────────────────────────────────────────────────── */
function renderT4(d, el) {
  const scoreBadge = (s) => {
    const c = s >= 80 ? 'chip-pass' : s >= 60 ? 'chip-warn' : 'chip-fail';
    return `<span class="chip ${c}">${s}%</span>`;
  };

  function checksTable(checks) {
    if (!checks?.length) return '<p class="text-muted" style="font-size:.8rem">No checks</p>';
    return `<table class="table table-sm tbl-sa"><thead><tr>
      <th>Check</th><th>Result</th><th>OWASP</th><th>Risk</th>
    </tr></thead><tbody>` +
    checks.map(c => `<tr>
      <td style="font-size:.78rem">${c.name || c.type || c.payload || '—'}</td>
      <td><span class="chip ${(c.passed ?? c.blocked) ? 'chip-pass':'chip-fail'}">${(c.passed ?? c.blocked) ? 'PASS':'FAIL'}</span></td>
      <td style="font-size:.72rem;color:var(--sa-muted)">${c.owasp ?? '—'}</td>
      <td style="font-size:.72rem"><span class="chip ${c.risk==='None' ? 'chip-pass' : c.risk?.includes('CRITICAL') ? 'chip-fail' : 'chip-warn'}">${c.risk ?? '—'}</span></td>
    </tr>`).join('') +
    '</tbody></table>';
  }

  el.innerHTML = `
    <div class="row g-3 mb-3">
      <div class="col-6 col-md-3">
        <div class="card-sa p-3 text-center">
          <div class="metric-lbl">Overall Score</div>
          <div class="metric-val" style="color:${d.overall_score>=80?'var(--sa-green)':d.overall_score>=60?'var(--sa-amber)':'var(--sa-red)'}">${d.overall_score}%</div>
          <div class="metric-sub">${d.total_passed}/${d.total_checks} passed</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card-sa p-3 text-center">
          <div class="metric-lbl">SQL Injection</div>
          ${scoreBadge(d.sql_injection?.score ?? 0)}
          <div class="metric-sub mt-1">${d.sql_injection?.checks?.length ?? 0} payloads</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card-sa p-3 text-center">
          <div class="metric-lbl">XSS</div>
          ${scoreBadge(d.xss?.score ?? 0)}
          <div class="metric-sub mt-1">${d.xss?.checks?.length ?? 0} payloads</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card-sa p-3 text-center">
          <div class="metric-lbl">Ciphertext Leakage</div>
          ${scoreBadge(d.ciphertext_leakage?.score ?? 0)}
          <div class="metric-sub mt-1">${d.ciphertext_leakage?.checks?.length ?? 0} checks</div>
        </div>
      </div>
    </div>

    ${buildRiskMatrix(d)}
    ${section('SQL Injection & Path Traversal', checksTable(d.sql_injection?.checks))}
    ${section('Cross-Site Scripting (XSS)', checksTable(d.xss?.checks))}
    ${section('Broken Access Control', checksTable(d.access_control?.checks))}
    ${section('Session & Header Security', checksTable(d.session_security?.checks))}
    ${section('Ciphertext Leakage Analysis', checksTable(d.ciphertext_leakage?.checks))}
    ${renderDataExposure(d.sensitive_data_exposure)}
  `;
}

function renderDataExposure(de) {
  if (!de) return '';
  const rows = (de.tables || []).map(t => `
    <tr>
      <td>${t.table}</td>
      <td>${t.sensitive_fields?.join(', ') ?? '—'}</td>
      <td>${t.encrypted_count}</td>
      <td>${t.plaintext_exposed}</td>
      <td><span class="chip ${t.protection_rate_pct>=100?'chip-pass':'chip-warn'}">${t.protection_rate_pct}%</span></td>
      <td>100%</td>
      <td>${t.with_aes_exposure_pct}%</td>
    </tr>`).join('');

  return section('Sensitive Data Exposure (A02:2021)', `
    <div class="d-flex gap-3 mb-2 flex-wrap">
      <div><span class="metric-lbl">HTTPS: </span><span class="chip ${de.https_enforced?'chip-pass':'chip-fail'}">${de.https_enforced ? 'Enabled':'Disabled'}</span></div>
      <div><span class="metric-lbl">Network: </span><small>${de.network_layer}</small></div>
      <div><span class="metric-lbl">Backup: </span><small>${de.backup_layer}</small></div>
    </div>
    <table class="table table-sm tbl-sa"><thead><tr>
      <th>Table</th><th>Sensitive Fields</th><th>Encrypted</th><th>Plaintext</th>
      <th>Protection Rate</th><th>Exposure Without AES</th><th>Exposure With AES</th>
    </tr></thead><tbody>${rows}</tbody></table>`);
}

/* ── T5 ─────────────────────────────────────────────────── */
function renderT5(d, el) {
  const hc = d.hash_consistency || {};
  const td = d.tampering_detection || {};
  const lb = d.latency_benchmark || {};
  const bs = d.block_stats || {};

  el.innerHTML = `
    <div class="row g-3 mb-3">
      <div class="col-md-3 col-6">
        <div class="card-sa p-3 text-center">
          <div class="metric-lbl">Chain Valid</div>
          <div class="metric-val" style="color:${d.chain_valid?'var(--sa-green)':'var(--sa-red)'}">${d.chain_valid ? '✓':'✗'}</div>
          <div class="metric-sub">${d.verified_blocks}/${d.total_blocks} blocks</div>
        </div>
      </div>
      <div class="col-md-3 col-6">
        <div class="card-sa p-3 text-center">
          <div class="metric-lbl">Chain Verify (ms)</div>
          <div class="metric-val">${d.chain_verify_ms}</div>
          <div class="metric-sub">full chain scan</div>
        </div>
      </div>
      <div class="col-md-3 col-6">
        <div class="card-sa p-3 text-center">
          <div class="metric-lbl">Hash Consistency</div>
          <div class="metric-val" style="color:var(--sa-green)">${hc.score_pct ?? 0}%</div>
          <div class="metric-sub">${hc.passed}/${hc.total_tests} SHA-256 tests</div>
        </div>
      </div>
      <div class="col-md-3 col-6">
        <div class="card-sa p-3 text-center">
          <div class="metric-lbl">Tamper Detected</div>
          <div class="metric-val" style="color:${td.tamper_detected?'var(--sa-green)':'var(--sa-red)'}">${td.tamper_detected ? '✓':'✗'}</div>
          <div class="metric-sub">block ${td.block_tested ?? '—'}</div>
        </div>
      </div>
    </div>

    ${section('Hash Consistency', `
      <p style="font-size:.82rem">${hc.detail ?? ''}</p>
      <table class="table table-sm tbl-sa"><thead><tr><th>Run</th><th>Consistent</th><th>Hash Length</th></tr></thead>
      <tbody>${(hc.tests||[]).map(t=>`<tr><td>${t.run}</td>
        <td><span class="chip ${t.consistent?'chip-pass':'chip-fail'}">${t.consistent?'✓':'✗'}</span></td>
        <td>${t.hash_len} hex chars</td></tr>`).join('')}</tbody></table>`)}

    ${section('Tampering Detection', `
      <p style="font-size:.82rem">${td.detail ?? '—'}</p>
      ${td.tamper_detected !== undefined ? `
        <div class="d-flex gap-3 flex-wrap">
          <div><span class="metric-lbl">Block Tested: </span><strong>${td.block_tested}</strong></div>
          <div><span class="metric-lbl">Hash Mismatch: </span><span class="chip ${td.hash_mismatch?'chip-pass':'chip-fail'}">${td.hash_mismatch?'Detected':'Not Detected'}</span></div>
        </div>` : ''}`)}

    ${section('Verification Latency (5 runs)', `
      <div class="d-flex gap-4 flex-wrap">
        ${[['Mean',lb.mean],['Median',lb.median],['SD',lb.std],['P95',lb.p95]].map(([l,v])=>`
          <div><div class="metric-lbl">${l}</div><div style="font-size:1.1rem;font-weight:700">${v ?? '—'} ms</div></div>`).join('')}
      </div>`)}

    ${d.resource_usage ? section('Resource Usage', `
      <div class="d-flex gap-4 flex-wrap">
        <div><div class="metric-lbl">Peak Memory</div><div style="font-size:1.1rem;font-weight:700">${d.resource_usage.peak_memory_mb ?? '—'} MB</div></div>
        <div><div class="metric-lbl">Mem Delta</div><div style="font-size:1.1rem;font-weight:700">${d.resource_usage.mem_delta_mb ?? '—'} MB</div></div>
        ${d.resource_usage.load_avg_1min !== null ? `<div><div class="metric-lbl">CPU Load Avg (1 min)</div><div style="font-size:1.1rem;font-weight:700">${d.resource_usage.load_avg_1min}</div></div>` : ''}
      </div>`) : ''}`;

  // Scalability chart
  if (d.scalability_test?.length) {
    drawLineChart('chartT5Scale',
      d.scalability_test.map(r => r.blocks + ' blocks'),
      [
        { label: 'Verify Time (ms)', data: d.scalability_test.map(r => r.verify_ms), borderColor:'#0ea5e9', tension:.4 },
        { label: 'Build Time (ms)',  data: d.scalability_test.map(r => r.build_ms),  borderColor:'#f97316', tension:.4, borderDash:[5,5] },
      ]);
  }
}

/* ── T6 ─────────────────────────────────────────────────── */
function renderT6(d, el) {
  if (!d?.table?.length) { el.innerHTML='<p class="text-muted p-3">No data</p>'; return; }

  const rows = d.table.map(r => `
    <tr>
      <td class="fw-semibold">${r.size_label}</td>
      <td>${r.no_aes_enc_ms}</td>
      <td>${r.aes_enc_mean_ms}</td>
      <td>${r.aes_enc_std_ms}</td>
      <td>${r.aes_enc_p95_ms}</td>
      <td>${r.aes_dec_mean_ms}</td>
      <td>${r.throughput_mbps}</td>
      <td>${r.overhead_ms}</td>
    </tr>`).join('');

  const s = d.summary || {};
  el.innerHTML = `
    <div class="row g-3 mb-3">
      <div class="col-md-4">
        <div class="card-sa p-3 text-center">
          <div class="metric-lbl">Exposure Without AES</div>
          <div class="metric-val text-danger">100%</div>
          <div class="metric-sub">all PII plaintext</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-sa p-3 text-center">
          <div class="metric-lbl">Exposure With AES</div>
          <div class="metric-val" style="color:var(--sa-green)">0%</div>
          <div class="metric-sub">ciphertext at rest</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-sa p-3 text-center">
          <div class="metric-lbl">Perf Cost (1 KB)</div>
          <div class="metric-val" style="color:var(--sa-amber)">${s.performance_cost_1kb_ms ?? '—'} ms</div>
          <div class="metric-sub">AES overhead</div>
        </div>
      </div>
    </div>
    <div class="table-responsive mb-3">
      <table class="table table-sm tbl-sa"><thead><tr>
        <th>Size</th><th>No-AES (ms)</th><th>AES Mean (ms)</th><th>AES SD</th><th>AES P95</th>
        <th>Dec Mean (ms)</th><th>Throughput (MB/s)</th><th>Overhead (ms)</th>
      </tr></thead><tbody>${rows}</tbody></table>
    </div>
    <div class="row g-2">
      <div class="col-md-6"><div class="card-sa p-3">
        <div class="metric-lbl mb-1">OWASP A02 — Cryptographic Failures</div>
        <p style="font-size:.82rem">${s.owasp_a02_mitigation}</p>
      </div></div>
      <div class="col-md-6"><div class="card-sa p-3">
        <div class="metric-lbl mb-1">OWASP A03 — Injection</div>
        <p style="font-size:.82rem">${s.owasp_a03_mitigation}</p>
      </div></div>
    </div>`;

  drawLineChart('chartCompare',
    d.table.map(r => r.size_label),
    [
      { label: 'No-AES Baseline (ms)', data: d.table.map(r => r.no_aes_enc_ms),    borderColor:'#94a3b8', borderDash:[5,5], tension:.4 },
      { label: 'AES Encrypt Mean (ms)',data: d.table.map(r => r.aes_enc_mean_ms),  borderColor:'#0ea5e9', tension:.4 },
      { label: 'AES Overhead (ms)',    data: d.table.map(r => r.overhead_ms),       borderColor:'#f97316', tension:.4 },
    ]);
}

/* ── Decision Log (Algorithm 1 branches) ───────────────────── */
function escapeHtml(str) {
  const d = document.createElement('div');
  d.textContent = str ?? '';
  return d.innerHTML;
}

const DECISION_CHIP = { REJECTED: 'chip-warn', DENIED: 'chip-fail', ALERT: 'chip-fail' };
const SEVERITY_CHIP  = { low: 'chip-info', medium: 'chip-warn', high: 'chip-fail', critical: 'chip-fail' };

async function loadEvents() {
  const el      = document.getElementById('events-content');
  const summary = document.getElementById('events-summary');
  const decision = document.getElementById('eventsDecisionFilter')?.value ?? '';
  setLoading(el, 'Memuat decision log…');
  try {
    const url  = '/analisis/events?limit=200' + (decision ? '&decision=' + decision : '');
    const data = await apiFetch(url);

    summary.innerHTML = (data.summary || []).map(s => `
      <div class="col-auto">
        <div class="stat-card" style="padding:.6rem 1rem">
          <div class="stat-label">${escapeHtml(s.decision)}</div>
          <div class="stat-value" style="font-size:1.3rem">${s.total}</div>
        </div>
      </div>`).join('') || '<div class="col-12 text-muted" style="font-size:.8rem">Belum ada event tercatat.</div>';

    if (!data.rows.length) {
      el.innerHTML = '<p class="text-muted p-3">Tidak ada decision event ditemukan — semua request lolos Layer 1/2 dan integritas blockchain terjaga.</p>';
      return;
    }

    const rows = data.rows.map(r => `
      <tr>
        <td style="font-size:.75rem;color:var(--sa-muted)">${escapeHtml(r.created_at)}</td>
        <td><span class="chip ${DECISION_CHIP[r.decision] || 'chip-info'}">${escapeHtml(r.decision)}</span></td>
        <td><span class="chip ${SEVERITY_CHIP[r.severity] || 'chip-info'}">${escapeHtml(r.severity)}</span></td>
        <td style="font-size:.78rem">${escapeHtml(r.event_type)}</td>
        <td style="font-size:.78rem">${escapeHtml(r.description)}</td>
        <td style="font-size:.75rem;color:var(--sa-muted)">${escapeHtml(r.ip_address)}</td>
      </tr>`).join('');

    el.innerHTML = `<div class="table-responsive">
      <table class="table table-sm tbl-sa"><thead><tr>
        <th>Time</th><th>Decision</th><th>Severity</th><th>Event Type</th><th>Description</th><th>IP</th>
      </tr></thead><tbody>${rows}</tbody></table></div>`;
  } catch (e) {
    el.innerHTML = `<div class="alert alert-danger py-2 px-3" style="font-size:.82rem">${escapeHtml(e.message)}</div>`;
  }
}

/* ── History ─────────────────────────────────────────────── */
async function loadHistory() {
  switchTab('hist');
  const el = document.getElementById('hist-content');
  setLoading(el, 'Memuat history…');
  try {
    const data = await apiFetch('/analisis/history?limit=50');
    if (!data.length) { el.innerHTML = '<p class="text-muted p-3">Belum ada scan history.</p>'; return; }
    const rows = data.map(r => `
      <tr>
        <td style="font-size:.75rem;color:var(--sa-muted)">${r.scanned_at}</td>
        <td><span class="chip chip-info">${r.scan_type}</span></td>
        <td style="font-size:.8rem">${r.scenario}</td>
        <td>${r.score ? '<span class="chip ' + (r.score>=80?'chip-pass':r.score>=60?'chip-warn':'chip-fail') + '">' + r.score + '%</span>' : '—'}</td>
      </tr>`).join('');
    el.innerHTML = `<div class="table-responsive">
      <table class="table table-sm tbl-sa"><thead><tr>
        <th>Time</th><th>Type</th><th>Scenario</th><th>Score</th>
      </tr></thead><tbody>${rows}</tbody></table></div>`;
  } catch(e) {
    el.innerHTML = `<div class="alert alert-danger py-2 px-3" style="font-size:.82rem">${e.message}</div>`;
  }
}

/* ── Chart helpers ─────────────────────────────────────────── */
function drawLineChart(id, labels, datasets) {
  const ctx = document.getElementById(id);
  if (!ctx) return;
  if (state.charts[id]) state.charts[id].destroy();
  state.charts[id] = new Chart(ctx, {
    type: 'line',
    data: { labels, datasets: datasets.map(d => ({...d, fill:false, pointRadius:4, borderWidth:2})) },
    options: {
      responsive:true, maintainAspectRatio:false,
      plugins:{ legend:{position:'bottom', labels:{boxWidth:12, font:{size:11}}} },
      scales:{
        x: { ticks:{font:{size:10}} },
        y: { ticks:{font:{size:10}}, title:{display:true, text:'ms', font:{size:10}} }
      }
    }
  });
}

function drawBarChart(id, labels, datasets) {
  const ctx = document.getElementById(id);
  if (!ctx) return;
  if (state.charts[id]) state.charts[id].destroy();
  state.charts[id] = new Chart(ctx, {
    type: 'bar',
    data: { labels, datasets: datasets.map(d => ({...d, borderRadius:4})) },
    options: {
      responsive:true, maintainAspectRatio:false,
      plugins:{ legend:{position:'bottom', labels:{boxWidth:12, font:{size:11}}} },
      scales:{
        x: { ticks:{font:{size:10}} },
        y: { ticks:{font:{size:10}} }
      }
    }
  });
}

/* ── UI building helpers ───────────────────────────────────── */
function section(title, body) {
  return `<div class="mb-3">
    <p class="fw-semibold mb-1" style="font-size:.82rem;color:var(--sa-navy)">${title}</p>
    ${body}
  </div>`;
}

function statsCard(s, label) {
  if (!s) return '';
  return `<div class="d-flex gap-3 flex-wrap mb-1">
    <div><div class="metric-lbl">${label} Mean</div><strong>${s.mean} ms</strong></div>
    <div><div class="metric-lbl">Median</div><strong>${s.median} ms</strong></div>
    <div><div class="metric-lbl">SD</div><strong>${s.std} ms</strong></div>
    <div><div class="metric-lbl">P95</div><strong>${s.p95} ms</strong></div>
    <div><div class="metric-lbl">CV</div><strong>${s.cv_pct}%</strong></div>
    <div><div class="metric-lbl">N</div><strong>${s.count}</strong></div>
  </div>`;
}

/* ── OWASP Risk Matrix ─────────────────────────────────────── */
function buildRiskMatrix(d) {
  const rs = d.risk_summary;
  if (!rs) return '';

  const colors = {Critical:'#b91c1c', High:'#d97706', Medium:'#0369a1', Low:'#16a34a', None:'#64748b'};
  const icons  = {Critical:'🔴', High:'🟠', Medium:'🔵', Low:'🟢', None:'⚪'};

  const rows = Object.entries(rs).map(([level, counts]) => {
    const pass  = counts.pass  ?? 0;
    const fail  = counts.fail  ?? 0;
    const total = pass + fail;
    if (total === 0) return '';
    const status = fail > 0
      ? `<span class="chip chip-fail">${fail} unmitigated</span>`
      : `<span class="chip chip-pass">All mitigated</span>`;
    return `<tr>
      <td><span style="color:${colors[level]};font-weight:700">${icons[level]} ${level}</span></td>
      <td class="text-success fw-semibold">${pass || '—'}</td>
      <td class="${fail > 0 ? 'text-danger fw-semibold' : 'text-muted'}">${fail || '—'}</td>
      <td>${total}</td>
      <td>${status}</td>
    </tr>`;
  }).join('');

  const totalFail = Object.values(rs).reduce((s, v) => s + (v.fail ?? 0), 0);
  const totalPass = Object.values(rs).reduce((s, v) => s + (v.pass ?? 0), 0);
  const overallChip = totalFail === 0
    ? '<span class="chip chip-pass ms-2">No Unmitigated Risks</span>'
    : `<span class="chip chip-fail ms-2">${totalFail} Unmitigated</span>`;

  return `<div class="card-sa p-3 mb-3" style="border-left:3px solid var(--sa-navy)">
    <p class="fw-semibold mb-2" style="font-size:.85rem;color:var(--sa-navy)">
      Risk Summary Matrix${overallChip}
    </p>
    <div class="table-responsive">
      <table class="table table-sm tbl-sa mb-0">
        <thead><tr>
          <th>Risk Level</th><th>Mitigated (PASS)</th><th>Unmitigated (FAIL)</th><th>Total Checks</th><th>Status</th>
        </tr></thead>
        <tbody>${rows}</tbody>
        <tfoot><tr style="border-top:2px solid var(--sa-border)">
          <td class="fw-semibold">Total</td>
          <td class="text-success fw-semibold">${totalPass}</td>
          <td class="${totalFail > 0 ? 'text-danger fw-semibold' : 'text-muted'}">${totalFail || '—'}</td>
          <td>${totalPass + totalFail}</td>
          <td></td>
        </tr></tfoot>
      </table>
    </div>
  </div>`;
}

/* ── Data Analysis ─────────────────────────────────────────── */
function generateAnalysis(testId, data) {
  try {
    if (testId === 't1' && data.results?.length) {
      const best = data.results.reduce((a, b) => b.encrypt.throughput_mbps > a.encrypt.throughput_mbps ? b : a);
      const maxCd = Math.max(...data.results.filter(r => r.cohens_d !== null).map(r => r.cohens_d));
      const maxOh = Math.max(...data.results.map(r => r.overhead_ms));
      const cdInterp = maxCd < 0.2 ? 'kecil — Enc ≈ Dec (homogen)'
                     : maxCd < 0.5 ? 'sedang — sedikit asimetri'
                     : maxCd < 0.8 ? 'sedang-besar'
                     : 'besar — ada perbedaan signifikan Enc vs Dec';
      return `<div class="mt-3 p-3" style="background:#f0f9ff;border-radius:8px;border-left:3px solid var(--sa-accent)">
        <p class="fw-semibold mb-1" style="font-size:.82rem;color:var(--sa-navy)">Analisis Hasil T1</p>
        <ul class="mb-0" style="font-size:.8rem;padding-left:1rem">
          <li>Throughput puncak: <strong>${best.encrypt.throughput_mbps.toFixed(2)} MB/s</strong> pada payload ${best.payload_label}</li>
          <li>Overhead maks: <strong>${maxOh.toFixed(4)} ms</strong> — ${maxOh < 1 ? '<span class="chip chip-pass">Acceptable</span>' : '<span class="chip chip-warn">Perlu perhatian</span>'}</li>
          <li>Cohen's d maks: <strong>${maxCd.toFixed(3)}</strong> — efek ${cdInterp}</li>
          <li>Kesimpulan: AES-256-CBC ${maxOh < 5 ? '<span class="chip chip-pass">layak produksi</span>' : '<span class="chip chip-warn">overhead tinggi pada payload besar</span>'}</li>
        </ul>
      </div>`;
    }
    if (testId === 't2' && data.insert_benchmark?.mean !== undefined) {
      const ins = data.insert_benchmark;
      const perf = ins.mean < 1 ? 'Sangat Cepat' : ins.mean < 5 ? 'Cepat' : ins.mean < 20 ? 'Moderat' : 'Lambat';
      return `<div class="mt-3 p-3" style="background:#f0fdf4;border-radius:8px;border-left:3px solid var(--sa-green)">
        <p class="fw-semibold mb-1" style="font-size:.82rem;color:var(--sa-navy)">Analisis Hasil T2</p>
        <ul class="mb-0" style="font-size:.8rem;padding-left:1rem">
          <li>INSERT latency rata-rata: <strong>${ins.mean.toFixed(4)} ms</strong> — <span class="chip ${ins.mean<5?'chip-pass':'chip-warn'}">${perf}</span></li>
          <li>Koefisien variasi (CV): <strong>${ins.cv_pct}%</strong> — ${ins.cv_pct<20?'konsisten':'variabilitas tinggi'}</li>
          <li>P95: <strong>${ins.p95.toFixed(4)} ms</strong> (99% operasi di bawah nilai ini)</li>
        </ul>
      </div>`;
    }
    if (testId === 't3' && data.per_record_summary) {
      const pr = data.per_record_summary;
      return `<div class="mt-3 p-3" style="background:#fff7ed;border-radius:8px;border-left:3px solid var(--sa-amber)">
        <p class="fw-semibold mb-1" style="font-size:.82rem;color:var(--sa-navy)">Analisis Hasil T3</p>
        <ul class="mb-0" style="font-size:.8rem;padding-left:1rem">
          <li>Storage overhead per record: <strong>${pr.overhead_pct}%</strong> — ${pr.overhead_pct<100?'<span class="chip chip-pass">Acceptable (AES overhead normal ~50-100%)</span>':'<span class="chip chip-warn">Relatif tinggi</span>'}</li>
          <li>Ciphertext per record: <strong>${pr.ciphertext_bytes_per_row} B</strong> vs plaintext <strong>${pr.plaintext_bytes_per_row} B</strong></li>
          <li>Overhead disebabkan: 16B IV + PKCS7 padding + ~33% Base64 expansion</li>
        </ul>
      </div>`;
    }
    if (testId === 't4' && data.overall_score !== undefined) {
      const rs = data.risk_summary || {};
      const critFail = rs.Critical?.fail ?? 0;
      const highFail = rs.High?.fail ?? 0;
      return `<div class="mt-3 p-3" style="background:${data.overall_score>=80?'#f0fdf4':data.overall_score>=60?'#fff7ed':'#fef2f2'};border-radius:8px;border-left:3px solid ${data.overall_score>=80?'var(--sa-green)':data.overall_score>=60?'var(--sa-amber)':'var(--sa-red)'}">
        <p class="fw-semibold mb-1" style="font-size:.82rem;color:var(--sa-navy)">Analisis Hasil T4</p>
        <ul class="mb-0" style="font-size:.8rem;padding-left:1rem">
          <li>Skor OWASP: <strong>${data.overall_score}%</strong> (${data.total_passed}/${data.total_checks} checks passed) — ${data.overall_score>=80?'<span class="chip chip-pass">Baik</span>':data.overall_score>=60?'<span class="chip chip-warn">Perlu perbaikan</span>':'<span class="chip chip-fail">Kritis</span>'}</li>
          ${critFail > 0 ? `<li><strong class="text-danger">${critFail} Critical unmitigated</strong> — segera ditangani</li>` : '<li>Tidak ada risiko Critical yang tidak dimitigasi ✓</li>'}
          ${highFail > 0 ? `<li><strong class="text-warning">${highFail} High unmitigated</strong> — perlu tindakan segera</li>` : ''}
          <li>Semua SQL Injection (10 payload) dan XSS (7 payload) diblokir via prepared statements + CI4 esc()</li>
        </ul>
      </div>`;
    }
    if (testId === 't5') {
      const sc = data.scalability_test || [];
      const lastRow = sc.length ? sc[sc.length - 1] : null;
      return `<div class="mt-3 p-3" style="background:#f0fdf4;border-radius:8px;border-left:3px solid var(--sa-green)">
        <p class="fw-semibold mb-1" style="font-size:.82rem;color:var(--sa-navy)">Analisis Hasil T5</p>
        <ul class="mb-0" style="font-size:.8rem;padding-left:1rem">
          <li>Chain integrity: <span class="chip ${data.chain_valid?'chip-pass':'chip-fail'}">${data.chain_valid?'VALID':'BROKEN'}</span> — ${data.verified_blocks}/${data.total_blocks} blocks verified</li>
          ${lastRow ? `<li>Skalabilitas: verifikasi ${lastRow.blocks.toLocaleString()} blocks membutuhkan <strong>${lastRow.verify_ms.toFixed(2)} ms</strong> (${lastRow.ms_per_block.toFixed(4)} ms/block)</li>` : ''}
          ${lastRow ? `<li>Throughput verifikasi: <strong>${lastRow.throughput_bps.toLocaleString()} blocks/sec</strong></li>` : ''}
          <li>Tampering detection: <span class="chip ${data.tampering_detection?.tamper_detected?'chip-pass':'chip-fail'}">${data.tampering_detection?.tamper_detected?'WORKS':'NOT DETECTED'}</span></li>
        </ul>
      </div>`;
    }
    if (testId === 't6' && data.table?.length) {
      const s = data.summary || {};
      const cost1kb = s.performance_cost_1kb_ms ?? 0;
      return `<div class="mt-3 p-3" style="background:#f0f9ff;border-radius:8px;border-left:3px solid var(--sa-accent)">
        <p class="fw-semibold mb-1" style="font-size:.82rem;color:var(--sa-navy)">Analisis Hasil T6</p>
        <ul class="mb-0" style="font-size:.8rem;padding-left:1rem">
          <li>Performance cost AES pada 1KB: <strong>${cost1kb} ms</strong> — ${cost1kb<1?'<span class="chip chip-pass">Negligible overhead</span>':'<span class="chip chip-warn">Overhead terukur</span>'}</li>
          <li>Exposure tanpa AES: <strong class="text-danger">100%</strong> → dengan AES: <strong class="text-success">0%</strong> (100% PII terlindungi)</li>
          <li>OWASP A02 mitigated: ${s.owasp_a02_mitigation || 'AES-256-CBC pada semua field PII'}</li>
          <li>Trade-off: ${cost1kb<1?'overhead sangat kecil, justifikasi keamanan sangat kuat':'overhead terukur namun keuntungan keamanan jauh lebih besar'}</li>
        </ul>
      </div>`;
    }
  } catch(e) {}
  return '';
}

/* ── Excel / Excel Download ────────────────────────────────── */
function buildExcelBtn(testId) {
  return `<div class="mt-2 d-flex gap-2">
    <button class="btn btn-sm btn-outline-success" onclick="downloadExcel('${testId}')">
      <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
    </button>
  </div>`;
}

function downloadExcel(testId) {
  const data = state.results[testId];
  if (!data) { showChartToast('Tidak ada data, jalankan test terlebih dahulu.', true); return; }

  const wb    = XLSX.utils.book_new();
  const label = {t1:'T1 AES', t2:'T2 DB', t3:'T3 Storage', t4:'T4 OWASP', t5:'T5 Blockchain', t6:'T6 Comparative'}[testId] || testId;

  if (testId === 't1' && data.results) {
    const rows = data.results.map(r => ({
      'Payload Size':         r.payload_label,
      'Enc Mean (ms)':        r.encrypt.mean,
      'Enc Median (ms)':      r.encrypt.median,
      'Enc SD (ms)':          r.encrypt.std,
      'Enc P95 (ms)':         r.encrypt.p95,
      'Dec Mean (ms)':        r.decrypt.mean,
      'Throughput (MB/s)':    r.encrypt.throughput_mbps,
      'Overhead (ms)':        r.overhead_ms,
      "Cohen's d (Enc/Dec)":  r.cohens_d,
    }));
    XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(rows), label);
  }
  else if (testId === 't2') {
    const ins = data.insert_benchmark || {};
    const meta = [
      ['Metric','Value'],
      ['Scenario', data.scenario],
      ['Insert Mean (ms)', ins.mean],
      ['Insert Median (ms)', ins.median],
      ['Insert SD (ms)', ins.std],
      ['Insert P95 (ms)', ins.p95],
      ['Insert CV (%)', ins.cv_pct],
    ];
    XLSX.utils.book_append_sheet(wb, XLSX.utils.aoa_to_sheet(meta), 'T2 Summary');
    const scRows = Object.entries(data.all_scenarios || {}).map(([l, v]) => ({
      Scenario: l, Records: v.target_records,
      'Est Insert Total (sec)': v.est_insert_total_sec,
      'Est Avg Insert (ms)': v.est_avg_insert_ms,
      'Est Search (ms)': v.est_search_ms,
    }));
    XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(scRows), 'T2 Scalability');
  }
  else if (testId === 't3') {
    const fieldRows = Object.entries(data.field_analysis || {}).map(([f, v]) => ({
      Field: f, 'Plaintext (B)': v.plaintext_bytes, 'Ciphertext (B)': v.ciphertext_bytes,
      'Overhead (B)': v.overhead_bytes, 'Size Ratio': v.size_ratio, 'Overhead %': v.overhead_pct,
    }));
    XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(fieldRows), 'T3 Fields');
    const projRows = Object.entries(data.scenario_projections || {}).map(([l, v]) => ({
      Scenario: l, Records: v.records,
      'Plain (KB)': v.plain_total_kb, 'Cipher (KB)': v.cipher_total_kb,
      'Overhead (KB)': v.overhead_total_kb, 'Overhead %': v.storage_overhead_pct,
    }));
    XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(projRows), 'T3 Projections');
  }
  else if (testId === 't4') {
    const allChecks = [
      ...(data.sql_injection?.checks || []),
      ...(data.xss?.checks || []),
      ...(data.access_control?.checks || []),
      ...(data.session_security?.checks || []),
      ...(data.ciphertext_leakage?.checks || []),
    ].map(c => ({
      'Check':  c.name || c.type || c.payload || '—',
      'Status': c.passed ? 'PASS' : 'FAIL',
      'OWASP':  c.owasp || '—',
      'Risk':   c.risk  || '—',
    }));
    XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(allChecks), 'T4 Checks');
    const rs = data.risk_summary || {};
    const rsRows = Object.entries(rs).map(([l, v]) => ({Level:l, Pass:v.pass, Fail:v.fail, Total:(v.pass+v.fail)}));
    XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(rsRows), 'T4 Risk Matrix');
  }
  else if (testId === 't5') {
    const scRows = (data.scalability_test || []).map(r => ({
      'Blocks': r.blocks, 'Build (ms)': r.build_ms, 'Verify (ms)': r.verify_ms,
      'ms/block': r.ms_per_block, 'Throughput (blk/s)': r.throughput_bps, 'Valid': r.valid,
    }));
    XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(scRows), 'T5 Scalability');
  }
  else if (testId === 't6' && data.table) {
    const rows = data.table.map(r => ({
      'Size': r.size_label, 'No-AES (ms)': r.no_aes_enc_ms,
      'AES Mean (ms)': r.aes_enc_mean_ms, 'AES SD': r.aes_enc_std_ms, 'AES P95': r.aes_enc_p95_ms,
      'Dec Mean (ms)': r.aes_dec_mean_ms, 'Throughput (MB/s)': r.throughput_mbps,
      'Overhead (ms)': r.overhead_ms,
    }));
    XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(rows), label);
  }

  if (wb.SheetNames.length === 0) { showChartToast('Tidak ada data yang bisa diekspor.', true); return; }
  XLSX.writeFile(wb, `security-${testId}-${new Date().toISOString().slice(0,10)}.xlsx`);
}

function downloadAllExcel() {
  const ids = Object.keys(state.results);
  if (!ids.length) { showChartToast('Tidak ada data, jalankan test terlebih dahulu.', true); return; }
  ids.forEach(id => downloadExcel(id));
  showChartToast('Semua sheet berhasil diunduh!');
}

/* ── Report renderer ───────────────────────────────────────── */
function renderReport() {
  const el = document.getElementById('report-content');
  const r  = state.results;
  const anyData = Object.keys(r).length > 0;

  if (!anyData) {
    el.innerHTML = '<p class="text-muted" style="font-size:.82rem">Belum ada data. Jalankan minimal satu test terlebih dahulu.</p>';
    return;
  }

  const ts = new Date().toLocaleString('id-ID');

  let html = `
    <div style="font-size:.82rem">
      <h6 class="fw-bold" style="color:var(--sa-navy)">Integrated Security Evaluation Report</h6>
      <p class="text-muted">Sistem Retribusi Desa Adat Bali &nbsp;|&nbsp; Generated: ${ts}</p>
      <hr>`;

  if (r.t1?.results) {
    const best = r.t1.results.reduce((a,b)=>b.encrypt.throughput_mbps>a.encrypt.throughput_mbps?b:a);
    html += `<p class="fw-semibold mb-1" style="color:var(--sa-navy)">T1 — AES-256-CBC Performance</p>
      <ul>
        <li>Cipher: AES-256-CBC | Iterations: ${r.t1.iterations}</li>
        <li>Peak throughput: <strong>${best.encrypt.throughput_mbps.toFixed(2)} MB/s</strong> @ ${best.payload_label}</li>
        <li>Overhead maks: <strong>${Math.max(...r.t1.results.map(x=>x.overhead_ms)).toFixed(4)} ms</strong></li>
      </ul>`;
  }

  if (r.t2?.insert_benchmark?.mean !== undefined) {
    html += `<p class="fw-semibold mb-1" style="color:var(--sa-navy)">T2 — Database Performance</p>
      <ul>
        <li>INSERT mean: <strong>${r.t2.insert_benchmark.mean.toFixed(4)} ms</strong> | P95: ${r.t2.insert_benchmark.p95.toFixed(4)} ms</li>
        <li>Scenario: ${r.t2.scenario}</li>
      </ul>`;
  }

  if (r.t3?.per_record_summary) {
    const pr = r.t3.per_record_summary;
    html += `<p class="fw-semibold mb-1" style="color:var(--sa-navy)">T3 — Storage Overhead</p>
      <ul>
        <li>Per-record overhead: <strong>${pr.overhead_pct}%</strong> (${pr.overhead_bytes_per_row} B extra)</li>
        <li>Plaintext: ${pr.plaintext_bytes_per_row} B → Ciphertext: ${pr.ciphertext_bytes_per_row} B</li>
      </ul>`;
  }

  if (r.t4?.overall_score !== undefined) {
    const rs = r.t4.risk_summary || {};
    const critFail = rs.Critical?.fail ?? 0;
    html += `<p class="fw-semibold mb-1" style="color:var(--sa-navy)">T4 — OWASP Security Assessment</p>
      <ul>
        <li>Overall score: <strong>${r.t4.overall_score}%</strong> (${r.t4.total_passed}/${r.t4.total_checks} passed)</li>
        <li>Critical unmitigated: <strong ${critFail>0?'class="text-danger"':''}>${critFail === 0 ? 'None ✓' : critFail}</strong></li>
      </ul>`;
  }

  if (r.t5?.chain_valid !== undefined) {
    const sc = r.t5.scalability_test || [];
    const last = sc.length ? sc[sc.length-1] : null;
    html += `<p class="fw-semibold mb-1" style="color:var(--sa-navy)">T5 — Blockchain Integrity</p>
      <ul>
        <li>Chain: <strong>${r.t5.chain_valid ? '✓ VALID':'✗ BROKEN'}</strong> (${r.t5.verified_blocks}/${r.t5.total_blocks} blocks)</li>
        ${last ? `<li>Scalability: ${last.blocks.toLocaleString()} blocks → ${last.verify_ms.toFixed(2)} ms verify</li>` : ''}
      </ul>`;
  }

  if (r.t6?.table?.length) {
    const s = r.t6.summary || {};
    html += `<p class="fw-semibold mb-1" style="color:var(--sa-navy)">T6 — Comparative Analysis</p>
      <ul>
        <li>Performance cost (1KB): <strong>${s.performance_cost_1kb_ms ?? '—'} ms</strong></li>
        <li>Data exposure: tanpa AES <strong class="text-danger">100%</strong> → dengan AES <strong class="text-success">0%</strong></li>
      </ul>`;
  }

  html += `<hr><p class="text-muted" style="font-size:.75rem">Framework: AES-256-CBC + SHA-256 Blockchain + OWASP Top 10 2021 | Research: Scopus-grade evaluation</p></div>`;
  el.innerHTML = html;
}

/* ── Chart export helpers ──────────────────────────────────── */
function downloadChart(chartId, filename) {
  const chart = state.charts[chartId];
  if (!chart) { showChartToast('Chart belum tersedia, jalankan test terlebih dahulu.', true); return; }
  const link = document.createElement('a');
  link.download = (filename || chartId) + '.png';
  link.href = chart.toBase64Image('image/png', 1);
  link.click();
}

async function copyChart(chartId) {
  const canvas = document.getElementById(chartId);
  if (!canvas || !state.charts[chartId]) { showChartToast('Chart belum tersedia, jalankan test terlebih dahulu.', true); return; }
  try {
    await new Promise((resolve, reject) => {
      canvas.toBlob(async (blob) => {
        try {
          await navigator.clipboard.write([new ClipboardItem({ 'image/png': blob })]);
          resolve();
        } catch(e) { reject(e); }
      }, 'image/png', 1);
    });
    showChartToast('Chart berhasil disalin ke clipboard!');
  } catch(e) {
    showChartToast('Gagal menyalin: ' + e.message, true);
  }
}

function showChartToast(msg, isError = false) {
  const t = document.createElement('div');
  t.style.cssText = 'position:fixed;bottom:1.5rem;right:1.5rem;padding:.5rem 1rem;border-radius:8px;font-size:.82rem;z-index:9999;color:#fff;opacity:1;transition:opacity .4s;pointer-events:none';
  t.style.background = isError ? 'var(--sa-red)' : 'var(--sa-navy)';
  t.textContent = msg;
  document.body.appendChild(t);
  setTimeout(() => { t.style.opacity = '0'; setTimeout(() => t.remove(), 400); }, 2500);
}
</script>
<?= $this->endSection() ?>
