<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ── Public routes ──────────────────────────────────────────────────────────
$routes->get('/',              'Home::index');
$routes->get('/login',         'Login::index');
$routes->post('/login',        'Login::postLogin');
$routes->get('/logout',        'Login::logout');
$routes->get('/register',      'Login::register');
$routes->post('/register',     'Login::postRegister');
$routes->get('/set-lang/(:alpha)', 'Home::setLang/$1');

// ── Protected routes (require auth filter) ─────────────────────────────────
$routes->group('', ['filter' => 'auth'], function ($routes) {

    // Dashboard
    $routes->get('/dashboard', 'Dashboard::index');

    // Retribusi — Pedagang
    $routes->get('/retribusi/pedagang',            'Retribusi::pedagang');
    $routes->post('/retribusi/pedagang',           'Retribusi::storePedagang');
    $routes->post('/retribusi/pedagang/(:num)',     'Retribusi::updatePedagang/$1');
    $routes->delete('/retribusi/pedagang/(:num)',   'Retribusi::deletePedagang/$1');

    // Retribusi — Tagihan
    $routes->get('/retribusi/tagihan',             'Retribusi::tagihan');
    $routes->post('/retribusi/tagihan/generate',   'Retribusi::generateTagihan');

    // Retribusi — Transaksi
    $routes->get('/retribusi/transaksi',           'Retribusi::transaksi');
    $routes->post('/retribusi/bayar',              'Retribusi::bayar');
    $routes->get('/retribusi/verify/(:any)',        'Retribusi::verifyTx/$1');

    // Blockchain audit trail page
    $routes->get('/blockchain',                    'Retribusi::blockchain');

    // Laporan
    $routes->get('/laporan',                       'Laporan::index');
    $routes->get('/laporan/export-csv',            'Laporan::exportCsv');
    $routes->get('/laporan/export-pdf',            'Laporan::exportPdf');

    // Analisis Keamanan — Security Evaluation Framework v2.0
    $routes->group('/analisis', function ($routes) {
        $routes->get('',               'Analisis::index');
        $routes->get('/',              'Analisis::index');

        // ── Core Test Suites (T1–T6) ──────────────────────────────────
        $routes->get('benchmark',      'Analisis::benchmark');      // T1: AES Performance
        $routes->get('db-performance', 'Analisis::dbPerformance');  // T2: DB Performance (real + synthetic)
        $routes->get('storage',        'Analisis::storage');        // T3: Storage Overhead
        $routes->get('security',       'Analisis::security');       // T4: OWASP Security Assessment
        $routes->get('blockchain',     'Analisis::blockchain');     // T5: Blockchain Integrity
        $routes->get('compare',        'Analisis::compare');        // T6: Comparative Analysis

        // ── Full Suite & History ──────────────────────────────────────
        $routes->post('run',           'Analisis::run');            // All T1–T6
        $routes->get('history',        'Analisis::history');        // Scan history
        $routes->get('events',         'Analisis::events');         // Decision/audit log (REJECTED/DENIED/ALERT)
        $routes->get('realtime-aes',   'Analisis::realtimeAes');    // Live AES metrics from DB
        $routes->get('scenarios',      'Analisis::scenarios');      // Dataset scenario definitions

        // ── Legacy compatibility routes ───────────────────────────────
        $routes->get('leakage',        'Analisis::leakage');
        $routes->get('api-leakage',    'Analisis::apiLeakage');
        $routes->get('session',        'Analisis::session');
        $routes->get('injection',      'Analisis::injection');
    });

    // JSON API
    $routes->group('/api', function ($routes) {
        $routes->get('dashboard/pendapatan',       'Api::pendapatan');
        $routes->get('dashboard/metode',           'Api::metode');
        $routes->get('dashboard/tagihan-status',   'Api::tagihanStatus');
        $routes->get('pedagang',                   'Api::pedagang');
        $routes->get('tagihan',                    'Api::tagihan');
        $routes->get('blockchain/verify/(:any)',   'Api::verifyTx/$1');
        $routes->get('blockchain/chain',           'Api::verifyChain');
        $routes->get('laporan',                    'Api::laporan');
        $routes->get('aes-metrics',                'Api::aesMetrics');
    });
});
