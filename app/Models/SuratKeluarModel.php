<?php
namespace App\Models;
use CodeIgniter\Model;

class SuratKeluarModel extends Model
{
    protected $table            = 'surat_keluar';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['kepada', 'no_surat', 'tanggal_surat', 'dari', 'tanggal_input', 'perihal', 'file_pdf'];
    protected $useTimestamps    = false;
}