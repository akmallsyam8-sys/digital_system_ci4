<?php

namespace App\Controllers\Pengawas;

class EvaluasiHafalan extends \App\Controllers\Pengawas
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
        $idTa = $tahunAktif['id'] ?? 0;

        // 2. Filter Request (Program, Kelas, Jenis Hafalan, Search Keyword)
        $filterProgram = $this->request->getGet('program');
        $filterKelas   = $this->request->getGet('kelas');
        $filterJenis   = $this->request->getGet('jenis');
        $filterKeyword = $this->request->getGet('q');

        // Master Programs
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

        // Master Kelas (disaring per program bila dipilih)
        $kelasBuilder = $db->table('tb_kelas')->orderBy('nama_kelas', 'ASC');
        if (!empty($filterProgram)) {
            $kelasBuilder->where('id_program', $filterProgram);
        }
        $kelasList = $kelasBuilder->get()->getResultArray();

        $kelasTerpilih = null;
        if (!empty($filterKelas)) {
            foreach ($kelasList as $k) {
                if ($k['id'] == $filterKelas) {
                    $kelasTerpilih = $k;
                    break;
                }
            }
        }

        // Master Jenis Hafalan (untuk tab / filter opsi)
        $masterJenisHafalan = $db->table('tb_jenis_hafalan')->orderBy('id', 'ASC')->get()->getResultArray();

        // 3. Ambil Santri sesuai Filter
        $siswaBuilder = $db->table('tb_siswa s')
            ->select('s.id, s.nama, s.nis, s.id_program, s.id_kelas, pr.nama_program, kl.nama_kelas')
            ->join('tb_program pr', 'pr.id = s.id_program', 'left')
            ->join('tb_kelas kl', 'kl.id = s.id_kelas', 'left');

        if (!empty($filterProgram)) {
            $siswaBuilder->where('s.id_program', $filterProgram);
        }
        if (!empty($filterKelas)) {
            $siswaBuilder->where('s.id_kelas', $filterKelas);
        }
        if (!empty($filterKeyword)) {
            $siswaBuilder->groupStart()
                ->like('s.nama', $filterKeyword)
                ->orLike('s.nis', $filterKeyword)
                ->groupEnd();
        }

        $santriList = $siswaBuilder->orderBy('kl.nama_kelas', 'ASC')->orderBy('s.nama', 'ASC')->get()->getResultArray();
        $totalSantriFiltered = count($santriList);

        // Ambil pemetaan kurikulum tb_program_hafalan
        $programHafalanRows = $db->table('tb_program_hafalan')->get()->getResultArray();
        
        // Ambil master bagian per jenis hafalan
        $masterBagianRows = $db->table('tb_master_bagian')->orderBy('urutan', 'ASC')->get()->getResultArray();
        $bagianByJenis = [];
        $totalTargetPerJenis = []; // [id_jenis => total_satuan_kecil]
        $totalBagianPerJenis = [];
        foreach ($masterBagianRows as $mb) {
            $jId = (int)$mb['id_jenis'];
            $bagianByJenis[$jId][] = $mb;
            if (!isset($totalTargetPerJenis[$jId])) {
                $totalTargetPerJenis[$jId] = 0;
                $totalBagianPerJenis[$jId] = 0;
            }
            $totalTargetPerJenis[$jId] += (int)$mb['total_satuan_kecil'];
            $totalBagianPerJenis[$jId]++;
        }

        // Ambil semua setoran hafalan siswa
        // Kita hitung akumulasi setoran per siswa per bagian
        $hafalanQuery = $db->table('tb_hafalan_siswa h')
            ->select('h.id_siswa, h.id_bagian, mb.id_jenis, mb.total_satuan_kecil, SUM(GREATEST(0, CAST(h.satuan_akhir AS SIGNED) - CAST(h.satuan_awal AS SIGNED) + 1)) as total_disetor')
            ->join('tb_master_bagian mb', 'mb.id = h.id_bagian', 'left');

        if ($idTa) {
            // Jika ada filter periode ta, jika ingin total keseluruhan rekam jejak santri atau per tahun ajaran
            // Catatan: di modul siswa/hafalan getHafalanSiswa menghitung seluruh rekam jejak progres,
            // namun di sini kita sediakan akumulasi keseluruhan siswa untuk evaluasi kelulusan target
        }

        $hafalanRows = $hafalanQuery->groupBy('h.id_siswa, h.id_bagian, mb.id_jenis, mb.total_satuan_kecil')
            ->get()->getResultArray();

        // Map progres setoran: [id_siswa][id_bagian] => total disetor (dibatasi max total_satuan_kecil)
        $setoranMap = [];
        $setoranPerJenisMap = []; // [id_siswa][id_jenis] => total satuan kecil disetor
        foreach ($hafalanRows as $hr) {
            $sId = (int)$hr['id_siswa'];
            $bId = (int)$hr['id_bagian'];
            $jId = (int)$hr['id_jenis'];
            $maxB = (int)$hr['total_satuan_kecil'];
            $disetor = min((int)$hr['total_disetor'], $maxB);

            $setoranMap[$sId][$bId] = $disetor;

            if (!isset($setoranPerJenisMap[$sId][$jId])) {
                $setoranPerJenisMap[$sId][$jId] = 0;
            }
            $setoranPerJenisMap[$sId][$jId] += $disetor;
        }

        // 4. Kalkulasi Progres Hafalan per Santri dan per Program / Global
        // Target jenis hafalan untuk setiap siswa ditentukan dari tb_program_hafalan sesuai id_program & id_kelas
        $santriEvaluasi = [];
        $totalPersenAkumulasi = 0;
        $santriTuntas100 = 0;
        $santriSedangBerjalan = 0;
        $santriBelumSetor = 0;

        // Statistik per Jenis Hafalan
        $evaluasiJenisHafalan = [];
        foreach ($masterJenisHafalan as $mj) {
            $jId = (int)$mj['id'];
            $targetMaks = $totalTargetPerJenis[$jId] ?? 0;
            if ($targetMaks > 0) {
                $evaluasiJenisHafalan[$jId] = [
                    'id'               => $jId,
                    'nama_jenis'       => $mj['nama_jenis'],
                    'satuan_besar'     => $mj['satuan_besar'] ?? 'Bagian',
                    'satuan_kecil'     => $mj['satuan_kecil'] ?? 'Halaman',
                    'total_bagian'     => $totalBagianPerJenis[$jId] ?? 0,
                    'target_maks_per_santri' => $targetMaks,
                    'total_santri_terkait'   => 0,
                    'total_capaian_satuan'   => 0,
                    'total_target_kolektif'  => 0,
                    'rata_rata_persen'       => 0,
                    'santri_khatam'          => 0,
                ];
            }
        }

        // Statistik per Program
        $evaluasiProgram = [];
        foreach ($masterPrograms as $mp) {
            $pId = (int)$mp['id'];
            $evaluasiProgram[$pId] = [
                'id'            => $pId,
                'nama_program'  => $mp['nama_program'],
                'total_santri'  => 0,
                'total_persen'  => 0,
                'rata_rata_persen' => 0,
                'santri_tuntas' => 0,
                'santri_aktif'  => 0,
                'santri_nol'    => 0,
            ];
        }

        foreach ($santriList as $s) {
            $sId = (int)$s['id'];
            $pId = (int)($s['id_program'] ?? 0);
            $kId = (int)($s['id_kelas'] ?? 0);

            // Cari jenis hafalan yang wajib bagi siswa ini
            $jenisWajibIds = [];
            foreach ($programHafalanRows as $ph) {
                if ((int)$ph['id_program'] === $pId) {
                    $phKelas = (int)$ph['id_kelas'];
                    if ($phKelas === 0 || $phKelas === $kId) {
                        $jenisWajibIds[] = (int)$ph['id_jenis'];
                    }
                }
            }
            $jenisWajibIds = array_unique($jenisWajibIds);

            // Jika filterJenis ditentukan, batasi hanya jenis tersebut
            if (!empty($filterJenis)) {
                $jenisWajibIds = in_array((int)$filterJenis, $jenisWajibIds) ? [(int)$filterJenis] : [];
            }

            // Hitung target & capaian siswa ini
            $totalTargetSiswa = 0;
            $totalCapaianSiswa = 0;
            $rincianJenisSiswa = [];

            foreach ($jenisWajibIds as $jId) {
                $targetJenis = $totalTargetPerJenis[$jId] ?? 0;
                $capaianJenis = $setoranPerJenisMap[$sId][$jId] ?? 0;
                $pctJenis = ($targetJenis > 0) ? round(($capaianJenis / $targetJenis) * 100, 1) : 0;
                if ($pctJenis > 100) $pctJenis = 100;

                $totalTargetSiswa += $targetJenis;
                $totalCapaianSiswa += $capaianJenis;

                $rincianJenisSiswa[$jId] = [
                    'nama_jenis'   => $evaluasiJenisHafalan[$jId]['nama_jenis'] ?? "Jenis #$jId",
                    'satuan_kecil' => $evaluasiJenisHafalan[$jId]['satuan_kecil'] ?? 'Halaman',
                    'capaian'      => $capaianJenis,
                    'target'       => $targetJenis,
                    'persen'       => $pctJenis
                ];

                // Tambah ke agregat evaluasiJenisHafalan
                if (isset($evaluasiJenisHafalan[$jId])) {
                    $evaluasiJenisHafalan[$jId]['total_santri_terkait']++;
                    $evaluasiJenisHafalan[$jId]['total_capaian_satuan'] += $capaianJenis;
                    $evaluasiJenisHafalan[$jId]['total_target_kolektif'] += $targetJenis;
                    if ($pctJenis >= 100) {
                        $evaluasiJenisHafalan[$jId]['santri_khatam']++;
                    }
                }
            }

            $persenSantri = ($totalTargetSiswa > 0) ? round(($totalCapaianSiswa / $totalTargetSiswa) * 100, 1) : 0;
            if ($persenSantri > 100) $persenSantri = 100;

            if ($persenSantri >= 100) {
                $santriTuntas100++;
            } elseif ($persenSantri > 0) {
                $santriSedangBerjalan++;
            } else {
                $santriBelumSetor++;
            }

            $totalPersenAkumulasi += $persenSantri;

            // Tambah ke statistik program
            if (isset($evaluasiProgram[$pId])) {
                $evaluasiProgram[$pId]['total_santri']++;
                $evaluasiProgram[$pId]['total_persen'] += $persenSantri;
                if ($persenSantri >= 100) {
                    $evaluasiProgram[$pId]['santri_tuntas']++;
                } elseif ($persenSantri > 0) {
                    $evaluasiProgram[$pId]['santri_aktif']++;
                } else {
                    $evaluasiProgram[$pId]['santri_nol']++;
                }
            }

            $s['total_target']     = $totalTargetSiswa;
            $s['total_capaian']    = $totalCapaianSiswa;
            $s['persentase']       = $persenSantri;
            $s['rincian_jenis']    = $rincianJenisSiswa;
            $santriEvaluasi[]      = $s;
        }

        // Urutkan santri berdasarkan persentase tertinggi
        usort($santriEvaluasi, function($a, $b) {
            return $b['persentase'] <=> $a['persentase'];
        });

        // Hitung rata-rata global
        $rataRataGlobal = ($totalSantriFiltered > 0) ? round($totalPersenAkumulasi / $totalSantriFiltered, 1) : 0;

        // Hitung rata-rata tiap jenis hafalan
        foreach ($evaluasiJenisHafalan as $k => $ej) {
            if ($ej['total_target_kolektif'] > 0) {
                $evaluasiJenisHafalan[$k]['rata_rata_persen'] = round(($ej['total_capaian_satuan'] / $ej['total_target_kolektif']) * 100, 1);
            }
        }

        // Hitung rata-rata per program
        foreach ($evaluasiProgram as $k => $ep) {
            if ($ep['total_santri'] > 0) {
                $evaluasiProgram[$k]['rata_rata_persen'] = round($ep['total_persen'] / $ep['total_santri'], 1);
            }
        }

        $data = [
            'tahun_aktif'           => $tahunAktif,
            'masterPrograms'        => $masterPrograms,
            'kelasList'             => $kelasList,
            'masterJenisHafalan'    => $masterJenisHafalan,
            'filterProgram'         => $filterProgram,
            'filterKelas'           => $filterKelas,
            'filterJenis'           => $filterJenis,
            'filterKeyword'         => $filterKeyword,
            'programTerpilih'       => $programTerpilih,
            'kelasTerpilih'         => $kelasTerpilih,
            'santriEvaluasi'        => $santriEvaluasi,
            'totalSantri'           => $totalSantriFiltered,
            'rataRataGlobal'        => $rataRataGlobal,
            'santriTuntas100'       => $santriTuntas100,
            'santriSedangBerjalan'  => $santriSedangBerjalan,
            'santriBelumSetor'      => $santriBelumSetor,
            'evaluasiJenisHafalan'  => array_values($evaluasiJenisHafalan),
            'evaluasiProgram'       => array_values($evaluasiProgram)
        ];

        return view('pengawas/evaluasi_hafalan/index', $data);
    }

    /**
     * Detail Riwayat & Bagian Hafalan Satu Santri (AJAX Read-Only)
     */
    public function detailSantri($id_siswa)
    {
        if ($redirect = $this->requirePengawas()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $db = \Config\Database::connect();
        $siswa = $db->table('tb_siswa s')
            ->select('s.*, kl.nama_kelas, pr.nama_program')
            ->join('tb_kelas kl', 'kl.id = s.id_kelas', 'left')
            ->join('tb_program pr', 'pr.id = s.id_program', 'left')
            ->where('s.id', $id_siswa)
            ->get()->getRowArray();

        if (!$siswa) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Santri tidak ditemukan.']);
        }

        $hafalanModel = new \App\Models\HafalanModel();
        $hafalan = $hafalanModel->getHafalanSiswa($id_siswa);

        // Ambil target jenis & master bagian siswa
        $jenis_hafalan = [];
        $master_bagian_by_jenis = [];
        $progress = [];

        if (!empty($siswa['id_program'])) {
            $jenis_hafalan = $db->table('tb_program_hafalan')
                ->select('tb_jenis_hafalan.*')
                ->join('tb_jenis_hafalan', 'tb_jenis_hafalan.id = tb_program_hafalan.id_jenis')
                ->where('tb_program_hafalan.id_program', $siswa['id_program'])
                ->groupStart()
                    ->where('tb_program_hafalan.id_kelas', 0)
                    ->orWhere('tb_program_hafalan.id_kelas', null)
                    ->orWhere('tb_program_hafalan.id_kelas', $siswa['id_kelas'])
                ->groupEnd()
                ->orderBy('tb_jenis_hafalan.id', 'ASC')
                ->get()->getResultArray();

            $master_bagian = $db->table('tb_master_bagian')->orderBy('urutan', 'ASC')->get()->getResultArray();

            foreach ($master_bagian as $j) {
                $master_bagian_by_jenis[$j['id_jenis']][] = $j;
            }

            foreach ($hafalan as $h) {
                $j = $h['id_bagian']; 
                if (!isset($progress[$j])) {
                    $progress[$j] = 0;
                }
                $progress[$j] += ((int)$h['satuan_akhir'] - (int)$h['satuan_awal'] + 1);
            }
        }

        return $this->response->setJSON([
            'status'                 => 'success',
            'siswa'                  => $siswa,
            'hafalan'                => $hafalan,
            'jenis_hafalan'          => $jenis_hafalan,
            'master_bagian_by_jenis' => $master_bagian_by_jenis,
            'progress'               => $progress
        ]);
    }
}
