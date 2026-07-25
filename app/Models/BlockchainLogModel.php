<?php
namespace App\Models;

use CodeIgniter\Model;

class BlockchainLogModel extends Model
{
    protected $table         = 'blockchain_log';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'block_number', 'tx_ref', 'event_type',
        'data_hash', 'encrypted_hash', 'prev_hash', 'block_hash', 'timestamp',
    ];
    protected $useTimestamps = false;
}
