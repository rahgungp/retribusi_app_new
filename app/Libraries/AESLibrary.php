<?php
namespace App\Libraries;

use Config\Database;

class AESLibrary
{
    private string $key;
    private string $cipher = 'AES-256-CBC';

    public function __construct()
    {
        $rawKey = env('APP_AES_KEY', '');
        if (strlen($rawKey) < 32) {
            throw new \RuntimeException('APP_AES_KEY must be at least 32 characters.');
        }
        $this->key = substr(hash('sha256', $rawKey, true), 0, 32);
    }

    public function encrypt(string $plaintext): string
    {
        $start = hrtime(true);
        $iv    = random_bytes(openssl_cipher_iv_length($this->cipher));
        $ct    = openssl_encrypt($plaintext, $this->cipher, $this->key, OPENSSL_RAW_DATA, $iv);
        $enc   = base64_encode($iv . $ct);
        $ms    = (hrtime(true) - $start) / 1_000_000;

        $this->logMetric('encrypt', strlen($plaintext), $ms);
        return $enc;
    }

    public function decrypt(string $ciphertext): string
    {
        $start  = hrtime(true);
        $data   = base64_decode($ciphertext, true);
        $ivLen  = openssl_cipher_iv_length($this->cipher);

        if ($data === false || strlen($data) <= $ivLen) {
            log_message('warning', 'AESLibrary::decrypt received malformed ciphertext (length ' . strlen((string) $data) . ', expected > ' . $ivLen . ').');
            return '[data tidak valid]';
        }

        $iv     = substr($data, 0, $ivLen);
        $enc    = substr($data, $ivLen);
        $plain  = openssl_decrypt($enc, $this->cipher, $this->key, OPENSSL_RAW_DATA, $iv);
        $ms     = (hrtime(true) - $start) / 1_000_000;

        $this->logMetric('decrypt', strlen($ciphertext), $ms);
        return $plain !== false ? $plain : '[data tidak valid]';
    }

    /**
     * Run N-iteration benchmark for a given payload.
     * Returns detailed statistical metrics for research reporting.
     */
    public function benchmark(string $payload, int $iterations = 100): array
    {
        $encTimes  = [];
        $decTimes  = [];
        $memBefore = memory_get_usage(true);

        for ($i = 0; $i < $iterations; $i++) {
            $t1          = hrtime(true);
            $enc         = $this->encryptRaw($payload);
            $encTimes[]  = (hrtime(true) - $t1) / 1_000_000;

            $t2          = hrtime(true);
            $this->decryptRaw($enc);
            $decTimes[]  = (hrtime(true) - $t2) / 1_000_000;
        }

        $memAfter = memory_get_usage(true);

        return [
            'payload_size_bytes' => strlen($payload),
            'payload_size_label' => $this->formatBytes(strlen($payload)),
            'iterations'         => $iterations,
            'encrypt'            => $this->stats($encTimes, strlen($payload)),
            'decrypt'            => $this->stats($decTimes, strlen($payload)),
            'memory_delta_bytes' => $memAfter - $memBefore,
            'raw_encrypt_times'  => $encTimes,
            'raw_decrypt_times'  => $decTimes,
        ];
    }

    private function stats(array $times, int $bytes): array
    {
        $mean = array_sum($times) / count($times);
        return [
            'mean'           => $mean,
            'median'         => $this->median($times),
            'std'            => $this->stdDev($times),
            'min'            => min($times),
            'max'            => max($times),
            'p95'            => $this->percentile($times, 95),
            'throughput_mbps'=> ($bytes / 1_048_576) / ($mean / 1000),
        ];
    }

    private function encryptRaw(string $p): string
    {
        $iv = random_bytes(openssl_cipher_iv_length($this->cipher));
        return base64_encode($iv . openssl_encrypt($p, $this->cipher, $this->key, OPENSSL_RAW_DATA, $iv));
    }

    private function decryptRaw(string $c): string
    {
        $d    = base64_decode($c);
        $ivL  = openssl_cipher_iv_length($this->cipher);
        return openssl_decrypt(substr($d, $ivL), $this->cipher, $this->key, OPENSSL_RAW_DATA, substr($d, 0, $ivL)) ?: '';
    }

    private function logMetric(string $op, int $bytes, float $ms): void
    {
        try {
            Database::connect()->table('aes_metrics')->insert([
                'operation'          => $op,
                'payload_size_bytes' => $bytes,
                'duration_ms'        => $ms,
                'cipher'             => $this->cipher,
                'environment'        => ENVIRONMENT,
                'created_at'         => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable) {
            // Silently skip if DB not ready during benchmarks
        }
    }

    private function median(array $a): float
    {
        sort($a);
        $n = count($a);
        return ($n % 2 === 0) ? ($a[$n / 2 - 1] + $a[$n / 2]) / 2 : $a[(int)($n / 2)];
    }

    private function stdDev(array $a): float
    {
        $mean = array_sum($a) / count($a);
        return sqrt(array_sum(array_map(fn($x) => ($x - $mean) ** 2, $a)) / count($a));
    }

    private function percentile(array $a, float $p): float
    {
        sort($a);
        $idx   = ($p / 100) * (count($a) - 1);
        $lower = (int) floor($idx);
        $upper = (int) ceil($idx);
        return $lower === $upper ? $a[$lower] : $a[$lower] + ($a[$upper] - $a[$lower]) * ($idx - $lower);
    }

    private function formatBytes(int $b): string
    {
        if ($b < 1024) return "{$b} B";
        if ($b < 1_048_576) return round($b / 1024, 1) . ' KB';
        return round($b / 1_048_576, 2) . ' MB';
    }
}
