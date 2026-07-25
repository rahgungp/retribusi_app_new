<?php
namespace App\Controllers;

use App\Libraries\SecurityAnalyzer;

/**
 * Analisis — Security Evaluation Controller v2.0
 *
 * Endpoints:
 *   GET  /analisis                → Dashboard view
 *   GET  /analisis/benchmark      → T1: AES Performance
 *   GET  /analisis/db-performance → T2: Database Performance (scenario param)
 *   GET  /analisis/storage        → T3: Storage Overhead
 *   GET  /analisis/security       → T4: Security Assessment (OWASP)
 *   GET  /analisis/blockchain     → T5: Blockchain Integrity
 *   GET  /analisis/compare        → T6: Comparative Analysis
 *   POST /analisis/run            → Full report (all T1–T6)
 *   GET  /analisis/history        → Scan history (last 50)
 *   GET  /analisis/realtime-aes   → Live AES metrics from DB
 *   GET  /analisis/scenarios      → Dataset scenario definitions
 */
class Analisis extends BaseController
{
    private SecurityAnalyzer $analyzer;

    public function index(): string
    {
        return view('analisis/index', [
            'title'    => 'Analisis Keamanan',
            'subtitle' => 'Integrated Security Evaluation Framework — Scopus Research Edition',
        ]);
    }

    /** T1 — AES-256-CBC Performance Benchmark */
    public function benchmark(): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->initAnalyzer();
        $iterations = $this->clampInt($this->request->getGet('iterations'), 10, 200, 50);
        $sizesParam  = $this->request->getGet('sizes');
        $sizes       = $sizesParam
            ? array_filter(array_map('intval', explode(',', $sizesParam)))
            : [64, 256, 1024, 10240, 102400, 512000, 1048576];

        return $this->json($this->analyzer->runAesBenchmark($sizes, $iterations));
    }

    /** T2 — Database Performance (Real DB + Synthetic Datasets) */
    public function dbPerformance(): \CodeIgniter\HTTP\ResponseInterface
    {
        set_time_limit(120);
        $this->initAnalyzer();
        $scenario = $this->request->getGet('scenario') ?? 'medium';
        $allowed  = ['small', 'medium', 'large', 'very_large', 'stress'];
        $scenario = in_array($scenario, $allowed, true) ? $scenario : 'medium';

        return $this->json($this->analyzer->runDatabasePerformanceTest($scenario));
    }

    /** T3 — Storage Overhead (Plaintext vs Ciphertext) */
    public function storage(): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->initAnalyzer();
        return $this->json($this->analyzer->runStorageOverheadTest());
    }

    /** T4 — Security Vulnerability Assessment (OWASP Top 10) */
    public function security(): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->initAnalyzer();
        return $this->json($this->analyzer->runSecurityAssessment());
    }

    /** T5 — Blockchain Integrity Test */
    public function blockchain(): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->initAnalyzer();
        return $this->json($this->analyzer->runBlockchainIntegrityTest());
    }

    /** T6 — Comparative Analysis (Without AES vs With AES) */
    public function compare(): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->initAnalyzer();
        $iterations = $this->clampInt($this->request->getGet('iterations'), 5, 100, 20);
        return $this->json($this->analyzer->runComparativeAnalysis($iterations));
    }

    /** Full Report — all T1–T6 */
    public function run(): \CodeIgniter\HTTP\ResponseInterface
    {
        set_time_limit(300);
        $this->initAnalyzer();
        return $this->json($this->analyzer->generateFullReport());
    }

    /** Scan history from security_scan_results */
    public function history(): \CodeIgniter\HTTP\ResponseInterface
    {
        $db     = \Config\Database::connect();
        $limit  = $this->clampInt($this->request->getGet('limit'), 1, 200, 50);
        $type   = $this->request->getGet('type');

        $builder = $db->table('security_scan_results')->orderBy('scanned_at', 'DESC')->limit($limit);
        if ($type) $builder->where('scan_type', $type);

        return $this->json($builder->get()->getResultArray());
    }

    /**
     * Decision/audit log — every REJECTED / DENIED / ALERT branch produced
     * by Algorithm 1 (input validation, authentication, blockchain
     * integrity). This is the runtime evidence for the paper's
     * "[Decision]" steps.
     */
    public function events(): \CodeIgniter\HTTP\ResponseInterface
    {
        $db       = \Config\Database::connect();
        $limit    = $this->clampInt($this->request->getGet('limit'), 1, 500, 100);
        $decision = $this->request->getGet('decision'); // REJECTED | DENIED | ALERT
        $type     = $this->request->getGet('type');

        $builder = $db->table('security_events')->orderBy('created_at', 'DESC')->limit($limit);
        if ($decision) $builder->where('decision', $decision);
        if ($type)     $builder->where('event_type', $type);

        $rows = $builder->get()->getResultArray();

        $summary = $db->table('security_events')
            ->select('decision, COUNT(*) as total')
            ->groupBy('decision')
            ->get()->getResultArray();

        return $this->json([
            'timestamp' => date('c'),
            'summary'   => $summary,
            'rows'      => $rows,
        ]);
    }

    /** Live AES metrics from aes_metrics table (real DB operations) */
    public function realtimeAes(): \CodeIgniter\HTTP\ResponseInterface
    {
        $db   = \Config\Database::connect();
        $rows = $db->query("
            SELECT operation,
                   payload_size_bytes,
                   COUNT(*)            AS total_ops,
                   AVG(duration_ms)    AS avg_ms,
                   MIN(duration_ms)    AS min_ms,
                   MAX(duration_ms)    AS max_ms,
                   STDDEV(duration_ms) AS std_ms,
                   MAX(created_at)     AS last_seen
            FROM   aes_metrics
            WHERE  created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
            GROUP  BY operation, payload_size_bytes
            ORDER  BY payload_size_bytes ASC
        ")->getResultArray();

        return $this->json([
            'source'    => 'aes_metrics table (real DB operations, last 24h)',
            'timestamp' => date('c'),
            'rows'      => $rows,
        ]);
    }

    /** Dataset scenario definitions */
    public function scenarios(): \CodeIgniter\HTTP\ResponseInterface
    {
        return $this->json([
            'scenarios' => [
                ['id' => 'small',      'label' => 'Small Dataset',      'records' =>    100],
                ['id' => 'medium',     'label' => 'Medium Dataset',     'records' =>  1_000],
                ['id' => 'large',      'label' => 'Large Dataset',      'records' => 10_000],
                ['id' => 'very_large', 'label' => 'Very Large Dataset', 'records' => 50_000],
                ['id' => 'stress',     'label' => 'Stress Test',        'records' => 100_000],
            ],
            'note' => 'T2 uses real DB for live metrics; scalability to stress-test sizes is projected via linear extrapolation from measured batch benchmarks.',
        ]);
    }

    /** Legacy routes kept for backward compatibility */
    public function leakage(): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->initAnalyzer();
        return $this->json($this->analyzer->runSecurityAssessment()['sensitive_data_exposure'] ?? []);
    }

    public function apiLeakage(): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->initAnalyzer();
        return $this->json($this->analyzer->runSecurityAssessment()['api_leakage'] ?? []);
    }

    public function session(): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->initAnalyzer();
        return $this->json($this->analyzer->runSecurityAssessment()['session_security'] ?? []);
    }

    public function injection(): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->initAnalyzer();
        return $this->json($this->analyzer->runSecurityAssessment()['sql_injection'] ?? []);
    }

    // ── Helpers ─────────────────────────────────────────────────────────

    private function initAnalyzer(): void
    {
        $this->analyzer = new SecurityAnalyzer();
    }

    private function clampInt(mixed $val, int $min, int $max, int $default): int
    {
        $v = (int) ($val ?? $default);
        return max($min, min($max, $v));
    }
}
