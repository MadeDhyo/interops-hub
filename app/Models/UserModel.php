<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    // Sesuaiin sama kolom di database lo
    protected $allowedFields = ['username', 'nama_lengkap', 'nrp', 'role', 'password'];
}