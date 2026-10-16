<?php

namespace App\Controllers\Pengawas;

class HistoriKedisiplinan extends \App\Controllers\Pengawas
{
    public function index()
    {
        if ($redirect = $this->requirePengawas()) {
            return $redirect;
        }

        $db = \Config\Database::connect();
        $idTa = $this->request->getGet('ta');
        $filterKelas = $this->request->getGet('kelas');
        $filterKeyword = $this->request->getGet('q');

        // 1. Ambil Semua Tahun Ajaran untuk Filter Dropdown
        $semuaTa = $db->table('tb_tahun_ajaran')
                      ->orderBy('id', 'DESC')
                      ->get()->getResultArray();

        // 2. Ambil Kelas untuk Filter
        $kelasList = $db->table('tb_kelas')->orderBy('nama_kelas', 'ASC')->get()->getResultArray();

        // Query Conditions
        $wherePelanggaran = "WHERE 1=1";
        $paramsPel = [];

        $wherePenghargaan = "WHERE 1=1";
        $paramsPeng = [];

        if (!empty($idTa) && $idTa !== 'all') {
            $wherePelanggaran .= " AND p.id_tahun_ajaran = ?";
            $paramsPel[] = $idTa;

            $wherePenghargaan .= " AND ph.id_tahun_ajaran = ?";
            $paramsPeng[] = $idTa;
        }

        if (!empty($filterKelas)) {
            $wherePelanggaran .= " AND s.id_kelas = ?";
            $paramsPel[] = $filterKelas;

            $wherePenghargaan .= " AND s.id_kelas = ?";
            $paramsPeng[] = $filterKelas;
        }

        if (!empty($filterKeyword)) {
            $wherePelanggaran .= " AND (s.nama LIKE ? OR s.nis LIKE ?)";
            $paramsPel[] = "%{$filterKeyword}%";
            $paramsPel[] = "%{$filterKeyword}%";

            $wherePenghargaan .= " AND (s.nama LIKE ? OR s.nis LIKE ?)";
            $paramsPeng[] = "%{$filterKeyword}%";
            $paramsPeng[] = "%{$filterKeyword}%";
        }

        // 3. Top Kategori Pelanggaran Paling Sering Terjadi
        $sqlTopKat = "
            SELECT k.nama_pelanggaran, COUNT(p.id) as total_kasus, SUM(k.poin) as total_poin
            FROM tb_pelanggaran_siswa p
            JOIN tb_kategori_pelanggaran k ON k.id = p.id_kategori
            JOIN tb_siswa s ON s.id = p.id_siswa
            {$wherePelanggaran}
            GROUP BY p.id_kategori
            ORDER BY total_kasus DESC
            LIMIT 5
        ";
        $topKategori = $db->query($sqlTopKat, $paramsPel)->getResultArray();

        // 3b. Top Kategori Prestasi/Penghargaan Paling Sering Diraih
        $sqlTopPrestasi = "
            SELECT kp.nama_penghargaan, COUNT(ph.id) as total_kasus, SUM(kp.poin) as total_poin
            FROM tb_penghargaan_siswa ph
            JOIN tb_kategori_penghargaan kp ON kp.id = ph.id_kategori_penghargaan
            JOIN tb_siswa s ON s.id = ph.id_siswa
            {$wherePenghargaan}
            GROUP BY ph.id_kategori_penghargaan
            ORDER BY total_kasus DESC
            LIMIT 5
        ";
        $topKategoriPrestasi = $db->query($sqlTopPrestasi, $paramsPeng)->getResultArray();

        // 4. Top Siswa Pelanggar (Akumulasi Poin Minus)
        $sqlTopSiswa = "
            SELECT s.id, s.nama, s.nis, kl.nama_kelas,
                   SUM(k.poin) as total_poin_minus,
                   COUNT(p.id) as total_kasus
            FROM tb_pelanggaran_siswa p
            JOIN tb_siswa s ON s.id = p.id_siswa
            JOIN tb_kategori_pelanggaran k ON k.id = p.id_kategori
            LEFT JOIN tb_kelas kl ON kl.id = s.id_kelas
            {$wherePelanggaran}
            GROUP BY p.id_siswa
            ORDER BY total_poin_minus DESC, total_kasus DESC
            LIMIT 6
        ";
        $topSiswa = $db->query($sqlTopSiswa, $paramsPel)->getResultArray();

        // 5. Histori Log Pelanggaran Lengkap
        $sqlHistoriPel = "
            SELECT p.*, s.nama as nama_siswa, s.nis, kl.nama_kelas,
                   k.nama_pelanggaran, k.poin, ta.nama_tahun, ta.semester
            FROM tb_pelanggaran_siswa p
            JOIN tb_siswa s ON s.id = p.id_siswa
            JOIN tb_kategori_pelanggaran k ON k.id = p.id_kategori
            LEFT JOIN tb_kelas kl ON kl.id = s.id_kelas
            LEFT JOIN tb_tahun_ajaran ta ON ta.id = p.id_tahun_ajaran
            {$wherePelanggaran}
            ORDER BY p.tanggal DESC, p.id DESC
            LIMIT 100
        ";
        $historiPelanggaran = $db->query($sqlHistoriPel, $paramsPel)->getResultArray();

        // 6. Histori Log Penghargaan Lengkap
        $sqlHistoriPeng = "
            SELECT ph.*, s.nama as nama_siswa, s.nis, kl.nama_kelas,
                   kp.nama_penghargaan, kp.poin, ta.nama_tahun, ta.semester
            FROM tb_penghargaan_siswa ph
            JOIN tb_siswa s ON s.id = ph.id_siswa
            JOIN tb_kategori_penghargaan kp ON kp.id = ph.id_kategori_penghargaan
            LEFT JOIN tb_kelas kl ON kl.id = s.id_kelas
            LEFT JOIN tb_tahun_ajaran ta ON ta.id = ph.id_tahun_ajaran
            {$wherePenghargaan}
            ORDER BY ph.tanggal DESC, ph.id DESC
            LIMIT 100
        ";
        $historiPenghargaan = $db->query($sqlHistoriPeng, $paramsPeng)->getResultArray();

        // Cari info tahun ajaran terpilih
        $taTerpilih = null;
        if (!empty($idTa) && $idTa !== 'all') {
            foreach ($semuaTa as $t) {
                if ($t['id'] == $idTa) {
                    $taTerpilih = $t;
                    break;
                }
            }
        }

        $data = [
            'semuaTa'             => $semuaTa,
            'idTa'                => $idTa ?: 'all',
            'taTerpilih'          => $taTerpilih,
            'kelasList'           => $kelasList,
            'filterKelas'         => $filterKelas,
            'topKategori'         => $topKategori,
            'topKategoriPrestasi' => $topKategoriPrestasi,
            'topSiswa'            => $topSiswa,
            'historiPelanggaran'  => $historiPelanggaran,
            'historiPenghargaan'  => $historiPenghargaan,
            'totalPelanggaran'    => count($historiPelanggaran),
            'totalPenghargaan'    => count($historiPenghargaan)
        ];

        return view('pengawas/kedisiplinan/histori', $data);
    }
}
