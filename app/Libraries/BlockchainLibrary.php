<?php
namespace App\Libraries;

use CodeIgniter\Database\ConnectionInterface;
use App\Models\SecurityEventModel;

class BlockchainLibrary
{
    private ConnectionInterface $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    /**
     * Append a new block to the chain and return its metadata.
     */
    public function addBlock(string $txRef, string $eventType, array $data, string $encryptedData = ''): array
    {
        $start = hrtime(true);

        $prev        = $this->getLastBlock();
        $prevHash    = $prev ? $prev['block_hash'] : str_repeat('0', 64);
        $blockNumber = $prev ? ($prev['block_number'] + 1) : 1;

        $payload = json_encode([
            'tx_ref'     => $txRef,
            'event_type' => $eventType,
            'data_hash'  => hash('sha256', json_encode($data)),
            'encrypted'  => $encryptedData ? hash('sha256', $encryptedData) : null,
            'timestamp'  => date('Y-m-d H:i:s'),
            'prev_hash'  => $prevHash,
        ]);

        $blockHash = hash('sha256', $payload);

        $this->db->table('blockchain_log')->insert([
            'block_number'   => $blockNumber,
            'tx_ref'         => $txRef,
            'event_type'     => $eventType,
            'data_hash'      => hash('sha256', json_encode($data)),
            'encrypted_hash' => $encryptedData ? hash('sha256', $encryptedData) : null,
            'prev_hash'      => $prevHash,
            'block_hash'     => $blockHash,
            'timestamp'      => date('Y-m-d H:i:s'),
        ]);

        return [
            'block_number' => $blockNumber,
            'block_hash'   => $blockHash,
            'latency_ms'   => (hrtime(true) - $start) / 1_000_000,
        ];
    }

    /**
     * Verify full chain integrity from genesis to tip.
     */
    public function verifyChain(): array
    {
        $blocks = $this->db->table('blockchain_log')
            ->orderBy('block_number', 'ASC')
            ->get()
            ->getResultArray();

        $total    = count($blocks);
        $prevHash = str_repeat('0', 64);

        foreach ($blocks as $i => $block) {
            $expected = json_encode([
                'tx_ref'     => $block['tx_ref'],
                'event_type' => $block['event_type'],
                'data_hash'  => $block['data_hash'],
                'encrypted'  => $block['encrypted_hash'],
                'timestamp'  => $block['timestamp'],
                'prev_hash'  => $prevHash,
            ]);

            if (hash('sha256', $expected) !== $block['block_hash'] || $block['prev_hash'] !== $prevHash) {
                // [Decision] T5 integrity check failed — this is the
                // "IF hash mismatch found THEN Log(Integrity breach);
                // Flag_Alert" branch of Algorithm 1.
                (new SecurityEventModel())->record(
                    eventType: 'BLOCKCHAIN_INTEGRITY_BREACH',
                    decision: 'ALERT',
                    severity: 'critical',
                    description: 'Ketidaksesuaian hash terdeteksi pada block #' . $block['block_number'] . '. Rantai blockchain kemungkinan telah diubah (tamper).',
                    context: ['broken_at_block' => $block['block_number'], 'tx_ref' => $block['tx_ref']],
                );

                return [
                    'valid'           => false,
                    'broken_at_block' => $block['block_number'],
                    'total_blocks'    => $total,
                    'verified_blocks' => $i,
                ];
            }

            $prevHash = $block['block_hash'];
        }

        return [
            'valid'           => true,
            'broken_at_block' => null,
            'total_blocks'    => $total,
            'verified_blocks' => $total,
        ];
    }

    /**
     * Verify a single transaction reference.
     */
    public function verifyTx(string $txRef): array
    {
        $block = $this->db->table('blockchain_log')->where('tx_ref', $txRef)->get()->getRowArray();

        if (!$block) {
            return ['valid' => false, 'message' => 'Transaction not found in blockchain.'];
        }

        $prev     = $this->db->table('blockchain_log')
            ->where('block_number', $block['block_number'] - 1)
            ->get()->getRowArray();
        $prevHash = $prev ? $prev['block_hash'] : str_repeat('0', 64);

        $payload = json_encode([
            'tx_ref'     => $block['tx_ref'],
            'event_type' => $block['event_type'],
            'data_hash'  => $block['data_hash'],
            'encrypted'  => $block['encrypted_hash'],
            'timestamp'  => $block['timestamp'],
            'prev_hash'  => $prevHash,
        ]);

        return [
            'valid'        => hash('sha256', $payload) === $block['block_hash'],
            'block_number' => $block['block_number'],
            'block_hash'   => $block['block_hash'],
            'event_type'   => $block['event_type'],
            'timestamp'    => $block['timestamp'],
        ];
    }

    public function getRecentBlocks(int $limit = 50): array
    {
        return $this->db->table('blockchain_log')
            ->orderBy('block_number', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    private function getLastBlock(): ?array
    {
        $row = $this->db->table('blockchain_log')
            ->orderBy('block_number', 'DESC')
            ->limit(1)->get()->getRowArray();
        return $row ?: null;
    }
}
