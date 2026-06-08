<?php

namespace App\Controllers\Api;

use App\Models\SuratKeluarModel;
use App\Models\ActivityLogModel;
use CodeIgniter\RESTful\ResourceController;

class SuratKeluarController extends ResourceController
{
    use \CodeIgniter\API\ResponseTrait;

    public function index()
    {
        session_write_close();

        $model = new SuratKeluarModel();
        $db = \Config\Database::connect();
        
        $search = $this->request->getVar('search');
        $startDate = $this->request->getVar('start_date');
        $endDate = $this->request->getVar('end_date');
        $page = $this->request->getVar('page') ?? 1;
        $limit = $this->request->getVar('limit') ?? 10;

        if ($search) {
            $model->groupStart()
                  ->like('kepada', $search)
                  ->orLike('dari', $search)
                  ->orLike('perihal', $search)
                  ->orLike('no_surat', $search)
                  ->groupEnd();
        }
        if ($startDate) $model->where('tanggal_surat >=', $startDate);
        if ($endDate) $model->where('tanggal_surat <=', $endDate);

        $data = $model->orderBy('id', 'DESC')->paginate($limit, 'default', $page);
        $pager = $model->pager;

        // TAMBAHIN INI BIAR JS GAK CRASH
        $stats = [
            'total' => $db->table('surat_keluar')->countAll()
        ];

        return $this->respond([
            'status' => 200,
            'data' => $data,
            'stats' => $stats, // PASTIKAN INI IKUT DIKIRIM
            'pagination' => [
                'page' => (int)$page,
                'total_pages' => $pager->getPageCount()
            ]
        ], 200);
    }

    public function create()
    {
        $file = $this->request->getFile('file_pdf');
        $fileName = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads', $fileName);
        }

        $data = [
            'kepada'        => $this->request->getVar('kepada'),
            'no_surat'      => $this->request->getVar('no_surat'),
            'tanggal_surat' => $this->request->getVar('tanggal_surat'),
            'dari'          => $this->request->getVar('dari'),
            'tanggal_input' => $this->request->getVar('tanggal_input'),
            'perihal'       => $this->request->getVar('perihal'),
            'file_pdf'      => $fileName
        ];

        $model = new SuratKeluarModel();
        $model->insert($data);

        // Catat ke Audit Trail
        $logModel = new ActivityLogModel();
        $logModel->insert([
            'aksi'    => 'Input Surat Keluar',
            'rincian' => 'Operator menginput surat keluar nomor ' . $data['no_surat'] . ' ditujukan ke ' . $data['kepada']
        ]);

        return $this->respondCreated(['status' => 201, 'message' => 'Surat keluar berhasil disimpan']);
    }
}