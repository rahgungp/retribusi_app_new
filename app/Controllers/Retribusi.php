<?php
namespace App\Controllers;

use App\Models\PedagangModel;
use App\Models\TagihanModel;
use App\Models\TransaksiModel;

/**
 * Retribusi — consolidated CRUD for Pedagang, Tagihan, and Transaksi.
 */
class Retribusi extends BaseController
{
    // ── PEDAGANG ──────────────────────────────────────────────────────────

    public function pedagang(): string
    {
        $model = new PedagangModel();
        $list  = array_map(fn($r) => $this->decryptPedagang($r), $model->orderBy('created_at', 'DESC')->findAll());

        return view('retribusi/pedagang', [
            'title'    => 'Data Pedagang',
            'pedagang' => $list,
        ]);
    }

    public function storePedagang(): \CodeIgniter\HTTP\ResponseInterface
    {
        if (!$this->validate([
            'nama'  => 'required|min_length[3]',
            'nik'   => 'required|exact_length[16]',
            'no_hp' => 'required',
            'lat'   => 'required|decimal',
            'lng'   => 'required|decimal',
        ])) {
            $this->logSecurityEvent(
                eventType: 'INPUT_VALIDATION_FAILED',
                decision: 'REJECTED',
                severity: 'low',
                description: 'Form tambah pedagang tidak lolos validasi input.',
                context: ['errors' => $this->validator->getErrors()],
            );
            return $this->json(['success' => false, 'errors' => $this->validator->getErrors()], 422);
        }

        $model = new PedagangModel();
        $model->insert([
            'nama_terenkripsi'  => $this->aes->encrypt($this->request->getPost('nama')),
            'nik_terenkripsi'   => $this->aes->encrypt($this->request->getPost('nik')),
            'no_hp_terenkripsi' => $this->aes->encrypt($this->request->getPost('no_hp')),
            'lokasi_nama'       => $this->request->getPost('lokasi_nama'),
            'lat'               => $this->request->getPost('lat'),
            'lng'               => $this->request->getPost('lng'),
            'tarif_bulanan'     => (int) $this->request->getPost('tarif_bulanan') ?: 50000,
            'status'            => 'aktif',
            'created_at'        => date('Y-m-d H:i:s'),
        ]);

        $this->blockchain->addBlock(
            txRef: 'PEDAGANG-ADD-' . time(),
            eventType: 'PEDAGANG_ADDED',
            data: ['lokasi' => $this->request->getPost('lokasi_nama'), 'user_id' => session()->get('user_id')],
        );

        return $this->json(['success' => true, 'message' => 'Pedagang berhasil ditambahkan.']);
    }

    public function updatePedagang(int $id): \CodeIgniter\HTTP\ResponseInterface
    {
        if (!$this->validate([
            'nama'  => 'required|min_length[3]',
            'no_hp' => 'required',
        ])) {
            $this->logSecurityEvent(
                eventType: 'INPUT_VALIDATION_FAILED',
                decision: 'REJECTED',
                severity: 'low',
                description: 'Form ubah pedagang (ID ' . $id . ') tidak lolos validasi input.',
                context: ['errors' => $this->validator->getErrors()],
            );
            return $this->json(['success' => false, 'errors' => $this->validator->getErrors()], 422);
        }

        $model = new PedagangModel();
        $model->update($id, [
            'nama_terenkripsi'  => $this->aes->encrypt($this->request->getPost('nama')),
            'no_hp_terenkripsi' => $this->aes->encrypt($this->request->getPost('no_hp')),
            'lokasi_nama'       => $this->request->getPost('lokasi_nama'),
            'tarif_bulanan'     => (int) $this->request->getPost('tarif_bulanan'),
            'status'            => $this->request->getPost('status'),
        ]);

        return $this->json(['success' => true, 'message' => 'Data pedagang diperbarui.']);
    }

    public function deletePedagang(int $id): \CodeIgniter\HTTP\ResponseInterface
    {
        (new PedagangModel())->delete($id);
        return $this->json(['success' => true]);
    }

    // ── TAGIHAN ───────────────────────────────────────────────────────────

    public function tagihan(): string
    {
        $db   = \Config\Database::connect();
        $rows = $db->query("
            SELECT t.*, p.lokasi_nama, p.tarif_bulanan,
                   p.nama_terenkripsi
            FROM   tagihan t
            JOIN   pedagang p ON p.id = t.pedagang_id
            ORDER  BY t.tahun DESC, t.bulan DESC
        ")->getResultArray();

        $rows = array_map(function ($r) {
            $r['nama'] = $this->aes->decrypt($r['nama_terenkripsi']);
            return $r;
        }, $rows);

        return view('retribusi/tagihan', [
            'title'   => 'Tagihan Bulanan',
            'tagihan' => $rows,
        ]);
    }

    public function generateTagihan(): \CodeIgniter\HTTP\ResponseInterface
    {
        $bulan = (int) $this->request->getPost('bulan');
        $tahun = (int) $this->request->getPost('tahun');

        if ($bulan < 1 || $bulan > 12 || $tahun < 2020) {
            $this->logSecurityEvent(
                eventType: 'INPUT_VALIDATION_FAILED',
                decision: 'REJECTED',
                severity: 'low',
                description: 'Parameter generate tagihan tidak valid.',
                context: ['bulan' => $bulan, 'tahun' => $tahun],
            );
            return $this->json(['success' => false, 'message' => 'Bulan/tahun tidak valid.'], 422);
        }

        $pedagangModel = new PedagangModel();
        $tagihanModel  = new TagihanModel();
        $list          = $pedagangModel->where('status', 'aktif')->findAll();
        $jatuhTempo    = sprintf('%d-%02d-%02d', $tahun, $bulan, 20);
        $created       = 0;

        foreach ($list as $p) {
            $exists = $tagihanModel
                ->where('pedagang_id', $p['id'])
                ->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->first();

            if (!$exists) {
                $tagihanModel->insert([
                    'pedagang_id'         => $p['id'],
                    'bulan'               => $bulan,
                    'tahun'               => $tahun,
                    'status'              => 'pending',
                    'tanggal_jatuh_tempo' => $jatuhTempo,
                ]);
                $created++;
            }
        }

        return $this->json(['success' => true, 'created' => $created,
            'message' => "{$created} tagihan berhasil dibuat."]);
    }

    // ── TRANSAKSI ─────────────────────────────────────────────────────────

    public function transaksi(): string
    {
        $db   = \Config\Database::connect();
        $rows = $db->query("
            SELECT tx.*, t.bulan, t.tahun, p.lokasi_nama
            FROM   transaksi tx
            JOIN   tagihan t  ON t.id  = tx.tagihan_id
            JOIN   pedagang p ON p.id  = t.pedagang_id
            ORDER  BY tx.created_at DESC
            LIMIT  200
        ")->getResultArray();

        $rows = array_map(fn($r) => $this->decryptNominal($r), $rows);

        return view('retribusi/transaksi', [
            'title'     => 'Transaksi Pembayaran',
            'transaksi' => $rows,
        ]);
    }

    public function bayar(): \CodeIgniter\HTTP\ResponseInterface
    {
        $tagihanId = $this->request->getPost('tagihan_id');
        $metode    = $this->request->getPost('metode');
        $nominal   = (float) $this->request->getPost('nominal');

        // [Decision] Step 2 of Algorithm 1 — input validation
        if (!$tagihanId || !in_array($metode, ['qris', 'cash']) || $nominal <= 0) {
            $this->logSecurityEvent(
                eventType: 'INPUT_VALIDATION_FAILED',
                decision: 'REJECTED',
                severity: 'low',
                description: 'Data pembayaran tidak valid (tagihan_id/metode/nominal).',
                context: ['tagihan_id' => $tagihanId, 'metode' => $metode, 'nominal' => $nominal],
            );
            return $this->json(['success' => false, 'message' => 'Data pembayaran tidak valid.'], 422);
        }

        $tagihanModel = new TagihanModel();
        $tagihan      = $tagihanModel->find($tagihanId);

        // [Decision] Reject transactions against a non-existent or already-settled invoice
        if (!$tagihan || $tagihan['status'] === 'lunas') {
            $this->logSecurityEvent(
                eventType: 'INVALID_TRANSACTION_STATE',
                decision: 'REJECTED',
                severity: 'medium',
                description: 'Percobaan bayar pada tagihan yang tidak ditemukan atau sudah lunas.',
                context: ['tagihan_id' => $tagihanId],
            );
            return $this->json(['success' => false, 'message' => 'Tagihan tidak ditemukan atau sudah lunas.'], 404);
        }

        $txRef      = 'TX-' . strtoupper($metode) . '-' . date('YmdHis') . '-' . random_int(1000, 9999);
        $nominalEnc = $this->aes->encrypt((string) $nominal);

        (new TransaksiModel())->insert([
            'tagihan_id'          => $tagihanId,
            'tx_ref'              => $txRef,
            'metode'              => $metode,
            'nominal_terenkripsi' => $nominalEnc,
            'status'              => 'sukses',
            'created_at'          => date('Y-m-d H:i:s'),
        ]);

        $tagihanModel->update($tagihanId, [
            'status'       => 'lunas',
            'tanggal_bayar'=> date('Y-m-d H:i:s'),
        ]);

        $block = $this->blockchain->addBlock(
            txRef: $txRef,
            eventType: 'PAYMENT_' . strtoupper($metode),
            data: ['tagihan_id' => $tagihanId, 'nominal' => $nominal, 'metode' => $metode],
            encryptedData: $nominalEnc,
        );

        return $this->json([
            'success'      => true,
            'tx_ref'       => $txRef,
            'block_number' => $block['block_number'],
            'block_hash'   => $block['block_hash'],
            'latency_ms'   => round($block['latency_ms'], 3),
            'message'      => 'Pembayaran berhasil dicatat.',
        ]);
    }

    public function verifyTx(string $txRef): \CodeIgniter\HTTP\ResponseInterface
    {
        return $this->json($this->blockchain->verifyTx($txRef));
    }

    // ── BLOCKCHAIN LOG ────────────────────────────────────────────────────

    public function blockchain(): string
    {
        $blocks = $this->blockchain->getRecentBlocks(100);
        $chain  = $this->blockchain->verifyChain();

        return view('retribusi/blockchain', [
            'title'  => 'Blockchain Audit Trail',
            'blocks' => $blocks,
            'chain'  => $chain,
        ]);
    }
}
