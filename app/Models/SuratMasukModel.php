<?php

namespace App\Models;

use CodeIgniter\Model;

class SuratMasukModel extends Model
{
    protected $table            = 'surat_masuk';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    // Pastikan kurung siku dan titik koma di bawah ini lengkap
    protected $allowedFields    = [
        'kepada', 'dari', 'perihal', 'tanggal_masuk', 'no_surat', 
        'no_dispo', 'disposisi_kabag', 'disposisi_kasubag', 'file_pdf', 'status'
    ];
    
    protected $useTimestamps    = false;
}