<?php

namespace App\Controllers\Siswa;

use App\Controllers\BaseController;

class Nihai extends \App\Controllers\Siswa
{
    public function index()
    {
        if ($redirect = $this->requireSiswa()) { return $redirect; }
        $db = \Config\Database::connect();
        $id_siswa = (int)session()->get('id');

        helper('tahun');
        $tahun_aktif = get_tahun_aktif();
        $id_tahun = $tahun_aktif ? (int)$tahun_aktif['id'] : 0;

        // Cari riwayat keikutsertaan santri di Imtihan Nihai pada tahun ajaran aktif
        $keikutsertaan = $db->query("
            SELECT ps.*, p.nama_periode, p.nama_periode_arab, p.min_total_poin_lulus,
                   prog.nama_program, t.nama_tahun, t.semester, pr.nama_predikat, pr.nama_predikat_arab
            FROM tb_nihai_peserta ps
            JOIN tb_nihai_periode p ON ps.id_periode = p.id
            JOIN tb_program prog ON p.id_program = prog.id
            JOIN tb_tahun_ajaran t ON p.id_tahun_ajaran = t.id
            LEFT JOIN tb_nihai_predikat pr ON ps.id_predikat = pr.id
            WHERE ps.id_siswa = ? AND p.id_tahun_ajaran = ?
            ORDER BY ps.id DESC
        ", [$id_siswa, $id_tahun])->getResultArray();

        if (empty($keikutsertaan)) {
            return view('siswa/nihai/index', [
                'terdaftar' => false,
                'peserta'   => null,
                'ujian'     => [],
                'nilai_map' => [],
            ]);
        }

        // Ambil periode terbaru yang diikuti
        $peserta = $keikutsertaan[0];
        $id_peserta = (int)$peserta['id'];
        $id_periode = (int)$peserta['id_periode'];

        // Daftar mata ujian
        $ujian = $db->query("
            SELECT u.*, g.nama as nama_guru
            FROM tb_nihai_ujian u
            JOIN tb_guru g ON u.id_guru_penguji = g.id
            WHERE u.id_periode = ?
            ORDER BY u.urutan ASC
        ", [$id_periode])->getResultArray();

        // Nilai akhir tiap ujian
        $raw_nilai = $db->table('tb_nihai_nilai_ujian')
                        ->where('id_peserta', $id_peserta)
                        ->get()->getResultArray();

        $nilai_map = [];
        foreach ($raw_nilai as $rn) {
            $nilai_map[$rn['id_ujian']] = $rn;
        }

        return view('siswa/nihai/index', [
            'terdaftar'     => true,
            'peserta'       => $peserta,
            'keikutsertaan' => $keikutsertaan,
            'ujian'         => $ujian,
            'nilai_map'     => $nilai_map,
        ]);
    }

    public function cetak_transkrip_arab($id_peserta)
    {
        if ($redirect = $this->requireSiswa()) { return $redirect; }
        $db = \Config\Database::connect();
        $id_siswa = (int)session()->get('id');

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
            WHERE ps.id = ? AND ps.id_siswa = ?
        ", [$id_peserta, $id_siswa])->getRowArray();

        if (!$peserta) {
            return redirect()->to(base_url('siswa/nihai'))->with('error', 'Akses transkrip ditolak.');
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
        if ($redirect = $this->requireSiswa()) { return $redirect; }
        $db = \Config\Database::connect();
        $id_siswa = (int)session()->get('id');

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
            WHERE ps.id = ? AND ps.id_siswa = ?
        ", [$id_peserta, $id_siswa])->getRowArray();

        if (!$peserta) {
            return redirect()->to(base_url('siswa/nihai'))->with('error', 'Akses transkrip ditolak.');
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
        if ($redirect = $this->requireSiswa()) { return $redirect; }
        $db = \Config\Database::connect();
        $id_siswa = (int)session()->get('id');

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
            WHERE ps.id = ? AND ps.id_siswa = ?
        ", [$id_peserta, $id_siswa])->getRowArray();

        if (!$peserta) {
            return redirect()->to(base_url('siswa/nihai'))->with('error', 'Akses transkrip ditolak.');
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

    public function cetak_skl($id_peserta)
    {
        if ($redirect = $this->requireSiswa()) { return $redirect; }
        $db = \Config\Database::connect();
        $id_siswa = (int)session()->get('id');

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
            WHERE ps.id = ? AND ps.id_siswa = ?
        ", [$id_peserta, $id_siswa])->getRowArray();

        if (!$peserta) {
            return redirect()->to(base_url('siswa/nihai'))->with('error', 'Akses dokumen SKL ditolak.');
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
}
