<?php
namespace App\Controllers;

class Laporan extends BaseController
{
    public function index(): string
    {
        return view('laporan/index', ['title' => 'Laporan Pendapatan']);
    }

    /** Export CSV (Excel-compatible) */
    public function exportCsv(): \CodeIgniter\HTTP\ResponseInterface
    {
        $bulan = (int) $this->request->getGet('bulan') ?: (int) date('m');
        $tahun = (int) $this->request->getGet('tahun') ?: (int) date('Y');

        $rows = $this->getLaporanData($bulan, $tahun);
        $bulanLabel = sprintf('%02d', $bulan);

        $csv  = "\xEF\xBB\xBF"; // UTF-8 BOM for Excel
        $csv .= "Lokasi,Tarif (Rp),Bulan,Tahun,Status,Tanggal Bayar,Metode,TX Ref\n";
        foreach ($rows as $r) {
            $csv .= implode(',', [
                '"' . $r['lokasi_nama']   . '"',
                $r['tarif_bulanan'],
                $r['bulan'],
                $r['tahun'],
                $r['status'],
                '"' . ($r['tanggal_bayar'] ?? '-') . '"',
                $r['metode'] ?? '-',
                $r['tx_ref'] ?? '-',
            ]) . "\n";
        }

        return $this->response
            ->setHeader('Content-Disposition', "attachment; filename=\"laporan-{$tahun}-{$bulanLabel}.csv\"")
            ->setContentType('text/csv; charset=utf-8')
            ->setBody($csv);
    }

    /** Export PDF (print-ready HTML) */
    public function exportPdf(): string
    {
        $bulan = (int) $this->request->getGet('bulan') ?: (int) date('m');
        $tahun = (int) $this->request->getGet('tahun') ?: (int) date('Y');

        $rows = $this->getLaporanData($bulan, $tahun);

        return view('laporan/print', [
            'title'  => "Laporan Retribusi — {$bulan}/{$tahun}",
            'rows'   => $rows,
            'bulan'  => $bulan,
            'tahun'  => $tahun,
        ]);
    }

    private function getLaporanData(int $bulan, int $tahun): array
    {
        return \Config\Database::connect()->query("
            SELECT p.lokasi_nama, p.tarif_bulanan,
                   t.bulan, t.tahun, t.status, t.tanggal_bayar,
                   tx.metode, tx.tx_ref
            FROM   tagihan t
            JOIN   pedagang p  ON p.id = t.pedagang_id
            LEFT   JOIN transaksi tx ON tx.tagihan_id = t.id
            WHERE  t.bulan = ? AND t.tahun = ?
            ORDER  BY p.lokasi_nama ASC
        ", [$bulan, $tahun])->getResultArray();
    }
}
