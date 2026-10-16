<?php

namespace App\Controllers\Pengawas;

class Kedisiplinan extends \App\Controllers\Pengawas
{
    public function index()
    {
        if ($redirect = $this->requirePengawas()) {
            return $redirect;
        }

        $db = \Config\Database::connect();

        // 1. Ambil Tahun Ajaran Aktif
        $tahunAktif = $db->table('tb_tahun_ajaran')->where('is_active', 1)->get()->getRowArray();
        $idTa = $tahunAktif['id'] ?? 0;

        // 2. Filter dari Request
        $filterProgram = $this->request->getGet('program');
        $filterKelas   = $this->request->getGet('kelas');
        $filterKeyword = $this->request->getGet('q');

        // Master Program
        $masterPrograms = $db->table('tb_program')->orderBy('id', 'ASC')->get()->getResultArray();
        $programTerpilih = null;
        if (!empty($filterProgram)) {
            foreach ($masterPrograms as $p) {
                if ($p['id'] == $filterProgram) {
                    $programTerpilih = $p;
                    break;
                }
            }
        }

        // Master Kelas (disaring per program jika program dipilih)
        $kelasBuilder = $db->table('tb_kelas')->orderBy('nama_kelas', 'ASC');
        if (!empty($filterProgram)) {
            $kelasBuilder->where('id_program', $filterProgram);
        }
        $kelasList = $kelasBuilder->get()->getResultArray();

        // Info kelas terpilih
        $kelasTerpilih = null;
        if (!empty($filterKelas)) {
            foreach ($kelasList as $k) {
                if ($k['id'] == $filterKelas) {
                    $kelasTerpilih = $k;
                    break;
                }
            }
        }

        // 3. Ringkasan Statistik Semester Aktif
        $statPelanggaran = ['total_kasus' => 0, 'total_poin' => 0];
        $statPenghargaan = ['total_kasus' => 0, 'total_poin' => 0];
        $totalSiswaBermasalah = 0;

        if ($idTa) {
            // Helper filter program & kelas untuk pelanggaran
            $wherePel = "WHERE p.id_tahun_ajaran = ?";
            $bindPel = [$idTa];
            if (!empty($filterProgram)) {
                $wherePel .= " AND (kl.id_program = ? OR (kl.id_program IS NULL AND s.id_program = ?))";
                $bindPel[] = $filterProgram;
                $bindPel[] = $filterProgram;
            }
            if (!empty($filterKelas)) {
                $wherePel .= " AND s.id_kelas = ?";
                $bindPel[] = $filterKelas;
            }

            $qPel = $db->query("
                SELECT COUNT(p.id) as total_kasus, COALESCE(SUM(k.poin), 0) as total_poin 
                FROM tb_pelanggaran_siswa p 
                JOIN tb_kategori_pelanggaran k ON k.id = p.id_kategori 
                JOIN tb_siswa s ON s.id = p.id_siswa
                LEFT JOIN tb_kelas kl ON kl.id = s.id_kelas
                {$wherePel}
            ", $bindPel)->getRowArray();
            if ($qPel) $statPelanggaran = $qPel;

            // Helper filter program & kelas untuk penghargaan
            $wherePeng = "WHERE ph.id_tahun_ajaran = ?";
            $bindPeng = [$idTa];
            if (!empty($filterProgram)) {
                $wherePeng .= " AND (kl.id_program = ? OR (kl.id_program IS NULL AND s.id_program = ?))";
                $bindPeng[] = $filterProgram;
                $bindPeng[] = $filterProgram;
            }
            if (!empty($filterKelas)) {
                $wherePeng .= " AND s.id_kelas = ?";
                $bindPeng[] = $filterKelas;
            }

            $qPeng = $db->query("
                SELECT COUNT(ph.id) as total_kasus, COALESCE(SUM(kp.poin), 0) as total_poin 
                FROM tb_penghargaan_siswa ph 
                JOIN tb_kategori_penghargaan kp ON kp.id = ph.id_kategori_penghargaan 
                JOIN tb_siswa s ON s.id = ph.id_siswa
                LEFT JOIN tb_kelas kl ON kl.id = s.id_kelas
                {$wherePeng}
            ", $bindPeng)->getRowArray();
            if ($qPeng) $statPenghargaan = $qPeng;

            // Siswa yang memiliki poin minus >= 20
            $qAlert = $db->query("
                SELECT COUNT(*) as total FROM (
                    SELECT p.id_siswa, SUM(k.poin) as poin_minus 
                    FROM tb_pelanggaran_siswa p 
                    JOIN tb_kategori_pelanggaran k ON k.id = p.id_kategori 
                    JOIN tb_siswa s ON s.id = p.id_siswa
                    LEFT JOIN tb_kelas kl ON kl.id = s.id_kelas
                    {$wherePel}
                    GROUP BY p.id_siswa 
                    HAVING poin_minus >= 20
                ) sub
            ", $bindPel)->getRowArray();
            $totalSiswaBermasalah = (int)($qAlert['total'] ?? 0);
        }

        // 4. Top 5 Siswa Poin Pelanggaran Terbanyak (Semester Ini)
        $topPelanggar = [];
        if ($idTa) {
            $topPelanggar = $db->query("
                SELECT s.id, s.nama, s.nis, kl.nama_kelas, pr.nama_program,
                       COUNT(p.id) as total_kasus,
                       SUM(k.poin) as total_poin_minus
                FROM tb_pelanggaran_siswa p
                JOIN tb_siswa s ON s.id = p.id_siswa
                JOIN tb_kategori_pelanggaran k ON k.id = p.id_kategori
                LEFT JOIN tb_kelas kl ON kl.id = s.id_kelas
                LEFT JOIN tb_program pr ON pr.id = COALESCE(kl.id_program, s.id_program)
                {$wherePel}
                GROUP BY p.id_siswa
                ORDER BY total_poin_minus DESC, total_kasus DESC
                LIMIT 5
            ", $bindPel)->getResultArray();
        }

        // 5. Top 5 Siswa Poin Prestasi/Penghargaan Terbanyak (Semester Ini)
        $topPrestasi = [];
        if ($idTa) {
            $topPrestasi = $db->query("
                SELECT s.id, s.nama, s.nis, kl.nama_kelas, pr.nama_program,
                       COUNT(ph.id) as total_kasus,
                       SUM(kp.poin) as total_poin_plus
                FROM tb_penghargaan_siswa ph
                JOIN tb_siswa s ON s.id = ph.id_siswa
                JOIN tb_kategori_penghargaan kp ON kp.id = ph.id_kategori_penghargaan
                LEFT JOIN tb_kelas kl ON kl.id = s.id_kelas
                LEFT JOIN tb_program pr ON pr.id = COALESCE(kl.id_program, s.id_program)
                {$wherePeng}
                GROUP BY ph.id_siswa
                ORDER BY total_poin_plus DESC, total_kasus DESC
                LIMIT 5
            ", $bindPeng)->getResultArray();
        }

        // 6. Top Kategori Pelanggaran Paling Sering Terjadi (Semester Ini)
        $topKategoriPelanggaran = [];
        if ($idTa) {
            $topKategoriPelanggaran = $db->query("
                SELECT k.id, k.nama_pelanggaran, k.poin, 
                       COUNT(p.id) as total_frekuensi,
                       SUM(k.poin) as total_poin
                FROM tb_pelanggaran_siswa p
                JOIN tb_kategori_pelanggaran k ON k.id = p.id_kategori
                JOIN tb_siswa s ON s.id = p.id_siswa
                LEFT JOIN tb_kelas kl ON kl.id = s.id_kelas
                {$wherePel}
                GROUP BY p.id_kategori
                ORDER BY total_frekuensi DESC
                LIMIT 5
            ", $bindPel)->getResultArray();
        }

        // 7. Top Kategori Prestasi/Penghargaan Paling Sering Diraih (Semester Ini)
        $topKategoriPrestasi = [];
        if ($idTa) {
            $topKategoriPrestasi = $db->query("
                SELECT kp.id, kp.nama_penghargaan, kp.poin,
                       COUNT(ph.id) as total_frekuensi,
                       SUM(kp.poin) as total_poin
                FROM tb_penghargaan_siswa ph
                JOIN tb_kategori_penghargaan kp ON kp.id = ph.id_kategori_penghargaan
                JOIN tb_siswa s ON s.id = ph.id_siswa
                LEFT JOIN tb_kelas kl ON kl.id = s.id_kelas
                {$wherePeng}
                GROUP BY ph.id_kategori_penghargaan
                ORDER BY total_frekuensi DESC
                LIMIT 5
            ", $bindPeng)->getResultArray();
        }

        // 8. Daftar Lengkap Siswa Aktif yang Memiliki Rekam Jejak Poin
        $whereClause = "WHERE (minus.total_kasus_minus > 0 OR plus.total_kasus_plus > 0)";
        $bindings = [$idTa, $idTa];

        if (!empty($filterProgram)) {
            $whereClause .= " AND (kl.id_program = ? OR (kl.id_program IS NULL AND s.id_program = ?))";
            $bindings[] = $filterProgram;
            $bindings[] = $filterProgram;
        }

        if (!empty($filterKelas)) {
            $whereClause .= " AND s.id_kelas = ?";
            $bindings[] = $filterKelas;
        }

        if (!empty($filterKeyword)) {
            $whereClause .= " AND (s.nama LIKE ? OR s.nis LIKE ?)";
            $bindings[] = "%{$filterKeyword}%";
            $bindings[] = "%{$filterKeyword}%";
        }

        $daftarSiswa = [];
        if ($idTa) {
            $sqlDaftar = "
                SELECT s.id, s.nama, s.nis, s.jenis_kelamin, kl.nama_kelas, pr.nama_program,
                       COALESCE(minus.total_poin_minus, 0) as poin_minus,
                       COALESCE(minus.total_kasus_minus, 0) as kasus_minus,
                       COALESCE(plus.total_poin_plus, 0) as poin_plus,
                       COALESCE(plus.total_kasus_plus, 0) as kasus_plus
                FROM tb_siswa s
                LEFT JOIN tb_kelas kl ON kl.id = s.id_kelas
                LEFT JOIN tb_program pr ON pr.id = COALESCE(kl.id_program, s.id_program)
                LEFT JOIN (
                    SELECT p.id_siswa, SUM(k.poin) as total_poin_minus, COUNT(p.id) as total_kasus_minus
                    FROM tb_pelanggaran_siswa p
                    JOIN tb_kategori_pelanggaran k ON k.id = p.id_kategori
                    WHERE p.id_tahun_ajaran = ?
                    GROUP BY p.id_siswa
                ) minus ON minus.id_siswa = s.id
                LEFT JOIN (
                    SELECT ph.id_siswa, SUM(kp.poin) as total_poin_plus, COUNT(ph.id) as total_kasus_plus
                    FROM tb_penghargaan_siswa ph
                    JOIN tb_kategori_penghargaan kp ON kp.id = ph.id_kategori_penghargaan
                    WHERE ph.id_tahun_ajaran = ?
                    GROUP BY ph.id_siswa
                ) plus ON plus.id_siswa = s.id
                {$whereClause}
                ORDER BY poin_minus DESC, poin_plus DESC
            ";
            $daftarSiswa = $db->query($sqlDaftar, $bindings)->getResultArray();
        }

        $data = [
            'tahun_aktif'              => $tahunAktif,
            'masterPrograms'           => $masterPrograms,
            'filterProgram'            => $filterProgram,
            'programTerpilih'          => $programTerpilih,
            'kelasList'                => $kelasList,
            'filterKelas'              => $filterKelas,
            'kelasTerpilih'            => $kelasTerpilih,
            'stat_pelanggaran'         => $statPelanggaran,
            'stat_penghargaan'         => $statPenghargaan,
            'total_siswa_perhatian'    => $totalSiswaBermasalah,
            'top_pelanggar'            => $topPelanggar,
            'top_prestasi'             => $topPrestasi,
            'top_kategori_pelanggaran' => $topKategoriPelanggaran,
            'top_kategori_prestasi'    => $topKategoriPrestasi,
            'daftarSiswa'              => $daftarSiswa,
            'filterKeyword'            => $filterKeyword
        ];

        return view('pengawas/kedisiplinan/index', $data);
    }

    /**
     * Detail riwayat poin satu siswa (Read-Only AJAX)
     */
    public function detailSiswa($id_siswa)
    {
        if ($redirect = $this->requirePengawas()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $db = \Config\Database::connect();
        
        $siswa = $db->table('tb_siswa s')
            ->select('s.*, kl.nama_kelas')
            ->join('tb_kelas kl', 'kl.id = s.id_kelas', 'left')
            ->where('s.id', $id_siswa)
            ->get()->getRowArray();

        if (!$siswa) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Siswa tidak ditemukan']);
        }

        // Pelanggaran siswa
        $pelanggaran = $db->table('tb_pelanggaran_siswa p')
            ->select('p.*, k.nama_pelanggaran, k.poin, ta.nama_tahun, ta.semester')
            ->join('tb_kategori_pelanggaran k', 'k.id = p.id_kategori')
            ->join('tb_tahun_ajaran ta', 'ta.id = p.id_tahun_ajaran', 'left')
            ->where('p.id_siswa', $id_siswa)
            ->orderBy('p.tanggal', 'DESC')
            ->get()->getResultArray();

        // Penghargaan siswa
        $penghargaan = $db->table('tb_penghargaan_siswa ph')
            ->select('ph.*, kp.nama_penghargaan, kp.poin, ta.nama_tahun, ta.semester')
            ->join('tb_kategori_penghargaan kp', 'kp.id = ph.id_kategori_penghargaan')
            ->join('tb_tahun_ajaran ta', 'ta.id = ph.id_tahun_ajaran', 'left')
            ->where('ph.id_siswa', $id_siswa)
            ->orderBy('ph.tanggal', 'DESC')
            ->get()->getResultArray();

        return $this->response->setJSON([
            'status' => 'success',
            'siswa' => $siswa,
            'pelanggaran' => $pelanggaran,
            'penghargaan' => $penghargaan
        ]);
    }
}
