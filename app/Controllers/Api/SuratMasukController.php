<?php

namespace App\Controllers\Api;

use App\Models\SuratMasukModel;
use App\Models\ActivityLogModel;
use CodeIgniter\RESTful\ResourceController;

class SuratMasukController extends ResourceController
{
    use \CodeIgniter\API\ResponseTrait;

    public function index()
    {
        $model = new SuratMasukModel();
        $db = \Config\Database::connect();
        
        // Tangkap parameter dari Frontend
        $search = $this->request->getVar('search');
        $startDate = $this->request->getVar('start_date');
        $endDate = $this->request->getVar('end_date');
        $page = $this->request->getVar('page') ?? 1;
        $limit = $this->request->getVar('limit') ?? 10;

        // Query Builder untuk Filter
        if ($search) {
            $model->groupStart()
                  ->like('kepada', $search)
                  ->orLike('dari', $search)
                  ->orLike('perihal', $search)
                  ->orLike('no_surat', $search)
                  ->groupEnd();
        }
        if ($startDate) $model->where('tanggal_masuk >=', $startDate);
        if ($endDate) $model->where('tanggal_masuk <=', $endDate);

        // Eksekusi data dengan Pagination bawaan CI4
        $data = $model->orderBy('id', 'DESC')->paginate($limit, 'default', $page);
        $pager = $model->pager;

        // Hitung Global Stats buat Chart (Langsung dari Database = Super Cepat)
        $stats = [
            'total'   => $db->table('surat_masuk')->countAll(),
            'pending' => $db->table('surat_masuk')->where('status', 'pending')->countAllResults(),
            'sla'     => $db->table('surat_masuk')->where('status', 'pending')->where('DATEDIFF(NOW(), tanggal_masuk) >=', 3)->countAllResults()
        ];

        return $this->respond([
            'status' => 200,
            'data' => $data,
            'stats' => $stats,
            'pagination' => [
                'page' => (int)$page,
                'total_pages' => $pager->getPageCount()
            ]
        ], 200);
    }

    public function create()
    {
        // Validasi Upload File PDF
        $file = $this->request->getFile('file_pdf');
        $fileName = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads', $fileName);
        }

        $data = [
            'kepada'            => $this->request->getVar('kepada'),
            'dari'              => $this->request->getVar('dari'),
            'perihal'           => $this->request->getVar('perihal'),
            'tanggal_masuk'     => $this->request->getVar('tanggal_masuk'),
            'no_surat'          => $this->request->getVar('no_surat'),
            'no_dispo'          => null,
            'file_pdf'          => $fileName,
            'status'            => 'pending'
        ];

        $model = new SuratMasukModel();
        $model->insert($data);

        // Catat ke Audit Trail
        $logModel = new ActivityLogModel();
        $logModel->insert([
            'aksi'    => 'Input Surat Masuk',
            'rincian' => 'Operator menginput surat nomor ' . $data['no_surat'] . ' dari ' . $data['dari']
        ]);

        return $this->respondCreated(['status' => 201, 'message' => 'Surat masuk berhasil disimpan']);
    }

    public function updateDisposisi($id = null)
    {
        $model = new SuratMasukModel();
        $surat = $model->find($id);
        
        if (!$surat) return $this->failNotFound('Data tidak ditemukan');

        $data = [
            'no_dispo'          => $this->request->getVar('no_dispo'),
            'disposisi_kabag'   => $this->request->getVar('disposisi_kabag'),
            'disposisi_kasubag' => $this->request->getVar('disposisi_kasubag'),
            'status'            => 'disposisi'
        ];

        $model->update($id, $data);

        // Catat ke Audit Trail
        $logModel = new ActivityLogModel();
        $logModel->insert([
            'aksi'    => 'Pemberian Disposisi',
            'rincian' => 'Operator memperbarui instruksi disposisi pada surat nomor ' . $surat['no_surat']
        ]);

        // ==========================================
        // FITUR 4: WHATSAPP GATEWAY (NOTIFIKASI)
        // ==========================================
        $pesanWA = "🚨 *NOTIFIKASI DISPOSISI BARU* 🚨\n\n"
                 . "Terdapat instruksi baru dari Pimpinan untuk segera ditindaklanjuti.\n\n"
                 . "📄 *No Surat:* " . $surat['no_surat'] . "\n"
                 . "🏢 *Dari:* " . $surat['dari'] . "\n"
                 . "📝 *Perihal:* " . $surat['perihal'] . "\n\n"
                 . "📌 *Instruksi Kabag:* " . ($data['disposisi_kabag'] ?: '-') . "\n"
                 . "📌 *Instruksi Kasubag:* " . ($data['disposisi_kasubag'] ?: '-') . "\n\n"
                 . "Silakan cek sistem InterOps-Hub untuk mengunduh berkas.";

        $client = \Config\Services::curlrequest();
        try {
            $client->request('POST', 'https://api.fonnte.com/send', [
                'headers' => [
                    'Authorization' => '2cSbEX1edJb2dWz59iQn'
                ],
                'form_params' => [
                    'target'  => '081219408823',
                    'message' => $pesanWA
                ]
            ]);
        } catch (\Exception $e) {
            // Kalau WA gagal kirim misal server down, web tetep jalan normal gak error
            log_message('error', 'Gagal kirim WA: ' . $e->getMessage());
        }

        return $this->respond(['status' => 200, 'message' => 'Disposisi disimpan & Notifikasi WA terkirim']);
    }

    public function getLogs()
    {
        $logModel = new ActivityLogModel();
        $data = $logModel->orderBy('id', 'DESC')->findAll();
        return $this->respond(['status' => 200, 'data' => $data], 200);
    }
}