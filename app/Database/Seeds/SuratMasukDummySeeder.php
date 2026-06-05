<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SuratMasukDummySeeder extends Seeder
{
    public function run()
    {
        $data = [];
        
        // Data acak biar natural
        $pengirim = ['Polda Bali', 'Polda Metro Jaya', 'Divhubinter Polri', 'Bareskrim Polri', 'KPK RI', 'Kejagung RI', 'Interpol Lyon', 'AFP Australia', 'FBI Jakarta', 'Polda Jabar'];
        $penerima = ['Ses NCB-Interpol', 'Kabag Jatranin', 'Kasubag Ops', 'Kasetum Divhubinter', 'Kadivhubinter'];
        $perihal_list = [
            'Koordinasi Kasus Transnasional Siber', 
            'Permintaan Bantuan Pencarian DPO', 
            'Undangan Rapat Bilateral', 
            'Laporan Hasil Penyelidikan', 
            'Permohonan Red Notice',
            'Pemberitahuan Ekstradisi Tersangka',
            'Sharing Intelligence Data',
            'Tindak Lanjut Kasus TPPO'
        ];
        
        $status_list = ['pending', 'disposisi', 'selesai'];

        for ($i = 1; $i <= 50; $i++) {
            $status = $status_list[array_rand($status_list)];
            $isDisposisi = ($status == 'disposisi' || $status == 'selesai');
            
            // Bikin tanggal acak di bulan Januari sampai Juni 2026
            $timestamp = mt_rand(strtotime("2026-01-01"), strtotime("2026-06-01"));
            $tanggal = date("Y-m-d", $timestamp);
            
            // Format nomor urut jadi 001, 002, dst
            $no = str_pad($i, 3, "0", STR_PAD_LEFT);
            $nama_pengirim_raw = str_replace(' ', '', $pengirim[array_rand($pengirim)]);

            $data[] = [
                'kepada'            => $penerima[array_rand($penerima)],
                'dari'              => $pengirim[array_rand($pengirim)],
                'perihal'           => $perihal_list[array_rand($perihal_list)] . " (Berkas #$i)",
                'tanggal_masuk'     => $tanggal,
                'no_surat'          => "B/{$no}/VI/2026/" . strtoupper($nama_pengirim_raw),
                'no_dispo'          => $isDisposisi ? "D/NCB/{$no}/2026" : null,
                'disposisi_kabag'   => $isDisposisi ? "Tindak lanjuti segera sesuai SOP" : null,
                'disposisi_kasubag' => $isDisposisi ? "Siapkan bahan paparan dan koordinasi" : null,
                'status'            => $status,
                'file_pdf'          => null, // Sengaja dikosongin biar ga nyari file fisik
                'created_at'        => date('Y-m-d H:i:s'),
                'updated_at'        => date('Y-m-d H:i:s'),
            ];
        }

        // Tembak 50 data sekaligus ke database
        $this->db->table('surat_masuk')->insertBatch($data);
    }
}