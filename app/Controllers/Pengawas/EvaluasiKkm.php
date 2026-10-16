<?php

namespace App\Controllers\Pengawas;

class EvaluasiKkm extends \App\Controllers\Pengawas
{
    public function index()
    {
        if ($redirect = $this->requirePengawas()) {
            return $redirect;
        }

        $db = \Config\Database::connect();

        // 1. Ambil Tahun Ajaran Aktif
        $tahunAktif = function_exists('get_tahun_aktif') ? get_tahun_aktif() : null;
        if (!$tahunAktif) {
            $tahunAktif = $db->table('tb_tahun_ajaran')->where('is_active', 1)->get()->getRowArray();
        }

        $namaTahun = $tahunAktif['nama_tahun'] ?? $tahunAktif['tahun'] ?? '';
        $semester = $tahunAktif['semester'] ?? '';

        // 2. Filter Program & Kelas
        $filterProgram = $this->request->getGet('program');
        $filterKelas   = $this->request->getGet('kelas');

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

        // Variabel penampung data
        $bidangIlmuData = [];
        $mapelDetailData = [];
        $totalEntitasNilai = 0;
        $totalEntitasTuntas = 0;
        $persentaseGlobal = 0;
        $bidangTerbaik = null;
        $bidangPerluPerhatian = null;

        if (!empty($namaTahun) && !empty($semester)) {
            $bindings = [$namaTahun, $semester];

            // WHERE Clause untuk filter program
            $programCondition = "";
            if (!empty($filterProgram)) {
                $programCondition = " AND (kl.id_program = ? OR (kl.id_program IS NULL AND s.id_program = ?)) ";
                $bindings[] = $filterProgram;
                $bindings[] = $filterProgram;
            }

            // WHERE Clause untuk filter kelas
            $kelasCondition = "";
            if (!empty($filterKelas)) {
                $kelasCondition = " AND n.id_kelas = ? ";
                $bindings[] = $filterKelas;
            }

            // Kueri Subquery: Rata-rata nilai per siswa per mapel resmi rapor
            $subquerySql = "
                SELECT 
                    n.id_siswa,
                    n.id_kelas,
                    n.id_mapel,
                    mp.nama_mapel,
                    mp.kode_mapel,
                    COALESCE(mp.kkm, 75) as kkm,
                    COALESCE(mp.id_bidang_ilmu, 0) as id_bidang_ilmu,
                    COALESCE(bi.nama_bidang, 'Umum / Lainnya') as nama_bidang,
                    ROUND(AVG(n.nilai), 1) as nilai_akhir,
                    CASE WHEN ROUND(AVG(n.nilai), 1) >= COALESCE(mp.kkm, 75) THEN 1 ELSE 0 END as is_tuntas
                FROM tb_nilai_siswa n
                JOIN tb_mata_pelajaran mp ON mp.id = n.id_mapel
                JOIN tb_kelas kl ON kl.id = n.id_kelas
                LEFT JOIN tb_siswa s ON s.id = n.id_siswa
                LEFT JOIN tb_bidang_ilmu bi ON bi.id = mp.id_bidang_ilmu
                WHERE mp.is_tampil_rapor = 1
                  AND n.tahun_ajaran = ?
                  AND n.semester = ?
                  {$programCondition}
                  {$kelasCondition}
                GROUP BY n.id_siswa, n.id_mapel, n.id_kelas
            ";

            // 3. Agregasi Level 1: Per Bidang Ilmu
            $sqlBidang = "
                SELECT 
                    sub.id_bidang_ilmu,
                    sub.nama_bidang,
                    COUNT(*) as total_santri_nilai,
                    SUM(sub.is_tuntas) as total_tuntas,
                    SUM(CASE WHEN sub.is_tuntas = 0 THEN 1 ELSE 0 END) as total_belum_tuntas,
                    ROUND((SUM(sub.is_tuntas) / COUNT(*)) * 100, 1) as persentase_tuntas,
                    ROUND(AVG(sub.nilai_akhir), 1) as rata_rata_nilai,
                    ROUND(AVG(sub.kkm), 1) as rata_rata_kkm
                FROM ({$subquerySql}) sub
                GROUP BY sub.id_bidang_ilmu, sub.nama_bidang
                ORDER BY persentase_tuntas ASC
            ";
            $bidangIlmuData = $db->query($sqlBidang, $bindings)->getResultArray();

            // 4. Agregasi Level 2: Per Mata Pelajaran (Detail dalam Bidang Ilmu)
            $sqlMapel = "
                SELECT 
                    sub.id_mapel,
                    sub.nama_mapel,
                    sub.kode_mapel,
                    sub.kkm,
                    sub.id_bidang_ilmu,
                    sub.nama_bidang,
                    COUNT(*) as total_santri_nilai,
                    SUM(sub.is_tuntas) as total_tuntas,
                    SUM(CASE WHEN sub.is_tuntas = 0 THEN 1 ELSE 0 END) as total_belum_tuntas,
                    ROUND((SUM(sub.is_tuntas) / COUNT(*)) * 100, 1) as persentase_tuntas,
                    ROUND(AVG(sub.nilai_akhir), 1) as rata_rata_nilai
                FROM ({$subquerySql}) sub
                GROUP BY sub.id_mapel, sub.nama_mapel, sub.kode_mapel, sub.kkm, sub.id_bidang_ilmu, sub.nama_bidang
                ORDER BY sub.id_bidang_ilmu ASC, persentase_tuntas ASC
            ";
            $rawMapelDetail = $db->query($sqlMapel, $bindings)->getResultArray();

            // Petakan mapel ke dalam grup bidang ilmu masing-masing
            foreach ($rawMapelDetail as $rm) {
                $idB = $rm['id_bidang_ilmu'];
                if (!isset($mapelDetailData[$idB])) {
                    $mapelDetailData[$idB] = [];
                }
                $mapelDetailData[$idB][] = $rm;
            }

            // 5. Hitung Metrik Global Pesantren / Kelas
            foreach ($bidangIlmuData as $b) {
                $totalEntitasNilai += (int)$b['total_santri_nilai'];
                $totalEntitasTuntas += (int)$b['total_tuntas'];
            }

            if ($totalEntitasNilai > 0) {
                $persentaseGlobal = round(($totalEntitasTuntas / $totalEntitasNilai) * 100, 1);
            }

            // Bidang ilmu terbaik (ketuntasan tertinggi) dan paling butuh perhatian (terendah)
            if (!empty($bidangIlmuData)) {
                // Array sudah terurut persentase_tuntas ASC
                $bidangPerluPerhatian = $bidangIlmuData[0]; // paling rendah
                $bidangTerbaik = $bidangIlmuData[count($bidangIlmuData) - 1]; // paling tinggi
            }
        }

        $data = [
            'tahun_aktif'           => $tahunAktif,
            'masterPrograms'        => $masterPrograms,
            'filterProgram'         => $filterProgram,
            'programTerpilih'       => $programTerpilih,
            'kelasList'             => $kelasList,
            'filterKelas'           => $filterKelas,
            'kelasTerpilih'         => $kelasTerpilih,
            'bidangIlmuData'        => $bidangIlmuData,
            'mapelDetailData'       => $mapelDetailData,
            'totalEntitasNilai'     => $totalEntitasNilai,
            'totalEntitasTuntas'    => $totalEntitasTuntas,
            'persentaseGlobal'      => $persentaseGlobal,
            'bidangTerbaik'         => $bidangTerbaik,
            'bidangPerluPerhatian'  => $bidangPerluPerhatian
        ];

        return view('pengawas/evaluasi_kkm/index', $data);
    }
}
