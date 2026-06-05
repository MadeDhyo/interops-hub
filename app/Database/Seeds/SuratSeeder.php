<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SuratSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Data 1-2 (Bawaan sebelumnya)
            [
                'kepada'            => 'Ses NCB-Interpol',
                'dari'              => 'Polda Bali',
                'perihal'           => 'Koordinasi Penanganan Kasus Cyber Fraud Jaringan Internasional',
                'tanggal_masuk'     => '2026-06-01',
                'no_surat'          => 'B/123/VI/2026/Bagops',
                'no_dispo'          => 'D/99/VI/2026',
                'disposisi_kabag'   => 'Tindak Lanjuti (TLJ)',
                'disposisi_kasubag' => 'Staf siapkan draf balasan',
                'status'            => 'disposisi'
            ],
            [
                'kepada'            => 'Kabag Jatranin',
                'dari'              => 'Atase Kepolisian Australia (AFP)',
                'perihal'           => 'Permohonan Data Liaison Officer (LO) Terkait Kasus Transnasional',
                'tanggal_masuk'     => '2026-06-02',
                'no_surat'          => 'R/RELO/456/2026/Rokersin',
                'no_dispo'          => null,
                'disposisi_kabag'   => null,
                'disposisi_kasubag' => null,
                'status'            => 'pending'
            ],
            // --- 15 DATA DUMMY BARU ---
            [
                'kepada'            => 'Kabag Jatranin',
                'dari'              => 'Bareskrim Polri',
                'perihal'           => 'Permohonan Penerbitan Red Notice Tersangka TPPO a.n. Budi Santoso',
                'tanggal_masuk'     => '2026-05-28', // Sengaja dibikin lama biar kena SLA Tracker merah
                'no_surat'          => 'B/889/V/2026/Bareskrim',
                'no_dispo'          => null,
                'disposisi_kabag'   => null,
                'disposisi_kasubag' => null,
                'status'            => 'pending'
            ],
            [
                'kepada'            => 'Ses NCB-Interpol',
                'dari'              => 'Interpol Tokyo',
                'perihal'           => 'Informasi Pergerakan Buronan Yakuza di Wilayah Bali',
                'tanggal_masuk'     => '2026-06-03',
                'no_surat'          => 'INT/TKY/2026/0012',
                'no_dispo'          => 'D/102/VI/2026',
                'disposisi_kabag'   => 'Tindak Lanjuti (TLJ)',
                'disposisi_kasubag' => 'Teruskan info ke Polda Bali (Dirreskrimum)',
                'status'            => 'selesai'
            ],
            [
                'kepada'            => 'Kasubbag Ops',
                'dari'              => 'Ditjen Imigrasi',
                'perihal'           => 'Pemberitahuan Pencekalan WNA Asal Nigeria Kasus Love Scam',
                'tanggal_masuk'     => '2026-06-04',
                'no_surat'          => 'IMI.2-GR.02.02-112',
                'no_dispo'          => null,
                'disposisi_kabag'   => null,
                'disposisi_kasubag' => null,
                'status'            => 'pending'
            ],
            [
                'kepada'            => 'Kabag Jatranin',
                'dari'              => 'Kementerian Luar Negeri',
                'perihal'           => 'Undangan Rapat Koordinasi Ekstradisi Tersangka Korupsi dari Singapura',
                'tanggal_masuk'     => '2026-05-30', // Sengaja dibikin lama biar kena SLA
                'no_surat'          => '0045/HI/V/2026/05',
                'no_dispo'          => null,
                'disposisi_kabag'   => null,
                'disposisi_kasubag' => null,
                'status'            => 'pending'
            ],
            [
                'kepada'            => 'Ses NCB-Interpol',
                'dari'              => 'FBI Legal Attaché Jakarta',
                'perihal'           => 'Intel Sharing: Jaringan Narkotika Internasional Golden Triangle',
                'tanggal_masuk'     => '2026-06-02',
                'no_surat'          => 'FBI/LEGAT/JKT/26-099',
                'no_dispo'          => 'D/104/VI/2026',
                'disposisi_kabag'   => 'Untuk Diketahui & Dilaksanakan (UDK)',
                'disposisi_kasubag' => 'Bikinkan nota dinas ke Dittipidnarkoba',
                'status'            => 'disposisi'
            ],
            [
                'kepada'            => 'Kabag Jatranin',
                'dari'              => 'Polda Metro Jaya',
                'perihal'           => 'Permintaan Bantuan Pencarian DPO Kasus Penggelapan Dana Nasabah',
                'tanggal_masuk'     => '2026-06-03',
                'no_surat'          => 'B/442/VI/2026/Ditreskrimsus',
                'no_dispo'          => null,
                'disposisi_kabag'   => null,
                'disposisi_kasubag' => null,
                'status'            => 'pending'
            ],
            [
                'kepada'            => 'Ses NCB-Interpol',
                'dari'              => 'Interpol Lyon (IPSG)',
                'perihal'           => 'Persetujuan Publikasi Red Notice a.n. Hendra Setiawan',
                'tanggal_masuk'     => '2026-06-01',
                'no_surat'          => 'IPSG/RN/2026/8871',
                'no_dispo'          => 'D/100/VI/2026',
                'disposisi_kabag'   => 'Arsip',
                'disposisi_kasubag' => 'Simpan di database i-24/7',
                'status'            => 'selesai'
            ],
            [
                'kepada'            => 'Kasubbag Ops',
                'dari'              => 'Polda Kepri',
                'perihal'           => 'Laporan Penangkapan Sindikat Penyelundupan Baby Lobster Lintas Negara',
                'tanggal_masuk'     => '2026-06-04',
                'no_surat'          => 'R/77/VI/2026/Ditpolairud',
                'no_dispo'          => null,
                'disposisi_kabag'   => null,
                'disposisi_kasubag' => null,
                'status'            => 'pending'
            ],
            [
                'kepada'            => 'Kabag Jatranin',
                'dari'              => 'Atase Kepolisian Malaysia (PDRM)',
                'perihal'           => 'Koordinasi Joint Operation Penanganan Judi Online',
                'tanggal_masuk'     => '2026-05-31', // Kena SLA merah
                'no_surat'          => 'PDRM/JSJ/44/2026',
                'no_dispo'          => null,
                'disposisi_kabag'   => null,
                'disposisi_kasubag' => null,
                'status'            => 'pending'
            ],
            [
                'kepada'            => 'Ses NCB-Interpol',
                'dari'              => 'Otoritas Jasa Keuangan (OJK)',
                'perihal'           => 'Permintaan Tracing Aset Tersangka Pencucian Uang di Swiss',
                'tanggal_masuk'     => '2026-06-02',
                'no_surat'          => 'SR-112/D.01/2026',
                'no_dispo'          => 'D/105/VI/2026',
                'disposisi_kabag'   => 'Tindak Lanjuti (TLJ)',
                'disposisi_kasubag' => 'Koordinasi dengan Interpol Bern',
                'status'            => 'disposisi'
            ],
            [
                'kepada'            => 'Kabag Jatranin',
                'dari'              => 'Interpol Seoul',
                'perihal'           => 'Konfirmasi Identitas WNI Pelaku Overstay dan Kriminal di Busan',
                'tanggal_masuk'     => '2026-06-04',
                'no_surat'          => 'INT/SEL/26-004',
                'no_dispo'          => null,
                'disposisi_kabag'   => null,
                'disposisi_kasubag' => null,
                'status'            => 'pending'
            ],
            [
                'kepada'            => 'Kasubbag Ops',
                'dari'              => 'BNN (Badan Narkotika Nasional)',
                'perihal'           => 'Permohonan Pengecekan Rekam Jejak Syndicate Sinaloa Cartel',
                'tanggal_masuk'     => '2026-05-29', // Kena SLA merah
                'no_surat'          => 'B/221/V/2026/BNN',
                'no_dispo'          => null,
                'disposisi_kabag'   => null,
                'disposisi_kasubag' => null,
                'status'            => 'pending'
            ],
            [
                'kepada'            => 'Ses NCB-Interpol',
                'dari'              => 'Polda Sumatera Utara',
                'perihal'           => 'Laporan Hasil Penyelidikan Penipuan Online Scammer Kamboja',
                'tanggal_masuk'     => '2026-06-01',
                'no_surat'          => 'R/33/VI/2026/Reskrim',
                'no_dispo'          => 'D/101/VI/2026',
                'disposisi_kabag'   => 'Untuk Diketahui & Dilaksanakan (UDK)',
                'disposisi_kasubag' => 'Agendakan gelar perkara minggu depan',
                'status'            => 'selesai'
            ],
            [
                'kepada'            => 'Kabag Jatranin',
                'dari'              => 'Atase Pertahanan Kedubes Inggris',
                'perihal'           => 'Undangan Workshop Cyber Terrorism Defence di London',
                'tanggal_masuk'     => '2026-06-03',
                'no_surat'          => 'UK-EMB/DEF/2026/88',
                'no_dispo'          => 'D/107/VI/2026',
                'disposisi_kabag'   => 'Tindak Lanjuti (TLJ)',
                'disposisi_kasubag' => 'Siapkan sprint anggota yang berangkat',
                'status'            => 'disposisi'
            ],
            [
                'kepada'            => 'Kasubbag Ops',
                'dari'              => 'Interpol Madrid',
                'perihal'           => 'Pencabutan Red Notice a.n. Carlos Garcia (Subjek Meninggal Dunia)',
                'tanggal_masuk'     => '2026-06-04',
                'no_surat'          => 'INT/MAD/26-019',
                'no_dispo'          => null,
                'disposisi_kabag'   => null,
                'disposisi_kasubag' => null,
                'status'            => 'pending'
            ]
        ];

        // 1. Suruh MySQL merem (Matikan pengecekan Foreign Key sementara)
        $this->db->query('SET FOREIGN_KEY_CHECKS=0');
        
        // 2. Kosongkan tabel induk dan tabel anak biar bersih total
        $this->db->table('surat_masuk')->truncate();
        $this->db->table('disposisi')->truncate(); 
        
        // 3. Suruh MySQL melek lagi (Nyalakan aturan Foreign Key)
        $this->db->query('SET FOREIGN_KEY_CHECKS=1');
        
        // 4. Suntik 17 data baru
        $this->db->table('surat_masuk')->insertBatch($data);
    }
}