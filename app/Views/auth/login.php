<!DOCTYPE html>
<html lang="<?= service('request')->getLocale() ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= lang('App.login_title') ?> — Sistem Retribusi Desa Adat Bali</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
body { background:linear-gradient(135deg,#1a4d7c 0%,#0d2d50 60%,#071a30 100%); min-height:100vh; display:flex; align-items:center; justify-content:center; }
.login-card { background:#fff; border-radius:16px; width:100%; max-width:420px; padding:2.5rem 2rem; box-shadow:0 20px 60px rgba(0,0,0,.3); }
.brand-icon { width:56px; height:56px; background:linear-gradient(135deg,#1a4d7c,#4ecdc4); border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:1.6rem; color:#fff; }
.badge-pill { font-size:.65rem; padding:2px 8px; border-radius:20px; font-weight:500; }
.badge-aes { background:#e0f7f5; color:#0d7a70; }
.badge-bc  { background:#fef3cd; color:#856404; }
.form-control:focus { border-color:#1a4d7c; box-shadow:0 0 0 .2rem rgba(26,77,124,.15); }
.btn-login { background:#1a4d7c; border:none; font-weight:600; letter-spacing:.03em; }
.btn-login:hover { background:#0d3a60; }
.lang-bar a { font-size:.75rem; color:#94a3b8; text-decoration:none; padding:2px 6px; border-radius:4px; }
.lang-bar a.active, .lang-bar a:hover { background:#f1f5f9; color:#1a4d7c; font-weight:600; }
</style>
</head>
<body>
<?php $locale = service('request')->getLocale(); ?>

<div class="login-card">
  <div class="d-flex align-items-center gap-3 mb-4">
    <div class="brand-icon"><i class="bi bi-shield-lock-fill"></i></div>
    <div>
      <div style="font-size:.65rem;color:#94a3b8;text-transform:uppercase;letter-spacing:.1em">Sistem Retribusi</div>
      <div style="font-size:1.05rem;font-weight:700;color:#1e293b">Desa Adat Bali</div>
      <div class="d-flex gap-1 mt-1">
        <span class="badge-pill badge-aes">AES-256</span>
        <span class="badge-pill badge-bc">Blockchain</span>
      </div>
    </div>
    <div class="ms-auto lang-bar d-flex gap-1">
      <a href="<?= base_url('set-lang/id') ?>" class="<?= $locale==='id'?'active':'' ?>">ID</a>
      <span style="color:#cbd5e1">|</span>
      <a href="<?= base_url('set-lang/en') ?>" class="<?= $locale==='en'?'active':'' ?>">EN</a>
    </div>
  </div>

  <h5 class="fw-semibold mb-1"><?= lang('App.login_title') ?></h5>
  <p class="text-muted mb-3" style="font-size:.85rem"><?= lang('App.login_subtitle') ?></p>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger py-2" style="font-size:.85rem"><?= esc($error) ?></div>
  <?php endif ?>
  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success py-2" style="font-size:.85rem"><?= esc(session()->getFlashdata('success')) ?></div>
  <?php endif ?>
  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger py-2" style="font-size:.83rem">
      <?php foreach ($errors as $e): ?><div><?= esc($e) ?></div><?php endforeach ?>
    </div>
  <?php endif ?>

  <form action="<?= base_url('login') ?>" method="POST">
    <?= csrf_field() ?>
    <div class="mb-3">
      <label class="form-label fw-medium" style="font-size:.88rem"><?= lang('App.login_email') ?></label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
        <input type="email" name="email" class="form-control" placeholder="admin@desaadat.id"
               value="<?= set_value('email') ?>" required autofocus>
      </div>
    </div>
    <div class="mb-4">
      <label class="form-label fw-medium" style="font-size:.88rem"><?= lang('App.login_password') ?></label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-lock"></i></span>
        <input type="password" name="password" id="pwdInput" class="form-control" placeholder="••••••••" required>
        <button class="btn btn-outline-secondary" type="button" onclick="togglePwd()"><i class="bi bi-eye" id="eyeIcon"></i></button>
      </div>
    </div>
    <button type="submit" class="btn btn-login btn-primary w-100 py-2">
      <i class="bi bi-box-arrow-in-right me-1"></i><?= lang('App.login_btn') ?>
    </button>
  </form>

  <div class="text-center mt-3" style="font-size:.83rem;color:#94a3b8">
    <?= lang('App.login_no_account') ?> <a href="<?= base_url('register') ?>" class="text-primary"><?= lang('App.login_register_link') ?></a>
  </div>

  <div class="mt-4 p-3 rounded" style="background:#f8fafc;font-size:.75rem;color:#64748b">
    <strong>Demo:</strong> admin@desaadat.id / password
  </div>
</div>

<script>
function togglePwd() {
  const inp = document.getElementById('pwdInput');
  const ico = document.getElementById('eyeIcon');
  if (inp.type === 'password') { inp.type = 'text'; ico.className = 'bi bi-eye-slash'; }
  else { inp.type = 'password'; ico.className = 'bi bi-eye'; }
}
</script>
</body>
</html>
