# SISTEM MANAJEMEN RETRIBUSI DESA ADAT BALI BERBASIS AES-256-CBC DAN BLOCKCHAIN AUDIT TRAIL (MLSF-ISEF)

Sistem informasi manajemen retribusi pasar tradisional di lingkungan Desa Adat Bali dengan perlindungan data pribadi pedagang menggunakan enkripsi AES-256-CBC dan jejak audit berbasis blockchain SHA-256, dirancang sebagai platform penelitian keamanan terintegrasi (MLSF-ISEF).

---

# 1. Latar Belakang Sistem

- **Tujuan:** Mengelola data pedagang, tagihan bulanan, dan transaksi pembayaran retribusi pasar tradisional Desa Adat Bali secara digital, aman, dan teraudit.
- **Masalah yang diselesaikan:**
  - Data PII pedagang (NIK, nama, nomor HP) tersimpan sebagai *plaintext* di database, rentan bocor saat terjadi *database breach*.
  - Tidak ada jejak audit yang tahan-ubah (*tamper-evident*) pada setiap transaksi pembayaran.
  - Tidak ada kerangka evaluasi keamanan terukur untuk keperluan penelitian ilmiah.
- **Target pengguna:**
  - Admin Desa Adat (manajemen penuh)
  - Petugas Lapangan (input data, pencatatan pembayaran)
- **Manfaat sistem:**
  - Seluruh PII pedagang terenkripsi AES-256-CBC *at rest*.
  - Setiap transaksi dan aktivitas login dicatat di blockchain lokal (append-only, SHA-256).
  - Menyediakan 6 skenario pengujian keamanan terukur (T1–T6) untuk publikasi Scopus.
- **Ruang lingkup:**
  - Manajemen pedagang, tagihan, transaksi, laporan, dan audit trail.
  - Evaluasi keamanan otomatis (OWASP Top 10, AES benchmark, blockchain integrity).
  - Tidak mencakup payment gateway eksternal atau notifikasi real-time.

---

# 2. Arsitektur Sistem

## Komponen Utama

| Layer | Teknologi |
|---|---|
| **Framework** | CodeIgniter 4.7 (PHP 8.2+) |
| **Bahasa** | PHP 8.2, JavaScript (ES6) |
| **Database** | MySQL 8.0 (utf8mb4) |
| **Enkripsi** | OpenSSL AES-256-CBC |
| **Hashing** | SHA-256 (blockchain), bcrypt (password) |
| **Frontend** | Bootstrap 5.3.3 + Chart.js 4.4 + Bootstrap Icons 1.11.3 |
| **Session** | CodeIgniter File-based Session |
| **Cache** | CodeIgniter Page Cache (opsional) |
| **Authentication** | Session-based + bcrypt |
| **Authorization** | RBAC via AuthFilter (Admin/Petugas) |
| **Security Headers** | X-Content-Type-Options, X-Frame-Options, X-XSS-Protection, Referrer-Policy, Permissions-Policy |
| **CSRF** | Cookie-based CSRF (CodeIgniter Security) |
| **Middleware** | AuthFilter, LocaleFilter |
| **Storage** | Filesystem (writable/uploads, writable/session, writable/logs) |
| **Template Engine** | PHP Native View |
| **CLI** | CodeIgniter Spark |
| **Testing** | PHPUnit 10.5.16 |
| **i18n** | CodeIgniter Language (id/en) |

## Diagram Arsitektur

```mermaid
graph TB
    subgraph Client["Client Browser"]
        B[Bootstrap 5 UI]
        JS[Chart.js / AJAX]
    end

    subgraph Web["Web Server (Herd/Nginx)"]
        EP[public/index.php - Entry Point]
    end

    subgraph CI4["CodeIgniter 4.7 Application"]
        direction TB
        RF[Router / RouteCollection]
        MF[Middleware: AuthFilter / LocaleFilter]
        BC[BaseController - AES + Blockchain]
        C1[Login Controller]
        C2[Dashboard Controller]
        C3[Retribusi Controller]
        C4[Laporan Controller]
        C5[Api Controller]
        C6[Analisis Controller]
        LIB1[AESLibrary - AES-256-CBC]
        LIB2[BlockchainLibrary - SHA-256]
        LIB3[SecurityAnalyzer - T1-T6]
    end

    subgraph Models["Model Layer"]
        M1[UserModel]
        M2[PedagangModel]
        M3[TagihanModel]
        M4[TransaksiModel]
        M5[BlockchainLogModel]
        M6[SecurityEventModel]
        M7[AesMetricModel]
    end

    subgraph DB["MySQL 8.0 Database - retribusi_desa_adat"]
        T1[(users)]
        T2[(pedagang - encrypted PII)]
        T3[(tagihan)]
        T4[(transaksi - encrypted nominal)]
        T5[(blockchain_log - append-only)]
        T6[(security_events - audit log)]
        T7[(aes_metrics - performance)]
        T8[(security_scan_results - research)]
    end

    Client -->|HTTP Request| Web
    Web --> RF
    RF --> MF
    MF -->|Auth OK| BC
    BC --> C1 & C2 & C3 & C4 & C5 & C6
    BC --> LIB1 & LIB2
    C6 --> LIB3
    C1 & C2 & C3 & C4 & C5 --> Models
    LIB1 -->|logMetric| T7
    LIB2 -->|addBlock| T5
    LIB3 -->|saveResult| T8
    MF -->|logDenied| T6
    Models --> DB
```

---

# 3. Struktur Folder

```
retribusi-app-new/
├── app/
│   ├── Config/          # Konfigurasi framework: Routes, Filters, Database, Security, App, Session, dll.
│   ├── Controllers/     # Logika bisnis per modul (Login, Dashboard, Retribusi, Laporan, Api, Analisis)
│   ├── Models/          # Representasi tabel database + query
│   ├── Libraries/       # Pustaka kustom: AESLibrary, BlockchainLibrary, SecurityAnalyzer
│   ├── Filters/         # Middleware: AuthFilter (auth+RBAC+security headers), LocaleFilter
│   ├── Views/           # Template HTML (layout/main.php + sub-views per modul)
│   ├── Language/        # Terjemahan UI: id/ (Indonesia), en/ (Inggris)
│   ├── Database/
│   │   ├── Migrations/  # Skema tabel via migration (security_events)
│   │   └── Seeds/       # Data awal: PedagangSeeder (500 records terenkripsi)
│   ├── Helpers/         # Helper kustom (kosong, menggunakan bawaan CI4)
│   └── ThirdParty/      # Library pihak ketiga lokal (kosong)
├── database/
│   └── retribusi_desa_adat.sql  # Skema lengkap + data seed MySQL
├── public/
│   ├── index.php        # Entry point tunggal aplikasi
│   ├── favicon.ico
│   └── robots.txt
├── tests/
│   ├── unit/            # Unit test (HealthTest)
│   ├── database/        # Database integration test
│   └── session/         # Session test
├── writable/
│   ├── logs/            # Log aplikasi CodeIgniter
│   ├── session/         # File session pengguna
│   ├── uploads/         # File upload (belum digunakan)
│   └── debugbar/        # Debug toolbar cache
├── vendor/              # Dependency Composer (CodeIgniter framework + tools)
├── .env                 # Variabel lingkungan (DB credentials, AES key)
├── composer.json        # Definisi dependency PHP
├── phpunit.dist.xml     # Konfigurasi PHPUnit
├── spark               # CLI CodeIgniter
└── security_dashboard.jsx  # Komponen React (referensi frontend alternatif)
```

### Fungsi Folder Utama

| Folder | Fungsi |
|---|---|
| `app/Config/` | Konfigurasi seluruh aspek framework: routing, database, session, CSRF, filter, logging, cache |
| `app/Controllers/` | Menerima request HTTP, memanggil model dan library, mengembalikan view atau JSON |
| `app/Models/` | Abstraksi tabel database dengan CodeIgniter Model (CRUD + query) |
| `app/Libraries/` | Logika kriptografi (AES, blockchain SHA-256) dan evaluasi keamanan (SecurityAnalyzer) |
| `app/Filters/` | Middleware yang berjalan sebelum/sesudah controller: autentikasi, otorisasi, security headers |
| `app/Views/` | Template HTML menggunakan PHP native, layout Bootstrap 5 |
| `app/Database/` | Migrasi skema dan seeder data awal |
| `database/` | File SQL lengkap untuk import manual |
| `public/` | Web root — hanya berisi entry point, aset statis |
| `writable/` | Direktori tulis: log, session, upload (di luar web root) |

---

# 4. Dependency

## PHP / Composer

| Package | Versi | Fungsi |
|---|---|---|
| `codeigniter4/framework` | ^4.7 | Framework MVC utama, routing, ORM, session, filter, validation, CLI |
| `php` | ^8.2 | Runtime PHP dengan dukungan `hrtime()`, named arguments, fibers |
| `fakerphp/faker` | ^1.9 | Generate data dummy realistis untuk seeder (dev) |
| `mikey179/vfsstream` | ^1.6 | Virtual filesystem untuk unit testing (dev) |
| `phpunit/phpunit` | ^10.5.16 | Framework unit testing (dev) |

## Frontend (CDN)

| Library | Versi | Fungsi |
|---|---|---|
| Bootstrap | 5.3.3 | CSS framework responsive, komponen UI (sidebar, card, modal, badge) |
| Bootstrap Icons | 1.11.3 | Icon font untuk navigasi dan tombol aksi |
| Chart.js | 4.4 | Visualisasi data: bar chart pendapatan bulanan, doughnut chart metode pembayaran |

## PHP Native / OpenSSL

| Fungsi | Keterangan |
|---|---|
| `openssl_encrypt()` / `openssl_decrypt()` | AES-256-CBC enkripsi/dekripsi PII |
| `random_bytes()` | Generate IV 16-byte acak per operasi enkripsi |
| `hash('sha256', ...)` | Hashing blockchain dan derivasi kunci AES |
| `password_hash()` / `password_verify()` | bcrypt password hashing (PASSWORD_BCRYPT) |
| `hrtime(true)` | Nanosecond-precision timing untuk benchmark penelitian |

---

# 5. Database

## Tabel dan Relasi

| Tabel | Primary Key | Foreign Key | Fungsi |
|---|---|---|---|
| `users` | `id` | — | Data akun login (nama, email, password bcrypt, role) |
| `pedagang` | `id` | — | Data pedagang (PII terenkripsi AES, lokasi GPS, tarif) |
| `tagihan` | `id` | `pedagang_id → pedagang.id` | Tagihan bulanan per pedagang (status, jatuh tempo) |
| `transaksi` | `id` | `tagihan_id → tagihan.id` | Rekaman pembayaran (nominal terenkripsi, metode, tx_ref) |
| `blockchain_log` | `id` | — | Rantai audit trail (append-only, SHA-256) |
| `security_events` | `id` | — | Log keputusan keamanan Algorithm 1 (REJECTED/DENIED/ALERT) |
| `aes_metrics` | `id` | — | Metrik performa AES per operasi (benchmark longitudinal) |
| `security_scan_results` | `id` | — | Hasil skenario evaluasi T1–T6 untuk data penelitian |

## Constraint Penting

- `tagihan`: UNIQUE KEY `(pedagang_id, bulan, tahun)` — satu tagihan per pedagang per bulan
- `transaksi`: UNIQUE `tx_ref` — referensi transaksi unik
- `blockchain_log`: UNIQUE `block_number`, UNIQUE `block_hash` — integritas rantai
- Semua tabel: `ENGINE=InnoDB`, `CHARSET=utf8mb4`, `COLLATE=utf8mb4_unicode_ci`

## ER Diagram

```mermaid
erDiagram
    users {
        int id PK
        text nama_terenkripsi
        varchar email UK
        varchar password
        enum role
        datetime created_at
    }

    pedagang {
        int id PK
        text nama_terenkripsi
        text nik_terenkripsi
        text no_hp_terenkripsi
        varchar lokasi_nama
        decimal lat
        decimal lng
        int tarif_bulanan
        enum status
        datetime created_at
    }

    tagihan {
        int id PK
        int pedagang_id FK
        tinyint bulan
        smallint tahun
        enum status
        date tanggal_jatuh_tempo
        datetime tanggal_bayar
    }

    transaksi {
        int id PK
        int tagihan_id FK
        varchar tx_ref UK
        enum metode
        text nominal_terenkripsi
        enum status
        datetime created_at
    }

    blockchain_log {
        int id PK
        int block_number UK
        varchar tx_ref
        varchar event_type
        char data_hash
        char encrypted_hash
        char prev_hash
        char block_hash UK
        datetime timestamp
    }

    security_events {
        int id PK
        varchar event_type
        enum decision
        enum severity
        text description
        json context_json
        int user_id
        varchar ip_address
        varchar request_path
        datetime created_at
    }

    aes_metrics {
        bigint id PK
        enum operation
        int payload_size_bytes
        decimal duration_ms
        varchar cipher
        varchar environment
        datetime created_at
    }

    security_scan_results {
        int id PK
        varchar scan_type
        varchar scenario
        json result_json
        decimal score
        datetime scanned_at
    }

    pedagang ||--o{ tagihan : "memiliki"
    tagihan ||--o| transaksi : "dibayar dengan"
```

---

# 6. Flow Program

```mermaid
flowchart TD
    A[User membuka browser] --> B{Sudah login?}
    B -- Tidak --> C[Halaman Login /login]
    B -- Ya --> D[Dashboard /dashboard]
    C --> E[Input email + password]
    E --> F{Validasi input}
    F -- Gagal --> G[Log INPUT_VALIDATION_FAILED\nRedirect back]
    F -- OK --> H{Cek email + bcrypt}
    H -- Gagal --> I[Log LOGIN_FAILED\nFlash error]
    H -- OK --> J[session regenerate\nSet session user]
    J --> K[Blockchain addBlock LOGIN]
    K --> D
    D --> L{Pilih Menu}
    L --> M[Retribusi: Pedagang/Tagihan/Transaksi]
    L --> N[Laporan: Export CSV/PDF]
    L --> O[Blockchain: Audit Trail]
    L --> P[Analisis: T1-T6 Security]
    M --> Q[CRUD + AES encrypt/decrypt]
    Q --> R[Simpan ke Database]
    R --> S[addBlock ke blockchain_log]
    N --> T[Query data + format output]
    O --> U[verifyChain SHA-256]
    P --> V[SecurityAnalyzer 6 Skenario]
    L --> W[Logout /logout]
    W --> X[session destroy]
    X --> C
```

---

# 7. Flow Setiap Menu

## 7.1 Login

- **Tujuan:** Autentikasi pengguna
- **Input:** email, password
- **Proses:** Validasi form → cek user di DB → `password_verify()` → `session()->regenerate(true)` → `blockchain->addBlock(LOGIN)`
- **Output:** Session aktif, redirect ke `/dashboard`
- **Validasi:** `required|valid_email`, `required|min_length[6]`
- **Database:** `users`
- **Controller:** `Login::postLogin()`
- **Security:** bcrypt verify, session regenerate on login, log `LOGIN_FAILED` ke `security_events`

## 7.2 Register

- **Tujuan:** Membuat akun Petugas baru
- **Input:** nama, email, password, password_confirm
- **Proses:** Validasi → AES encrypt nama → `password_hash(bcrypt)` → insert `users`
- **Output:** Akun baru, redirect login
- **Validasi:** `is_unique[users.email]`, `matches[password]`, `min_length[8]`
- **Database:** `users`
- **Controller:** `Login::postRegister()`

## 7.3 Dashboard

- **Tujuan:** Ringkasan statistik sistem
- **Proses:** Count pedagang, tagihan (lunas/pending), transaksi sukses, `blockchain->verifyChain()`
- **Output:** 4 stat cards, bar chart pendapatan 6 bulan, doughnut chart metode, tabel 5 transaksi terakhir
- **Database:** `pedagang`, `tagihan`, `transaksi`, `blockchain_log`
- **Controller:** `Dashboard::index()`
- **API:** `/api/dashboard/pendapatan`, `/api/dashboard/metode`, `/api/dashboard/tagihan-status`

## 7.4 Data Pedagang

- **Tujuan:** CRUD data pedagang
- **Input:** nama, NIK (16 digit), no_hp, lokasi, lat, lng, tarif
- **Proses:** Validasi → AES encrypt (nama, NIK, no_hp) → insert/update/delete `pedagang` → `addBlock(PEDAGANG_ADDED)`
- **Output:** JSON `{success, message}`, daftar pedagang (terdekrip saat tampil)
- **Validasi:** `required`, `exact_length[16]` untuk NIK, `decimal` untuk koordinat
- **Database:** `pedagang`
- **Controller:** `Retribusi::pedagang()`, `storePedagang()`, `updatePedagang()`, `deletePedagang()`
- **Security:** Input validation log, PII selalu terenkripsi di DB

## 7.5 Tagihan Bulanan

- **Tujuan:** Generate dan pantau tagihan per pedagang per bulan
- **Input:** bulan (1–12), tahun (≥2020)
- **Proses:** Ambil semua pedagang aktif → cek duplikat (uq_tagihan) → bulk insert tagihan baru
- **Output:** JSON `{success, created, message}`
- **Validasi:** Range bulan/tahun, duplikat dicegah UNIQUE KEY
- **Database:** `pedagang`, `tagihan`
- **Controller:** `Retribusi::tagihan()`, `generateTagihan()`

## 7.6 Transaksi Pembayaran

- **Tujuan:** Proses pembayaran tagihan
- **Input:** tagihan_id, metode (qris/cash), nominal
- **Proses:** Validasi → cek tagihan exists & belum lunas → generate `tx_ref` → AES encrypt nominal → insert `transaksi` → update `tagihan` jadi lunas → `addBlock(PAYMENT_QRIS/CASH)`
- **Output:** JSON `{success, tx_ref, block_number, block_hash, latency_ms}`
- **Validasi:** `in_array(metode)`, `nominal > 0`, cek status tagihan
- **Database:** `tagihan`, `transaksi`, `blockchain_log`
- **Controller:** `Retribusi::bayar()`
- **Security:** Log `INVALID_TRANSACTION_STATE` jika tagihan sudah lunas

## 7.7 Blockchain Audit Trail

- **Tujuan:** Tampilkan dan verifikasi rantai audit
- **Proses:** `getRecentBlocks(100)` + `verifyChain()` → tampilkan badge Valid/Rusak
- **Output:** Tabel 100 blok terakhir, status integritas rantai
- **Database:** `blockchain_log`
- **Controller:** `Retribusi::blockchain()`

## 7.8 Laporan

- **Tujuan:** Export laporan pendapatan bulanan
- **Input:** bulan, tahun (query param)
- **Proses:** JOIN `tagihan + pedagang + transaksi` → format CSV atau HTML print
- **Output:** File `.csv` (UTF-8 BOM) atau halaman print PDF (window.print())
- **Database:** `tagihan`, `pedagang`, `transaksi`
- **Controller:** `Laporan::exportCsv()`, `exportPdf()`

## 7.9 Analisis Keamanan (T1–T6)

- **Tujuan:** Platform evaluasi keamanan terukur untuk penelitian Scopus
- **Proses:** 6 skenario dieksekusi via `SecurityAnalyzer`
- **Output:** JSON hasil statistik (mean, median, std, P95, throughput, Cohen's d)
- **Database:** `aes_metrics`, `security_scan_results`, `security_events`, `blockchain_log`
- **Controller:** `Analisis`
- **Library:** `SecurityAnalyzer`

---

# 8. Flow Setiap Controller

## BaseController

- **Fungsi:** Abstract parent semua controller
- **Dependency:** `AESLibrary`, `BlockchainLibrary`, `SecurityEventModel`
- **Method utama:**
  - `initController()` — inisialisasi AES + Blockchain
  - `json(array, status)` — respons JSON standar
  - `decryptPedagang(row)` — dekripsi kolom PII pedagang
  - `decryptNominal(row)` — dekripsi kolom nominal transaksi
  - `logSecurityEvent()` — catat keputusan Algorithm 1 ke `security_events`

## Login Controller

- **Fungsi:** Autentikasi, registrasi, logout
- **Flow:** `index()` → cek session → `postLogin()` → validate → `password_verify` → `session()->regenerate(true)` → blockchain log
- **Return:** Redirect atau view
- **Dependency:** `UserModel`, `AESLibrary`, `BlockchainLibrary`

## Dashboard Controller

- **Fungsi:** Aggregasi statistik dan tampilan ringkasan
- **Flow:** Countall dari 4 model → `verifyChain()` → decrypt 5 transaksi terakhir → view
- **Dependency:** `PedagangModel`, `TagihanModel`, `TransaksiModel`, `BlockchainLibrary`

## Retribusi Controller

- **Fungsi:** CRUD pedagang, tagihan, transaksi, audit trail
- **Flow:** GET → query + decrypt → view | POST → validate → encrypt → insert → addBlock
- **Dependency:** `PedagangModel`, `TagihanModel`, `TransaksiModel`, `AESLibrary`, `BlockchainLibrary`
- **Hubungan:** Setiap mutasi data penting selalu diikuti `addBlock()`

## Laporan Controller

- **Fungsi:** Generate laporan bulanan dalam format CSV dan PDF
- **Flow:** Terima bulan/tahun → query JOIN 3 tabel → format output → stream response
- **Dependency:** `Database::connect()` (raw query)

## Api Controller

- **Fungsi:** Endpoint JSON untuk chart dashboard dan operasi AJAX
- **Return:** JSON via `$this->json()`
- **Endpoint:** 9 endpoint GET
- **Dependency:** `PedagangModel`, `TagihanModel`, `TransaksiModel`, `AESLibrary`, `BlockchainLibrary`

## Analisis Controller

- **Fungsi:** Orkestrasi 6 skenario evaluasi keamanan
- **Flow:** Request → `clampInt()` params → delegate ke `SecurityAnalyzer` → JSON
- **Dependency:** `SecurityAnalyzer` (1144 baris)
- **Timeout:** T2 = 120 detik, Full Report = 300 detik

---

# 9. Flow Setiap Model

## UserModel

- **Tabel:** `users`
- **allowedFields:** `nama_terenkripsi`, `email`, `password`, `role`, `created_at`
- **CRUD:** insert (register), select where email (login)
- **Validasi:** dilakukan di controller
- **Catatan:** `useTimestamps = false` (manual `created_at`)

## PedagangModel

- **Tabel:** `pedagang`
- **allowedFields:** 9 field termasuk koordinat dan status
- **CRUD:** findAll, where status aktif, insert, update, delete
- **Query khusus:** `where('status', 'aktif')->countAllResults()`

## TagihanModel

- **Tabel:** `tagihan`
- **allowedFields:** pedagang_id, bulan, tahun, status, jatuh tempo, tanggal bayar
- **CRUD:** findAll, first (cek duplikat), insert, update status/tanggal_bayar
- **Constraint:** UNIQUE (pedagang_id, bulan, tahun) di database

## TransaksiModel

- **Tabel:** `transaksi`
- **allowedFields:** tagihan_id, tx_ref, metode, nominal_terenkripsi, status, created_at
- **CRUD:** insert, findAll (limit 5 & 200), countAllResults where sukses

## BlockchainLogModel

- **Tabel:** `blockchain_log`
- **allowedFields:** 8 field hash
- **CRUD:** insert only (append-only, tidak ada update/delete)
- **Query:** via `BlockchainLibrary` menggunakan `Database::connect()->table()`

## SecurityEventModel

- **Tabel:** `security_events`
- **allowedFields:** event_type, decision, severity, description, context_json, user_id, ip_address, request_path, created_at
- **Method kustom:** `record()` — never throws, logging failure tidak boleh memblokir request
- **Dipanggil dari:** BaseController, AuthFilter, BlockchainLibrary

## AesMetricModel

- **Tabel:** `aes_metrics`
- **Diisi oleh:** `AESLibrary::logMetric()` otomatis setiap operasi enkripsi/dekripsi
- **Query:** GROUP BY operation + payload_size_bytes untuk last 24 jam (endpoint `/api/aes-metrics`)

---

# 10. Flow View

## layout/main.php

- Template induk Bootstrap 5 dengan sidebar kiri + topbar
- Sidebar: logo, navigasi (Dashboard, Pedagang, Tagihan, Transaksi, Blockchain, Laporan, Analisis), profile user, language switcher
- Flash message support (error/success)
- CDN: Bootstrap 5.3.3, Bootstrap Icons 1.11.3, Chart.js 4.4

## auth/login.php & register.php

- Form sederhana: email + password (login), nama + email + password + confirm (register)
- Tampilkan validation error dari flashdata
- Badge "AES-256 Protected"

## dashboard/index.php

- 4 stat cards dengan Bootstrap Icons
- 2 Chart.js canvas: bar chart pendapatan 6 bulan, doughnut chart metode
- Tabel 5 transaksi terakhir
- Data diisi via AJAX ke endpoint `/api/dashboard/*`

## retribusi/pedagang.php

- Form tambah/edit pedagang (modal Bootstrap)
- Tabel data pedagang (terdekrip dari server)
- Badge enkripsi pada kolom nama/NIK/no_hp
- Tombol edit dan hapus dengan konfirmasi JS
- AJAX POST/DELETE ke endpoint controller

## retribusi/tagihan.php

- Form generate tagihan (pilih bulan/tahun)
- Tabel daftar tagihan + status badge (pending/lunas/terlambat)
- Tombol bayar membuka modal payment

## retribusi/transaksi.php

- Tabel transaksi (LIMIT 200)
- Kolom: tx_ref, metode, nominal (terdekrip), status, waktu
- Tombol "Verifikasi Blockchain" per baris

## retribusi/blockchain.php

- Tabel 100 blok terbaru (block_number, event_type, data_hash, block_hash, timestamp)
- Badge chain status (Valid/Rusak) dari `verifyChain()`

## analisis/index.php

- 6 tab: Benchmark, DB, Storage, OWASP, Blockchain, Comparative
- Tombol run per skenario + tombol "Full Report"
- Hasil tampil sebagai card + Chart.js
- Export Excel via SheetJS (client-side)

## laporan/index.php & print.php

- Form pilih bulan/tahun
- Tombol export CSV dan PDF
- `print.php`: layout print-ready, dipanggil `window.print()`

---

# 11. Authentication

- **Mekanisme:** Session-based (CodeIgniter File Session)
- **Login:** POST `/login` → `password_verify(input, bcrypt_hash)` → `session()->regenerate(true)` → set `logged_in`, `user_id`, `nama`, `role`
- **Logout:** `session()->destroy()` → redirect `/login`
- **Session data:** `logged_in` (bool), `user_id` (int), `nama` (string, hasil dekripsi AES), `role` (Admin/Petugas)
- **Session regenerate:** Dilakukan saat login sukses (mencegah session fixation)
- **CSRF:** Cookie-based, aktif via `Security.php` (expires 7200 detik)
- **Password:** `password_hash($password, PASSWORD_BCRYPT)` — bcrypt dengan cost default PHP
- **Blockchain logging:** Setiap login sukses dicatat ke `blockchain_log` (event_type: LOGIN)
- **Failure logging:** Login gagal dicatat ke `security_events` (LOGIN_FAILED, severity: medium)
- **Remember Me:** Tidak diimplementasi
- **OTP/2FA:** Tidak diimplementasi
- **Email Verification:** Tidak diimplementasi

---

# 12. Authorization

- **Model:** RBAC (Role-Based Access Control)
- **Role tersedia:**
  - `Admin` — akses penuh semua fitur
  - `Petugas` — akses operasional (input data, pembayaran)
- **Implementasi:** `AuthFilter::before()` — cek `session()->get('logged_in')` dan `session()->get('role')`
- **Route protection:** Semua route kecuali `/login`, `/register`, `/logout` dilindungi `filter: auth`
- **Denial logging:** Setiap akses ditolak dicatat ke `security_events` (UNAUTHORIZED_ACCESS, decision: DENIED, severity: high)
- **Policy/Gate:** Tidak menggunakan Gate CI4 — implementasi manual via filter arguments

```mermaid
graph LR
    GU[Guest] -->|GET /login, /register| PUB[Public Routes]
    AU[Admin] -->|Semua route| ALL[All Protected Routes]
    PE[Petugas] -->|route tanpa RBAC args| MOST[Most Protected Routes]
    PE -->|Route dengan args tertentu| DENY[AuthFilter DENIED]
```

---

# 13. Security Analysis

## Implementasi OWASP Top 10

| # | Kategori OWASP 2021 | Status | Implementasi |
|---|---|---|---|
| A01 | Broken Access Control | **Diterapkan** | AuthFilter RBAC, session check, log DENIED |
| A02 | Cryptographic Failures | **Diterapkan** | AES-256-CBC untuk PII, bcrypt password, SHA-256 blockchain |
| A03 | Injection | **Diterapkan** | CodeIgniter Query Builder (prepared statement), input validation |
| A04 | Insecure Design | **Sebagian** | Algorithm 1 decision logging, audit trail blockchain |
| A05 | Security Misconfiguration | **Sebagian** | Security headers via AuthFilter, CSRF aktif; CSP belum dikonfigurasi |
| A06 | Vulnerable Components | **Sebagian** | Composer managed, tidak ada auto-update |
| A07 | Identification & Authentication Failures | **Diterapkan** | bcrypt, session regenerate, login failure logging |
| A08 | Software and Data Integrity Failures | **Diterapkan** | Blockchain SHA-256 audit trail, hash verification |
| A09 | Security Logging & Monitoring | **Diterapkan** | `security_events` table, `aes_metrics`, `blockchain_log` |
| A10 | SSRF | **N/A** | Tidak ada request ke URL eksternal dari server |

## Detail Keamanan per Aspek

**SQL Injection:**
- Menggunakan CodeIgniter Query Builder dan prepared statement
- Raw query di beberapa tempat menggunakan parameterized query (`?` binding)
- SecurityAnalyzer T4 menguji 10 payload SQL injection

**XSS:**
- Output di view menggunakan `esc()` helper CodeIgniter
- Header `X-XSS-Protection: 1; mode=block`
- SecurityAnalyzer T4 menguji 7 payload XSS

**CSRF:**
- Cookie-based CSRF protection (expires 7200 detik)
- Token regenerate aktif

**Session Security:**
- Session regenerate saat login (`regenerate(true)`)
- File-based session di `writable/session/`
- Cookie flags: HttpOnly, Secure, SameSite dikonfigurasi di CI4

**Enkripsi Data:**
- AES-256-CBC dengan IV acak 16 byte per operasi (non-deterministic)
- Key derivation: `substr(hash('sha256', APP_AES_KEY, true), 0, 32)`
- Format ciphertext: `Base64(IV || Ciphertext)`
- Semua PII pedagang (nama, NIK, no_hp) dan nominal transaksi terenkripsi

**Security Headers (via AuthFilter::after()):**
- `X-Content-Type-Options: nosniff`
- `X-Frame-Options: SAMEORIGIN`
- `X-XSS-Protection: 1; mode=block`
- `Referrer-Policy: strict-origin-when-cross-origin`
- `Permissions-Policy: geolocation=(), camera=(), microphone=()`

**Yang Belum Diterapkan / Perlu Peningkatan:**
- Content Security Policy (CSP) belum aktif
- HTTPS tidak dikonfigurasi di level aplikasi (bergantung server)
- Rate limiting login belum ada
- Tidak ada mekanisme account lockout setelah gagal login berulang
- File upload belum memiliki validasi tipe dan ukuran (direktori ada tapi fitur belum digunakan)
- `APP_AES_KEY` tersimpan di file `.env` — perlu pengelolaan secrets yang lebih aman di produksi

**Rekomendasi Keamanan:**
- Aktifkan CSP header
- Implementasi rate limiting (middleware atau tabel `login_attempts`)
- Gunakan HTTPS dan atur `cookie.secure = true`
- Tambahkan account lockout setelah N kali gagal login
- Pisahkan AES key ke secrets manager (HashiCorp Vault / AWS Secrets Manager)

---

# 14. Validation

## Aturan Validasi per Endpoint

| Endpoint | Field | Rule |
|---|---|---|
| POST /login | email | `required\|valid_email` |
| POST /login | password | `required\|min_length[6]` |
| POST /register | nama | `required\|min_length[3]` |
| POST /register | email | `required\|valid_email\|is_unique[users.email]` |
| POST /register | password | `required\|min_length[8]` |
| POST /register | password_confirm | `required\|matches[password]` |
| POST /retribusi/pedagang | nama | `required\|min_length[3]` |
| POST /retribusi/pedagang | nik | `required\|exact_length[16]` |
| POST /retribusi/pedagang | no_hp | `required` |
| POST /retribusi/pedagang | lat, lng | `required\|decimal` |
| POST /retribusi/tagihan/generate | bulan | Range 1–12 (manual) |
| POST /retribusi/tagihan/generate | tahun | `>= 2020` (manual) |
| POST /retribusi/bayar | tagihan_id | Required, exists in DB |
| POST /retribusi/bayar | metode | `in_array(['qris','cash'])` |
| POST /retribusi/bayar | nominal | `> 0` |

- **Server-side:** CodeIgniter `$this->validate()` + manual range check
- **Client-side:** HTML5 `required`, `type="email"`, `minlength` attributes
- **Error response:** JSON `{success: false, errors: {...}}` untuk AJAX, redirect + flashdata untuk form HTML
- **Custom validation:** Cek duplikat tagihan via model query sebelum insert

---

# 15. Error Handling

- **Try-catch:** `SecurityEventModel::record()` dan `AESLibrary::logMetric()` menggunakan try-catch agar logging failure tidak memblokir request utama
- **AES malformed ciphertext:** Mengembalikan string `'[data tidak valid]'` + `log_message('warning', ...)`
- **Blockchain failure:** Dicatat ke `security_events` (BLOCKCHAIN_INTEGRITY_BREACH, severity: critical)
- **CodeIgniter Exceptions:** Dikonfigurasi di `app/Config/Exceptions.php`
- **HTTP Status:** 422 untuk validation error, 404 untuk tagihan tidak ditemukan, 200 untuk sukses
- **Debug mode:** `CI_ENVIRONMENT = development` → tampilkan error detail
- **Production mode:** Error halaman custom di `app/Views/errors/html/`
- **Logging:** `log_message()` ke `writable/logs/`

---

# 16. Modul Sistem

## 16.1 Dashboard

- Ringkasan statistik real-time
- Fitur: 4 KPI cards, 2 chart interaktif, tabel transaksi terbaru
- Database: semua tabel utama
- API: `/api/dashboard/*`

## 16.2 Manajemen Pedagang

- CRUD data pedagang dengan enkripsi PII
- Fitur: tambah, edit, hapus, tampil dengan dekripsi
- Setiap penambahan pedagang dicatat ke blockchain
- Database: `pedagang`

## 16.3 Tagihan Bulanan

- Generate tagihan massal untuk semua pedagang aktif
- Fitur: generate per bulan/tahun, pantau status (pending/lunas/terlambat)
- Mencegah duplikat via UNIQUE KEY
- Database: `tagihan`, `pedagang`

## 16.4 Transaksi Pembayaran

- Proses pembayaran tagihan (QRIS/Cash)
- Fitur: bayar, verifikasi blockchain per transaksi
- Nominal terenkripsi AES, setiap pembayaran masuk blockchain
- Database: `transaksi`, `tagihan`, `blockchain_log`

## 16.5 Blockchain Audit Trail

- Viewer rantai audit immutable
- Fitur: tampil 100 blok terakhir, verifikasi integritas full chain, verifikasi per transaksi
- Database: `blockchain_log`

## 16.6 Laporan Pendapatan

- Export laporan bulanan
- Fitur: filter bulan/tahun, export CSV (UTF-8 BOM), export PDF (print browser)
- Database: `tagihan`, `pedagang`, `transaksi`

## 16.7 Analisis Keamanan

- Platform evaluasi 6 skenario riset
- Fitur: T1 AES benchmark, T2 DB performance, T3 storage overhead, T4 OWASP assessment, T5 blockchain integrity, T6 comparative analysis
- Riwayat scan, live AES metrics, event audit log
- Database: `aes_metrics`, `security_scan_results`, `security_events`, `blockchain_log`

## 16.8 Manajemen Akun

- Register akun Petugas
- Login/logout dengan audit trail
- Database: `users`

---

# 17. Metode yang Digunakan

| Metode | Implementasi |
|---|---|
| **MVC** | CodeIgniter 4 — Controller, Model, View terpisah jelas |
| **CRUD** | Semua modul data (pedagang, tagihan, transaksi) |
| **RBAC** | AuthFilter — cek role dari session per request |
| **AES-256-CBC** | Enkripsi PII pedagang dan nominal transaksi *at rest* |
| **SHA-256 Blockchain** | Append-only audit trail dengan hash chaining |
| **bcrypt** | Hashing password pengguna |
| **Prepared Statement** | Query Builder CI4 + parameterized raw query |
| **Session Management** | CodeIgniter file-based session + regenerate |
| **REST API** | Endpoint JSON `/api/*` untuk chart AJAX |
| **Statistical Analysis** | Mean, median, std dev, P95, Cohen's d — untuk T1 & T6 |
| **Benchmark** | `hrtime(true)` nanosecond precision per operasi AES |
| **ORM** | CodeIgniter Model (active record pattern) |
| **Middleware** | Filter before/after request lifecycle |
| **Pagination** | Tidak diimplementasi (LIMIT hardcoded) |
| **Export** | CSV (server-side), PDF (print browser), Excel (SheetJS client-side) |
| **i18n** | CodeIgniter Language helper (id/en) |
| **Seeder** | PedagangSeeder 500 record realistis dengan Faker |
| **Migration** | CreateSecurityEventsTable |
| **Dependency Injection** | CI4 constructor injection via `initController()` |

---

# 18. Algoritma Program

## 18.1 Algoritma AES-256-CBC Enkripsi

```
ALGORITMA: AES_Encrypt(plaintext, APP_AES_KEY)
INPUT: string plaintext, string APP_AES_KEY
OUTPUT: string base64_ciphertext

1. key ← substr(SHA-256(APP_AES_KEY, raw=true), 0, 32)
2. iv ← random_bytes(16)    // non-deterministic IV
3. start ← hrtime(true)
4. ct ← openssl_encrypt(plaintext, 'AES-256-CBC', key, OPENSSL_RAW_DATA, iv)
5. enc ← base64_encode(iv || ct)
6. ms ← (hrtime(true) - start) / 1_000_000
7. logMetric('encrypt', len(plaintext), ms)
8. RETURN enc
```

## 18.2 Algoritma AES-256-CBC Dekripsi

```
ALGORITMA: AES_Decrypt(ciphertext, APP_AES_KEY)
INPUT: string base64_ciphertext, string APP_AES_KEY
OUTPUT: string plaintext

1. key ← substr(SHA-256(APP_AES_KEY, raw=true), 0, 32)
2. data ← base64_decode(ciphertext)
3. IF data = false OR len(data) ≤ 16 THEN RETURN '[data tidak valid]'
4. iv ← data[0..15]
5. ct ← data[16..]
6. start ← hrtime(true)
7. plain ← openssl_decrypt(ct, 'AES-256-CBC', key, OPENSSL_RAW_DATA, iv)
8. ms ← (hrtime(true) - start) / 1_000_000
9. logMetric('decrypt', len(ciphertext), ms)
10. RETURN plain ≠ false ? plain : '[data tidak valid]'
```

## 18.3 Algoritma Blockchain Append Block

```
ALGORITMA: addBlock(txRef, eventType, data, encryptedData)
INPUT: string txRef, string eventType, array data, string encryptedData
OUTPUT: array {block_number, block_hash, latency_ms}

1. start ← hrtime(true)
2. prev ← SELECT * FROM blockchain_log ORDER BY block_number DESC LIMIT 1
3. prevHash ← prev EXISTS ? prev.block_hash : '0000...0000' (64 zeros)
4. blockNumber ← prev EXISTS ? prev.block_number + 1 : 1
5. payload ← JSON({
       tx_ref: txRef,
       event_type: eventType,
       data_hash: SHA-256(JSON(data)),
       encrypted: encryptedData ? SHA-256(encryptedData) : null,
       timestamp: NOW(),
       prev_hash: prevHash
   })
6. blockHash ← SHA-256(payload)
7. INSERT INTO blockchain_log(block_number, tx_ref, event_type, data_hash,
       encrypted_hash, prev_hash, block_hash, timestamp)
8. RETURN {blockNumber, blockHash, latency_ms: (hrtime()-start)/1_000_000}
```

## 18.4 Algoritma Verifikasi Rantai Blockchain

```
ALGORITMA: verifyChain()
OUTPUT: array {valid, broken_at_block, total_blocks, verified_blocks}

1. blocks ← SELECT * FROM blockchain_log ORDER BY block_number ASC
2. prevHash ← '0000...0000'
3. FOR EACH block IN blocks:
   a. expected ← JSON({tx_ref, event_type, data_hash, encrypted,
                        timestamp, prev_hash: prevHash})
   b. computed ← SHA-256(expected)
   c. IF computed ≠ block.block_hash OR block.prev_hash ≠ prevHash:
      - Log security_events (BLOCKCHAIN_INTEGRITY_BREACH, ALERT, critical)
      - RETURN {valid: false, broken_at_block: block.block_number, ...}
   d. prevHash ← block.block_hash
4. RETURN {valid: true, total_blocks: len(blocks), verified_blocks: len(blocks)}
```

## 18.5 Algoritma Decision (Algorithm 1 / MLSF-ISEF)

```
ALGORITMA: SecurityDecision(request)

1. AuthFilter::before(request):
   a. IF NOT session.logged_in:
      → LogEvent(UNAUTHORIZED_ACCESS, DENIED, high)
      → RETURN redirect('/login')
   b. IF role NOT IN allowed_roles:
      → LogEvent(UNAUTHORIZED_ACCESS, DENIED, high)
      → RETURN redirect('/dashboard', error)

2. Controller::action(input):
   a. IF validate(input) FAILS:
      → LogEvent(INPUT_VALIDATION_FAILED, REJECTED, low)
      → RETURN JSON 422
   b. IF business_rule FAILS (tagihan sudah lunas, dll):
      → LogEvent(INVALID_TRANSACTION_STATE, REJECTED, medium)
      → RETURN JSON 404/422

3. BlockchainLibrary::verifyChain():
   a. IF hash_mismatch:
      → LogEvent(BLOCKCHAIN_INTEGRITY_BREACH, ALERT, critical)
      → RETURN {valid: false}
```

## 18.6 Algoritma AES Benchmark (T1)

```
ALGORITMA: runAesBenchmark(sizes, iterations)

FOR EACH size IN sizes:
  encTimes ← [], decTimes ← []
  FOR i IN 1..iterations:
    t1 ← hrtime()
    enc ← encryptRaw(payload[size])
    encTimes.append((hrtime()-t1) / 1_000_000)
    t2 ← hrtime()
    decryptRaw(enc)
    decTimes.append((hrtime()-t2) / 1_000_000)
  
  stats ← {mean, median, std, min, max, P95, throughput_mbps}
  cohenD ← (mean_enc - mean_dec) / pooled_std
  SAVE TO security_scan_results
  
RETURN results per size
```

**Kompleksitas:** O(N × I) di mana N = jumlah ukuran payload, I = iterasi

---

# 19. API

## Endpoint JSON

| Method | Endpoint | Fungsi | Auth |
|---|---|---|---|
| GET | `/api/dashboard/pendapatan` | Pendapatan 6 bulan terakhir | Session |
| GET | `/api/dashboard/metode` | Split QRIS vs Cash | Session |
| GET | `/api/dashboard/tagihan-status` | Breakdown status tagihan | Session |
| GET | `/api/pedagang` | Daftar pedagang (nama terdekripsi) | Session |
| GET | `/api/tagihan` | Tagihan pending untuk form bayar | Session |
| GET | `/api/blockchain/verify/{txRef}` | Verifikasi satu transaksi di blockchain | Session |
| GET | `/api/blockchain/chain` | Verifikasi integritas full chain | Session |
| GET | `/api/laporan?bulan=&tahun=` | Data laporan bulanan | Session |
| GET | `/api/aes-metrics` | Metrik AES 24 jam terakhir (grouped) | Session |
| GET | `/analisis/benchmark?iterations=&sizes=` | T1: AES benchmark | Session |
| GET | `/analisis/db-performance?scenario=` | T2: DB performance | Session |
| GET | `/analisis/storage` | T3: Storage overhead | Session |
| GET | `/analisis/security` | T4: OWASP assessment | Session |
| GET | `/analisis/blockchain` | T5: Blockchain integrity | Session |
| GET | `/analisis/compare?iterations=` | T6: Comparative analysis | Session |
| POST | `/analisis/run` | Full T1–T6 report (timeout 300s) | Session |
| GET | `/analisis/history` | Riwayat scan (last 50) | Session |
| GET | `/analisis/events` | Log security_events | Session |
| GET | `/analisis/realtime-aes` | Live AES metrics | Session |
| GET | `/analisis/scenarios` | Definisi skenario dataset | Session |

## Format Response Standar

```json
// Sukses
{"success": true, "message": "...", "data": {...}}

// Error validasi
{"success": false, "errors": {"field": "pesan error"}}

// Verifikasi blockchain
{"valid": true, "block_number": 42, "block_hash": "abc...", "event_type": "PAYMENT_QRIS", "timestamp": "..."}

// Pembayaran
{"success": true, "tx_ref": "TX-QRIS-...", "block_number": 100, "block_hash": "...", "latency_ms": 1.234}
```

---

# 20. Sequence Diagram

## Login

```mermaid
sequenceDiagram
    actor U as User
    participant V as View/Login
    participant C as Login Controller
    participant M as UserModel
    participant S as Session
    participant B as BlockchainLibrary
    participant DB as Database

    U->>V: Buka /login
    V-->>U: Tampilkan form login
    U->>C: POST /login (email, password)
    C->>C: validate(email, password)
    alt Validasi gagal
        C->>DB: INSERT security_events (INPUT_VALIDATION_FAILED)
        C-->>U: redirect back + errors
    else Validasi OK
        C->>M: where('email').first()
        M->>DB: SELECT * FROM users WHERE email=?
        DB-->>M: row atau null
        alt User tidak ditemukan atau password salah
            C->>DB: INSERT security_events (LOGIN_FAILED)
            C-->>U: redirect back + error flash
        else Login sukses
            C->>S: regenerate(true)
            C->>S: set(logged_in, user_id, nama, role)
            C->>B: addBlock(LOGIN, user_id, ip)
            B->>DB: INSERT blockchain_log
            C-->>U: redirect /dashboard
        end
    end
```

## Pembayaran Transaksi

```mermaid
sequenceDiagram
    actor U as User
    participant C as Retribusi Controller
    participant AES as AESLibrary
    participant TM as TagihanModel
    participant TXM as TransaksiModel
    participant B as BlockchainLibrary
    participant DB as Database

    U->>C: POST /retribusi/bayar (tagihan_id, metode, nominal)
    C->>C: validate input
    alt Input tidak valid
        C->>DB: INSERT security_events (INPUT_VALIDATION_FAILED)
        C-->>U: JSON 422
    else Input valid
        C->>TM: find(tagihan_id)
        TM->>DB: SELECT * FROM tagihan WHERE id=?
        alt Tidak ditemukan atau sudah lunas
            C->>DB: INSERT security_events (INVALID_TRANSACTION_STATE)
            C-->>U: JSON 404
        else OK
            C->>AES: encrypt(nominal)
            AES->>DB: INSERT aes_metrics
            AES-->>C: nominal_terenkripsi
            C->>TXM: insert(tagihan_id, tx_ref, metode, nominal_enc, sukses)
            TXM->>DB: INSERT transaksi
            C->>TM: update(id, {lunas, tanggal_bayar})
            TM->>DB: UPDATE tagihan
            C->>B: addBlock(tx_ref, PAYMENT_QRIS/CASH, data, nominalEnc)
            B->>DB: INSERT blockchain_log
            B-->>C: {block_number, block_hash, latency_ms}
            C-->>U: JSON 200 {success, tx_ref, block_number, ...}
        end
    end
```

## Verifikasi Blockchain

```mermaid
sequenceDiagram
    actor U as User
    participant C as Retribusi/Api Controller
    participant B as BlockchainLibrary
    participant SE as SecurityEventModel
    participant DB as Database

    U->>C: GET /retribusi/verify/{txRef}
    C->>B: verifyTx(txRef)
    B->>DB: SELECT * FROM blockchain_log WHERE tx_ref=?
    alt Tidak ditemukan
        B-->>C: {valid: false, message: 'not found'}
    else Ditemukan
        B->>DB: SELECT prev block
        B->>B: recompute SHA-256(payload)
        alt Hash cocok
            B-->>C: {valid: true, block_number, block_hash, ...}
        else Hash tidak cocok
            B->>SE: record(BLOCKCHAIN_INTEGRITY_BREACH, ALERT, critical)
            SE->>DB: INSERT security_events
            B-->>C: {valid: false}
        end
    end
    C-->>U: JSON response
```

---

# 21. Activity Diagram

```mermaid
flowchart TD
    Start([Mulai]) --> Login[Buka Halaman Login]
    Login --> Input[Input Email + Password]
    Input --> Val{Validasi Input}
    Val -- Gagal --> LogV[Log REJECTED] --> Login
    Val -- OK --> Auth{Autentikasi}
    Auth -- Gagal --> LogA[Log LOGIN_FAILED] --> Login
    Auth -- OK --> Regen[Regenerate Session]
    Regen --> Chain[Log Blockchain LOGIN]
    Chain --> Dash[Dashboard]
    Dash --> Menu{Pilih Menu}
    Menu --> P[Pedagang]
    Menu --> T[Tagihan]
    Menu --> TX[Transaksi]
    Menu --> L[Laporan]
    Menu --> AN[Analisis]
    Menu --> BC[Blockchain]
    P --> CRUD{Aksi CRUD}
    CRUD --> ValP{Validasi}
    ValP -- Gagal --> LogP[Log REJECTED]
    ValP -- OK --> EncP[AES Encrypt PII]
    EncP --> SaveP[Simpan ke DB]
    SaveP --> BlockP[Log Blockchain]
    T --> GenT[Generate Tagihan Massal]
    GenT --> DupT{Cek Duplikat}
    DupT -- Ada --> SkipT[Skip]
    DupT -- Tidak Ada --> InsT[Insert Tagihan]
    TX --> Pay[Proses Bayar]
    Pay --> ValTX{Validasi + Cek Status}
    ValTX -- Gagal --> LogTX[Log REJECTED]
    ValTX -- OK --> EncN[AES Encrypt Nominal]
    EncN --> InsTX[Insert Transaksi]
    InsTX --> UpdT[Update Tagihan Lunas]
    UpdT --> BlockTX[addBlock PAYMENT]
    L --> Exp{Format}
    Exp --> CSV[Download CSV]
    Exp --> PDF[Print PDF]
    AN --> Run[Jalankan T1-T6]
    Run --> Save[Simpan ke security_scan_results]
    BC --> Ver[verifyChain SHA-256]
    Menu --> Logout[Logout]
    Logout --> Destroy[Destroy Session]
    Destroy --> Login
```

---

# 22. Class Diagram

```mermaid
classDiagram
    class BaseController {
        #AESLibrary aes
        #BlockchainLibrary blockchain
        #array helpers
        +initController(request, response, logger) void
        #json(data, status) Response
        #decryptPedagang(row) array
        #decryptNominal(row) array
        #logSecurityEvent(eventType, decision, severity, description, context) void
    }

    class Login {
        +index() string|Response
        +postLogin() Response
        +logout() Response
        +register() string|Response
        +postRegister() Response
    }

    class Dashboard {
        +index() string
    }

    class Retribusi {
        +pedagang() string
        +storePedagang() Response
        +updatePedagang(id) Response
        +deletePedagang(id) Response
        +tagihan() string
        +generateTagihan() Response
        +transaksi() string
        +bayar() Response
        +verifyTx(txRef) Response
        +blockchain() string
    }

    class Laporan {
        +index() string
        +exportCsv() Response
        +exportPdf() string
        -getLaporanData(bulan, tahun) array
    }

    class Api {
        +pendapatan() Response
        +metode() Response
        +tagihanStatus() Response
        +pedagang() Response
        +tagihan() Response
        +verifyTx(txRef) Response
        +verifyChain() Response
        +laporan() Response
        +aesMetrics() Response
    }

    class Analisis {
        -SecurityAnalyzer analyzer
        +index() string
        +benchmark() Response
        +dbPerformance() Response
        +storage() Response
        +security() Response
        +blockchain() Response
        +compare() Response
        +run() Response
        +history() Response
        +events() Response
        +realtimeAes() Response
        +scenarios() Response
    }

    class AESLibrary {
        -string key
        -string cipher
        +encrypt(plaintext) string
        +decrypt(ciphertext) string
        +benchmark(payload, iterations) array
        -encryptRaw(p) string
        -decryptRaw(c) string
        -logMetric(op, bytes, ms) void
        -stats(times, bytes) array
        -median(a) float
        -stdDev(a) float
        -percentile(a, p) float
    }

    class BlockchainLibrary {
        -ConnectionInterface db
        +addBlock(txRef, eventType, data, encryptedData) array
        +verifyChain() array
        +verifyTx(txRef) array
        +getRecentBlocks(limit) array
        -getLastBlock() array|null
    }

    class SecurityAnalyzer {
        +runAesBenchmark(sizes, iterations) array
        +runDatabasePerformanceTest(scenario) array
        +runStorageOverheadTest() array
        +runSecurityAssessment() array
        +runBlockchainIntegrityTest() array
        +runComparativeAnalysis(iterations) array
        +generateFullReport() array
    }

    class AuthFilter {
        +before(request, arguments) mixed
        +after(request, response, arguments) Response
        -deny(eventType, description, request, context) void
    }

    class UserModel {
        #table = 'users'
        #allowedFields
    }

    class PedagangModel {
        #table = 'pedagang'
        #allowedFields
    }

    class TagihanModel {
        #table = 'tagihan'
        #allowedFields
    }

    class TransaksiModel {
        #table = 'transaksi'
        #allowedFields
    }

    class BlockchainLogModel {
        #table = 'blockchain_log'
        #allowedFields
    }

    class SecurityEventModel {
        #table = 'security_events'
        #allowedFields
        +record(eventType, decision, severity, description, context, userId, ip, path) void
    }

    BaseController <|-- Login
    BaseController <|-- Dashboard
    BaseController <|-- Retribusi
    BaseController <|-- Laporan
    BaseController <|-- Api
    BaseController <|-- Analisis

    BaseController --> AESLibrary
    BaseController --> BlockchainLibrary
    BaseController --> SecurityEventModel

    Analisis --> SecurityAnalyzer
    BlockchainLibrary --> SecurityEventModel
    AuthFilter --> SecurityEventModel
    AESLibrary ..> Database : logMetric
    BlockchainLibrary ..> Database : append block
```

---

# 23. Use Case Diagram

```mermaid
graph TD
    subgraph Aktor
        G[Guest]
        P[Petugas]
        A[Admin]
    end

    subgraph Sistem Retribusi
        UC1[Login]
        UC2[Register]
        UC3[Logout]
        UC4[Lihat Dashboard]
        UC5[Kelola Data Pedagang]
        UC6[Generate Tagihan]
        UC7[Proses Pembayaran]
        UC8[Verifikasi Blockchain]
        UC9[Export Laporan CSV]
        UC10[Export Laporan PDF]
        UC11[Lihat Audit Trail]
        UC12[Jalankan Analisis Keamanan]
        UC13[Lihat AES Metrics]
        UC14[Kelola Akun Pengguna]
    end

    G --> UC1
    G --> UC2

    P --> UC3
    P --> UC4
    P --> UC5
    P --> UC6
    P --> UC7
    P --> UC8
    P --> UC9
    P --> UC10
    P --> UC11
    P --> UC12
    P --> UC13

    A --> UC3
    A --> UC4
    A --> UC5
    A --> UC6
    A --> UC7
    A --> UC8
    A --> UC9
    A --> UC10
    A --> UC11
    A --> UC12
    A --> UC13
    A --> UC14
```

---

# 24. Deployment Diagram

```mermaid
graph TB
    subgraph Client["Client Device"]
        Browser[Web Browser\nChrome / Firefox / Safari]
    end

    subgraph Server["Web Server - Laravel Herd / Nginx"]
        WebRoot[public/index.php\nEntry Point]
        subgraph App["CodeIgniter 4 Application"]
            CI[Framework Core]
            Ctrl[Controllers]
            Libs[Libraries: AES + Blockchain]
            Views[Views: Bootstrap 5]
        end
        subgraph Storage["File System - writable/"]
            Sess[session/]
            Logs[logs/]
            Uploads[uploads/]
        end
    end

    subgraph DB["Database Server"]
        MySQL[(MySQL 8.0\nretribusi_desa_adat)]
    end

    subgraph Ext["External CDN"]
        CDN1[Bootstrap 5.3.3]
        CDN2[Chart.js 4.4]
        CDN3[Bootstrap Icons 1.11.3]
    end

    Browser -->|HTTP/HTTPS Request| WebRoot
    WebRoot --> CI
    CI --> Ctrl
    Ctrl --> Libs
    Ctrl --> Views
    Libs <-->|SQL via MySQLi| MySQL
    CI <-->|R/W| Storage
    Browser -->|CDN Assets| Ext
    Views -->|HTML Response| Browser
```

---

# 25. Data Flow Diagram

## DFD Level 0 (Context Diagram)

```mermaid
graph LR
    P1([Petugas/Admin])
    P2([Pedagang - Entitas Eksternal])

    S[Sistem Retribusi\nDesa Adat]

    P1 -->|Data login, data pedagang,\npembayaran, permintaan laporan| S
    S -->|Konfirmasi, laporan,\nstatus blockchain| P1
    P2 -->|Data identitas\nPII pedagang| P1
    S -->|Rekam retribusi| DB[(Database)]
```

## DFD Level 1

```mermaid
graph TD
    U([Pengguna])

    P1[1.0\nAutentikasi]
    P2[2.0\nManajemen Pedagang]
    P3[3.0\nPengelolaan Tagihan]
    P4[4.0\nProses Transaksi]
    P5[5.0\nAudit Blockchain]
    P6[6.0\nPelaporan]
    P7[7.0\nAnalisis Keamanan]

    DS1[(users)]
    DS2[(pedagang)]
    DS3[(tagihan)]
    DS4[(transaksi)]
    DS5[(blockchain_log)]
    DS6[(security_events)]
    DS7[(aes_metrics)]
    DS8[(security_scan_results)]

    U -->|email, password| P1
    P1 <--> DS1
    P1 -->|session aktif| U
    P1 -->|log keputusan| DS6
    P1 -->|log blockchain LOGIN| DS5

    U -->|data pedagang PII| P2
    P2 -->|PII terenkripsi| DS2
    P2 -->|log blockchain| DS5
    P2 -->|log keputusan| DS6
    P2 -->|metrik AES| DS7

    U -->|bulan, tahun| P3
    P3 <--> DS2
    P3 <--> DS3

    U -->|tagihan_id, nominal, metode| P4
    P4 <--> DS3
    P4 -->|nominal terenkripsi| DS4
    P4 -->|block transaksi| DS5
    P4 -->|metrik AES| DS7
    P4 -->|log keputusan| DS6

    U -->|permintaan verifikasi| P5
    P5 <--> DS5
    P5 -->|alert integrity breach| DS6

    U -->|filter bulan/tahun| P6
    P6 <--> DS3
    P6 <--> DS4
    P6 <--> DS2
    P6 -->|file CSV/PDF| U

    U -->|parameter skenario| P7
    P7 <--> DS5
    P7 <--> DS6
    P7 <--> DS7
    P7 -->|hasil evaluasi| DS8
    P7 -->|laporan JSON| U
```

---

# 26. Kelebihan Sistem

- **Enkripsi PII menyeluruh** — Seluruh data pribadi pedagang (nama, NIK, no_hp) dan nominal transaksi terenkripsi AES-256-CBC di database, bukan hanya password.
- **Blockchain audit trail immutable** — Setiap transaksi, login, dan penambahan pedagang tercatat di rantai SHA-256 append-only yang tidak dapat dimanipulasi tanpa terdeteksi.
- **Platform penelitian terintegrasi** — 6 skenario evaluasi (T1–T6) terukur secara statistik (mean, median, std, P95, Cohen's d, throughput MB/s) langsung di dalam aplikasi.
- **Decision/audit logging (Algorithm 1)** — Setiap keputusan keamanan (REJECTED/DENIED/ALERT) tercatat secara eksplisit di `security_events` dengan konteks lengkap.
- **Non-deterministic encryption** — IV acak 16 byte per operasi mencegah pola ciphertext bahkan untuk plaintext identik.
- **Precision benchmarking** — Menggunakan `hrtime(true)` nanosecond precision, bukan `microtime()`, untuk akurasi penelitian.
- **Multi-bahasa** — Dukungan Bahasa Indonesia dan Inggris via CodeIgniter Language.
- **Seeder realistis** — 500 data pedagang dengan nama Bali, NIK terstruktur, koordinat GPS nyata, terenkripsi AES.
- **Security headers otomatis** — Ditetapkan via AuthFilter setiap request terautentikasi.
- **Export laporan fleksibel** — CSV (UTF-8 BOM untuk Excel) dan PDF (print browser) tanpa library eksternal.

---

# 27. Kekurangan Sistem

- **Tidak ada rate limiting** — Tidak ada pembatasan percobaan login, rentan brute force.
- **Tidak ada account lockout** — Akun tidak terkunci setelah N kali login gagal.
- **CSP belum dikonfigurasi** — Content Security Policy tidak aktif, potensi XSS dari CDN.
- **HTTPS tidak dikonfigurasi di aplikasi** — Bergantung sepenuhnya pada konfigurasi web server.
- **Session file-based** — Tidak cocok untuk deployment multi-server tanpa shared storage.
- **PDF via print browser** — Tidak menggunakan library PDF (DomPDF/TCPDF), kualitas terbatas.
- **Pagination belum ada** — Tabel transaksi menggunakan `LIMIT 200` hardcoded.
- **Search dan filter tabel** — Tidak ada fitur pencarian dan filter di frontend tabel.
- **Tidak ada notifikasi** — Tidak ada email/SMS reminder untuk tagihan jatuh tempo.
- **Kunci AES di .env** — AES key disimpan di file `.env`, belum menggunakan secrets manager.
- **Remember Me tidak ada** — Pengguna harus login ulang setiap sesi berakhir.
- **Audit log penghapusan** — Penghapusan pedagang tidak meninggalkan blockchain trail.
- **Tidak ada backup otomatis** — Tidak ada mekanisme backup database terjadwal.
- **React component tidak terintegrasi** — `security_dashboard.jsx` ada sebagai referensi tapi tidak digunakan.

---

# 28. Peluang Pengembangan

| Area | Rekomendasi |
|---|---|
| **Keamanan** | Tambah rate limiting, account lockout, CSP header, HTTPS enforcement, secrets manager (HashiCorp Vault) |
| **Performa** | Redis cache untuk stats dashboard, query result caching, pagination dengan Datatables server-side |
| **Notifikasi** | Integrasi WhatsApp API / email untuk reminder tagihan jatuh tempo |
| **Payment** | Integrasi payment gateway (Midtrans, Xendit) untuk QRIS digital langsung |
| **AI/ML** | Anomaly detection pada pola transaksi, prediksi tunggakan, clustering lokasi pedagang |
| **Blockchain** | Upgrade ke Hyperledger Fabric atau Ethereum private untuk multi-node consensus |
| **Cloud** | Deployment ke AWS/GCP dengan RDS MySQL, enkripsi at-rest provider, Key Management Service |
| **Microservice** | Pisahkan AES service, blockchain service, dan analytics service sebagai API terpisah |
| **Docker** | Containerisasi dengan Docker Compose (PHP-FPM, Nginx, MySQL, Redis) |
| **CI/CD** | Pipeline GitHub Actions: lint, unit test, security scan, auto deploy |
| **Testing** | Tingkatkan code coverage unit test, tambah integration test dan E2E test (Cypress) |
| **Mobile** | Aplikasi mobile Flutter/React Native untuk petugas lapangan dengan offline-first |
| **GIS** | Integrasi peta interaktif (Leaflet.js) untuk visualisasi distribusi pedagang |
| **Multi-tenancy** | Dukungan multi-desa adat dalam satu platform dengan isolasi data |
| **Monitoring** | Integrasi Grafana + Prometheus untuk monitoring performa dan uptime |
| **Backup** | Backup otomatis terenkripsi ke S3-compatible storage |

---

# 29. Evaluasi Penelitian

## Novelty

- Integrasi **AES-256-CBC encryption at rest** untuk seluruh PII dalam sistem retribusi pemerintahan lokal (desa adat), bukan hanya password.
- **Blockchain SHA-256 lokal** (bukan distributed) sebagai audit trail immutable yang terverifikasi per-request.
- **Multi-Layer Security Framework (MLSF-ISEF)** yang menggabungkan enkripsi simetris, blockchain audit, dan RBAC dalam satu platform terpadu dengan observable decision logging.
- Framework evaluasi keamanan **6 skenario (T1–T6)** yang dapat direproduksi dan terukur secara statistik langsung dari aplikasi production.

## Research Gap

- Sistem retribusi daerah di Indonesia umumnya tidak menerapkan enkripsi pada field PII selain password.
- Tidak ada studi yang mengintegrasikan blockchain audit trail dengan sistem retribusi berbasis CodeIgniter di konteks pemerintahan desa adat.
- Kurangnya benchmark kuantitatif (overhead AES, latency blockchain) pada sistem e-government skala kecil-menengah.
- Minimnya penelitian tentang *tradeoff* performa vs keamanan enkripsi pada sistem dengan 500–100.000 record pedagang.

## Kontribusi Ilmiah

- Desain dan implementasi MLSF-ISEF sebagai framework keamanan berlapis yang dapat diadaptasi untuk sistem e-government lokal.
- Dataset benchmark kuantitatif: overhead enkripsi AES-256-CBC pada 7 ukuran payload (64B–1MB), 50 iterasi, dengan statistik lengkap (mean, median, std, P95, Cohen's d).
- Metode verifikasi integritas blockchain SHA-256 append-only dengan kompleksitas O(n) untuk n block.
- Bukti empiris tentang tradeoff storage overhead (plaintext vs ciphertext) pada skala 100–100.000 record.

## Kontribusi Praktis

- Platform open-source yang dapat langsung digunakan oleh Desa Adat di Bali untuk digitalisasi retribusi pasar.
- Panduan implementasi enkripsi PII pada framework CodeIgniter 4 sebagai referensi pengembang sistem e-government.
- Template evaluasi keamanan OWASP Top 10 terintegrasi yang dapat digunakan tanpa alat pihak ketiga.

## Limitasi

- Blockchain bersifat lokal (single-node), bukan terdistribusi — tidak memiliki sifat *decentralized consensus*.
- Pengujian dilakukan di lingkungan development (localhost), bukan production server.
- Dataset pedagang merupakan data sintetis (Faker), bukan data real Desa Adat.
- Tidak ada pengujian beban (load testing) dengan concurrent users.
- AES key management masih sederhana (file .env).

## Future Work

- Migrasi ke blockchain terdistribusi (Hyperledger Fabric) untuk multi-desa adat.
- Pengujian di lingkungan production dengan data nyata dan load testing.
- Implementasi Key Management System (KMS) untuk rotasi kunci AES.
- Integrasi dengan Sistem Informasi Desa (SID) nasional.
- Penelitian perbandingan AES-256-CBC vs AES-256-GCM (authenticated encryption) untuk konteks retribusi.
- Analisis forensik digital menggunakan blockchain audit trail sebagai alat bukti hukum.

---

# 30. Kesimpulan

Sistem Manajemen Retribusi Desa Adat Bali (MLSF-ISEF) merupakan platform web berbasis CodeIgniter 4.7 yang mengintegrasikan tiga lapisan keamanan utama: (1) enkripsi AES-256-CBC untuk seluruh data PII pedagang dan nominal transaksi yang tersimpan di database MySQL, (2) blockchain SHA-256 append-only sebagai audit trail immutable untuk setiap aktivitas kritis (login, tambah pedagang, pembayaran), dan (3) RBAC berbasis session dengan AuthFilter yang mencatat setiap keputusan akses ke tabel `security_events`.

Keunggulan utama sistem ini terletak pada integrasi framework evaluasi keamanan enam skenario (T1–T6) yang dapat dieksekusi langsung dari antarmuka aplikasi, menghasilkan data statistik terukur (mean, median, standar deviasi, P95, Cohen's d, throughput MB/s) untuk keperluan penelitian ilmiah. Sistem ini dirancang untuk menjawab permasalahan keamanan data pada sistem retribusi pemerintahan lokal yang umumnya tidak menerapkan enkripsi PII, sekaligus menyediakan fondasi empiris bagi penelitian keamanan e-government di lingkungan Desa Adat Bali yang dapat dipublikasikan pada jurnal terindeks Scopus.
