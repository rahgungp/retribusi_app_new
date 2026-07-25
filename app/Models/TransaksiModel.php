<?php
namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table         = 'transaksi';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'tagihan_id', 'tx_ref', 'metode',
        'nominal_terenkripsi', 'status', 'created_at',
    ];
    protected $useTimestamps = false;
}
