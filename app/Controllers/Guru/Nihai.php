<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;

class Nihai extends \App\Controllers\Guru
{
    // ==========================================
    // 1. DAFTAR MATA UJIAN YANG DITUGASKAN KE GURU
    // ==========================================
    public function index()
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }
        $db = \Config\Database::connect();
        $id_guru = (int)session()->get('id');

        helper('tahun');
        $tahun_aktif = get_tahun_aktif();
        $id_tahun = $tahun_aktif ? (int)$tahun_aktif['id'] : 0;

        // Ambil seluruh mata ujian yang ditugaskan kepada guru ini pada tahun ajaran aktif
        $ujian = $db->query("
            SELECT u.*, p.nama_periode, p.id_tahun_ajaran, p.id_program, p.status as status_periode, pr.nama_program,
                   t.nama_tahun, t.semester,
                   (SELECT COUNT(*) FROM tb_nihai_peserta ps WHERE ps.id_periode = u.id_periode) as total_peserta,
                   (SELECT COUNT(*) FROM tb_nihai_nilai_ujian nu WHERE nu.id_ujian = u.id AND nu.nilai_akhir_ujian IS NOT NULL) as total_dinilai,
                   (SELECT COUNT(*) FROM tb_nihai_kriteria k WHERE k.id_ujian = u.id) as total_kriteria
            FROM tb_nihai_ujian u
            JOIN tb_nihai_periode p ON u.id_periode = p.id
            JOIN tb_program pr ON p.id_program = pr.id
            JOIN tb_tahun_ajaran t ON p.id_tahun_ajaran = t.id
            WHERE u.id_guru_penguji = ? AND p.id_tahun_ajaran = ?
            ORDER BY p.id DESC, u.urutan ASC
        ", [$id_guru, $id_tahun])->getResultArray();

        return view('guru/nihai/index', [
            'ujian'       => $ujian,
            'tahun_aktif' => $tahun_aktif,
        ]);
    }

    // ==========================================
    // 2. PENGATURAN SUB-KRITERIA & BOBOT PENILAIAN
    // ==========================================
    public function kriteria($id_ujian)
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }
        $db = \Config\Database::connect();
        $id_guru = (int)session()->get('id');

        $ujian = $db->query("
            SELECT u.*, p.nama_periode, p.status as status_periode, pr.nama_program, t.nama_tahun, t.semester
            FROM tb_nihai_ujian u
            JOIN tb_nihai_periode p ON u.id_periode = p.id
            JOIN tb_program pr ON p.id_program = pr.id
            JOIN tb_tahun_ajaran t ON p.id_tahun_ajaran = t.id
            WHERE u.id = ? AND u.id_guru_penguji = ?
        ", [$id_ujian, $id_guru])->getRowArray();

        if (!$ujian) {
            return redirect()->to(base_url('guru/nihai'))->with('error', 'Mata ujian tidak ditemukan atau Anda tidak memiliki akses sebagai penguji.');
        }

        $kriteria = $db->table('tb_nihai_kriteria')
                       ->where('id_ujian', $id_ujian)
                       ->orderBy('urutan', 'ASC')
                       ->get()->getResultArray();

        return view('guru/nihai/kriteria', [
            'ujian'     => $ujian,
            'kriteria'  => $kriteria,
            'is_locked' => ($ujian['status_periode'] === 'Selesai'),
        ]);
    }

    public function save_kriteria($id_ujian)
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }
        $db = \Config\Database::connect();
        $id_guru = (int)session()->get('id');

        $ujian = $db->query("
            SELECT u.*, p.status as status_periode
            FROM tb_nihai_ujian u
            JOIN tb_nihai_periode p ON u.id_periode = p.id
            WHERE u.id = ? AND u.id_guru_penguji = ?
        ", [$id_ujian, $id_guru])->getRowArray();

        if (!$ujian) {
            return redirect()->to(base_url('guru/nihai'))->with('error', 'Akses ditolak.');
        }

        if ($ujian['status_periode'] === 'Selesai') {
            return redirect()->back()->with('error', 'Agenda Imtihan Nihai telah ditandai Selesai! Pengaturan kriteria telah dikunci.');
        }

        $nama_kriteria = $this->request->getPost('nama_kriteria');
        $bobot = $this->request->getPost('bobot');

        if (empty($nama_kriteria) || !is_array($nama_kriteria)) {
            return redirect()->back()->with('error', 'Harap isi minimal 1 kriteria penilaian.');
        }

        // Hitung total bobot
        $total_bobot = 0;
        foreach ($bobot as $b) {
            $total_bobot += (float)$b;
        }

        if (abs($total_bobot - 100.0) > 0.01) {
            return redirect()->back()->with('error', "Total bobot semua kriteria harus tepat 100%! (Total saat ini: {$total_bobot}%)");
        }

        // Hapus kriteria lama
        $db->table('tb_nihai_kriteria')->where('id_ujian', $id_ujian)->delete();

        // Masukkan kriteria baru
        $urutan = 1;
        foreach ($nama_kriteria as $idx => $nama) {
            $nama = trim($nama);
            if (!empty($nama)) {
                $db->table('tb_nihai_kriteria')->insert([
                    'id_ujian'      => $id_ujian,
                    'nama_kriteria' => $nama,
                    'bobot'         => (float)($bobot[$idx] ?? 0),
                    'urutan'        => $urutan++,
                ]);
            }
        }

        return redirect()->to(base_url('guru/nihai/input/' . $id_ujian))->with('success', 'Kriteria & bobot penilaian berhasil disimpan.');
    }

    // ==========================================
    // 3. INPUT NILAI SANTRI PER KRITERIA
    // ==========================================
    public function input($id_ujian)
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }
        $db = \Config\Database::connect();
        $id_guru = (int)session()->get('id');

        $ujian = $db->query("
            SELECT u.*, p.nama_periode, p.id_tahun_ajaran, p.status as status_periode, pr.nama_program, t.nama_tahun, t.semester
            FROM tb_nihai_ujian u
            JOIN tb_nihai_periode p ON u.id_periode = p.id
            JOIN tb_program pr ON p.id_program = pr.id
            JOIN tb_tahun_ajaran t ON p.id_tahun_ajaran = t.id
            WHERE u.id = ? AND u.id_guru_penguji = ?
        ", [$id_ujian, $id_guru])->getRowArray();

        if (!$ujian) {
            return redirect()->to(base_url('guru/nihai'))->with('error', 'Mata ujian tidak ditemukan atau bukan wewenang Anda.');
        }

        // Kunci input nilai mengikuti status agenda Nihai (Aktif = Terbuka, Selesai = Terkunci)
        $is_locked = ($ujian['status_periode'] === 'Selesai');
        $is_expired = $is_locked;

        // Ambil kriteria penilaian
        $kriteria = $db->table('tb_nihai_kriteria')
                       ->where('id_ujian', $id_ujian)
                       ->orderBy('urutan', 'ASC')
                       ->get()->getResultArray();

        // Jika belum ada kriteria sama sekali, buatkan default 100%
        if (empty($kriteria)) {
            $db->table('tb_nihai_kriteria')->insert([
                'id_ujian'      => $id_ujian,
                'nama_kriteria' => 'Nilai Ujian',
                'bobot'         => 100.00,
                'urutan'        => 1,
            ]);
            $kriteria = $db->table('tb_nihai_kriteria')->where('id_ujian', $id_ujian)->get()->getResultArray();
        }

        // Ambil peserta di periode ini
        $peserta = $db->query("
            SELECT ps.*, s.nama, s.nis, s.jenis_kelamin, k.nama_kelas
            FROM tb_nihai_peserta ps
            JOIN tb_siswa s ON ps.id_siswa = s.id
            LEFT JOIN tb_kelas k ON s.id_kelas = k.id
            WHERE ps.id_periode = ?
            ORDER BY k.nama_kelas ASC, s.nama ASC
        ", [$ujian['id_periode']])->getResultArray();

        // Ambil data nilai per kriteria yang sudah pernah diinput
        $nilai_kriteria_map = [];
        $nilai_akhir_map = [];

        if (!empty($peserta)) {
            $peserta_ids = array_column($peserta, 'id');
            $in_p_ids = implode(',', array_map('intval', $peserta_ids));

            // Nilai rincian kriteria
            $raw_kriteria = $db->query("
                SELECT id_peserta, id_kriteria, nilai, catatan
                FROM tb_nihai_nilai
                WHERE id_peserta IN ($in_p_ids) AND id_kriteria IN (
                    SELECT id FROM tb_nihai_kriteria WHERE id_ujian = ?
                )
            ", [$id_ujian])->getResultArray();

            foreach ($raw_kriteria as $rk) {
                $nilai_kriteria_map[$rk['id_peserta']][$rk['id_kriteria']] = $rk['nilai'];
            }

            // Nilai akhir ujian
            $raw_akhir = $db->query("
                SELECT id_peserta, nilai_akhir_ujian, catatan_penguji
                FROM tb_nihai_nilai_ujian
                WHERE id_ujian = ? AND id_peserta IN ($in_p_ids)
            ", [$id_ujian])->getResultArray();

            foreach ($raw_akhir as $ra) {
                $nilai_akhir_map[$ra['id_peserta']] = $ra;
            }
        }

        return view('guru/nihai/input', [
            'ujian'              => $ujian,
            'kriteria'           => $kriteria,
            'peserta'            => $peserta,
            'nilai_kriteria_map' => $nilai_kriteria_map,
            'nilai_akhir_map'    => $nilai_akhir_map,
            'is_expired'         => $is_expired,
        ]);
    }

    public function save_nilai($id_ujian)
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }
        $db = \Config\Database::connect();
        $id_guru = (int)session()->get('id');

        $ujian = $db->query("
            SELECT u.*, p.status as status_periode
            FROM tb_nihai_ujian u
            JOIN tb_nihai_periode p ON u.id_periode = p.id
            WHERE u.id = ? AND u.id_guru_penguji = ?
        ", [$id_ujian, $id_guru])->getRowArray();

        if (!$ujian) {
            return redirect()->to(base_url('guru/nihai'))->with('error', 'Akses ditolak.');
        }

        // Validasi status periode (kunci/buka penilaian)
        if ($ujian['status_periode'] === 'Selesai') {
            return redirect()->back()->with('error', 'Agenda Imtihan Nihai telah ditandai Selesai! Form input nilai telah dikunci oleh Administrator.');
        }

        $scores = $this->request->getPost('score'); // format: score[id_peserta][id_kriteria]
        $notes = $this->request->getPost('catatan'); // format: catatan[id_peserta]

        if (empty($scores) || !is_array($scores)) {
            return redirect()->back()->with('error', 'Tidak ada data nilai yang dikirim.');
        }

        // Ambil bobot kriteria
        $kriteria = $db->table('tb_nihai_kriteria')->where('id_ujian', $id_ujian)->get()->getResultArray();
        $kriteria_bobot = [];
        foreach ($kriteria as $k) {
            $kriteria_bobot[$k['id']] = (float)$k['bobot'];
        }

        $saved_count = 0;

        foreach ($scores as $id_peserta => $kriteria_vals) {
            $id_peserta = (int)$id_peserta;
            $final_score = 0.00;
            $has_any_score = false;

            foreach ($kriteria_vals as $id_kriteria => $val) {
                $id_kriteria = (int)$id_kriteria;
                if ($val !== '' && $val !== null) {
                    $has_any_score = true;
                    $val_float = (float)$val;
                    $weight = $kriteria_bobot[$id_kriteria] ?? 100.0;
                    $final_score += ($val_float * $weight / 100.0);

                    // Simpan / update ke tb_nihai_nilai
                    $cek = $db->table('tb_nihai_nilai')->where([
                        'id_peserta'  => $id_peserta,
                        'id_kriteria' => $id_kriteria,
                    ])->get()->getRowArray();

                    if ($cek) {
                        $db->table('tb_nihai_nilai')->where('id', $cek['id'])->update([
                            'nilai'        => $val_float,
                            'diinput_oleh' => $id_guru,
                            'waktu_input'  => date('Y-m-d H:i:s'),
                            'updated_at'   => date('Y-m-d H:i:s'),
                        ]);
                    } else {
                        $db->table('tb_nihai_nilai')->insert([
                            'id_peserta'   => $id_peserta,
                            'id_ujian'     => $id_ujian,
                            'id_kriteria'  => $id_kriteria,
                            'nilai'        => $val_float,
                            'diinput_oleh' => $id_guru,
                            'waktu_input'  => date('Y-m-d H:i:s'),
                            'created_at'   => date('Y-m-d H:i:s'),
                        ]);
                    }
                }
            }

            if ($has_any_score) {
                $final_score = round($final_score, 2);
                $catatan = trim($notes[$id_peserta] ?? '');

                // Simpan / update ke tb_nihai_nilai_ujian
                $cek_ujian = $db->table('tb_nihai_nilai_ujian')->where([
                    'id_peserta' => $id_peserta,
                    'id_ujian'   => $id_ujian,
                ])->get()->getRowArray();

                if ($cek_ujian) {
                    $db->table('tb_nihai_nilai_ujian')->where('id', $cek_ujian['id'])->update([
                        'nilai_akhir_ujian' => $final_score,
                        'catatan_penguji'   => $catatan,
                        'status_ujian'      => 'Sudah Ujian',
                        'updated_at'        => date('Y-m-d H:i:s'),
                    ]);
                } else {
                    $db->table('tb_nihai_nilai_ujian')->insert([
                        'id_peserta'        => $id_peserta,
                        'id_ujian'          => $id_ujian,
                        'nilai_akhir_ujian' => $final_score,
                        'catatan_penguji'   => $catatan,
                        'status_ujian'      => 'Sudah Ujian',
                        'created_at'        => date('Y-m-d H:i:s'),
                    ]);
                }

                // Otomatis sinkronisasi total poin peserta
                $this->recalc_peserta_poin($id_peserta, $ujian['id_periode']);
                $saved_count++;
            }
        }

        return redirect()->to(base_url('guru/nihai/input/' . $id_ujian))->with('success', "Berhasil menyimpan nilai untuk {$saved_count} santri.");
    }

    // Helper sinkronisasi akumulasi poin peserta
    private function recalc_peserta_poin($id_peserta, $id_periode)
    {
        $db = \Config\Database::connect();

        $ujian_count = $db->table('tb_nihai_ujian')->where('id_periode', $id_periode)->countAllResults();

        $sum_row = $db->query("
            SELECT SUM(nilai_akhir_ujian) as total_poin
            FROM tb_nihai_nilai_ujian
            WHERE id_peserta = ? AND id_ujian IN (
                SELECT id FROM tb_nihai_ujian WHERE id_periode = ?
            )
        ", [$id_peserta, $id_periode])->getRowArray();

        $total_poin = (float)($sum_row['total_poin'] ?? 0);
        $rata_rata = $ujian_count > 0 ? round($total_poin / $ujian_count, 2) : 0.00;

        // Cari predikat kelulusan yang sesuai
        $predikat = $db->query("
            SELECT * FROM tb_nihai_predikat
            WHERE id_periode = ? AND ? >= min_poin AND ? <= max_poin
            ORDER BY urutan ASC LIMIT 1
        ", [$id_periode, $total_poin, $total_poin])->getRowArray();

        $update_data = [
            'total_poin_akhir' => $total_poin,
            'rata_rata_akhir'  => $rata_rata,
        ];

        if ($predikat) {
            $update_data['id_predikat'] = $predikat['id'];
            $update_data['status_kelulusan'] = $predikat['status_kelulusan'];
        }

        $db->table('tb_nihai_peserta')->where('id', $id_peserta)->update($update_data);
    }
}
