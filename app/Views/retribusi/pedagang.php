<?= $this->extend('layout/main') ?>

<?= $this->section('head') ?>
<style>
.enc-badge { background:rgba(26,77,124,.08); color:#1a4d7c; font-size:.65rem; padding:1px 6px; border-radius:12px; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="d-flex align-items-center justify-content-between mb-3">
  <p class="text-muted mb-0" style="font-size:.83rem"><?= lang('App.p_subtitle') ?></p>
  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
    <i class="bi bi-plus-lg me-1"></i><?= lang('App.p_add') ?>
  </button>
</div>

<div class="stat-card">
  <div class="table-responsive">
    <table class="table table-hover table-sm mb-0" id="tblPedagang">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th><?= lang('App.p_col_name') ?> <span class="enc-badge">AES</span></th>
          <th><?= lang('App.p_col_nik') ?> <span class="enc-badge">AES</span></th>
          <th><?= lang('App.p_col_phone') ?> <span class="enc-badge">AES</span></th>
          <th><?= lang('App.p_col_location') ?></th>
          <th><?= lang('App.p_col_rate') ?></th>
          <th><?= lang('App.p_col_status') ?></th>
          <th><?= lang('App.p_col_joined') ?></th>
          <th><?= lang('App.p_col_action') ?></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($pedagang as $i => $p): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><?= esc($p['nama'] ?? '-') ?></td>
          <td><code style="font-size:.75rem"><?= esc($p['nik'] ?? '-') ?></code></td>
          <td><?= esc($p['no_hp'] ?? '-') ?></td>
          <td><?= esc($p['lokasi_nama']) ?></td>
          <td>Rp <?= number_format($p['tarif_bulanan'], 0, ',', '.') ?></td>
          <td>
            <span class="badge <?= $p['status'] === 'aktif' ? 'bg-success' : 'bg-secondary' ?>">
              <?= esc($p['status']) ?>
            </span>
          </td>
          <td><?= esc(substr($p['created_at'] ?? '-', 0, 10)) ?></td>
          <td>
            <button class="btn btn-xs btn-outline-danger py-0 px-2" style="font-size:.75rem"
                    onclick="deletePedagang(<?= $p['id'] ?>)">
              <i class="bi bi-trash"></i>
            </button>
          </td>
        </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title"><i class="bi bi-shield-lock me-2 text-primary"></i><?= lang('App.p_modal_title') ?> <small class="text-muted"><?= lang('App.p_modal_enc_note') ?></small></h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="addForm">
        <div class="modal-body">
          <div id="addAlert"></div>
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label"><?= lang('App.p_col_name') ?> <span class="enc-badge">AES-256</span></label>
              <input type="text" name="nama" class="form-control" placeholder="I Wayan ..." required>
            </div>
            <div class="col-md-6">
              <label class="form-label"><?= lang('App.p_col_nik') ?> (16 digit) <span class="enc-badge">AES-256</span></label>
              <input type="text" name="nik" class="form-control" maxlength="16" placeholder="5171..." required>
            </div>
            <div class="col-md-6">
              <label class="form-label"><?= lang('App.p_col_phone') ?> <span class="enc-badge">AES-256</span></label>
              <input type="text" name="no_hp" class="form-control" placeholder="08..." required>
            </div>
            <div class="col-12">
              <label class="form-label"><?= lang('App.p_col_location') ?></label>
              <input type="text" name="lokasi_nama" class="form-control" placeholder="Pasar Badung Blok A-01">
            </div>
            <div class="col-md-6">
              <label class="form-label">Latitude</label>
              <input type="text" name="lat" class="form-control" placeholder="-8.6524" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Longitude</label>
              <input type="text" name="lng" class="form-control" placeholder="115.2176" required>
            </div>
            <div class="col-12">
              <label class="form-label"><?= lang('App.p_rate_label') ?></label>
              <input type="number" name="tarif_bulanan" class="form-control" value="50000" min="0">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><?= lang('App.btn_cancel') ?></button>
          <button type="submit" class="btn btn-primary btn-sm" id="btnSave">
            <i class="bi bi-shield-lock me-1"></i><?= lang('App.p_save_btn') ?>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const _deleteConfirm = <?= json_encode(lang('App.p_delete_confirm')) ?>;

document.getElementById('addForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  const btn = document.getElementById('btnSave');
  btn.disabled = true;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span><?= lang('App.loading') ?>';

  const data = new FormData(this);
  try {
    const res  = await fetch('/retribusi/pedagang', { method:'POST', body: data });
    const json = await res.json();
    if (json.success) {
      location.reload();
    } else {
      const errs = json.errors ? Object.values(json.errors).join('<br>') : json.message;
      document.getElementById('addAlert').innerHTML = `<div class="alert alert-danger py-2" style="font-size:.83rem">${errs}</div>`;
    }
  } finally {
    btn.disabled = false;
    btn.innerHTML = '<i class="bi bi-shield-lock me-1"></i><?= lang('App.p_save_btn') ?>';
  }
});

async function deletePedagang(id) {
  if (!confirm(_deleteConfirm)) return;
  const res  = await fetch('/retribusi/pedagang/' + id, { method:'DELETE' });
  const json = await res.json();
  if (json.success) location.reload();
  else alert('Gagal menghapus.');
}
</script>
<?= $this->endSection() ?>
