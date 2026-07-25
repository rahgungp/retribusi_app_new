<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title><?= esc($title) ?></title>
<style>
* { box-sizing:border-box; margin:0; padding:0; }
body { font-family:'Segoe UI',Arial,sans-serif; font-size:11pt; color:#1e293b; padding:20px; }
.header { text-align:center; margin-bottom:16px; padding-bottom:12px; border-bottom:2px solid #1a4d7c; }
.header h2 { font-size:14pt; color:#1a4d7c; margin-bottom:4px; }
.header p  { font-size:9pt; color:#64748b; }
.badges { display:flex; gap:6px; justify-content:center; margin-top:6px; }
.badge { font-size:8pt; padding:2px 8px; border-radius:12px; }
.badge-aes { background:#e0f7f5; color:#0d7a70; }
.badge-bc  { background:#fef3cd; color:#856404; }
table { width:100%; border-collapse:collapse; font-size:9.5pt; margin-bottom:16px; }
th { background:#1a4d7c; color:#fff; padding:6px 8px; text-align:left; font-size:9pt; }
td { padding:5px 8px; border-bottom:1px solid #e2e8f0; }
tr:nth-child(even) td { background:#f8fafc; }
.status-lunas    { color:#16a34a; font-weight:600; }
.status-pending  { color:#d97706; font-weight:600; }
.status-terlambat{ color:#dc2626; font-weight:600; }
.summary { display:flex; gap:20px; margin-bottom:16px; }
.sum-box { border:1px solid #e2e8f0; border-radius:8px; padding:8px 14px; min-width:120px; }
.sum-label { font-size:8pt; color:#64748b; text-transform:uppercase; }
.sum-value { font-size:13pt; font-weight:700; }
.footer { margin-top:16px; font-size:8pt; color:#94a3b8; border-top:1px solid #e2e8f0; padding-top:8px; display:flex; justify-content:space-between; }
@media print {
  body { padding:0; }
  .no-print { display:none; }
  @page { margin:1cm; }
}
</style>
</head>
<body>

<div class="header">
  <h2>Laporan Retribusi Desa Adat Bali</h2>
  <p>Periode: <?= sprintf('%02d', $bulan) ?> / <?= $tahun ?> &nbsp;|&nbsp; Digenerate: <?= date('d M Y H:i') ?></p>
  <div class="badges">
    <span class="badge badge-aes">Nominal AES-256 Terenkripsi</span>
    <span class="badge badge-bc">Blockchain Audit Trail</span>
  </div>
</div>

<?php
$lunas     = count(array_filter($rows, fn($r) => $r['status'] === 'lunas'));
$pending   = count(array_filter($rows, fn($r) => $r['status'] === 'pending'));
$totalNom  = array_sum(array_column(array_filter($rows, fn($r) => $r['status'] === 'lunas'), 'tarif_bulanan'));
?>
<div class="summary">
  <div class="sum-box">
    <div class="sum-label">Total Tagihan</div>
    <div class="sum-value"><?= count($rows) ?></div>
  </div>
  <div class="sum-box">
    <div class="sum-label">Lunas</div>
    <div class="sum-value" style="color:#16a34a"><?= $lunas ?></div>
  </div>
  <div class="sum-box">
    <div class="sum-label">Pending</div>
    <div class="sum-value" style="color:#d97706"><?= $pending ?></div>
  </div>
  <div class="sum-box">
    <div class="sum-label">Total Pendapatan</div>
    <div class="sum-value" style="font-size:11pt">Rp <?= number_format($totalNom, 0, ',', '.') ?></div>
  </div>
</div>

<table>
  <thead>
    <tr>
      <th>#</th>
      <th>Lokasi</th>
      <th>Tarif (Rp)</th>
      <th>Status</th>
      <th>Tanggal Bayar</th>
      <th>Metode</th>
      <th>TX Ref</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $i => $r): ?>
    <tr>
      <td><?= $i + 1 ?></td>
      <td><?= esc($r['lokasi_nama']) ?></td>
      <td>Rp <?= number_format($r['tarif_bulanan'], 0, ',', '.') ?></td>
      <td class="status-<?= esc($r['status']) ?>"><?= esc($r['status']) ?></td>
      <td><?= esc(substr($r['tanggal_bayar'] ?? '-', 0, 10)) ?></td>
      <td><?= esc($r['metode'] ? strtoupper($r['metode']) : '-') ?></td>
      <td style="font-size:8pt;font-family:monospace"><?= esc($r['tx_ref'] ?? '-') ?></td>
    </tr>
    <?php endforeach ?>
  </tbody>
</table>

<div class="footer">
  <span>Sistem Retribusi Desa Adat Bali — AES-256 + Blockchain</span>
  <span>Dicetak: <?= date('d M Y H:i:s') ?></span>
</div>

<div class="no-print" style="text-align:center;margin-top:20px">
  <button onclick="window.print()" style="padding:8px 24px;background:#1a4d7c;color:#fff;border:none;border-radius:6px;cursor:pointer;font-size:11pt">
    Cetak / Simpan PDF
  </button>
  <button onclick="window.close()" style="padding:8px 24px;background:#64748b;color:#fff;border:none;border-radius:6px;cursor:pointer;font-size:11pt;margin-left:8px">
    Tutup
  </button>
</div>

<script>
// Auto-trigger print after 500ms
setTimeout(() => window.print(), 500);
</script>
</body>
</html>
