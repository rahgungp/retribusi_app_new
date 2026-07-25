<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex align-items-center justify-content-between mb-3">
  <p class="text-muted mb-0" style="font-size:.83rem"><?= lang('App.t_subtitle') ?></p>
  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#genModal">
    <i class="bi bi-lightning-fill me-1"></i><?= lang('App.t_generate_btn') ?>
  </button>
</div>

<div class="stat-card">
  <div class="table-responsive">
    <table class="table table-hover table-sm mb-0">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th><?= lang('App.t_col_merchant') ?></th>
          <th><?= lang('App.t_col_location') ?></th>
          <th><?= lang('App.t_col_period') ?></th>
          <th><?= lang('App.t_col_rate') ?></th>
          <th><?= lang('App.p_col_status') ?></th>
          <th><?= lang('App.t_col_due') ?></th>
          <th><?= lang('App.t_col_paydate') ?></th>
          <th><?= lang('App.p_col_action') ?></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($tagihan as $i => $t): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><?= esc($t['nama'] ?? '-') ?></td>
          <td><?= esc($t['lokasi_nama']) ?></td>
          <td><?= sprintf('%02d', $t['bulan']) ?>/<?= $t['tahun'] ?></td>
          <td>Rp <?= number_format($t['tarif_bulanan'], 0, ',', '.') ?></td>
          <td>
            <?php $st = $t['status'] ?>
            <span class="badge <?= $st === 'lunas' ? 'bg-success' : ($st === 'pending' ? 'bg-warning text-dark' : 'bg-danger') ?>">
              <?= esc($st) ?>
            </span>
          </td>
          <td><?= esc($t['tanggal_jatuh_tempo'] ?? '-') ?></td>
          <td><?= esc(substr($t['tanggal_bayar'] ?? '-', 0, 10)) ?></td>
          <td>
            <?php if ($t['status'] === 'pending'): ?>
            <button class="btn btn-xs btn-success py-0 px-2" style="font-size:.73rem"
                    onclick="openBayar(<?= (int)$t['id'] ?>, <?= (int)$t['tarif_bulanan'] ?>, <?= json_encode($t['lokasi_nama']) ?>)">
              <i class="bi bi-credit-card"></i> <?= lang('App.btn_pay') ?>
            </button>
            <?php endif ?>
          </td>
        </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Generate Modal -->
<div class="modal fade" id="genModal" tabindex="-1">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header py-2"><h6 class="modal-title"><?= lang('App.t_modal_title') ?></h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <form id="genForm">
        <div class="modal-body">
          <div id="genAlert"></div>
          <div class="mb-3">
            <label class="form-label"><?= lang('App.t_bulan') ?></label>
            <select name="bulan" class="form-select">
              <?php for ($m = 1; $m <= 12; $m++): ?>
                <option value="<?= $m ?>" <?= $m == date('n') ? 'selected' : '' ?>>
                  <?= date('F', mktime(0,0,0,$m,1)) ?>
                </option>
              <?php endfor ?>
            </select>
          </div>
          <div>
            <label class="form-label"><?= lang('App.t_tahun') ?></label>
            <input type="number" name="tahun" class="form-control" value="<?= date('Y') ?>" min="2020">
          </div>
        </div>
        <div class="modal-footer py-2">
          <button type="submit" class="btn btn-primary btn-sm w-100"><?= lang('App.btn_generate') ?></button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Bayar Modal -->
<div class="modal fade" id="bayarModal" tabindex="-1">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header py-2">
        <h6 class="modal-title"><i class="bi bi-shield-lock me-1 text-primary"></i><?= lang('App.t_pay_modal') ?></h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="bayarForm">
        <input type="hidden" id="bayarTagihanId" name="tagihan_id">
        <div class="modal-body">
          <div id="bayarAlert"></div>
          <p class="mb-2" style="font-size:.83rem"><?= lang('App.t_location_lbl') ?>: <strong id="bayarLokasi"></strong></p>
          <div class="mb-3">
            <label class="form-label"><?= lang('App.t_nominal_lbl') ?></label>
            <input type="number" name="nominal" id="bayarNominal" class="form-control" min="1" required>
            <small class="text-muted"><?= lang('App.t_enc_note') ?></small>
          </div>
          <div>
            <label class="form-label"><?= lang('App.t_method_lbl') ?></label>
            <div class="d-flex gap-2">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="metode" value="qris" id="mQris" checked>
                <label class="form-check-label" for="mQris">QRIS</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="metode" value="cash" id="mCash">
                <label class="form-check-label" for="mCash">Cash</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer py-2">
          <button type="submit" class="btn btn-success btn-sm w-100">
            <i class="bi bi-lock me-1"></i><?= lang('App.btn_encrypt_pay') ?>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('genForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  const res  = await fetch('/retribusi/tagihan/generate', { method:'POST', body: new FormData(this) });
  const json = await res.json();
  if (json.success) location.reload();
  else document.getElementById('genAlert').innerHTML = `<div class="alert alert-danger py-2">${json.message}</div>`;
});

function openBayar(id, tarif, lokasi) {
  document.getElementById('bayarTagihanId').value = id;
  document.getElementById('bayarNominal').value   = tarif;
  document.getElementById('bayarLokasi').textContent = lokasi;
  document.getElementById('bayarAlert').innerHTML = '';
  new bootstrap.Modal(document.getElementById('bayarModal')).show();
}

document.getElementById('bayarForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  const btn = this.querySelector('[type=submit]');
  btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span><?= lang('App.loading') ?>';

  const res  = await fetch('/retribusi/bayar', { method:'POST', body: new FormData(this) });
  const json = await res.json();
  if (json.success) {
    document.getElementById('bayarAlert').innerHTML =
      `<div class="alert alert-success py-2" style="font-size:.8rem">
        ✅ ${json.message}<br>TX: <code>${json.tx_ref}</code><br>Block #${json.block_number}
       </div>`;
    setTimeout(() => location.reload(), 2000);
  } else {
    document.getElementById('bayarAlert').innerHTML = `<div class="alert alert-danger py-2">${json.message}</div>`;
    btn.disabled = false; btn.innerHTML = '<i class="bi bi-lock me-1"></i><?= lang('App.btn_encrypt_pay') ?>';
  }
});
</script>
<?= $this->endSection() ?>
