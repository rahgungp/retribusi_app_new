# Sistem Retribusi Desa Adat Bali
## AES-256-CBC Encryption + SHA-256 Blockchain Audit Trail

> **Research Platform** — Bahan penelitian keamanan data berbasis enkripsi dan blockchain untuk publikasi Scopus

---

## Fitur Utama

| Fitur | Keterangan |
|---|---|
| Bootstrap 5 Admin Dashboard | Sidebar responsif, Chart.js, dark-blue theme |
| Login & Register | Bcrypt password, session regeneration, blockchain login log |
| CRUD Retribusi | Pedagang (AES-encrypted PII), Tagihan, Transaksi (QRIS/Cash) |
| AES-256-CBC Encryption | Enkripsi semua field PII sebelum INSERT ke database |
| Blockchain Audit Trail | SHA-256 chained blocks, verifikasi integritas rantai |
| AES Benchmark Otomatis | 5 ukuran payload × N iterasi, mean/std/P95/throughput |
| Data Leakage Assessment | Exposure ratio analysis (with/without AES) |
| Penetration Testing | SQLi, XSS, CSRF, Path Traversal — 8 payloads |
| OWASP Top 10 Checks | A01–A07:2021 automated session/header checks |
| Comparative Analysis | Without AES vs AES-256-CBC overhead table |
| Export PDF | Print-ready HTML dengan `window.print()` |
| Export Excel/CSV | UTF-8 BOM, Excel-compatible |
| API JSON | RESTful endpoints untuk chart data & laporan |
| Research Logging | Setiap scan disimpan ke `security_scan_results` |

---

## Struktur Proyek

```
retribusi_app/
├── app/
│   ├── Config/
│   │   ├── Routes.php          ← Semua route (public + auth-protected)
│   │   └── Filters.php         ← Register AuthFilter
│   ├── Controllers/
│   │   ├── Home.php            ← Redirect ke /login atau /dashboard
│   │   ├── Login.php           ← Auth (login, logout, register)
│   │   ├── Dashboard.php       ← Dashboard stats + Chart.js
│   │   ├── Retribusi.php       ← CRUD: Pedagang, Tagihan, Transaksi, Blockchain
│   │   ├── Analisis.php        ← Security evaluation (6 skenario)
│   │   ├── Api.php             ← RESTful JSON API
│   │   └── Laporan.php         ← Export CSV & PDF
│   ├── Models/
│   │   ├── UserModel.php
│   │   ├── PedagangModel.php
│   │   ├── TagihanModel.php
│   │   ├── TransaksiModel.php
│   │   ├── BlockchainLogModel.php
│   │   └── AesMetricModel.php
│   ├── Libraries/
│   │   ├── AESLibrary.php          ← AES-256-CBC encrypt/decrypt + benchmark
│   │   ├── BlockchainLibrary.php   ← SHA-256 blockchain append-only log
│   │   └── SecurityAnalyzer.php    ← 6 security scenarios for Scopus research
│   ├── Filters/
│   │   └── AuthFilter.php      ← Session auth + security headers
│   └── Views/
│       ├── layout/main.php     ← Bootstrap 5 sidebar layout
│       ├── auth/login.php
│       ├── auth/register.php
│       ├── dashboard/index.php ← Chart.js bar + doughnut
│       ├── retribusi/
│       │   ├── pedagang.php    ← CRUD dengan AES badge
│       │   ├── tagihan.php     ← Generate + bayar
│       │   ├── transaksi.php   ← List + blockchain verify
│       │   └── blockchain.php  ← Audit trail + chain integrity
│       ├── analisis/index.php  ← 5-tab security dashboard
│       └── laporan/
│           ├── index.php       ← Chart + export buttons
│           └── print.php       ← Print-ready PDF view
├── database/
│   └── retribusi_desa_adat.sql ← Schema lengkap + seed data
└── .env                        ← Konfigurasi database & AES key
```

---

## Cara Menjalankan

### 1. Prasyarat

| Kebutuhan | Versi Minimum |
|---|---|
| PHP | 8.2+ |
| MySQL / MariaDB | 8.0+ / 10.6+ |
| Composer | 2.x |
| Web server | Apache/Nginx atau `php spark serve` |

Pastikan ekstensi PHP aktif:

```bash
php -m | grep -E "openssl|mbstring|mysqlnd"
```

---

### 2. Install Dependensi

```bash
cd /path/to/retribusi_app
composer install
```

---

### 3. Konfigurasi `.env`

File `.env` sudah tersedia. Sesuaikan jika perlu:

```env
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = retribusi_desa_adat
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi

# WAJIB: Minimal 32 karakter unik
APP_AES_KEY = 12345678901234567890123456789012
```

**Untuk produksi**, generate kunci acak:
```bash
php -r "echo bin2hex(random_bytes(16)) . PHP_EOL;"
```
4f280384512a555d64a7c7283a472f05 hasilnya
---

### 4. Import Database

```bash
mysql -u root -p < database/retribusi_desa_adat.sql
```

Atau via phpMyAdmin: import `database/retribusi_desa_adat.sql`.

---

### 5. Jalankan Server

```bash
php spark serve
```

Akses: **http://localhost:8080**

---

### 6. Login Pertama

| Email | Password | Role |
|---|---|---|
| admin@desaadat.id | password | Admin |
| petugas@desaadat.id | password | Petugas |

> Untuk akun baru dengan nama terenkripsi benar, gunakan halaman **Register** (`/register`).

---

## Alur Penggunaan

### A. CRUD Retribusi

1. **Tambah Pedagang** → `/retribusi/pedagang`
   - Isi nama, NIK (16 digit), nomor HP
   - Data otomatis dienkripsi AES-256-CBC sebelum tersimpan
   - Badge `AES` ditampilkan di setiap kolom sensitif

2. **Generate Tagihan** → `/retribusi/tagihan`
   - Pilih bulan dan tahun, klik "Generate Tagihan"
   - Sistem auto-create tagihan untuk semua pedagang aktif

3. **Proses Pembayaran** → klik tombol "Bayar" di tagihan pending
   - Pilih metode: QRIS atau Cash
   - Nominal dienkripsi, transaksi dicatat ke Blockchain

4. **Verifikasi Transaksi** → `/retribusi/transaksi`
   - Klik ikon blockchain untuk verifikasi setiap TX

### B. Analisis Keamanan (Scopus Research)

Akses: `/analisis`

| Tab | Skenario | Metrik yang Dihasilkan |
|---|---|---|
| **AES Benchmark** | Scenario 1 | mean, std, P95, throughput MB/s per payload size |
| **Data Leakage** | Scenario 2 | Exposure ratio: 100% (tanpa AES) vs 0% (dengan AES) |
| **Comparative** | Scenario 3 | Overhead ms, security posture delta |
| **OWASP Checks** | Scenario 4 | Security score 0–100%, A01–A07:2021 |
| **Injection Tests** | Scenario 5 | 8 payloads: SQLi, XSS, CSRF, Path Traversal |

Klik **"Run Full Suite"** untuk menjalankan semua skenario sekaligus.  
Hasil tersimpan otomatis di tabel `security_scan_results`.

### C. Laporan & Export

1. Buka `/laporan`
2. Pilih bulan dan tahun, klik ikon cari
3. **Export Excel/CSV** → file `.csv` siap dibuka Excel (UTF-8 BOM)
4. **Export PDF** → halaman print terbuka, klik "Cetak / Simpan PDF"

---

## API Endpoints

Semua endpoint butuh session login aktif.

| Method | URL | Deskripsi |
|---|---|---|
| GET | `/api/dashboard/pendapatan` | Pendapatan 6 bulan terakhir |
| GET | `/api/dashboard/metode` | Split QRIS vs Cash |
| GET | `/api/pedagang` | Daftar pedagang (nama didekripsi) |
| GET | `/api/tagihan` | Tagihan pending |
| GET | `/api/blockchain/verify/{txRef}` | Verifikasi satu transaksi |
| GET | `/api/blockchain/chain` | Verifikasi seluruh rantai |
| GET | `/api/laporan?bulan=&tahun=` | Data laporan JSON |
| GET | `/api/aes-metrics` | Metrik AES 24 jam terakhir |
| GET | `/analisis/benchmark?iterations=N` | AES benchmark JSON |
| GET | `/analisis/leakage` | Leakage assessment JSON |
| GET | `/analisis/session` | OWASP checks JSON |
| GET | `/analisis/injection` | Injection test JSON |
| GET | `/analisis/compare?iterations=N` | Comparative analysis JSON |
| POST | `/analisis/run` | Full report JSON (timeout 3 menit) |
| GET | `/analisis/history` | Scan history dari DB |

---

## Arsitektur Keamanan

### AES-256-CBC Encryption

```
Plaintext (nama, NIK, no_hp, nominal)
    ↓ random_bytes(16) → IV
    ↓ openssl_encrypt(plaintext, 'AES-256-CBC', SHA256(APP_AES_KEY), RAW, IV)
    ↓ base64_encode(IV + ciphertext)
    → Disimpan di database sebagai TEXT
```

- Field yang dienkripsi: `nama_terenkripsi`, `nik_terenkripsi`, `no_hp_terenkripsi`, `nominal_terenkripsi`
- IV unik per operasi (random)
- Key: 32 byte dari SHA-256(APP_AES_KEY)

### SHA-256 Blockchain

```
Block N:
  payload   = JSON({tx_ref, event_type, data_hash, encrypted_hash, timestamp, prev_hash_N-1})
  block_hash = SHA-256(payload)
  Genesis:   prev_hash = "0000...0000" (64 zeros)
```

- Append-only: tidak pernah UPDATE/DELETE pada `blockchain_log`
- Chain verification: recompute dari genesis ke tip
- Event types: `LOGIN`, `PAYMENT_QRIS`, `PAYMENT_CASH`, `PEDAGANG_ADDED`

### Security Headers (AuthFilter)

```
X-Content-Type-Options: nosniff
X-Frame-Options: SAMEORIGIN
X-XSS-Protection: 1; mode=block
Referrer-Policy: strict-origin-when-cross-origin
Permissions-Policy: geolocation=(), camera=(), microphone=()
```

---

## Skema Database

| Tabel | Tujuan | Field Terenkripsi |
|---|---|---|
| `users` | Akun admin/petugas | `nama_terenkripsi` |
| `pedagang` | Data PKL/pedagang | `nama`, `nik`, `no_hp` (suffix `_terenkripsi`) |
| `tagihan` | Tagihan bulanan | — |
| `transaksi` | Pembayaran | `nominal_terenkripsi` |
| `blockchain_log` | Audit trail immutable | — (SHA-256 hash) |
| `aes_metrics` | Performa AES longitudinal | — |
| `security_scan_results` | Hasil scan penelitian | — |

---

## Untuk Penelitian Scopus

### Variabel Penelitian (TAM/UTAUT)

| Variabel | Indikator | Sumber Data |
|---|---|---|
| Performance Expectancy | AES encrypt mean ms, throughput MB/s | `aes_metrics` table |
| Effort Expectancy | Overhead % vs baseline | `/analisis/benchmark` |
| Security Assurance | Exposure ratio = 0% | `/analisis/leakage` |
| Trustworthiness | Blockchain chain validity | `/api/blockchain/chain` |
| Behavioral Intention | OWASP score ≥ 80% | `/analisis/session` |

### Referensi OWASP 2021

| Skenario | OWASP Reference |
|---|---|
| Enkripsi data sensitif | A02:2021 – Cryptographic Failures |
| SQL Injection resistance | A03:2021 – Injection |
| Session security | A07:2021 – Identification & Authentication Failures |
| Security Misconfiguration | A05:2021 – Security Misconfiguration |
| Broken Access Control | A01:2021 – Broken Access Control |

---

## Opsional: PDF Programatik dengan DOMPDF

```bash
composer require dompdf/dompdf
```

Di `Laporan::exportPdf()` tambahkan:

```php
$html    = view('laporan/print', $data);
$dompdf  = new \Dompdf\Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("laporan-{$tahun}-{$bulan}.pdf");
exit;
```

---

## Troubleshooting

| Masalah | Solusi |
|---|---|
| `APP_AES_KEY must be at least 32 characters` | Set `APP_AES_KEY` minimal 32 karakter di `.env` |
| 404 semua route | Aktifkan `mod_rewrite` Apache atau gunakan `php spark serve` |
| Database connection error | Periksa kredensial `.env`, pastikan MySQL berjalan |
| `forcehttps` redirect loop | Hapus/comment `'forcehttps'` dari `$required` di `Filters.php` |
| Benchmark timeout | Kurangi iterasi (pilih 20 instead of 100) |
| CSRF token mismatch | Uncomment `'csrf'` di `$globals` dalam `Filters.php` jika ingin aktifkan CSRF global |

---

## Teknologi

- **Framework**: CodeIgniter 4.7 (PHP 8.2+)
- **Database**: MySQL 8.0+
- **Enkripsi**: AES-256-CBC via PHP `openssl_encrypt`
- **Hashing**: SHA-256 via PHP `hash()`
- **UI**: Bootstrap 5.3 + Bootstrap Icons 1.11
- **Charts**: Chart.js 4.4
- **Password**: bcrypt via `password_hash()`

---

*MIT License — Bebas digunakan untuk keperluan penelitian akademik.*
