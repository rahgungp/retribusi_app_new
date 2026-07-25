<?php
namespace App\Models;

use CodeIgniter\Model;

class PedagangModel extends Model
{
    protected $table         = 'pedagang';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'nama_terenkripsi', 'nik_terenkripsi', 'no_hp_terenkripsi',
        'lokasi_nama', 'lat', 'lng', 'tarif_bulanan', 'status', 'created_at',
    ];
    protected $useTimestamps = false;
}
