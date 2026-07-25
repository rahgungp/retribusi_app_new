<!DOCTYPE html>
<html lang="<?= service('request')->getLocale() ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($title ?? 'Sistem Retribusi') ?> — Desa Adat Bali</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
:root {
  --sidebar-w: 255px;
  --primary:   #1a4d7c;
  --accent:    #e8a838;
}
body { background:#f0f2f7; font-family:'Segoe UI',system-ui,sans-serif; }

/* Sidebar */
.sidebar {
  width:var(--sidebar-w); min-height:100vh; position:fixed; top:0; left:0;
  background:linear-gradient(180deg,#1a4d7c 0%,#0d2d50 100%);
  color:#fff; z-index:100; display:flex; flex-direction:column;
  box-shadow:4px 0 15px rgba(0,0,0,.15);
}
.sidebar .brand { padding:1.3rem 1.25rem .9rem; border-bottom:1px solid rgba(255,255,255,.1); }
.sidebar .brand .sys-label { font-size:.62rem; letter-spacing:.14em; color:rgba(255,255,255,.45); text-transform:uppercase; }
.sidebar .brand .sys-name  { font-size:.97rem; font-weight:700; color:#fff; margin:3px 0 0; }
.badge-pill { display:inline-block; font-size:.63rem; padding:2px 7px; border-radius:20px; font-weight:500; }
.badge-aes { background:rgba(78,205,196,.2); color:#4ecdc4; }
.badge-bc  { background:rgba(232,168,56,.2); color:#e8a838; }
.sidebar nav { flex:1; padding:.6rem .5rem; overflow-y:auto; }
.nav-section { font-size:.6rem; letter-spacing:.13em; color:rgba(255,255,255,.35); text-transform:uppercase; padding:.7rem .75rem .2rem; margin-top:.3rem; }
.sidebar .nav-link {
  color:rgba(255,255,255,.72); border-radius:8px; padding:.48rem .75rem;
  display:flex; align-items:center; gap:.6rem; font-size:.85rem;
  transition:background .15s,color .15s; margin-bottom:1px;
}
.sidebar .nav-link:hover, .sidebar .nav-link.active { background:rgba(255,255,255,.1); color:#fff; }
.sidebar .nav-link.active { background:rgba(232,168,56,.2); color:var(--accent); font-weight:500; }
.sidebar .nav-link i { font-size:1rem; width:18px; text-align:center; flex-shrink:0; }
.nav-security { color:rgba(78,205,196,.8) !important; }
.nav-security.active { background:rgba(78,205,196,.15) !important; color:#4ecdc4 !important; }
.sidebar-footer { padding:.65rem 1rem; font-size:.73rem; color:rgba(255,255,255,.35); border-top:1px solid rgba(255,255,255,.08); }

/* Language switcher */
.lang-switcher a {
  color:rgba(255,255,255,.45); font-size:.68rem; font-weight:600; text-decoration:none;
  padding:2px 6px; border-radius:4px; transition:background .15s,color .15s;
}
.lang-switcher a.active, .lang-switcher a:hover { background:rgba(255,255,255,.15); color:#fff; }
.lang-switcher span { color:rgba(255,255,255,.2); }

/* Main */
.main { margin-left:var(--sidebar-w); min-height:100vh; }
.topbar {
  background:#fff; border-bottom:1px solid #e2e8f0; padding:.7rem 1.5rem;
  display:flex; align-items:center; justify-content:space-between;
  position:sticky; top:0; z-index:50; box-shadow:0 1px 4px rgba(0,0,0,.06);
}
.topbar .page-title { font-size:.97rem; font-weight:600; color:#1e293b; margin:0; }
.content { padding:1.5rem; }

/* Cards */
.stat-card { background:#fff; border-radius:12px; padding:1.2rem 1.4rem; border:1px solid #e2e8f0; transition:box-shadow .2s; }
.stat-card:hover { box-shadow:0 4px 18px rgba(0,0,0,.08); }
.stat-icon { width:44px; height:44px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; }
.stat-label { font-size:.71rem; color:#64748b; text-transform:uppercase; letter-spacing:.08em; }
.stat-value { font-size:1.7rem; font-weight:700; line-height:1.2; color:#1e293b; }

/* Flash messages */
.flash-bar { margin:0 1.5rem; margin-top:.75rem; }
</style>
<?= $this->renderSection('head') ?>
</head>
<body>
<?php $locale = service('request')->getLocale(); ?>

<div class="sidebar">
  <div class="brand">
    <div class="sys-label">Sistem Retribusi</div>
    <div class="sys-name"><i class="bi bi-shield-lock-fill me-1" style="color:var(--accent)"></i>Desa Adat Bali</div>
    <div class="mt-2 d-flex gap-1">
      <span class="badge-pill badge-aes">AES-256</span>
      <span class="badge-pill badge-bc">Blockchain</span>
    </div>
  </div>

  <nav>
    <div class="nav-section"><?= lang('App.nav_main') ?></div>
    <a href="<?= base_url('dashboard') ?>" class="nav-link <?= uri_string() === 'dashboard' ? 'active' : '' ?>">
      <i class="bi bi-speedometer2"></i> <?= lang('App.nav_dashboard') ?>
    </a>

    <div class="nav-section"><?= lang('App.nav_retribusi') ?></div>
    <a href="<?= base_url('retribusi/pedagang') ?>" class="nav-link <?= str_contains(uri_string(), 'pedagang') ? 'active' : '' ?>">
      <i class="bi bi-people-fill"></i> <?= lang('App.nav_pedagang') ?>
    </a>
    <a href="<?= base_url('retribusi/tagihan') ?>" class="nav-link <?= str_contains(uri_string(), 'tagihan') ? 'active' : '' ?>">
      <i class="bi bi-receipt"></i> <?= lang('App.nav_tagihan') ?>
    </a>
    <a href="<?= base_url('retribusi/transaksi') ?>" class="nav-link <?= str_contains(uri_string(), 'transaksi') ? 'active' : '' ?>">
      <i class="bi bi-credit-card-2-front"></i> <?= lang('App.nav_transaksi') ?>
    </a>

    <div class="nav-section"><?= lang('App.nav_laporan_section') ?></div>
    <a href="<?= base_url('laporan') ?>" class="nav-link <?= uri_string() === 'laporan' ? 'active' : '' ?>">
      <i class="bi bi-graph-up-arrow"></i> <?= lang('App.nav_laporan') ?>
    </a>
    <a href="<?= base_url('blockchain') ?>" class="nav-link <?= uri_string() === 'blockchain' ? 'active' : '' ?>">
      <i class="bi bi-link-45deg"></i> <?= lang('App.nav_blockchain') ?>
    </a>

    <div class="nav-section"><?= lang('App.nav_security') ?></div>
    <a href="<?= base_url('analisis') ?>" class="nav-link nav-security <?= str_starts_with(uri_string(), 'analisis') ? 'active' : '' ?>">
      <i class="bi bi-shield-check"></i> <?= lang('App.nav_analisis') ?>
    </a>
  </nav>

  <div class="sidebar-footer">
    <div class="d-flex align-items-center justify-content-between mb-1">
      <div>
        <i class="bi bi-person-circle me-1"></i><?= esc(session()->get('nama') ?? 'User') ?>
        <span class="ms-1 opacity-75">(<?= esc(session()->get('role') ?? '') ?>)</span>
        <a href="<?= base_url('logout') ?>" class="text-danger ms-2" title="<?= lang('App.nav_logout') ?>"><i class="bi bi-box-arrow-right"></i></a>
      </div>
    </div>
    <div class="lang-switcher d-flex align-items-center gap-1">
      <i class="bi bi-translate me-1" style="font-size:.72rem"></i>
      <a href="<?= base_url('set-lang/id') ?>" class="<?= $locale === 'id' ? 'active' : '' ?>">ID</a>
      <span>|</span>
      <a href="<?= base_url('set-lang/en') ?>" class="<?= $locale === 'en' ? 'active' : '' ?>">EN</a>
    </div>
  </div>
</div>

<div class="main">
  <div class="topbar">
    <p class="page-title"><?= esc($title ?? '') ?></p>
    <div class="d-flex align-items-center gap-3" style="font-size:.8rem;color:#64748b">
      <?php if (!empty($subtitle)): ?>
        <span><?= esc($subtitle) ?></span>
      <?php endif ?>
      <span><i class="bi bi-clock me-1"></i><?= date('d M Y, H:i') ?></span>
    </div>
  </div>

  <?php if (session()->getFlashdata('error')): ?>
    <div class="flash-bar"><div class="alert alert-danger py-2 mb-0"><?= esc(session()->getFlashdata('error')) ?></div></div>
  <?php endif ?>
  <?php if (session()->getFlashdata('success')): ?>
    <div class="flash-bar"><div class="alert alert-success py-2 mb-0"><?= esc(session()->getFlashdata('success')) ?></div></div>
  <?php endif ?>

  <div class="content">
    <?= $this->renderSection('content') ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
