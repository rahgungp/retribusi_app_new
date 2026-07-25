<?php
namespace App\Models;

use CodeIgniter\Model;

class TagihanModel extends Model
{
    protected $table         = 'tagihan';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'pedagang_id', 'bulan', 'tahun', 'status',
        'tanggal_jatuh_tempo', 'tanggal_bayar',
    ];
    protected $useTimestamps = false;
}
