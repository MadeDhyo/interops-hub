<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SuratKeluarSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'kepada'        => 'Atase Kepolisian Filipina di Jakarta',
                'no_surat'      => 'B/OUT-401/VI/2026/Bagops',
                'tanggal_surat' => '2026-06-01',
                'dari'          => 'Bagjatranin',
                'tanggal_input' => '2026-06-01',
                'perihal'       => 'Permohonan Koordinasi Pelacakan Buronan TPPO Jaringan Manila'
            ],
            [
                'kepada'        => 'Ditreskrimum Polda Metro Jaya',
                'no_surat'      => 'B/OUT-402/VI/2026/SetNCB',
                'tanggal_surat' => '2026-06-02',
                'dari'          => 'Ses NCB-Interpol',
                'tanggal_input' => '2026-06-02',
                'perihal'       => 'Penyampaian Informasi Red Notice WNA Kasus Penipuan Investasi Siber'
            ],
            [
                'kepada'        => 'Interpol Bangkok',
                'no_surat'      => 'R/OUT-403/VI/2026/Rokersin',
                'tanggal_surat' => '2026-06-02',
                'dari'          => 'Kabag Jatranin',
                'tanggal_input' => '2026-06-02',
                'perihal'       => 'Inquiry on Extradition Process of Indonesian Narcotics Fugitive Detained in Thailand'
            ],
            [
                'kepada'        => 'Kadiv Hubinter Polri',
                'no_surat'      => 'Nota Dinas/105/VI/2026/Bagops',
                'tanggal_surat' => '2026-06-03',
                'dari'          => 'Kasubbag Ops',
                'tanggal_input' => '2026-06-03',
                'perihal'       => 'Laporan Kesiapan Pelaksanaan Rapat Koordinasi Ekstradisi Bilateral'
            ],
            [
                'kepada'        => 'Atase Kepolisian RI di Kuala Lumpur',
                'no_surat'      => 'B/OUT-405/VI/2026/Bagops',
                'tanggal_surat' => '2026-05-28',
                'dari'          => 'Bagjatranin',
                'tanggal_input' => '2026-05-28',
                'perihal'       => 'Permintaan Pendampingan Pemulangan (Deportasi) 5 WNI Korban Online Scammer di Kelantan'
            ],
            [
                'kepada'        => 'Bareskrim Polri (Dittipideksus)',
                'no_surat'      => 'B/OUT-406/VI/2026/SetNCB',
                'tanggal_surat' => '2026-05-29',
                'dari'          => 'Ses NCB-Interpol',
                'tanggal_input' => '2026-05-29',
                'perihal'       => 'Penerusan Dokumen Hasil Tracing Aset (Asset Tracing) Kasus Korupsi dari Otoritas Swiss'
            ],
            [
                'kepada'        => 'Interpol Lyon (IPSG)',
                'no_surat'      => 'INT/OUT-0089/VI/2026',
                'tanggal_surat' => '2026-06-01',
                'dari'          => 'Ses NCB-Interpol',
                'tanggal_input' => '2026-06-01',
                'perihal'       => 'Application for Interpol Red Notice Publication Form a.n. Hendra Setiawan (Kasus Penggelapan)'
            ],
            [
                'kepada'        => 'Dirjen Protokol dan Konsuler Kemenlu RI',
                'no_surat'      => 'B/OUT-408/VI/2026/Rokersin',
                'tanggal_surat' => '2026-06-03',
                'dari'          => 'Kabag Jatranin',
                'tanggal_input' => '2026-06-03',
                'perihal'       => 'Permohonan Fasilitasi Diplomat dan Exit Permit Delegasi Polri ke London Workshop'
            ],
            [
                'kepada'        => 'Polda Bali (Ditreskrimsus)',
                'no_surat'      => 'B/OUT-409/VI/2026/Bagops',
                'tanggal_surat' => '2026-06-04',
                'dari'          => 'Kasubbag Ops',
                'tanggal_input' => '2026-06-04',
                'perihal'       => 'Penyampaian Hasil Koordinasi dengan Interpol Tokyo Terkait Aktivitas Jaringan Yakuza'
            ],
            [
                'kepada'        => 'US Embassy Jakarta (FBI Legal Attaché)',
                'no_surat'      => 'R/OUT-410/VI/2026/Rokersin',
                'tanggal_surat' => '2026-06-02',
                'dari'          => 'Kabag Jatranin',
                'tanggal_input' => '2026-06-02',
                'perihal'       => 'Official Appreciation Letter and Feedback on Joint Investigation Regarding Cyber Fraud'
            ],
            [
                'kepada'        => 'Polda Kepulauan Riau (Ditpolairud)',
                'no_surat'      => 'B/OUT-411/VI/2026/Bagops',
                'tanggal_surat' => '2026-05-30',
                'dari'          => 'Bagjatranin',
                'tanggal_input' => '2026-05-30',
                'perihal'       => 'Instruksi Peningkatan Pengawasan Jalur Batam-Singapura Terkait DPO Transnasional'
            ],
            [
                'kepada'        => 'Interpol Seoul',
                'no_surat'      => 'INT/OUT-0092/VI/2026',
                'tanggal_surat' => '2026-06-04',
                'dari'          => 'Ses NCB-Interpol',
                'tanggal_input' => '2026-06-04',
                'perihal'       => 'Verification of Biometric Data and Passport of Suspected South Korean Fugitive Detained in Jakarta'
            ],
            [
                'kepada'        => 'BNN RI (Deputi Pemberantasan)',
                'no_surat'      => 'B/OUT-413/VI/2026/SetNCB',
                'tanggal_surat' => '2026-05-31',
                'dari'          => 'Ses NCB-Interpol',
                'tanggal_input' => '2026-05-31',
                'perihal'       => 'Sharing Data Interpol Purple Notice Mengenai Modus Operandi Narkotika Golden Triangle'
            ],
            [
                'kepada'        => 'Atase Kepolisian Timor Leste',
                'no_surat'      => 'B/OUT-414/VI/2026/Rokersin',
                'tanggal_surat' => '2026-06-03',
                'dari'          => 'Kabag Jatranin',
                'tanggal_input' => '2026-06-03',
                'perihal'       => 'Undangan Pertemuan Bilateral (Annual Joint Meeting) Pengamanan Batas Wilayah Darat'
            ],
            [
                'kepada'        => 'Interpol Madrid',
                'no_surat'      => 'INT/OUT-0095/VI/2026',
                'tanggal_surat' => '2026-06-04',
                'dari'          => 'Ses NCB-Interpol',
                'tanggal_input' => '2026-06-04',
                'perihal'       => 'Official Notification of Deceased Status of Red Notice Subject a.n. Carlos Garcia'
            ]
        ];

        // Kosongkan tabel surat_keluar dulu biar datanya bersih pas di-run ulang
        $this->db->table('surat_keluar')->truncate();

        // Suntik data batch
        $this->db->table('surat_keluar')->insertBatch($data);
    }
}