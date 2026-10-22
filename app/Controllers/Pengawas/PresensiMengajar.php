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
        $filterGuru    = $this->request->getGet('guru');
        $filterMapel   = $this->request->getGet('mapel');

        // 3. Master Data untuk Filter Dropdown
        $masterPrograms = $db->table('tb_program')->orderBy('id', 'ASC')->get()->getResultArray();
        $guruList       = $db->table('tb_guru')->select('id, nama, nip')->orderBy('nama', 'ASC')->get()->getResultArray();
        $mapelList      = $db->table('tb_mata_pelajaran')->select('id, nama_mapel, kode_mapel')->orderBy('nama_mapel', 'ASC')->get()->getResultArray();

        // 4. Master Kelas untuk Filter Dropdown
        $kelasBuilder = $db->table('tb_kelas')->orderBy('nama_kelas', 'ASC');
        if (!empty($filterProgram)) {
            $kelasBuilder->where('id_program', $filterProgram);
        }
        $kelasList = $kelasBuilder->get()->getResultArray();

        // 5. Query Data Presensi Mengajar Guru (Semester Aktif)
        $whereClause = "";
        $params = [$idTa, $idTa];

        if (!empty($filterProgram)) {
            $whereClause .= " AND EXISTS (SELECT 1 FROM tb_kelas k WHERE (FIND_IN_SET(k.id, jm.id_kelas) OR k.id = jm.id_kelas) AND k.id_program = ?)";
            $params[] = $filterProgram;
        }

        if (!empty($filterKelas)) {
            $whereClause .= " AND (FIND_IN_SET(?, jm.id_kelas) OR jm.id_kelas = ?)";
            $params[] = $filterKelas;
            $params[] = $filterKelas;
        }

        if (!empty($filterGuru)) {
            $whereClause .= " AND (FIND_IN_SET(?, jm.id_guru) OR jm.id_guru = ?)";
            $params[] = $filterGuru;
            $params[] = $filterGuru;
        }

        if (!empty($filterMapel)) {
            $whereClause .= " AND (FIND_IN_SET(?, jm.id_mapel) OR jm.id_mapel = ?)";
            $params[] = $filterMapel;
            $params[] = $filterMapel;
        }

        $dataPresensi = [];
        $totalSesiMengajar = 0;

        if ($idTa) {
            $sql = "
                SELECT 
                    jm.id as id_jadwal,
                    jm.hari,
                    jm.jam_mulai,
                    jm.jam_selesai,
                    jm.sesi_waktu,
                    (SELECT GROUP_CONCAT(CONCAT(mp.nama_mapel, '::', COALESCE(mp.kode_mapel, '')) SEPARATOR '||') 
                     FROM tb_mata_pelajaran mp 
                     WHERE FIND_IN_SET(mp.id, jm.id_mapel) OR mp.id = jm.id_mapel
                    ) as raw_mapel,
                    (SELECT GROUP_CONCAT(CONCAT(g.nama, '::', COALESCE(g.nip, '')) SEPARATOR '||') 
                     FROM tb_guru g 
                     WHERE FIND_IN_SET(g.id, jm.id_guru) OR g.id = jm.id_guru
                    ) as raw_guru,
                    (SELECT GROUP_CONCAT(kl.nama_kelas SEPARATOR ', ') 
                     FROM tb_kelas kl 
                     WHERE FIND_IN_SET(kl.id, jm.id_kelas) OR kl.id = jm.id_kelas
                    ) as list_kelas,
                    (SELECT kl.id_program 
                     FROM tb_kelas kl 
                     WHERE FIND_IN_SET(kl.id, jm.id_kelas) OR kl.id = jm.id_kelas 
                     LIMIT 1
                    ) as id_program,
                    (SELECT pr.nama_program 
                     FROM tb_kelas kl 
                     JOIN tb_program pr ON pr.id = kl.id_program 
                     WHERE (FIND_IN_SET(kl.id, jm.id_kelas) OR kl.id = jm.id_kelas) 
                     LIMIT 1
                    ) as nama_program,
                    COUNT(DISTINCT ap.tanggal) as total_absen,
                    MAX(ap.tanggal) as terakhir_absen
                FROM tb_jadwal_mengajar jm
                LEFT JOIN tb_absensi_pelajaran ap ON ap.id_jadwal = jm.id AND ap.id_tahun_ajaran = ?
                WHERE jm.id_tahun_ajaran = ? {$whereClause}
                GROUP BY jm.id
                ORDER BY FIELD(jm.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'), jm.jam_mulai ASC
            ";
            $dataPresensi = $db->query($sql, $params)->getResultArray();

            foreach ($dataPresensi as &$dp) {
                $totalSesiMengajar += (int)$dp['total_absen'];

                // Parse mapel
                $mapelItems = [];
                if (!empty($dp['raw_mapel'])) {
                    $mParts = explode('||', $dp['raw_mapel']);
                    foreach ($mParts as $mp) {
                        $pair = explode('::', $mp);
                        $mapelItems[] = [
                            'nama' => $pair[0] ?? '',
                            'kode' => $pair[1] ?? ''
                        ];
                    }
                }
                $dp['mapel_list'] = $mapelItems;

                // Parse guru
                $guruItems = [];
                if (!empty($dp['raw_guru'])) {
                    $gParts = explode('||', $dp['raw_guru']);
                    foreach ($gParts as $gp) {
                        $pair = explode('::', $gp);
                        $guruItems[] = [
                            'nama' => $pair[0] ?? '',
                            'nip'  => $pair[1] ?? ''
                        ];
                    }
                }
                $dp['guru_list'] = $guruItems;
            }
            unset($dp);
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
            'guruList'            => $guruList,
            'mapelList'           => $mapelList,
            'filterProgram'       => $filterProgram,
            'filterKelas'         => $filterKelas,
            'filterGuru'          => $filterGuru,
            'filterMapel'         => $filterMapel
        ];

        return view('pengawas/presensi_mengajar/index', $data);
    }
}
