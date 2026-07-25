<?php
namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['nama_terenkripsi', 'email', 'password', 'role', 'created_at'];
    protected $useTimestamps = false;
}
