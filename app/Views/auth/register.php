<!DOCTYPE html>
<html lang="<?= service('request')->getLocale() ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= lang('App.reg_title') ?> — Sistem Retribusi</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
body { background:linear-gradient(135deg,#1a4d7c,#071a30); min-height:100vh; display:flex; align-items:center; justify-content:center; }
.card { border-radius:16px; max-width:440px; width:100%; box-shadow:0 20px 60px rgba(0,0,0,.3); }
.form-control:focus { border-color:#1a4d7c; box-shadow:0 0 0 .2rem rgba(26,77,124,.15); }
.lang-bar a { font-size:.75rem; color:#94a3b8; text-decoration:none; padding:2px 6px; border-radius:4px; }
.lang-bar a.active, .lang-bar a:hover { background:#f1f5f9; color:#1a4d7c; font-weight:600; }
</style>
</head>
<body>
<?php $locale = service('request')->getLocale(); ?>

<div class="card p-4">
  <div class="d-flex justify-content-between align-items-start mb-3">
    <div>
      <h5 class="fw-semibold mb-1"><i class="bi bi-person-plus me-2 text-primary"></i><?= lang('App.reg_title') ?></h5>
      <p class="text-muted mb-0" style="font-size:.85rem"><?= lang('App.reg_subtitle') ?></p>
    </div>
    <div class="lang-bar d-flex gap-1 mt-1">
      <a href="<?= base_url('set-lang/id') ?>" class="<?= $locale==='id'?'active':'' ?>">ID</a>
      <span style="color:#cbd5e1">|</span>
      <a href="<?= base_url('set-lang/en') ?>" class="<?= $locale==='en'?'active':'' ?>">EN</a>
    </div>
  </div>

  <?php foreach (session()->getFlashdata('errors') ?? ($errors ?? []) as $e): ?>
    <div class="alert alert-danger py-2" style="font-size:.83rem"><?= esc($e) ?></div>
  <?php endforeach ?>

  <form action="<?= base_url('register') ?>" method="POST">
    <?= csrf_field() ?>
    <div class="mb-3">
      <label class="form-label fw-medium"><?= lang('App.reg_name') ?></label>
      <input type="text" name="nama" class="form-control" value="<?= set_value('nama') ?>" placeholder="I Wayan ..." required>
    </div>
    <div class="mb-3">
      <label class="form-label fw-medium"><?= lang('App.reg_email') ?></label>
      <input type="email" name="email" class="form-control" value="<?= set_value('email') ?>" placeholder="petugas@..." required>
    </div>
    <div class="mb-3">
      <label class="form-label fw-medium"><?= lang('App.reg_password') ?> <small class="text-muted"><?= lang('App.reg_pwd_hint') ?></small></label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-4">
      <label class="form-label fw-medium"><?= lang('App.reg_confirm') ?></label>
      <input type="password" name="password_confirm" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary w-100 fw-semibold">
      <i class="bi bi-person-check me-1"></i><?= lang('App.reg_btn') ?>
    </button>
  </form>

  <div class="text-center mt-3" style="font-size:.83rem;color:#94a3b8">
    <?= lang('App.reg_have_account') ?> <a href="<?= base_url('login') ?>"><?= lang('App.reg_login_link') ?></a>
  </div>
</div>
</body>
</html>
