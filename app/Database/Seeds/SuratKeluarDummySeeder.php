<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SuratKeluarDummySeeder extends Seeder
{
    public function run()
    {
        $data = [];
        
        $tujuan = ['Atase Kepolisian Australia (AFP)', 'Interpol Lyon', 'Polda Bali', 'Polda Metro Jaya', 'Divhubinter Polri', 'Atase Imigrasi Singapore'];
        $asal = ['Bagjatranin', 'Bagops', 'Sekretariat NCB', 'Bagmonev'];
        $perihal_list = [
            'Reply on Liaison Officer Coordination Request',
            'Submission of Criminal Records',
            'Follow-up Report on Transnational Case',
            'Administrative Request for Data Exchange',
            'Notification of Subject Arrival'
        ];

        for ($i = 1; $i <= 50; $i++) {
            $timestamp = mt_rand(strtotime("2026-01-01"), strtotime("2026-06-01"));
            $tanggal = date("Y-m-d", $timestamp);
            $no = str_pad($i, 3, "0", STR_PAD_LEFT);
            $asal_raw = $asal[array_rand($asal)];

            $data[] = [
                'kepada'        => $tujuan[array_rand($tujuan)],
                'no_surat'      => "B/OUT-{$no}/VI/2026/" . strtoupper($asal_raw),
                'tanggal_surat' => $tanggal,
                'dari'          => $asal_raw,
                'tanggal_input' => $tanggal,
                'perihal'       => $perihal_list[array_rand($perihal_list)] . " (Ref: #$i)",
                'file_pdf'      => null,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ];
        }

        $this->db->table('surat_keluar')->insertBatch($data);
    }
}