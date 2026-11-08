<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Nihai extends \App\Controllers\Admin
{
    // ==========================================
    // 1. MANAJEMEN PERIODE UJIAN NIHAI
    // ==========================================
    public function index()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();
        
        helper('tahun');
        $tahun_aktif = get_tahun_aktif();
        $id_tahun = $tahun_aktif ? (int)$tahun_aktif['id'] : 0;

        $periode = $db->query("
            SELECT p.*, pr.nama_program, t.nama_tahun, t.semester,
                   (SELECT COUNT(*) FROM tb_nihai_ujian u WHERE u.id_periode = p.id) as total_ujian,
                   (SELECT COUNT(*) FROM tb_nihai_peserta ps WHERE ps.id_periode = p.id) as total_peserta
            FROM tb_nihai_periode p
            JOIN tb_program pr ON p.id_program = pr.id
            JOIN tb_tahun_ajaran t ON p.id_tahun_ajaran = t.id
            WHERE p.id_tahun_ajaran = ?
            ORDER BY p.id DESC
        ", [$id_tahun])->getResultArray();

        $programs = $db->table('tb_program')->orderBy('nama_program', 'ASC')->get()->getResultArray();

        return view('admin/nihai/periode', [
            'periode' => $periode,
            'programs' => $programs,
            'tahun_aktif' => $tahun_aktif,
        ]);
    }

    public function save_periode()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();

        $id = $this->request->getPost('id');
        $id_tahun_ajaran = $this->request->getPost('id_tahun_ajaran');
        $id_program = $this->request->getPost('id_program');
        $nama_periode = trim($this->request->getPost('nama_periode'));
        $nama_periode_arab = trim($this->request->getPost('nama_periode_arab'));
        $tgl_mulai = $this->request->getPost('tgl_mulai') ?: null;
        $tgl_selesai = $this->request->getPost('tgl_selesai') ?: null;
        $tgl_titimangsa = $this->request->getPost('tgl_titimangsa') ?: null;
        $tempat_titimangsa = trim($this->request->getPost('tempat_titimangsa')) ?: 'Ciamis';
        $nama_pimpinan = trim($this->request->getPost('nama_pimpinan')) ?: 'Pimpinan Pondok Pesantren';
        $nip_pimpinan = trim($this->request->getPost('nip_pimpinan'));
        $satuan_pendidikan = trim($this->request->getPost('satuan_pendidikan')) ?: 'Pondok Pesantren Nurul Iman Al Hasanah';
        $alamat_kop = trim($this->request->getPost('alamat_kop')) ?: 'JL.Raya Leuwiliang-Karacak KM.03 No. 11 Kp.Geledug Ds.Barengkok Kec.Leuwiliang,Bogor 16640';
        $jabatan_pimpinan = trim($this->request->getPost('jabatan_pimpinan')) ?: 'Pengasuh Pondok Pesantren';
        $teks_pembuka_skl = trim($this->request->getPost('teks_pembuka_skl'));
        $teks_penutup_skl = trim($this->request->getPost('teks_penutup_skl'));
        $format_nomor_syahadah = trim($this->request->getPost('format_nomor_syahadah')) ?: '{NO}/PONTREN-NI/NIHAI/{TAHUN}';
        $min_total_poin_lulus = (float)($this->request->getPost('min_total_poin_lulus') ?: 600);
        $status = $this->request->getPost('status') ?: 'Aktif';

        $data = [
            'id_tahun_ajaran'       => $id_tahun_ajaran,
            'id_program'            => $id_program,
            'nama_periode'          => $nama_periode,
            'nama_periode_arab'     => $nama_periode_arab,
            'tgl_mulai'             => $tgl_mulai,
            'tgl_selesai'           => $tgl_selesai,
            'tgl_titimangsa'        => $tgl_titimangsa,
            'tempat_titimangsa'     => $tempat_titimangsa,
            'nama_pimpinan'         => $nama_pimpinan,
            'nip_pimpinan'          => $nip_pimpinan,
            'satuan_pendidikan'     => $satuan_pendidikan,
            'alamat_kop'            => $alamat_kop,
            'jabatan_pimpinan'      => $jabatan_pimpinan,
            'teks_pembuka_skl'      => $teks_pembuka_skl,
            'teks_penutup_skl'      => $teks_penutup_skl,
            'format_nomor_syahadah' => $format_nomor_syahadah,
            'min_total_poin_lulus'  => $min_total_poin_lulus,
            'status'                => $status,
        ];

        if ($id) {
            $data['updated_at'] = date('Y-m-d H:i:s');
            $db->table('tb_nihai_periode')->where('id', $id)->update($data);
            $msg = 'Pengaturan Periode Nihai berhasil diperbarui.';
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $db->table('tb_nihai_periode')->insert($data);
            $new_id = $db->insertID();

            // Otomatis pasangkan Master Predikat default jika periode baru
            $default_predikats = [
                ['nama_predikat' => 'Mumtaz', 'nama_predikat_arab' => 'ممتاز', 'min_poin' => 900.00, 'max_poin' => 2000.00, 'status_kelulusan' => 'Lulus', 'urutan' => 1],
                ['nama_predikat' => 'Jayyid Jiddan', 'nama_predikat_arab' => 'جيد جدا', 'min_poin' => 800.00, 'max_poin' => 899.99, 'status_kelulusan' => 'Lulus', 'urutan' => 2],
                ['nama_predikat' => 'Jayyid', 'nama_predikat_arab' => 'جيد', 'min_poin' => 700.00, 'max_poin' => 799.99, 'status_kelulusan' => 'Lulus', 'urutan' => 3],
                ['nama_predikat' => 'Maqbul', 'nama_predikat_arab' => 'مقبول', 'min_poin' => 600.00, 'max_poin' => 699.99, 'status_kelulusan' => 'Lulus', 'urutan' => 4],
                ['nama_predikat' => 'Rasib', 'nama_predikat_arab' => 'راسب', 'min_poin' => 0.00, 'max_poin' => 599.99, 'status_kelulusan' => 'Tidak Lulus', 'urutan' => 5],
            ];
            foreach ($default_predikats as $dp) {
                $dp['id_periode'] = $new_id;
                $db->table('tb_nihai_predikat')->insert($dp);
            }

            $msg = 'Agenda Periode Nihai baru berhasil dibuat beserta standar predikat kelulusan.';
        }

        return redirect()->to(base_url('admin/nihai'))->with('success', $msg);
    }

    public function toggle_status($id)
    {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();
        $periode = $db->table('tb_nihai_periode')->where('id', $id)->get()->getRowArray();
        if ($periode) {
            $new_status = ($periode['status'] === 'Aktif') ? 'Selesai' : 'Aktif';
            $db->table('tb_nihai_periode')->where('id', $id)->update([
                'status'     => $new_status,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $msg = ($new_status === 'Aktif')
                ? 'Agenda Imtihan Nihai diaktifkan kembali. Penilaian oleh guru dibuka.'
                : 'Agenda Imtihan Nihai telah ditandai Selesai. Seluruh form penilaian dikunci.';
            return redirect()->back()->with('success', $msg);
        }
        return redirect()->back()->with('error', 'Periode tidak ditemukan.');
    }

    public function delete_periode()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        if ($id) {
            $db->table('tb_nihai_periode')->where('id', $id)->delete();
        }
        return redirect()->to(base_url('admin/nihai'))->with('success', 'Periode Nihai berhasil dihapus.');
    }

    // ==========================================
    // HELPER PERIODE TERPILIH / AKTIF
    // ==========================================
    private function getActivePeriode($id_periode = null)
    {
        $db = \Config\Database::connect();
        helper('tahun');
        $tahun_aktif = get_tahun_aktif();
        $id_tahun = $tahun_aktif ? (int)$tahun_aktif['id'] : 0;

        if ($id_periode) {
            return $db->query("
                SELECT p.*, pr.nama_program, t.nama_tahun, t.semester
                FROM tb_nihai_periode p
                JOIN tb_program pr ON p.id_program = pr.id
                JOIN tb_tahun_ajaran t ON p.id_tahun_ajaran = t.id
                WHERE p.id = ?
            ", [$id_periode])->getRowArray();
        }

        return $db->query("
            SELECT p.*, pr.nama_program, t.nama_tahun, t.semester
            FROM tb_nihai_periode p
            JOIN tb_program pr ON p.id_program = pr.id
            JOIN tb_tahun_ajaran t ON p.id_tahun_ajaran = t.id
            WHERE p.id_tahun_ajaran = ?
            ORDER BY p.id DESC LIMIT 1
        ", [$id_tahun])->getRowArray();
    }

    private function getSemuaPeriode()
    {
        $db = \Config\Database::connect();
        helper('tahun');
        $tahun_aktif = get_tahun_aktif();
        $id_tahun = $tahun_aktif ? (int)$tahun_aktif['id'] : 0;

        return $db->query("
            SELECT p.*, pr.nama_program, t.nama_tahun, t.semester
            FROM tb_nihai_periode p
            JOIN tb_program pr ON p.id_program = pr.id
            JOIN tb_tahun_ajaran t ON p.id_tahun_ajaran = t.id
            WHERE p.id_tahun_ajaran = ?
            ORDER BY p.id DESC
        ", [$id_tahun])->getResultArray();
    }

    // ==========================================
    // 2. MANAJEMEN JENIS UJIAN (10-20 MATA UJIAN)
    // ==========================================
    public function ujian($id_periode = null)
    {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();

        $periode = $this->getActivePeriode($id_periode);
        if (!$periode) {
            return redirect()->to(base_url('admin/nihai'))->with('error', 'Belum ada agenda Imtihan Nihai yang dibuat. Silakan buat agenda periode terlebih dahulu.');
        }
        $id_periode = (int)$periode['id'];

        $ujian = $db->query("
            SELECT u.*, g.nama as nama_guru,
                   (SELECT COUNT(*) FROM tb_nihai_kriteria k WHERE k.id_ujian = u.id) as total_kriteria
            FROM tb_nihai_ujian u
            JOIN tb_guru g ON u.id_guru_penguji = g.id
            WHERE u.id_periode = ?
            ORDER BY u.urutan ASC, u.id ASC
        ", [$id_periode])->getResultArray();

        $guru = $db->table('tb_guru')->orderBy('nama', 'ASC')->get()->getResultArray();
        $semua_periode = $this->getSemuaPeriode();

        return view('admin/nihai/ujian', [
            'periode'       => $periode,
            'semua_periode' => $semua_periode,
            'ujian'         => $ujian,
            'guru'          => $guru,
        ]);
    }

    public function save_ujian()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();

        $id = $this->request->getPost('id');
        $id_periode = $this->request->getPost('id_periode');
        $nama_ujian = trim($this->request->getPost('nama_ujian'));
        $nama_ujian_arab = trim($this->request->getPost('nama_ujian_arab'));
        $id_guru_penguji = (int)$this->request->getPost('id_guru_penguji');
        $kkm = (float)($this->request->getPost('kkm') ?: 60);
        $urutan = (int)($this->request->getPost('urutan') ?: 1);

        $data = [
            'id_periode'       => $id_periode,
            'nama_ujian'       => $nama_ujian,
            'nama_ujian_arab'  => $nama_ujian_arab,
            'id_guru_penguji'  => $id_guru_penguji,
            'kkm'              => $kkm,
            'urutan'           => $urutan,
        ];

        if ($id) {
            $db->table('tb_nihai_ujian')->where('id', $id)->update($data);
            $msg = 'Mata Ujian Nihai berhasil diperbarui.';
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $db->table('tb_nihai_ujian')->insert($data);
            $new_ujian_id = $db->insertID();

            // Default 1 kriteria tunggal (100%) jika belum ada sub-kriteria
            $db->table('tb_nihai_kriteria')->insert([
                'id_ujian'      => $new_ujian_id,
                'nama_kriteria' => 'Nilai Ujian',
                'bobot'         => 100.00,
                'urutan'        => 1,
            ]);

            $msg = 'Mata Ujian Nihai baru berhasil ditambahkan.';
        }

        return redirect()->to(base_url('admin/nihai/ujian/' . $id_periode))->with('success', $msg);
    }

    public function delete_ujian()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        $id_periode = $this->request->getPost('id_periode');

        if ($id) {
            $db->table('tb_nihai_ujian')->where('id', $id)->delete();
        }

        return redirect()->to(base_url('admin/nihai/ujian/' . $id_periode))->with('success', 'Mata Ujian Nihai berhasil dihapus.');
    }

    // ==========================================
    // 3. MASTER PREDIKAT KELULUSAN / PENGATURAN
    // ==========================================
    public function predikat($id_periode = null)
    {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();

        $periode = $this->getActivePeriode($id_periode);
        if (!$periode) {
            return redirect()->to(base_url('admin/nihai'))->with('error', 'Belum ada agenda Imtihan Nihai yang dibuat. Silakan buat agenda periode terlebih dahulu.');
        }
        $id_periode = (int)$periode['id'];

        $predikat = $db->table('tb_nihai_predikat')
                       ->where('id_periode', $id_periode)
                       ->orderBy('urutan', 'ASC')
                       ->get()->getResultArray();

        $semua_periode = $this->getSemuaPeriode();

        return view('admin/nihai/predikat', [
            'periode'       => $periode,
            'semua_periode' => $semua_periode,
            'predikat'      => $predikat,
        ]);
    }

    public function save_predikat()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();

        $id = $this->request->getPost('id');
        $id_periode = $this->request->getPost('id_periode');
        $nama_predikat = trim($this->request->getPost('nama_predikat'));
        $nama_predikat_arab = trim($this->request->getPost('nama_predikat_arab'));
        $min_poin = (float)$this->request->getPost('min_poin');
        $max_poin = (float)$this->request->getPost('max_poin');
        $status_kelulusan = $this->request->getPost('status_kelulusan') ?: 'Lulus';
        $keterangan = trim($this->request->getPost('keterangan'));
        $urutan = (int)($this->request->getPost('urutan') ?: 1);

        $data = [
            'id_periode'        => $id_periode,
            'nama_predikat'     => $nama_predikat,
            'nama_predikat_arab'=> $nama_predikat_arab,
            'min_poin'          => $min_poin,
            'max_poin'          => $max_poin,
            'status_kelulusan'  => $status_kelulusan,
            'keterangan'        => $keterangan,
            'urutan'            => $urutan,
        ];

        if ($id) {
            $db->table('tb_nihai_predikat')->where('id', $id)->update($data);
            $msg = 'Predikat kelulusan berhasil diperbarui.';
        } else {
            $db->table('tb_nihai_predikat')->insert($data);
            $msg = 'Predikat kelulusan baru berhasil ditambahkan.';
        }

        return redirect()->to(base_url('admin/nihai/predikat/' . $id_periode))->with('success', $msg);
    }

    public function delete_predikat()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        $id_periode = $this->request->getPost('id_periode');

        if ($id) {
            $db->table('tb_nihai_predikat')->where('id', $id)->delete();
        }

        return redirect()->to(base_url('admin/nihai/predikat/' . $id_periode))->with('success', 'Predikat berhasil dihapus.');
    }

    // ==========================================
    // 4. PLOTTING PESERTA SANTRI NIHAI
    // ==========================================
    public function peserta($id_periode = null)
    {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();

        $periode = $this->getActivePeriode($id_periode);
        if (!$periode) {
            return redirect()->to(base_url('admin/nihai'))->with('error', 'Belum ada agenda Imtihan Nihai yang dibuat. Silakan buat agenda periode terlebih dahulu.');
        }
        $id_periode = (int)$periode['id'];

        // Peserta yang sudah terdaftar di periode ini
        $peserta = $db->query("
            SELECT ps.*, s.nama, s.nis, s.jenis_kelamin, k.nama_kelas, pr.nama_predikat
            FROM tb_nihai_peserta ps
            JOIN tb_siswa s ON ps.id_siswa = s.id
            LEFT JOIN tb_kelas k ON s.id_kelas = k.id
            LEFT JOIN tb_nihai_predikat pr ON ps.id_predikat = pr.id
            WHERE ps.id_periode = ?
            ORDER BY k.nama_kelas ASC, s.nama ASC
        ", [$id_periode])->getResultArray();

        // Ambil ID siswa yang sudah terdaftar
        $existing_ids = array_column($peserta, 'id_siswa');

        // Filter kandidat santri (berdasarkan kelas yang dipilih atau program)
        $id_kelas_filter = $this->request->getGet('id_kelas') ?? '';
        
        $builder = $db->table('tb_siswa s')
                      ->select('s.id, s.nama, s.nis, s.id_kelas, k.nama_kelas')
                      ->join('tb_kelas k', 's.id_kelas = k.id', 'left');

        if (!empty($existing_ids)) {
            $builder->whereNotIn('s.id', $existing_ids);
        }

        if (!empty($id_kelas_filter)) {
            $builder->where('s.id_kelas', $id_kelas_filter);
        }

        $kandidat_santri = $builder->orderBy('k.nama_kelas', 'ASC')->orderBy('s.nama', 'ASC')->get()->getResultArray();

        $daftar_kelas = $db->table('tb_kelas')->orderBy('nama_kelas', 'ASC')->get()->getResultArray();
        $semua_periode = $this->getSemuaPeriode();

        return view('admin/nihai/peserta', [
            'periode'         => $periode,
            'semua_periode'   => $semua_periode,
            'peserta'         => $peserta,
            'kandidat_santri' => $kandidat_santri,
            'daftar_kelas'    => $daftar_kelas,
            'id_kelas_filter' => $id_kelas_filter,
        ]);
    }

    public function add_peserta()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();

        $id_periode = (int)$this->request->getPost('id_periode');
        $siswa_ids = $this->request->getPost('siswa_ids');

        if (empty($siswa_ids) || !is_array($siswa_ids)) {
            return redirect()->to(base_url('admin/nihai/peserta/' . $id_periode))->with('error', 'Tidak ada santri yang dipilih.');
        }

        $periode = $db->table('tb_nihai_periode')->where('id', $id_periode)->get()->getRowArray();
        $format_template = $periode['format_nomor_syahadah'] ?? '{NO}/PONTREN-NI/NIHAI/{TAHUN}';
        $tahun_str = date('Y');

        // Cari nomor urut terakhir
        $count_now = $db->table('tb_nihai_peserta')->where('id_periode', $id_periode)->countAllResults();

        $inserted = 0;
        foreach ($siswa_ids as $sid) {
            $count_now++;
            $no_formatted = str_pad($count_now, 3, '0', STR_PAD_LEFT);
            $nomor_syahadah = str_replace(['{NO}', '{TAHUN}'], [$no_formatted, $tahun_str], $format_template);

            $cek = $db->table('tb_nihai_peserta')->where(['id_periode' => $id_periode, 'id_siswa' => $sid])->countAllResults();
            if ($cek === 0) {
                $db->table('tb_nihai_peserta')->insert([
                    'id_periode'       => $id_periode,
                    'id_siswa'         => $sid,
                    'nomor_syahadah'   => $nomor_syahadah,
                    'status_kelulusan' => 'Belum Lengkap',
                    'created_at'       => date('Y-m-d H:i:s'),
                ]);
                $inserted++;
            }
        }

        return redirect()->to(base_url('admin/nihai/peserta/' . $id_periode))->with('success', "Berhasil menambahkan {$inserted} santri ke daftar Peserta Nihai.");
    }

    public function delete_peserta()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        $id_periode = $this->request->getPost('id_periode');

        if ($id) {
            $db->table('tb_nihai_peserta')->where('id', $id)->delete();
        }

        return redirect()->to(base_url('admin/nihai/peserta/' . $id_periode))->with('success', 'Santri berhasil dikeluarkan dari peserta Nihai.');
    }

    // ==========================================
    // 5. REKAPITULASI MATRIKS NILAI & KELULUSAN
    // ==========================================
    public function rekap($id_periode = null)
    {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();

        $periode = $this->getActivePeriode($id_periode);
        if (!$periode) {
            return redirect()->to(base_url('admin/nihai'))->with('error', 'Belum ada agenda Imtihan Nihai yang dibuat. Silakan buat agenda periode terlebih dahulu.');
        }
        $id_periode = (int)$periode['id'];

        $semua_periode = $this->getSemuaPeriode();

        // Daftar mata ujian
        $ujian_list = $db->table('tb_nihai_ujian')
                         ->where('id_periode', $id_periode)
                         ->orderBy('urutan', 'ASC')
                         ->get()->getResultArray();

        // Master predikat periode ini
        $predikat_list = $db->table('tb_nihai_predikat')
                            ->where('id_periode', $id_periode)
                            ->orderBy('min_poin', 'DESC')
                            ->get()->getResultArray();

        // Peserta
        $peserta = $db->query("
            SELECT ps.*, s.nama, s.nis, k.nama_kelas
            FROM tb_nihai_peserta ps
            JOIN tb_siswa s ON ps.id_siswa = s.id
            LEFT JOIN tb_kelas k ON s.id_kelas = k.id
            WHERE ps.id_periode = ?
            ORDER BY k.nama_kelas ASC, s.nama ASC
        ", [$id_periode])->getResultArray();

        // Ambil seluruh nilai akhir ujian per peserta
        $nilai_map = [];
        if (!empty($peserta)) {
            $peserta_ids = array_column($peserta, 'id');
            $in_p_ids = implode(',', array_map('intval', $peserta_ids));
            
            $raw_nilai = $db->query("
                SELECT id_peserta, id_ujian, nilai_akhir_ujian, status_ujian
                FROM tb_nihai_nilai_ujian
                WHERE id_peserta IN ($in_p_ids)
            ")->getResultArray();

            foreach ($raw_nilai as $rn) {
                $nilai_map[$rn['id_peserta']][$rn['id_ujian']] = $rn['nilai_akhir_ujian'];
            }
        }

        // Sinkronisasi & kalkulasi total poin, rata-rata, predikat kelulusan
        $total_ujian_count = count($ujian_list);
        foreach ($peserta as &$p) {
            $total_poin = 0.00;
            $all_tested = true;

            foreach ($ujian_list as $u) {
                $val = $nilai_map[$p['id']][$u['id']] ?? null;
                if ($val !== null) {
                    $total_poin += (float)$val;
                } else {
                    $all_tested = false;
                }
            }

            $rata_rata = $total_ujian_count > 0 ? round($total_poin / $total_ujian_count, 2) : 0.00;

            // Tentukan predikat berdasarkan total_poin
            $found_predikat = null;
            foreach ($predikat_list as $pr) {
                if ($total_poin >= (float)$pr['min_poin'] && $total_poin <= (float)$pr['max_poin']) {
                    $found_predikat = $pr;
                    break;
                }
            }

            $status_lulus = 'Belum Lengkap';
            if ($found_predikat) {
                $status_lulus = $found_predikat['status_kelulusan'];
            } elseif ($total_poin >= (float)$periode['min_total_poin_lulus']) {
                $status_lulus = 'Lulus';
            } else {
                $status_lulus = 'Tidak Lulus';
            }

            // Update ke database peserta jika ada perubahan
            $db->table('tb_nihai_peserta')->where('id', $p['id'])->update([
                'total_poin_akhir' => $total_poin,
                'rata_rata_akhir'  => $rata_rata,
                'id_predikat'      => $found_predikat ? $found_predikat['id'] : null,
                'status_kelulusan' => $status_lulus,
            ]);

            $p['total_poin_akhir'] = $total_poin;
            $p['rata_rata_akhir'] = $rata_rata;
            $p['nama_predikat'] = $found_predikat['nama_predikat'] ?? '-';
            $p['nama_predikat_arab'] = $found_predikat['nama_predikat_arab'] ?? '-';
            $p['status_kelulusan'] = $status_lulus;
        }

        return view('admin/nihai/rekap', [
            'periode'       => $periode,
            'semua_periode' => $semua_periode,
            'ujian_list'    => $ujian_list,
            'peserta'       => $peserta,
            'nilai_map'     => $nilai_map,
        ]);
    }

    // ==========================================
    // 6. CETAK TRANSKRIP NILAI / KASYFUL DARAJAT
    // ==========================================
    public function cetak_transkrip_arab($id_peserta)
    {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();

        $peserta = $db->query("
            SELECT ps.*, s.nama, s.nis, s.jenis_kelamin, s.alamat, s.tanggal_lahir,
                   k.nama_kelas, pr.nama_predikat, pr.nama_predikat_arab,
                   p.nama_periode, p.nama_periode_arab, p.tgl_titimangsa, p.tempat_titimangsa,
                   p.nama_pimpinan, p.nip_pimpinan, p.satuan_pendidikan, p.alamat_kop, p.jabatan_pimpinan,
                   prog.nama_program, prog.nama_program_arab, t.nama_tahun, t.semester,
                   gw.nama as nama_wali_kelas, gw.nip as nip_wali_kelas
            FROM tb_nihai_peserta ps
            JOIN tb_siswa s ON ps.id_siswa = s.id
            LEFT JOIN tb_kelas k ON s.id_kelas = k.id
            LEFT JOIN tb_guru gw ON k.id_wali_kelas = gw.id
            JOIN tb_nihai_periode p ON ps.id_periode = p.id
            JOIN tb_tahun_ajaran t ON p.id_tahun_ajaran = t.id
            JOIN tb_program prog ON p.id_program = prog.id
            LEFT JOIN tb_nihai_predikat pr ON ps.id_predikat = pr.id
            WHERE ps.id = ?
        ", [$id_peserta])->getRowArray();

        if (!$peserta) {
            return redirect()->back()->with('error', 'Data peserta tidak ditemukan.');
        }

        $ujian_list = $db->table('tb_nihai_ujian')
                         ->where('id_periode', $peserta['id_periode'])
                         ->orderBy('urutan', 'ASC')
                         ->get()->getResultArray();

        $raw_nilai = $db->table('tb_nihai_nilai_ujian')
                        ->where('id_peserta', $id_peserta)
                        ->get()->getResultArray();

        $nilai_map = [];
        foreach ($raw_nilai as $rn) {
            $nilai_map[$rn['id_ujian']] = $rn['nilai_akhir_ujian'];
        }

        $pengaturan = $db->table('tb_nihai_pengaturan')->where('id', 1)->get()->getRowArray() ?: [];

        return view('admin/nihai/cetak_transkrip_arab', [
            'peserta'    => $peserta,
            'ujian_list' => $ujian_list,
            'nilai_map'  => $nilai_map,
            'pengaturan' => $pengaturan,
        ]);
    }

    public function cetak_transkrip_id($id_peserta)
    {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();

        $peserta = $db->query("
            SELECT ps.*, s.nama, s.nis, s.jenis_kelamin, s.alamat, s.tanggal_lahir,
                   k.nama_kelas, pr.nama_predikat, pr.nama_predikat_arab,
                   p.nama_periode, p.tgl_titimangsa, p.tempat_titimangsa,
                   p.nama_pimpinan, p.nip_pimpinan, p.satuan_pendidikan, p.alamat_kop, p.jabatan_pimpinan,
                   prog.nama_program, t.nama_tahun, t.semester,
                   gw.nama as nama_wali_kelas, gw.nip as nip_wali_kelas
            FROM tb_nihai_peserta ps
            JOIN tb_siswa s ON ps.id_siswa = s.id
            LEFT JOIN tb_kelas k ON s.id_kelas = k.id
            LEFT JOIN tb_guru gw ON k.id_wali_kelas = gw.id
            JOIN tb_nihai_periode p ON ps.id_periode = p.id
            JOIN tb_tahun_ajaran t ON p.id_tahun_ajaran = t.id
            JOIN tb_program prog ON p.id_program = prog.id
            LEFT JOIN tb_nihai_predikat pr ON ps.id_predikat = pr.id
            WHERE ps.id = ?
        ", [$id_peserta])->getRowArray();

        if (!$peserta) {
            return redirect()->back()->with('error', 'Data peserta tidak ditemukan.');
        }

        $ujian_list = $db->table('tb_nihai_ujian')
                         ->where('id_periode', $peserta['id_periode'])
                         ->orderBy('urutan', 'ASC')
                         ->get()->getResultArray();

        $raw_nilai = $db->table('tb_nihai_nilai_ujian')
                        ->where('id_peserta', $id_peserta)
                        ->get()->getResultArray();

        $nilai_map = [];
        foreach ($raw_nilai as $rn) {
            $nilai_map[$rn['id_ujian']] = $rn['nilai_akhir_ujian'];
        }

        $pengaturan = $db->table('tb_nihai_pengaturan')->where('id', 1)->get()->getRowArray() ?: [];

        return view('admin/nihai/cetak_transkrip_id', [
            'peserta'    => $peserta,
            'ujian_list' => $ujian_list,
            'nilai_map'  => $nilai_map,
            'pengaturan' => $pengaturan,
        ]);
    }

    public function export_transkrip_word($id_peserta)
    {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();

        $peserta = $db->query("
            SELECT ps.*, s.nama, s.nis, s.jenis_kelamin, s.alamat, s.tanggal_lahir,
                   k.nama_kelas, pr.nama_predikat, pr.nama_predikat_arab,
                   p.nama_periode, p.tgl_titimangsa, p.tempat_titimangsa,
                   p.nama_pimpinan, p.nip_pimpinan, p.satuan_pendidikan, p.alamat_kop, p.jabatan_pimpinan,
                   prog.nama_program, t.nama_tahun, t.semester,
                   gw.nama as nama_wali_kelas, gw.nip as nip_wali_kelas
            FROM tb_nihai_peserta ps
            JOIN tb_siswa s ON ps.id_siswa = s.id
            LEFT JOIN tb_kelas k ON s.id_kelas = k.id
            LEFT JOIN tb_guru gw ON k.id_wali_kelas = gw.id
            JOIN tb_nihai_periode p ON ps.id_periode = p.id
            JOIN tb_tahun_ajaran t ON p.id_tahun_ajaran = t.id
            JOIN tb_program prog ON p.id_program = prog.id
            LEFT JOIN tb_nihai_predikat pr ON ps.id_predikat = pr.id
            WHERE ps.id = ?
        ", [$id_peserta])->getRowArray();

        if (!$peserta) {
            return redirect()->back()->with('error', 'Data peserta tidak ditemukan.');
        }

        $ujian_list = $db->table('tb_nihai_ujian')
                         ->where('id_periode', $peserta['id_periode'])
                         ->orderBy('urutan', 'ASC')
                         ->get()->getResultArray();

        $raw_nilai = $db->table('tb_nihai_nilai_ujian')
                        ->where('id_peserta', $id_peserta)
                        ->get()->getResultArray();

        $nilai_map = [];
        foreach ($raw_nilai as $rn) {
            $nilai_map[$rn['id_ujian']] = $rn['nilai_akhir_ujian'];
        }

        $pengaturan = $db->table('tb_nihai_pengaturan')->where('id', 1)->get()->getRowArray() ?: [];

        $exporter = new \App\Libraries\NihaiWordExporter();
        $exporter->exportTranskrip($peserta, $ujian_list, $nilai_map, $pengaturan);
    }

    // ==========================================
    // CETAK SURAT KETERANGAN KELULUSAN (SKL - A4)
    // ==========================================
    public function cetak_skl($id_peserta)
    {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();

        $peserta = $db->query("
            SELECT ps.*, s.nama, s.nis, s.jenis_kelamin, s.alamat, s.tanggal_lahir,
                   k.nama_kelas, pr.nama_predikat, pr.nama_predikat_arab,
                   p.nama_periode, p.tgl_mulai, p.tgl_selesai, p.tgl_titimangsa, p.tempat_titimangsa,
                   p.nama_pimpinan, p.nip_pimpinan, p.satuan_pendidikan, p.alamat_kop,
                   p.jabatan_pimpinan, p.teks_pembuka_skl, p.teks_penutup_skl,
                   prog.nama_program, t.nama_tahun, t.semester
            FROM tb_nihai_peserta ps
            JOIN tb_siswa s ON ps.id_siswa = s.id
            LEFT JOIN tb_kelas k ON s.id_kelas = k.id
            JOIN tb_nihai_periode p ON ps.id_periode = p.id
            JOIN tb_tahun_ajaran t ON p.id_tahun_ajaran = t.id
            JOIN tb_program prog ON p.id_program = prog.id
            LEFT JOIN tb_nihai_predikat pr ON ps.id_predikat = pr.id
            WHERE ps.id = ?
        ", [$id_peserta])->getRowArray();

        if (!$peserta) {
            return redirect()->back()->with('error', 'Data peserta tidak ditemukan.');
        }

        // Ambil pengaturan dokumen global terpusat
        $pengaturan = $db->table('tb_nihai_pengaturan')->where('id', 1)->get()->getRowArray();
        if (!$pengaturan) {
            $pengaturan = [
                'kop_image'           => null,
                'satuan_pendidikan'   => $peserta['satuan_pendidikan'] ?: 'Pondok Pesantren Salaf Modern Nurul Iman Al Hasanah',
                'nama_pimpinan'       => $peserta['nama_pimpinan'] ?: 'Pimpinan Pondok Pesantren',
                'jabatan_pimpinan'    => $peserta['jabatan_pimpinan'] ?: 'Pengasuh Pondok Pesantren',
                'nip_pimpinan'        => $peserta['nip_pimpinan'],
                'tempat_titimangsa'   => $peserta['tempat_titimangsa'] ?: 'Bogor',
                'teks_pembuka_skl'    => $peserta['teks_pembuka_skl'],
                'teks_pernyataan_skl' => "Adalah benar telah mengikuti dan SELESAI menempuh seluruh rangkaian Ujian Akhir Pondok (Imtihan Niha'i) baik lisan (syafahi) maupun tulis (tahriri) tahun ajaran {TAHUN_AJARAN} yang diselenggarakan {RENTANG_TANGGAL}.",
                'teks_penutup_skl'    => $peserta['teks_penutup_skl'],
            ];
        }

        return view('admin/nihai/cetak_skl', [
            'peserta'    => $peserta,
            'pengaturan' => $pengaturan,
        ]);
    }

    // ==========================================
    // PENGATURAN DOKUMEN & SKL TERPUSAT (GLOBAL)
    // ==========================================
    public function pengaturan()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();

        $pengaturan = $db->table('tb_nihai_pengaturan')->where('id', 1)->get()->getRowArray();
        if (!$pengaturan) {
            $default = [
                'id'                  => 1,
                'satuan_pendidikan'   => 'Pondok Pesantren Salaf Modern Nurul Iman Al Hasanah',
                'nama_pimpinan'       => 'K.H. Pimpinan Pondok Pesantren',
                'jabatan_pimpinan'    => 'Pengasuh Pondok Pesantren',
                'nip_pimpinan'        => '',
                'tempat_titimangsa'   => 'Bogor',
                'teks_pembuka_skl'    => "Yang bertanda tangan di bawah ini, Pengasuh / Pimpinan Pondok Pesantren Salaf Modern Nurul Iman Al Hasanah Leuwiliang, Bogor, Jawa Barat, dengan ini menerangkan bahwa santri yang tersebut di bawah ini:",
                'teks_pernyataan_skl' => "Adalah benar telah mengikuti dan SELESAI menempuh seluruh rangkaian Ujian Akhir Pondok (Imtihan Niha'i) baik lisan (syafahi) maupun tulis (tahriri) tahun ajaran {TAHUN_AJARAN} yang diselenggarakan {RENTANG_TANGGAL}.",
                'teks_penutup_skl'    => "Demikian Surat Keterangan Nilai Ujian Akhir ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.",
                'updated_at'          => date('Y-m-d H:i:s'),
            ];
            $db->table('tb_nihai_pengaturan')->insert($default);
            $pengaturan = $default;
        }

        return view('admin/nihai/pengaturan', [
            'pengaturan' => $pengaturan,
        ]);
    }

    public function save_pengaturan()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();

        $pengaturan = $db->table('tb_nihai_pengaturan')->where('id', 1)->get()->getRowArray();

        $data = [
            'satuan_pendidikan'   => trim($this->request->getPost('satuan_pendidikan')) ?: 'Pondok Pesantren Salaf Modern Nurul Iman Al Hasanah',
            'jabatan_pimpinan'    => trim($this->request->getPost('jabatan_pimpinan')) ?: 'Pengasuh Pondok Pesantren',
            'nama_pimpinan'       => trim($this->request->getPost('nama_pimpinan')) ?: 'Pimpinan Pondok Pesantren',
            'nip_pimpinan'        => trim($this->request->getPost('nip_pimpinan')),
            'tempat_titimangsa'   => trim($this->request->getPost('tempat_titimangsa')) ?: 'Bogor',
            'tgl_mulai_ujian'     => $this->request->getPost('tgl_mulai_ujian') ?: null,
            'tgl_selesai_ujian'   => $this->request->getPost('tgl_selesai_ujian') ?: null,
            'teks_pembuka_skl'    => trim($this->request->getPost('teks_pembuka_skl')),
            'teks_pernyataan_skl' => trim($this->request->getPost('teks_pernyataan_skl')),
            'teks_penutup_skl'    => trim($this->request->getPost('teks_penutup_skl')),
            'updated_at'          => date('Y-m-d H:i:s'),
        ];

        // Opsi hapus gambar kop
        if ($this->request->getPost('hapus_kop') == '1') {
            if (!empty($pengaturan['kop_image'])) {
                $oldFile = FCPATH . 'uploads/nihai/' . $pengaturan['kop_image'];
                if (file_exists($oldFile)) {
                    @unlink($oldFile);
                }
            }
            $data['kop_image'] = null;
        }

        // Upload Kop Gambar (PNG / JPG / WEBP)
        $fileKop = $this->request->getFile('kop_image');
        if ($fileKop && $fileKop->isValid() && !$fileKop->hasMoved()) {
            $validTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'];
            if (in_array($fileKop->getMimeType(), $validTypes)) {
                $uploadPath = FCPATH . 'uploads/nihai/';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }

                // Hapus kop lama jika ada
                if (!empty($pengaturan['kop_image'])) {
                    $oldFile = $uploadPath . $pengaturan['kop_image'];
                    if (file_exists($oldFile)) {
                        @unlink($oldFile);
                    }
                }

                $newFileName = 'kop_nihai_' . time() . '.' . $fileKop->getExtension();
                $fileKop->move($uploadPath, $newFileName);
                $data['kop_image'] = $newFileName;
            } else {
                return redirect()->back()->with('error', 'Format gambar kop tidak valid. Harap gunakan format PNG atau JPG.');
            }
        }

        // Opsi hapus gambar logo watermark
        if ($this->request->getPost('hapus_watermark') == '1') {
            if (!empty($pengaturan['watermark_image'])) {
                $oldFile = FCPATH . 'uploads/nihai/' . $pengaturan['watermark_image'];
                if (file_exists($oldFile)) {
                    @unlink($oldFile);
                }
            }
            $data['watermark_image'] = null;
        }

        // Upload Logo Watermark Dokumen (PNG / JPG / WEBP)
        $fileWm = $this->request->getFile('watermark_image');
        if ($fileWm && $fileWm->isValid() && !$fileWm->hasMoved()) {
            $validTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'];
            if (in_array($fileWm->getMimeType(), $validTypes)) {
                $uploadPath = FCPATH . 'uploads/nihai/';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }

                // Hapus watermark lama jika ada
                if (!empty($pengaturan['watermark_image'])) {
                    $oldFile = $uploadPath . $pengaturan['watermark_image'];
                    if (file_exists($oldFile)) {
                        @unlink($oldFile);
                    }
                }

                $newWmName = 'watermark_nihai_' . time() . '.' . $fileWm->getExtension();
                $fileWm->move($uploadPath, $newWmName);
                $data['watermark_image'] = $newWmName;
            } else {
                return redirect()->back()->with('error', 'Format gambar logo watermark tidak valid. Harap gunakan format PNG atau JPG.');
            }
        }

        if ($pengaturan) {
            $db->table('tb_nihai_pengaturan')->where('id', 1)->update($data);
        } else {
            $data['id'] = 1;
            $db->table('tb_nihai_pengaturan')->insert($data);
        }

        return redirect()->to(base_url('admin/nihai/pengaturan'))->with('success', 'Pengaturan Dokumen Nihai & Kop Surat berhasil disimpan.');
    }

    // ==========================================
    // 7. CETAK LEMBAR REKAP MATRIKS NILAI (PRINT PREVIEW)
    // ==========================================
    public function cetak_rekap($id_periode = null)
    {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();

        $periode = $this->getActivePeriode($id_periode);
        if (!$periode) {
            return redirect()->to(base_url('admin/nihai'))->with('error', 'Periode Nihai tidak ditemukan.');
        }
        $id_periode = (int)$periode['id'];

        $ujian_list = $db->table('tb_nihai_ujian')
                         ->where('id_periode', $id_periode)
                         ->orderBy('urutan', 'ASC')
                         ->get()->getResultArray();

        $predikat_list = $db->table('tb_nihai_predikat')
                            ->where('id_periode', $id_periode)
                            ->orderBy('min_poin', 'DESC')
                            ->get()->getResultArray();

        $peserta = $db->query("
            SELECT ps.*, s.nama, s.nis, s.jenis_kelamin, k.nama_kelas
            FROM tb_nihai_peserta ps
            JOIN tb_siswa s ON ps.id_siswa = s.id
            LEFT JOIN tb_kelas k ON s.id_kelas = k.id
            WHERE ps.id_periode = ?
            ORDER BY k.nama_kelas ASC, s.nama ASC
        ", [$id_periode])->getResultArray();

        $nilai_map = [];
        if (!empty($peserta) && !empty($ujian_list)) {
            $peserta_ids = array_column($peserta, 'id');
            $in_p_ids = implode(',', array_map('intval', $peserta_ids));
            $raw_nilai = $db->query("
                SELECT id_peserta, id_ujian, nilai_akhir_ujian
                FROM tb_nihai_nilai_ujian
                WHERE id_peserta IN ($in_p_ids)
            ")->getResultArray();

            foreach ($raw_nilai as $rn) {
                $nilai_map[$rn['id_peserta']][$rn['id_ujian']] = $rn['nilai_akhir_ujian'];
            }
        }

        $total_ujian_count = count($ujian_list);
        foreach ($peserta as &$p) {
            $total_poin = 0.00;
            foreach ($ujian_list as $u) {
                $val = $nilai_map[$p['id']][$u['id']] ?? null;
                if ($val !== null) {
                    $total_poin += (float)$val;
                }
            }
            $rata_rata = $total_ujian_count > 0 ? round($total_poin / $total_ujian_count, 2) : 0.00;
            $found_predikat = null;
            foreach ($predikat_list as $pr) {
                if ($total_poin >= (float)$pr['min_poin'] && $total_poin <= (float)$pr['max_poin']) {
                    $found_predikat = $pr;
                    break;
                }
            }
            $status_lulus = 'Belum Lengkap';
            if ($found_predikat) {
                $status_lulus = $found_predikat['status_kelulusan'];
            } elseif ($total_poin >= (float)$periode['min_total_poin_lulus']) {
                $status_lulus = 'Lulus';
            } else {
                $status_lulus = 'Tidak Lulus';
            }

            $p['total_poin_akhir'] = $total_poin;
            $p['rata_rata_akhir'] = $rata_rata;
            $p['nama_predikat'] = $found_predikat['nama_predikat'] ?? '-';
            $p['status_kelulusan'] = $status_lulus;
        }

        return view('admin/nihai/cetak_rekap', [
            'periode'       => $periode,
            'ujian_list'    => $ujian_list,
            'peserta'       => $peserta,
            'nilai_map'     => $nilai_map,
            'predikat_list' => $predikat_list,
        ]);
    }

    // ==========================================
    // 8. EKSPOR REKAPITULASI MATRIKS NILAI KE EXCEL
    // ==========================================
    public function export_excel($id_periode = null)
    {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();

        $periode = $this->getActivePeriode($id_periode);
        if (!$periode) {
            return redirect()->to(base_url('admin/nihai'))->with('error', 'Periode Nihai tidak ditemukan.');
        }
        $id_periode = (int)$periode['id'];

        $ujian_list = $db->table('tb_nihai_ujian')
                         ->where('id_periode', $id_periode)
                         ->orderBy('urutan', 'ASC')
                         ->get()->getResultArray();

        $predikat_list = $db->table('tb_nihai_predikat')
                            ->where('id_periode', $id_periode)
                            ->orderBy('min_poin', 'DESC')
                            ->get()->getResultArray();

        $peserta = $db->query("
            SELECT ps.*, s.nama, s.nis, s.jenis_kelamin, k.nama_kelas, pr.nama_predikat
            FROM tb_nihai_peserta ps
            JOIN tb_siswa s ON ps.id_siswa = s.id
            LEFT JOIN tb_kelas k ON s.id_kelas = k.id
            LEFT JOIN tb_nihai_predikat pr ON ps.id_predikat = pr.id
            WHERE ps.id_periode = ?
            ORDER BY k.nama_kelas ASC, s.nama ASC
        ", [$id_periode])->getResultArray();

        $nilai_map = [];
        if (!empty($peserta) && !empty($ujian_list)) {
            $peserta_ids = array_column($peserta, 'id');
            $in_p_ids = implode(',', array_map('intval', $peserta_ids));
            $raw_nilai = $db->query("
                SELECT id_peserta, id_ujian, nilai_akhir_ujian
                FROM tb_nihai_nilai_ujian
                WHERE id_peserta IN ($in_p_ids)
            ")->getResultArray();

            foreach ($raw_nilai as $rn) {
                $nilai_map[$rn['id_peserta']][$rn['id_ujian']] = $rn['nilai_akhir_ujian'];
            }
        }

        // Sinkronisasi data real-time untuk export
        $total_ujian_count = count($ujian_list);
        foreach ($peserta as &$p) {
            $total_poin = 0.00;
            foreach ($ujian_list as $u) {
                $val = $nilai_map[$p['id']][$u['id']] ?? null;
                if ($val !== null) {
                    $total_poin += (float)$val;
                }
            }
            $rata_rata = $total_ujian_count > 0 ? round($total_poin / $total_ujian_count, 2) : 0.00;

            $found_predikat = null;
            foreach ($predikat_list as $pr) {
                if ($total_poin >= (float)$pr['min_poin'] && $total_poin <= (float)$pr['max_poin']) {
                    $found_predikat = $pr;
                    break;
                }
            }

            $status_lulus = 'Belum Lengkap';
            if ($found_predikat) {
                $status_lulus = $found_predikat['status_kelulusan'];
            } elseif ($total_poin >= (float)$periode['min_total_poin_lulus']) {
                $status_lulus = 'Lulus';
            } else {
                $status_lulus = 'Tidak Lulus';
            }

            $p['total_poin_akhir'] = $total_poin;
            $p['rata_rata_akhir']  = $rata_rata;
            $p['nama_predikat']    = $found_predikat['nama_predikat'] ?? ($p['nama_predikat'] ?: '-');
            $p['status_kelulusan'] = $status_lulus;
        }

        // Buat file Excel menggunakan PhpOffice\PhpSpreadsheet
        require_once ROOTPATH . 'vendor/autoload.php';
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekap Nilai Nihai');

        // Header Dokumen
        $sheet->setCellValue('A1', 'REKAPITULASI HASIL IMTIHAN NIHAI (UJIAN KELULUSAN SANTRI)');
        $sheet->setCellValue('A2', ($periode['nama_periode'] ?? '') . ' - Program: ' . ($periode['nama_program'] ?? '') . ' (' . ($periode['nama_tahun'] ?? '') . ' ' . ($periode['semester'] ?? '') . ')');
        $sheet->setCellValue('A3', 'Standar Kelulusan Minimal: ' . number_format((float)($periode['min_total_poin_lulus'] ?? 0), 2) . ' Poin | Tanggal Ekspor: ' . date('d-m-Y H:i'));

        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(11);
        $sheet->getStyle('A3')->getFont()->setItalic(true)->setSize(10);

        // Header Kolom Tabel
        $colIdx = 1;
        $rowIdx = 5;

        // Static header columns
        $staticHeaders = ['No', 'No. Syahadah', 'NIS', 'Nama Santri', 'L/P', 'Kelas'];
        foreach ($staticHeaders as $h) {
            $cellCoord = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx++) . $rowIdx;
            $sheet->setCellValue($cellCoord, $h);
        }

        // Dynamic exam columns
        $examStartCol = $colIdx;
        foreach ($ujian_list as $u) {
            $cellCoord = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx++) . $rowIdx;
            $sheet->setCellValue($cellCoord, $u['nama_ujian']);
        }
        $examEndCol = $colIdx - 1;

        // Summary columns
        $summaryHeaders = ['Total Poin', 'Rata-rata', 'Predikat', 'Status Kelulusan'];
        $totalPoinCol = $colIdx;
        $rataRataCol  = $colIdx + 1;
        $predikatCol  = $colIdx + 2;
        $statusCol    = $colIdx + 3;

        foreach ($summaryHeaders as $sh) {
            $cellCoord = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx++) . $rowIdx;
            $sheet->setCellValue($cellCoord, $sh);
        }

        $lastColLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx - 1);

        // Style Table Header (Baris 5)
        $sheet->getStyle("A5:{$lastColLetter}5")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                'wrapText'   => true,
            ],
            'fill' => [
                'fillType'   => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1E3A8A'],
            ],
        ]);
        $sheet->getRowDimension(5)->setRowHeight(30);

        // Isi Data Santri
        $dataRow = 6;
        $no = 1;
        foreach ($peserta as $p) {
            $curCol = 1;
            // No
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($curCol++) . $dataRow, $no++);
            // No Syahadah
            $sheet->setCellValueExplicit(
                \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($curCol++) . $dataRow,
                (string)($p['nomor_syahadah'] ?: '-'),
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );
            // NIS
            $sheet->setCellValueExplicit(
                \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($curCol++) . $dataRow,
                (string)$p['nis'],
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );
            // Nama Santri
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($curCol++) . $dataRow, $p['nama']);
            // L/P
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($curCol++) . $dataRow, $p['jenis_kelamin'] ?: '-');
            // Kelas
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($curCol++) . $dataRow, $p['nama_kelas'] ?: '-');

            // Nilai ujian
            foreach ($ujian_list as $u) {
                $nVal = $nilai_map[$p['id']][$u['id']] ?? null;
                $colLet = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($curCol++);
                if ($nVal !== null) {
                    $sheet->setCellValue($colLet . $dataRow, (float)$nVal);
                    $sheet->getStyle($colLet . $dataRow)->getNumberFormat()->setFormatCode('0.00');
                } else {
                    $sheet->setCellValue($colLet . $dataRow, '-');
                }
            }

            // Total Poin
            $colTotLet = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($curCol++);
            $sheet->setCellValue($colTotLet . $dataRow, (float)$p['total_poin_akhir']);
            $sheet->getStyle($colTotLet . $dataRow)->getNumberFormat()->setFormatCode('#,##0.00');

            // Rata-rata
            $colRataLet = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($curCol++);
            $sheet->setCellValue($colRataLet . $dataRow, (float)$p['rata_rata_akhir']);
            $sheet->getStyle($colRataLet . $dataRow)->getNumberFormat()->setFormatCode('0.00');

            // Predikat
            $colPredLet = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($curCol++);
            $sheet->setCellValue($colPredLet . $dataRow, $p['nama_predikat'] ?: '-');

            // Status Kelulusan
            $colStatLet = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($curCol++);
            $sheet->setCellValue($colStatLet . $dataRow, $p['status_kelulusan']);

            // Styling status kelulusan badge
            $statusCell = $colStatLet . $dataRow;
            if ($p['status_kelulusan'] === 'Lulus') {
                $sheet->getStyle($statusCell)->applyFromArray([
                    'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => 'D1E7DD']],
                    'font' => ['bold' => true, 'color' => ['rgb' => '0F5132']],
                ]);
            } elseif ($p['status_kelulusan'] === 'Tidak Lulus') {
                $sheet->getStyle($statusCell)->applyFromArray([
                    'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F8D7DA']],
                    'font' => ['bold' => true, 'color' => ['rgb' => '842029']],
                ]);
            } else {
                $sheet->getStyle($statusCell)->applyFromArray([
                    'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFF3CD']],
                    'font' => ['bold' => true, 'color' => ['rgb' => '664D03']],
                ]);
            }

            $dataRow++;
        }

        $lastRow = max(6, $dataRow - 1);

        // Alignments across columns
        // Center columns: No (A), No Syahadah (B), NIS (C), L/P (E), Kelas (F), Predikat, Status
        $sheet->getStyle("A6:C{$lastRow}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("E6:F{$lastRow}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        if ($examEndCol >= $examStartCol) {
            $examStartLet = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($examStartCol);
            $examEndLet   = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($examEndCol);
            $sheet->getStyle("{$examStartLet}6:{$examEndLet}{$lastRow}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        }
        $totLet = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($totalPoinCol);
        $rataLet = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($rataRataCol);
        $predLet = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($predikatCol);
        $statLet = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($statusCol);

        $sheet->getStyle("{$totLet}6:{$totLet}{$lastRow}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("{$rataLet}6:{$statLet}{$lastRow}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Border seluruh tabel
        $sheet->getStyle("A5:{$lastColLetter}{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color'       => ['rgb' => 'D1D5DB'],
                ],
            ],
            'alignment' => [
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Auto-width columns
        for ($c = 1; $c < $colIdx; $c++) {
            $colLet = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($c);
            $sheet->getColumnDimension($colLet)->setAutoSize(true);
        }

        $cleanProg = preg_replace('/[^a-zA-Z0-9_-]/', '_', $periode['nama_program'] ?? 'Nihai');
        $filename = 'Rekap_Nilai_Nihai_' . $cleanProg . '_' . date('Ymd_His') . '.xlsx';

        // Bersihkan output buffer agar tidak korup
        if (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . urlencode($filename) . '"');
        header('Cache-Control: max-age=0');
        header('Pragma: public');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }
}
