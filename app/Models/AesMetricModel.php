<?php
namespace App\Models;

use CodeIgniter\Model;

class AesMetricModel extends Model
{
    protected $table         = 'aes_metrics';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'operation', 'payload_size_bytes', 'duration_ms',
        'cipher', 'environment', 'created_at',
    ];
    protected $useTimestamps = false;
}
