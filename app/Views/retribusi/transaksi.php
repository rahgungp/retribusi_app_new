<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<p class="text-muted mb-3" style="font-size:.83rem">
  <?= lang('App.tx_subtitle') ?>
</p>

<div class="stat-card">
  <div class="table-responsive">
    <table class="table table-hover table-sm mb-0">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th><?= lang('App.tx_col_ref') ?></th>
          <th><?= lang('App.tx_col_location') ?></th>
          <th><?= lang('App.tx_col_period') ?></th>
          <th><?= lang('App.tx_col_method') ?></th>
          <th><?= lang('App.tx_col_amount') ?> <span style="background:rgba(26,77,124,.08);color:#1a4d7c;font-size:.6rem;padding:1px 5px;border-radius:10px">AES</span></th>
          <th><?= lang('App.tx_col_status') ?></th>
          <th><?= lang('App.tx_col_time') ?></th>
          <th><?= lang('App.tx_col_blockchain') ?></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($transaksi as $i => $tx): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><code style="font-size:.73rem"><?= esc(substr($tx['tx_ref'] ?? '-', 0, 30)) ?></code></td>
          <td><?= esc($tx['lokasi_nama'] ?? '-') ?></td>
          <td><?= sprintf('%02d', $tx['bulan'] ?? 0) ?>/<?= $tx['tahun'] ?? '-' ?></td>
          <td>
            <span class="badge <?= ($tx['metode'] ?? '') === 'qris' ? 'bg-primary' : 'bg-secondary' ?>">
              <?= strtoupper(esc($tx['metode'] ?? '-')) ?>
            </span>
          </td>
          <td>Rp <?= number_format((float)($tx['nominal'] ?? 0), 0, ',', '.') ?></td>
          <td>
            <span class="badge <?= ($tx['status'] ?? '') === 'sukses' ? 'bg-success' : 'bg-danger' ?>">
              <?= esc($tx['status'] ?? '-') ?>
            </span>
          </td>
          <td><?= esc(substr($tx['created_at'] ?? '-', 0, 16)) ?></td>
          <td>
            <button class="btn btn-xs btn-outline-primary py-0 px-2" style="font-size:.7rem"
                    onclick="verifyTx('<?= esc($tx['tx_ref'] ?? '') ?>')">
              <i class="bi bi-link-45deg"></i>
            </button>
          </td>
        </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="txModal" tabindex="-1">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header py-2">
        <h6 class="modal-title"><i class="bi bi-link-45deg me-1"></i><?= lang('App.blockchain_verify') ?></h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="txBody" style="font-size:.83rem"></div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
async function verifyTx(txRef) {
  const modal = new bootstrap.Modal(document.getElementById('txModal'));
  document.getElementById('txBody').innerHTML = '<div class="text-center"><div class="spinner-border spinner-border-sm"></div></div>';
  modal.show();
  const d = await fetch('/retribusi/verify/' + txRef).then(r => r.json());
  document.getElementById('txBody').innerHTML = d.valid
    ? `<div class="text-success fw-semibold mb-1"><i class="bi bi-shield-check me-1"></i>Block VALID</div>
       <table class="table table-sm table-bordered mb-0" style="font-size:.78rem">
         <tr><td>Block #</td><td>${d.block_number}</td></tr>
         <tr><td>Event</td><td>${d.event_type}</td></tr>
         <tr><td>Timestamp</td><td>${d.timestamp}</td></tr>
         <tr><td colspan="2" style="word-break:break-all;font-size:.7rem">${d.block_hash}</td></tr>
       </table>`
    : `<div class="text-danger fw-semibold"><i class="bi bi-x-circle me-1"></i><?= lang('App.status_invalid') ?></div><div>${d.message||''}</div>`;
}
</script>
<?= $this->endSection() ?>
