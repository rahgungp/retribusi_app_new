<?php
namespace App\Controllers;

use App\Models\PedagangModel;
use App\Models\TagihanModel;
use App\Models\TransaksiModel;

/**
 * Api — RESTful JSON endpoints consumed by frontend charts and maps.
 */
class Api extends BaseController
{
    /** GET /api/dashboard/pendapatan — monthly revenue for last 6 months */
    public function pendapatan(): \CodeIgniter\HTTP\ResponseInterface
    {
        $db   = \Config\Database::connect();
        $rows = $db->query("
            SELECT DATE_FORMAT(t.tanggal_bayar, '%Y-%m') AS bulan,
                   COUNT(*)                              AS jumlah,
                   SUM(p.tarif_bulanan)                  AS total
            FROM   tagihan t
            JOIN   pedagang p ON p.id = t.pedagang_id
            WHERE  t.status = 'lunas'
              AND  t.tanggal_bayar >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            GROUP  BY bulan
            ORDER  BY bulan ASC
        ")->getResultArray();

        return $this->json($rows);
    }

    /** GET /api/dashboard/metode — QRIS vs Cash split */
    public function metode(): \CodeIgniter\HTTP\ResponseInterface
    {
        $db   = \Config\Database::connect();
        $rows = $db->query("
            SELECT metode, COUNT(*) AS jumlah
            FROM   transaksi
            WHERE  status = 'sukses'
            GROUP  BY metode
        ")->getResultArray();

        return $this->json($rows);
    }

    /** GET /api/dashboard/status — tagihan status breakdown */
    public function tagihanStatus(): \CodeIgniter\HTTP\ResponseInterface
    {
        $db   = \Config\Database::connect();
        $rows = $db->query("
            SELECT status, COUNT(*) AS jumlah
            FROM   tagihan
            GROUP  BY status
        ")->getResultArray();

        return $this->json($rows);
    }

    /** GET /api/pedagang — merchant list for map/datatable */
    public function pedagang(): \CodeIgniter\HTTP\ResponseInterface
    {
        $model = new PedagangModel();
        $raw   = $model->orderBy('created_at', 'DESC')->findAll();
        $list  = array_map(fn($r) => [
            'id'          => $r['id'],
            'nama'        => $this->aes->decrypt($r['nama_terenkripsi']),
            'lokasi_nama' => $r['lokasi_nama'],
            'lat'         => $r['lat'],
            'lng'         => $r['lng'],
            'tarif'       => $r['tarif_bulanan'],
            'status'      => $r['status'],
        ], $raw);

        return $this->json($list);
    }

    /** GET /api/tagihan — pending tagihan for payment form */
    public function tagihan(): \CodeIgniter\HTTP\ResponseInterface
    {
        $db   = \Config\Database::connect();
        $rows = $db->query("
            SELECT t.id, t.bulan, t.tahun, t.status, t.tanggal_jatuh_tempo,
                   p.lokasi_nama, p.tarif_bulanan
            FROM   tagihan t
            JOIN   pedagang p ON p.id = t.pedagang_id
            WHERE  t.status = 'pending'
            ORDER  BY t.tahun DESC, t.bulan DESC
        ")->getResultArray();

        return $this->json($rows);
    }

    /** GET /api/blockchain/verify/{txRef} */
    public function verifyTx(string $txRef): \CodeIgniter\HTTP\ResponseInterface
    {
        return $this->json($this->blockchain->verifyTx($txRef));
    }

    /** GET /api/blockchain/chain */
    public function verifyChain(): \CodeIgniter\HTTP\ResponseInterface
    {
        return $this->json($this->blockchain->verifyChain());
    }

    /** GET /api/laporan — report data for export */
    public function laporan(): \CodeIgniter\HTTP\ResponseInterface
    {
        $bulan = (int) $this->request->getGet('bulan') ?: (int) date('m');
        $tahun = (int) $this->request->getGet('tahun') ?: (int) date('Y');

        $db   = \Config\Database::connect();
        $rows = $db->query("
            SELECT p.lokasi_nama, p.tarif_bulanan,
                   t.bulan, t.tahun, t.status, t.tanggal_bayar,
                   tx.metode, tx.tx_ref
            FROM   tagihan t
            JOIN   pedagang p  ON p.id = t.pedagang_id
            LEFT   JOIN transaksi tx ON tx.tagihan_id = t.id
            WHERE  t.bulan = ? AND t.tahun = ?
            ORDER  BY p.lokasi_nama ASC
        ", [$bulan, $tahun])->getResultArray();

        return $this->json($rows);
    }

    /** GET /api/aes-metrics — longitudinal AES performance data */
    public function aesMetrics(): \CodeIgniter\HTTP\ResponseInterface
    {
        $db   = \Config\Database::connect();
        $rows = $db->query("
            SELECT operation, payload_size_bytes,
                   AVG(duration_ms)  AS avg_ms,
                   MIN(duration_ms)  AS min_ms,
                   MAX(duration_ms)  AS max_ms,
                   COUNT(*)          AS total
            FROM   aes_metrics
            WHERE  created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
            GROUP  BY operation, payload_size_bytes
            ORDER  BY payload_size_bytes ASC
        ")->getResultArray();

        return $this->json($rows);
    }
}
