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

    public function smartSearch($keyword)
    {
        $keyword = trim($keyword);
        $noSpaceKw = str_replace(' ', '', $keyword);

        return $this->groupStart()
                    ->like('kepada', $keyword, 'both', null, true)
                    ->orLike('dari', $keyword, 'both', null, true)
                    ->orLike('perihal', $keyword, 'both', null, true)
                    ->orLike('no_surat', $keyword, 'both', null, true)
                    ->orWhere("REPLACE(kepada, ' ', '') LIKE '%$noSpaceKw%'")
                    ->orWhere("REPLACE(dari, ' ', '') LIKE '%$noSpaceKw%'")
                    ->groupEnd();
    }
}