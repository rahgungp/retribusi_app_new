<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex align-items-center gap-3 mb-3">
  <div class="stat-card d-flex align-items-center gap-3 flex-grow-1">
    <div class="stat-icon" style="background:<?= $chain['valid'] ? '#dcfce7' : '#fee2e2' ?>">
      <i class="bi bi-<?= $chain['valid'] ? 'shield-check' : 'shield-x' ?>" style="color:<?= $chain['valid'] ? '#16a34a' : '#dc2626' ?>"></i>
    </div>
    <div>
      <div class="stat-label"><?= lang('App.bc_integrity') ?></div>
      <div class="fw-bold <?= $chain['valid'] ? 'text-success' : 'text-danger' ?>">
        <?= $chain['valid'] ? lang('App.bc_valid') : lang('App.bc_broken') . $chain['broken_at_block'] ?>
      </div>
      <div style="font-size:.78rem;color:#64748b">
        <?= $chain['verified_blocks'] ?> / <?= $chain['total_blocks'] ?> <?= lang('App.bc_verified') ?>
      </div>
    </div>
  </div>
</div>

<div class="stat-card">
  <div class="table-responsive">
    <table class="table table-sm table-hover mb-0" style="font-size:.8rem">
      <thead class="table-light">
        <tr>
          <th><?= lang('App.bc_col_block') ?></th>
          <th><?= lang('App.bc_col_event') ?></th>
          <th><?= lang('App.bc_col_ref') ?></th>
          <th><?= lang('App.bc_col_data_hash') ?></th>
          <th><?= lang('App.bc_col_prev_hash') ?></th>
          <th><?= lang('App.bc_col_block_hash') ?></th>
          <th><?= lang('App.bc_col_ts') ?></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($blocks as $b): ?>
        <tr>
          <td><strong><?= $b['block_number'] ?></strong></td>
          <td>
            <?php $ev = $b['event_type'] ?>
            <span class="badge <?= str_starts_with($ev, 'PAYMENT') ? 'bg-success' : 'bg-primary' ?> bg-opacity-75">
              <?= esc($ev) ?>
            </span>
          </td>
          <td><code style="font-size:.7rem"><?= esc(substr($b['tx_ref'], 0, 25)) ?>…</code></td>
          <td><code style="font-size:.65rem"><?= substr($b['data_hash'], 0, 12) ?>…</code></td>
          <td><code style="font-size:.65rem"><?= substr($b['prev_hash'], 0, 12) ?>…</code></td>
          <td><code style="font-size:.65rem"><?= substr($b['block_hash'], 0, 12) ?>…</code></td>
          <td><?= esc(substr($b['timestamp'], 0, 16)) ?></td>
        </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
