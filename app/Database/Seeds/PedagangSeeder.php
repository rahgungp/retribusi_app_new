<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Libraries\AESLibrary;

/**
 * PedagangBulkSeeder — generates 500 realistic pedagang records with
 * properly AES-256-CBC encrypted fields, for representative T1-T6
 * benchmark / analysis data (replaces the 50-record demo seeder).
 *
 * Truncates the table first, so every row is guaranteed to be valid
 * ciphertext produced by the exact same AESLibrary the app uses —
 * no leftover/malformed rows from earlier manual testing.
 */
class PedagangBulkSeeder extends Seeder
{
    private const TOTAL = 500;

    // Common Balinese given-name pools (synthetic, not real individuals)
    private array $maleGiven   = ['Wayan', 'Made', 'Nyoman', 'Ketut', 'Putu', 'Kadek'];
    private array $femaleGiven = ['Wayan', 'Made', 'Nyoman', 'Ketut', 'Putu', 'Kadek'];
    private array $names = [
        'Sudirta','Artini','Sujana','Purnami','Wirawan','Suarjana','Artawan','Santika',
        'Budiana','Sukerta','Pratama','Supartha','Aryasa','Suamba','Suteja','Suparta',
        'Mariasa','Wardana','Juniarta','Darmawati','Arjawa','Swara','Widana','Sriani',
        'Guna','Darma','Yoga','Karma','Wijaya','Budiartini','Sudirga','Ariani','Semara',
        'Sariasih','Mahendra','Pertiwi','Astawa','Wardani','Suriawan','Rahayu','Diarta',
        'Partini','Putrawan','Sukarniti','Purnawan','Suwarni','Mahardika','Latri',
        'Sumertha','Sulistiani','Kertiasih','Dwipayana','Sukendra','Wibawa','Sujati',
    ];

    private array $lokasi = [
        ['Pasar Badung Blok A',      -8.65793, 115.21748, 75000],
        ['Pasar Kumbasari Lt.1',     -8.65800, 115.21820, 65000],
        ['Pasar Kreneng Blok B',     -8.66520, 115.22240, 60000],
        ['Pasar Sanglah Blok C',     -8.67140, 115.21080, 55000],
        ['Pasar Sindhu Sanur',       -8.69430, 115.25800, 70000],
        ['Pasar Anyarsari Blok D',   -8.66280, 115.20950, 50000],
        ['Pasar Ketapian Blok E',    -8.67340, 115.21000, 50000],
        ['Pasar Merta Sari Renon',   -8.67780, 115.23110, 55000],
        ['Pasar Carang Sari',        -8.65410, 115.19680, 45000],
        ['Pasar Intaran Sanur',      -8.69050, 115.25100, 60000],
        ['Pasar Kuta Blok F',        -8.72360, 115.16860, 80000],
        ['Pasar Ubud Sentral',       -8.50690, 115.26250, 65000],
        ['Pasar Gianyar Kota',       -8.53850, 115.32960, 55000],
        ['Pasar Tabanan Baru',       -8.54160, 115.12640, 50000],
        ['Pasar Klungkung Semarapura', -8.53730, 115.40340, 45000],
        ['Pasar Mengwi Badung',      -8.55600, 115.16600, 55000],
        ['Pasar Sukawati Gianyar',   -8.57800, 115.29500, 50000],
        ['Pasar Negara Jembrana',    -8.35800, 114.59200, 40000,],
        ['Pasar Singaraja Buleleng', -8.11200, 115.08800, 45000],
        ['Pasar Amlapura Karangasem', -8.45100, 115.61900, 40000],
    ];

    public function run(): void
    {
        $aes = new AESLibrary();

        // Clean slate — every row below is freshly, correctly encrypted.
        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        $this->db->table('pedagang')->truncate();
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');

        $now      = time();
        $batch    = [];
        $perLoc   = (int) ceil(self::TOTAL / count($this->lokasi));
        $counter  = 0;

        foreach ($this->lokasi as [$lokasiNama, $baseLat, $baseLng, $tarifBase]) {
            for ($i = 1; $i <= $perLoc && $counter < self::TOTAL; $i++, $counter++) {
                $isMale   = random_int(0, 1) === 0;
                $prefix   = $isMale ? 'I' : 'Ni';
                $given    = $isMale
                    ? $this->maleGiven[array_rand($this->maleGiven)]
                    : $this->femaleGiven[array_rand($this->femaleGiven)];
                $surname  = $this->names[array_rand($this->names)];
                $nama     = "{$prefix} {$given} {$surname}";

                $nik      = $this->generateNik($isMale, $counter);
                $noHp     = '0812' . str_pad((string) random_int(0, 99999999), 8, '0', STR_PAD_LEFT);

                $lat      = $baseLat + (random_int(-80, 80) / 100000);
                $lng      = $baseLng + (random_int(-80, 80) / 100000);
                $tarif    = $tarifBase + (random_int(-1, 2) * 5000);
                $status   = random_int(1, 100) <= 92 ? 'aktif' : 'nonaktif';

                // Spread created_at over the last ~180 days for realistic history
                $createdAt = date('Y-m-d H:i:s', $now - random_int(0, 180 * 86400));

                $batch[] = [
                    'nama_terenkripsi'  => $aes->encrypt($nama),
                    'nik_terenkripsi'   => $aes->encrypt($nik),
                    'no_hp_terenkripsi' => $aes->encrypt($noHp),
                    'lokasi_nama'       => $lokasiNama . '-' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                    'lat'               => $lat,
                    'lng'               => $lng,
                    'tarif_bulanan'     => $tarif,
                    'status'            => $status,
                    'created_at'        => $createdAt,
                ];

                // Flush every 100 rows to keep memory/query size sane
                if (count($batch) >= 100) {
                    $this->db->table('pedagang')->insertBatch($batch);
                    $batch = [];
                }
            }
        }

        if ($batch) {
            $this->db->table('pedagang')->insertBatch($batch);
        }

        echo "✓ {$counter} pedagang berhasil dimasukkan (data terenkripsi AES-256-CBC, tersebar di " . count($this->lokasi) . " lokasi pasar)\n";
    }

    /**
     * Generate a structurally plausible 16-digit Indonesian NIK
     * (province+regency+kecamatan / DDMMYY(+40 for female) / sequence).
     * Synthetic — not tied to any real person.
     */
    private function generateNik(bool $isMale, int $seq): string
    {
        $wilayah = '51' . str_pad((string) random_int(1, 9), 2, '0', STR_PAD_LEFT) . str_pad((string) random_int(1, 9), 2, '0', STR_PAD_LEFT);
        $day     = random_int(1, 28) + ($isMale ? 0 : 40);
        $month   = random_int(1, 12);
        $year    = random_int(65, 99);
        $dob     = str_pad((string) $day, 2, '0', STR_PAD_LEFT)
                 . str_pad((string) $month, 2, '0', STR_PAD_LEFT)
                 . str_pad((string) $year, 2, '0', STR_PAD_LEFT);
        $seqPart = str_pad((string) (($seq % 9999) + 1), 4, '0', STR_PAD_LEFT);

        return $wilayah . $dob . $seqPart;
    }
}
