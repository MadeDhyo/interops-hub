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

    public function smartSearch($keyword)
    {
        // 1. Tangkap keyword asli
        $keyword = trim($keyword);
        
        // 2. Bikin versi keyword tanpa spasi (buat nangkep typo kayak "PoldaBali" padahal aslinya "Polda Bali")
        $noSpaceKw = str_replace(' ', '', $keyword);

        return $this->groupStart()
                    // Filter standar untuk semua kolom (Sekarang 'kepada' udah masuk!)
                    ->like('kepada', $keyword, 'both', null, true)
                    ->orLike('dari', $keyword, 'both', null, true)
                    ->orLike('perihal', $keyword, 'both', null, true)
                    ->orLike('no_surat', $keyword, 'both', null, true)
                    
                    // Teknik Space Stripping: Cek data di DB dengan mengabaikan spasi
                    ->orWhere("REPLACE(kepada, ' ', '') LIKE '%$noSpaceKw%'")
                    ->orWhere("REPLACE(dari, ' ', '') LIKE '%$noSpaceKw%'")
                    ->orWhere("REPLACE(perihal, ' ', '') LIKE '%$noSpaceKw%'")
                    ->groupEnd();
    }
}