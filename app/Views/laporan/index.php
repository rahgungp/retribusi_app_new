<?= $this->extend('layout/main') ?>

<?= $this->section('head') ?>
<style>
.chart-wrap { position:relative; height:280px; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="stat-card">
      <label class="form-label fw-medium"><?= lang('App.l_period') ?></label>
      <div class="d-flex gap-2">
        <select id="selBulan" class="form-select">
          <?php for ($m = 1; $m <= 12; $m++): ?>
            <option value="<?= $m ?>" <?= $m == date('n') ? 'selected' : '' ?>>
              <?= date('F', mktime(0,0,0,$m,1)) ?>
            </option>
          <?php endfor ?>
        </select>
        <input type="number" id="selTahun" class="form-control" value="<?= date('Y') ?>" min="2020" style="width:100px">
        <button class="btn btn-primary btn-sm" onclick="loadLaporan()"><i class="bi bi-search"></i></button>
      </div>
      <div class="d-flex gap-2 mt-2">
        <a id="btnCsv" href="#" class="btn btn-success btn-sm flex-fill">
          <i class="bi bi-file-earmark-spreadsheet me-1"></i><?= lang('App.btn_export_csv') ?>
        </a>
        <a id="btnPdf" href="#" target="_blank" class="btn btn-danger btn-sm flex-fill">
          <i class="bi bi-file-earmark-pdf me-1"></i><?= lang('App.btn_export_pdf') ?>
        </a>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="stat-card h-100">
      <div class="mb-2"><strong style="font-size:.88rem"><?= lang('App.l_chart_title') ?></strong></div>
      <div class="chart-wrap"><canvas id="chartStatus"></canvas></div>
    </div>
  </div>
</div>

<div class="stat-card">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <strong style="font-size:.88rem"><?= lang('App.l_table_title') ?></strong>
    <div id="laporanStats" class="text-muted" style="font-size:.8rem"></div>
  </div>
  <div class="table-responsive">
    <table class="table table-hover table-sm mb-0">
      <thead class="table-light">
        <tr>
          <th><?= lang('App.l_col_location') ?></th>
          <th><?= lang('App.l_col_rate') ?></th>
          <th><?= lang('App.l_col_month') ?></th>
          <th><?= lang('App.l_col_year') ?></th>
          <th><?= lang('App.l_col_status') ?></th>
          <th><?= lang('App.l_col_pay_date') ?></th>
          <th><?= lang('App.l_col_method') ?></th>
          <th><?= lang('App.l_col_ref') ?></th>
        </tr>
      </thead>
      <tbody id="tblBody">
        <tr><td colspan="8" class="text-center text-muted py-4"><?= lang('App.l_table_hint') ?></td></tr>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
<script>
const _noData = <?= json_encode(lang('App.l_no_data')) ?>;
let chartStatus = null;

function updateExportLinks() {
  const b = document.getElementById('selBulan').value;
  const t = document.getElementById('selTahun').value;
  document.getElementById('btnCsv').href = `/laporan/export-csv?bulan=${b}&tahun=${t}`;
  document.getElementById('btnPdf').href = `/laporan/export-pdf?bulan=${b}&tahun=${t}`;
}

async function loadLaporan() {
  updateExportLinks();
  const b = document.getElementById('selBulan').value;
  const t = document.getElementById('selTahun').value;
  const rows = await fetch(`/api/laporan?bulan=${b}&tahun=${t}`).then(r => r.json());
  const tbody = document.getElementById('tblBody');
  if (!rows.length) {
    tbody.innerHTML = `<tr><td colspan="8" class="text-center text-muted py-4">${_noData}</td></tr>`;
    return;
  }
  tbody.innerHTML = rows.map(r => `<tr>
    <td>${r.lokasi_nama}</td>
    <td>Rp ${Number(r.tarif_bulanan).toLocaleString('id-ID')}</td>
    <td>${String(r.bulan).padStart(2,'0')}</td>
    <td>${r.tahun}</td>
    <td><span class="badge ${r.status==='lunas'?'bg-success':r.status==='pending'?'bg-warning text-dark':'bg-danger'}">${r.status}</span></td>
    <td>${r.tanggal_bayar||'-'}</td>
    <td>${r.metode?r.metode.toUpperCase():'-'}</td>
    <td><code style="font-size:.73rem">${r.tx_ref||'-'}</code></td>
  </tr>`).join('');
  const lunas  = rows.filter(r=>r.status==='lunas').length;
  const pending= rows.filter(r=>r.status==='pending').length;
  const total  = rows.reduce((s,r)=>s+(r.status==='lunas'?+r.tarif_bulanan:0),0);
  document.getElementById('laporanStats').textContent =
    `${rows.length} | ${lunas} lunas | ${pending} pending | Rp ${total.toLocaleString('id-ID')}`;
  if (chartStatus) chartStatus.destroy();
  chartStatus = new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
      labels: ['Lunas','Pending','Terlambat'],
      datasets: [{ data: [lunas, pending, rows.filter(r=>r.status==='terlambat').length], backgroundColor:['#198754','#ffc107','#dc3545'] }]
    },
    options: { responsive:true, maintainAspectRatio:false, plugins:{ legend:{ position:'bottom' } } }
  });
}
updateExportLinks();
</script>
<?= $this->endSection() ?>
