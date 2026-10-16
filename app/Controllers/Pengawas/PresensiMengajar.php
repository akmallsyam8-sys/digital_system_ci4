<?php

namespace App\Controllers\Pengawas;

class PresensiMengajar extends \App\Controllers\Pengawas
{
    public function index()
    {
        if ($redirect = $this->requirePengawas()) {
            return $redirect;
        }

        $db = \Config\Database::connect();

        // 1. Tahun Ajaran Aktif
        $tahunAktif = $db->table('tb_tahun_ajaran')->where('is_active', 1)->get()->getRowArray();
        $idTa = $tahunAktif['id'] ?? 0;

        // 2. Filter Request
        $filterProgram = $this->request->getGet('program');
        $filterKelas   = $this->request->getGet('kelas');
        $filterKeyword = $this->request->getGet('q');

        // 3. Master Program
        $masterPrograms = $db->table('tb_program')->orderBy('id', 'ASC')->get()->getResultArray();

        // 4. Master Kelas untuk Filter Dropdown
        $kelasBuilder = $db->table('tb_kelas')->orderBy('nama_kelas', 'ASC');
        if (!empty($filterProgram)) {
            $kelasBuilder->where('id_program', $filterProgram);
        }
        $kelasList = $kelasBuilder->get()->getResultArray();

        // 5. Query Data Presensi Mengajar Guru (Semester Aktif)
        $whereClause = "";
        $params = [$idTa];

        if (!empty($filterProgram)) {
            $whereClause .= " AND kl.id_program = ?";
            $params[] = $filterProgram;
        }

        if (!empty($filterKelas)) {
            $whereClause .= " AND (FIND_IN_SET(?, jm.id_kelas) OR jm.id_kelas = ?)";
            $params[] = $filterKelas;
            $params[] = $filterKelas;
        }

        if (!empty($filterKeyword)) {
            $whereClause .= " AND (mp.nama_mapel LIKE ? OR g.nama LIKE ? OR kl.nama_kelas LIKE ?)";
            $params[] = "%{$filterKeyword}%";
            $params[] = "%{$filterKeyword}%";
            $params[] = "%{$filterKeyword}%";
        }

        $dataPresensi = [];
        $totalSesiMengajar = 0;

        if ($idTa) {
            $sql = "
                SELECT 
                    jm.id as id_jadwal,
                    mp.nama_mapel,
                    mp.kode_mapel,
                    g.nama as nama_guru,
                    g.nip,
                    kl.id as id_kelas,
                    kl.nama_kelas,
                    kl.id_program,
                    pr.nama_program,
                    COUNT(DISTINCT ap.tanggal) as total_absen,
                    MAX(ap.tanggal) as terakhir_absen
                FROM tb_jadwal_mengajar jm
                JOIN tb_mata_pelajaran mp ON (FIND_IN_SET(mp.id, jm.id_mapel) OR mp.id = jm.id_mapel)
                JOIN tb_guru g ON g.id = jm.id_guru
                JOIN tb_kelas kl ON (FIND_IN_SET(kl.id, jm.id_kelas) OR kl.id = jm.id_kelas)
                LEFT JOIN tb_program pr ON pr.id = kl.id_program
                LEFT JOIN tb_absensi_pelajaran ap ON ap.id_jadwal = jm.id AND ap.id_tahun_ajaran = ?
                WHERE 1=1 {$whereClause}
                GROUP BY jm.id, mp.id, g.id, kl.id, pr.id
                ORDER BY COALESCE(pr.id, 999999) ASC, mp.nama_mapel ASC, kl.nama_kelas ASC
            ";
            $dataPresensi = $db->query($sql, $params)->getResultArray();

            foreach ($dataPresensi as $dp) {
                $totalSesiMengajar += (int)$dp['total_absen'];
            }
        }

        // 6. Kelompokkan Data Berdasarkan Program (Opsi 2: Grouped Cards)
        $programGroups = [];

        // Buat grup awal untuk setiap master program
        foreach ($masterPrograms as $p) {
            $programGroups[$p['id']] = [
                'id'           => (int)$p['id'],
                'nama_program' => $p['nama_program'],
                'total_jadwal' => 0,
                'total_absen'  => 0,
                'items'        => []
            ];
        }

        // Grup cadangan untuk kelas reguler/umum tanpa program
        $umumGroup = [
            'id'           => 0,
            'nama_program' => 'Umum / Reguler',
            'total_jadwal' => 0,
            'total_absen'  => 0,
            'items'        => []
        ];

        foreach ($dataPresensi as $dp) {
            $progId = (int)($dp['id_program'] ?? 0);
            if (isset($programGroups[$progId])) {
                $programGroups[$progId]['items'][] = $dp;
                $programGroups[$progId]['total_jadwal']++;
                $programGroups[$progId]['total_absen'] += (int)$dp['total_absen'];
            } else {
                $umumGroup['items'][] = $dp;
                $umumGroup['total_jadwal']++;
                $umumGroup['total_absen'] += (int)$dp['total_absen'];
            }
        }

        // Masukkan grup umum jika terdapat data
        if (!empty($umumGroup['items'])) {
            $programGroups[0] = $umumGroup;
        }

        // Jika filter program dipilih spesifik, tampilkan hanya program tersebut
        if (!empty($filterProgram)) {
            $filteredGroups = [];
            if (isset($programGroups[(int)$filterProgram])) {
                $filteredGroups[(int)$filterProgram] = $programGroups[(int)$filterProgram];
            }
            $programGroups = $filteredGroups;
        }

        $data = [
            'tahun_aktif'         => $tahunAktif,
            'dataPresensi'        => $dataPresensi,
            'programGroups'       => $programGroups,
            'masterPrograms'      => $masterPrograms,
            'totalSesiMengajar'   => $totalSesiMengajar,
            'totalJadwal'         => count($dataPresensi),
            'kelasList'           => $kelasList,
            'filterProgram'       => $filterProgram,
            'filterKelas'         => $filterKelas,
            'filterKeyword'       => $filterKeyword
        ];

        return view('pengawas/presensi_mengajar/index', $data);
    }
}
