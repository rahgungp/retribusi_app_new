<?= $this->extend('layout/main') ?>

<?= $this->section('head') ?>
<style>
.chart-wrap { position:relative; height:260px; }
.table-recent { font-size:.83rem; }
.chain-badge { font-size:.72rem; padding:3px 10px; border-radius:20px; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="stat-card">
      <div class="d-flex align-items-center justify-content-between mb-2">
        <div class="stat-icon" style="background:#dbeafe"><i class="bi bi-people-fill text-primary"></i></div>
        <span class="badge bg-primary bg-opacity-10 text-primary" style="font-size:.7rem"><?= $pedagang_aktif ?> <?= lang('App.dash_active_badge') ?></span>
      </div>
      <div class="stat-label"><?= lang('App.dash_total_pedagang') ?></div>
      <div class="stat-value"><?= number_format($total_pedagang) ?></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="stat-card">
      <div class="d-flex align-items-center justify-content-between mb-2">
        <div class="stat-icon" style="background:#dcfce7"><i class="bi bi-check-circle-fill text-success"></i></div>
        <span class="badge bg-success bg-opacity-10 text-success" style="font-size:.7rem"><?= lang('App.status_paid') ?></span>
      </div>
      <div class="stat-label"><?= lang('App.dash_tagihan_lunas') ?></div>
      <div class="stat-value text-success"><?= number_format($tagihan_lunas) ?></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="stat-card">
      <div class="d-flex align-items-center justify-content-between mb-2">
        <div class="stat-icon" style="background:#fef9c3"><i class="bi bi-hourglass-split text-warning"></i></div>
        <span class="badge bg-warning bg-opacity-10 text-warning" style="font-size:.7rem"><?= lang('App.status_pending') ?></span>
      </div>
      <div class="stat-label"><?= lang('App.dash_tagihan_pending') ?></div>
      <div class="stat-value text-warning"><?= number_format($tagihan_pending) ?></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="stat-card">
      <div class="d-flex align-items-center justify-content-between mb-2">
        <div class="stat-icon" style="background:#f0fdf4"><i class="bi bi-link-45deg text-success"></i></div>
        <span class="chain-badge <?= $chain_valid ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' ?>">
          <?= $chain_valid ? lang('App.status_valid') : 'ERROR' ?>
        </span>
      </div>
      <div class="stat-label"><?= lang('App.dash_blockchain') ?></div>
      <div class="stat-value"><?= number_format($chain_blocks) ?></div>
    </div>
  </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
  <div class="col-lg-8">
    <div class="stat-card h-100">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <strong style="font-size:.9rem"><?= lang('App.dash_revenue_chart') ?></strong>
        <span class="badge bg-primary bg-opacity-10 text-primary" style="font-size:.7rem">Bar Chart</span>
      </div>
      <div class="chart-wrap">
        <canvas id="chartPendapatan"></canvas>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="stat-card h-100">
      <div class="mb-3"><strong style="font-size:.9rem"><?= lang('App.dash_payment_method') ?></strong></div>
      <div class="chart-wrap">
        <canvas id="chartMetode"></canvas>
      </div>
    </div>
  </div>
</div>

<!-- Recent Transactions -->
<div class="stat-card">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <strong style="font-size:.9rem"><?= lang('App.dash_recent_tx') ?></strong>
    <a href="<?= base_url('retribusi/transaksi') ?>" class="btn btn-sm btn-outline-primary" style="font-size:.78rem">
      <?= lang('App.btn_view_all') ?> <i class="bi bi-arrow-right ms-1"></i>
    </a>
  </div>
  <?php if (empty($recent_tx)): ?>
    <p class="text-muted text-center py-3" style="font-size:.85rem"><?= lang('App.dash_no_tx') ?></p>
  <?php else: ?>
  <div class="table-responsive">
    <table class="table table-sm table-hover table-recent mb-0">
      <thead class="table-light">
        <tr><th>TX Ref</th><th><?= lang('App.tx_col_method') ?></th><th><?= lang('App.tx_col_amount') ?></th><th><?= lang('App.tx_col_status') ?></th><th><?= lang('App.tx_col_time') ?></th><th><?= lang('App.tx_col_blockchain') ?></th></tr>
      </thead>
      <tbody>
        <?php foreach ($recent_tx as $tx): ?>
        <tr>
          <td><code style="font-size:.75rem"><?= esc(substr($tx['tx_ref'] ?? '-', 0, 28)) ?></code></td>
          <td>
            <?php if (($tx['metode'] ?? '') === 'qris'): ?>
              <span class="badge bg-primary">QRIS</span>
            <?php else: ?>
              <span class="badge bg-secondary">Cash</span>
            <?php endif ?>
          </td>
          <td>Rp <?= number_format((float)($tx['nominal'] ?? 0), 0, ',', '.') ?></td>
          <td>
            <span class="badge <?= ($tx['status'] ?? '') === 'sukses' ? 'bg-success' : 'bg-danger' ?>">
              <?= esc($tx['status'] ?? '-') ?>
            </span>
          </td>
          <td><?= esc(substr($tx['created_at'] ?? '-', 0, 16)) ?></td>
          <td>
            <button class="btn btn-xs btn-outline-secondary py-0 px-2"
                    style="font-size:.7rem"
                    onclick="verifyTx('<?= esc($tx['tx_ref'] ?? '') ?>')">
              <i class="bi bi-shield-check"></i>
            </button>
          </td>
        </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
  <?php endif ?>
</div>

<!-- Verify modal -->
<div class="modal fade" id="verifyModal" tabindex="-1">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header py-2"><h6 class="modal-title"><?= lang('App.blockchain_verify') ?></h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body" id="verifyBody" style="font-size:.83rem"><?= lang('App.loading') ?></div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
<script>
fetch('/api/dashboard/pendapatan')
  .then(r => r.json())
  .then(data => {
    new Chart(document.getElementById('chartPendapatan'), {
      type: 'bar',
      data: {
        labels: data.map(d => d.bulan),
        datasets: [{
          label: 'Rp',
          data: data.map(d => d.total),
          backgroundColor: '#1a4d7c',
          borderRadius: 6,
        }]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { ticks: { callback: v => 'Rp ' + (v/1000).toFixed(0) + 'k' } } }
      }
    });
  });

fetch('/api/dashboard/metode')
  .then(r => r.json())
  .then(data => {
    new Chart(document.getElementById('chartMetode'), {
      type: 'doughnut',
      data: {
        labels: data.map(d => d.metode.toUpperCase()),
        datasets: [{ data: data.map(d => d.jumlah), backgroundColor: ['#1a4d7c', '#4ecdc4'], hoverOffset: 4 }]
      },
      options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });
  });

function verifyTx(txRef) {
  const modal = new bootstrap.Modal(document.getElementById('verifyModal'));
  document.getElementById('verifyBody').innerHTML = '<div class="text-center"><div class="spinner-border spinner-border-sm"></div></div>';
  modal.show();
  fetch('/api/blockchain/verify/' + txRef)
    .then(r => r.json())
    .then(d => {
      document.getElementById('verifyBody').innerHTML = d.valid
        ? `<div class="text-success fw-semibold"><i class="bi bi-shield-check me-1"></i>Valid</div>
           <div>Block #${d.block_number}</div>
           <div class="text-muted" style="font-size:.75rem;word-break:break-all">Hash: ${d.block_hash}</div>`
        : `<div class="text-danger fw-semibold"><i class="bi bi-x-circle me-1"></i><?= lang('App.status_invalid') ?></div>
           <div>${d.message || ''}</div>`;
    });
}
</script>
<?= $this->endSection() ?>
