<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class PublicPages extends BaseController
{
    public function buku()
    {
        $db = Database::connect();
        $kategori = $db->query('SELECT * FROM tb_kategori ORDER BY nama_kategori ASC')
            ->getResultArray();

        return view('public/buku', [
            'kategori' => $kategori,
        ]);
    }

    public function bukuAjax(): ResponseInterface
    {
        $db = Database::connect();
        $page = max(1, (int) ($this->request->getGet('page') ?? 1));
        $search = trim((string) ($this->request->getGet('search') ?? ''));
        $kategori = trim((string) ($this->request->getGet('kategori') ?? ''));

        $limit = 8;
        $offset = ($page - 1) * $limit;

        $countBuilder = $db->table('tb_buku');
        if ($search !== '') {
            $countBuilder->like('judul', $search);
        }
        if ($kategori !== '') {
            $countBuilder->where('kategori_id', $kategori);
        }
        $totalData = $countBuilder->countAllResults();
        $totalPage = (int) ceil($totalData / $limit);

        $dataBuilder = $db->table('tb_buku');
        if ($search !== '') {
            $dataBuilder->like('judul', $search);
        }
        if ($kategori !== '') {
            $dataBuilder->where('kategori_id', $kategori);
        }
        $rows = $dataBuilder->orderBy('id', 'DESC')
            ->limit($limit, $offset)
            ->get()
            ->getResultArray();

        $html = '';
        foreach ($rows as $b) {
            $gambar = !empty($b['gambar'])
                ? base_url('uploads/buku/' . $b['gambar'])
                : 'https://via.placeholder.com/200x300/1e1b4b/6366f1?text=Buku';

            $judul = esc($b['judul'] ?? '');
            $id = (int) ($b['id'] ?? 0);

            $html .= '
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="glass-card text-center p-3 h-100" style="cursor:pointer;" onclick="showDetail(' . $id . ')">
                    <img src="' . $gambar . '" class="img-fluid rounded-3 mb-3 shadow-sm" style="height: 200px; width: 100%; object-fit: cover;" alt="">
                    <h6 class="mt-2 text-light fw-semibold text-truncate" title="'.$judul.'">' . $judul . '</h6>
                </div>
            </div>';
        }

        $pagination = '';
        if ($totalPage > 1) {
            for ($i = 1; $i <= $totalPage; $i++) {
                $active = ($i === $page) ? 'btn-primary-glow' : 'btn-glass';
                $pagination .= "
                <button class='btn $active btn-sm mx-1'
                    onclick='loadBuku($i)'>$i</button>";
            }
        }

        return $this->response->setJSON([
            'html' => $html,
            'pagination' => $pagination,
        ]);
    }

    public function bukuDetail()
    {
        $db = Database::connect();
        $id = (int) ($this->request->getGet('id') ?? 0);

        $query = $db->query(
            'SELECT tb_buku.*, tb_kategori.nama_kategori
             FROM tb_buku
             LEFT JOIN tb_kategori ON tb_buku.kategori_id = tb_kategori.id
             WHERE tb_buku.id = ?',
            [$id]
        );
        $buku = $query->getRowArray();

        if (!$buku) {
            return "<div class='modal-body'>Data tidak ditemukan</div>";
        }

        return view('public/buku_detail', [
            'buku' => $buku,
        ]);
    }

    public function pdf()
    {
        $db = Database::connect();
        $detailId = $this->request->getGet('detail');
        $detailId = $detailId !== null ? (int) $detailId : null;

        if ($detailId) {
            $pdf = $db->query(
                'SELECT tb_pdf.*, tb_kategori_pdf.nama_kategori
                 FROM tb_pdf
                 LEFT JOIN tb_kategori_pdf ON tb_pdf.kategori_id = tb_kategori_pdf.id
                 WHERE tb_pdf.id = ?',
                [$detailId]
            )->getRowArray();

            return view('public/pdf', [
                'detail' => $pdf ?: null,
                'kategori' => [],
            ]);
        }

        $kategori = $db->query('SELECT * FROM tb_kategori_pdf ORDER BY nama_kategori ASC')
            ->getResultArray();

        return view('public/pdf', [
            'detail' => null,
            'kategori' => $kategori,
        ]);
    }

    public function pdfAjax(): ResponseInterface
    {
        $db = Database::connect();
        $page = max(1, (int) ($this->request->getGet('page') ?? 1));
        $search = trim((string) ($this->request->getGet('search') ?? ''));
        $kategori = trim((string) ($this->request->getGet('kategori') ?? ''));

        $limit = 8;
        $offset = ($page - 1) * $limit;

        $countBuilder = $db->table('tb_pdf');
        if ($search !== '') {
            $countBuilder->like('judul', $search);
        }
        if ($kategori !== '') {
            $countBuilder->where('kategori_id', $kategori);
        }
        $totalData = $countBuilder->countAllResults();
        $totalPage = (int) ceil($totalData / $limit);

        $dataBuilder = $db->table('tb_pdf');
        if ($search !== '') {
            $dataBuilder->like('judul', $search);
        }
        if ($kategori !== '') {
            $dataBuilder->where('kategori_id', $kategori);
        }
        $rows = $dataBuilder->orderBy('id', 'DESC')
            ->limit($limit, $offset)
            ->get()
            ->getResultArray();

        $html = '';
        foreach ($rows as $p) {
            $judul = esc($p['judul'] ?? '');
            $id = (int) ($p['id'] ?? 0);

            $html .= '
            <div class="col-lg-3 col-md-4 col-sm-6">
                <a href="/pdf?detail=' . $id . '" style="text-decoration:none;">
                    <div class="glass-card text-center p-4 h-100">
                        <div class="text-danger mb-3"><i class="bi bi-file-earmark-pdf-fill" style="font-size: 3rem;"></i></div>
                        <h6 class="text-light fw-semibold text-truncate" title="'.$judul.'">' . $judul . '</h6>
                    </div>
                </a>
            </div>';
        }

        $pagination = '';
        if ($totalPage > 1) {
            for ($i = 1; $i <= $totalPage; $i++) {
                $active = ($i === $page) ? 'btn-primary-glow' : 'btn-glass';
                $pagination .= "<button class='btn $active btn-sm mx-1'
                    onclick='loadPdf($i)'>$i</button>";
            }
        }

        return $this->response->setJSON([
            'html' => $html,
            'pagination' => $pagination,
        ]);
    }

    public function presensi()
    {
        date_default_timezone_set('Asia/Jakarta');
        $db = Database::connect();
        $session = session();
        $autoCheckoutTime = '22:00:00';

        $tanggalSekarang = date('Y-m-d');
        $waktuSekarang = date('H:i:s');

        // Tutup presensi yang lewat hari
        $db->query('UPDATE tb_presensi_guru SET jam_keluar=? WHERE jam_keluar IS NULL AND tanggal < ?', [$autoCheckoutTime, $tanggalSekarang]);

        if (date('H:i:s') >= $autoCheckoutTime) {
            $db->query('UPDATE tb_presensi_guru SET jam_keluar=? WHERE jam_keluar IS NULL AND tanggal=?', [$autoCheckoutTime, $tanggalSekarang]);
        }

        $status = '';
        $namaUser = '';

        if (strtolower((string) $this->request->getMethod()) === 'post') {
            $uid = trim((string) ($this->request->getPost('uid') ?? ''));

            if ($uid !== '') {
                // Throttling: Hanya blokir jika kartu yang SAMA di-tap dalam < 2 detik
                $lastUid = $session->get('last_uid_guru');
                $lastTime = $session->get('last_time_guru');
                
                if ($uid === $lastUid && (time() - (int)$lastTime < 2)) {
                    $status = 'terlalu_cepat';
                }

                if ($status === '') {
                    $session->set('last_uid_guru', $uid);
                    $session->set('last_time_guru', time());
                    
                    // HANYA CEK TABEL GURU
                    $user = $db->query('SELECT id, nama FROM tb_guru WHERE uid_kartu = ?', [$uid])->getRowArray();

                    if ($user) {
                        $idUser = $user['id'];
                        $namaUser = $user['nama'];
                        $cek = $db->query('SELECT * FROM tb_presensi_guru WHERE id_guru = ? AND tanggal = ?', [$idUser, $tanggalSekarang])->getRowArray();

                        if (!$cek) {
                            $db->query("INSERT INTO tb_presensi_guru (id_guru, tanggal, jam_masuk, status) VALUES (?, ?, ?, 'hadir')", [$idUser, $tanggalSekarang, $waktuSekarang]);
                            $status = 'masuk';
                        } else {
                            if (empty($cek['jam_keluar'])) {
                                if (time() - strtotime($cek['jam_masuk']) < 1800) {
                                    $status = 'belum_30menit';
                                } else {
                                    $db->query("UPDATE tb_presensi_guru SET jam_keluar = ? WHERE id = ?", [$waktuSekarang, $cek['id']]);
                                    $status = 'pulang';
                                }
                            } else { $status = 'sudah'; }
                        }
                    } else { $status = 'tidak_terdaftar'; }
                }
            }
        }

        $data = $db->query('SELECT g.nama, g.gambar, p.jam_masuk FROM tb_presensi_guru p JOIN tb_guru g ON p.id_guru = g.id WHERE p.tanggal = ? AND p.jam_keluar IS NULL ORDER BY p.jam_masuk DESC', [$tanggalSekarang])->getResultArray();

        return view('public/presensi', [
            'status' => $status,
            'namaGuru' => $namaUser,
            'dataPresensi' => $data,
        ]);
    }

    public function presensiSiswa($mode = 'auto')
    {
        date_default_timezone_set('Asia/Jakarta');
        $db = Database::connect();
        $session = session();
        
        // Ambil pengaturan dinamis
        $aturan = $db->query('SELECT * FROM tb_pengaturan_presensi LIMIT 1')->getRowArray();
        $jamMasuk = $aturan['jam_masuk'] ?? '07:00:00';
        $jamPulang = $aturan['jam_pulang'] ?? '15:00:00';
        
        $tanggalSekarang = date('Y-m-d');
        $waktuSekarang = date('H:i:s');
        
        // Catatan: Logika reset harian kini sudah ditangani oleh AutoResetPresensiFilter

        $status = '';
        $namaUser = '';

        if (strtolower((string) $this->request->getMethod()) === 'post') {
            $uid = trim((string) ($this->request->getPost('uid') ?? ''));

            if ($uid !== '') {
                // Throttling: Hanya blokir jika kartu yang SAMA di-tap dalam < 2 detik
                $lastUid = $session->get('last_uid_siswa');
                $lastTime = $session->get('last_time_siswa');

                if ($uid === $lastUid && (time() - (int)$lastTime < 2)) {
                    $status = 'terlalu_cepat';
                }

                if ($status === '') {
                    $session->set('last_uid_siswa', $uid);
                    $session->set('last_time_siswa', time());

                    // HANYA CEK TABEL SISWA
                    $user = $db->query('SELECT id, nama, status_absen FROM tb_siswa WHERE uid_kartu = ?', [$uid])->getRowArray();

                    if ($user) {
                        $idUser = $user['id'];
                        $namaUser = $user['nama'];
                        
                        // [MAGIC FITUR] Jika siswa sedang sakit/izin, tapi tap kartu, ubah kembali jadi aktif
                        if ($user['status_absen'] !== 'aktif') {
                            $db->query('UPDATE tb_siswa SET status_absen = "aktif" WHERE id = ?', [$idUser]);
                        }

                        $cek = $db->query('SELECT * FROM tb_presensi_siswa WHERE id_siswa = ? AND tanggal = ?', [$idUser, $tanggalSekarang])->getRowArray();
                        
                        $currentTime = date('H:i:s');

                        if ($mode === 'masuk') {
                            if (!$cek) {
                                $statusPresensi = ($currentTime > $jamMasuk) ? 'terlambat' : 'hadir';
                                $db->query("INSERT INTO tb_presensi_siswa (id_siswa, tanggal, jam_masuk, status) VALUES (?, ?, ?, ?)", [$idUser, $tanggalSekarang, $waktuSekarang, $statusPresensi]);
                                $status = ($statusPresensi === 'terlambat') ? 'masuk_terlambat' : 'masuk';
                            } else {
                                $status = 'sudah_masuk';
                            }
                        } elseif ($mode === 'pulang') {
                            if (!$cek) {
                                $status = 'belum_masuk';
                            } else {
                                if (empty($cek['jam_keluar']) || $cek['jam_keluar'] === '00:00:00') {
                                    if ($currentTime < $jamPulang) {
                                        $status = 'belum_waktunya_pulang';
                                    } else {
                                        $db->query("UPDATE tb_presensi_siswa SET jam_keluar = ? WHERE id = ?", [$waktuSekarang, $cek['id']]);
                                        $status = 'pulang';
                                    }
                                } else {
                                    $status = 'sudah_pulang';
                                }
                            }
                        } else {
                            // MODE AUTO
                            if (!$cek) {
                                $statusPresensi = ($currentTime > $jamMasuk) ? 'terlambat' : 'hadir';
                                $db->query("INSERT INTO tb_presensi_siswa (id_siswa, tanggal, jam_masuk, status) VALUES (?, ?, ?, ?)", [$idUser, $tanggalSekarang, $waktuSekarang, $statusPresensi]);
                                $status = ($statusPresensi === 'terlambat') ? 'masuk_terlambat' : 'masuk';
                            } else {
                                if (empty($cek['jam_keluar']) || $cek['jam_keluar'] === '00:00:00') {
                                    if (time() - strtotime($cek['jam_masuk']) < 1800) {
                                        $status = 'belum_30menit';
                                    } else {
                                        if ($currentTime < $jamPulang) {
                                            $status = 'belum_waktunya_pulang';
                                        } else {
                                            $db->query("UPDATE tb_presensi_siswa SET jam_keluar = ? WHERE id = ?", [$waktuSekarang, $cek['id']]);
                                            $status = 'pulang';
                                        }
                                    }
                                } else { $status = 'sudah'; }
                            }
                        }
                    } else { $status = 'tidak_terdaftar'; }
                }
            }
        }

        $data = $db->query("SELECT s.nama, k.nama_kelas AS kelas, s.gambar, p.jam_masuk FROM tb_presensi_siswa p JOIN tb_siswa s ON p.id_siswa = s.id LEFT JOIN tb_kelas k ON s.id_kelas = k.id WHERE p.tanggal = ? AND (p.jam_keluar IS NULL OR p.jam_keluar = '00:00:00') AND p.status != 'bolos' ORDER BY p.jam_masuk DESC", [$tanggalSekarang])->getResultArray();

        // Siswa yang belum tap hari ini (termasuk yang bolos/sakit/izin)
        $belumTapRaw = $db->query("
            SELECT s.nama, k.nama_kelas AS kelas, s.gambar, s.status_absen
            FROM tb_siswa s
            LEFT JOIN tb_kelas k ON s.id_kelas = k.id
            WHERE s.id NOT IN (
                  SELECT id_siswa FROM tb_presensi_siswa 
                  WHERE tanggal = ? AND status IN ('hadir', 'terlambat')
              )
            ORDER BY k.nama_kelas ASC, s.nama ASC
        ", [$tanggalSekarang])->getResultArray();

        $dataBelumTap = [];
        $dataSakit = [];
        $dataIzin = [];

        foreach ($belumTapRaw as $siswa) {
            if (($siswa['status_absen'] ?? '') === 'sakit') {
                $dataSakit[] = $siswa;
            } elseif (($siswa['status_absen'] ?? '') === 'izin') {
                $dataIzin[] = $siswa;
            } else {
                $dataBelumTap[] = $siswa;
            }
        }

        return view('public/presensi_siswa', [
            'status'      => $status,
            'namaSiswa'   => $namaUser,
            'dataPresensi'=> $data,
            'dataBelumTap'=> $dataBelumTap,
            'dataSakit'   => $dataSakit,
            'dataIzin'    => $dataIzin,
            'mode'        => $mode,
            'aturan'      => $aturan
        ]);
    }

    public function presensiPilihan()
    {
        return view('public/presensi_pilih');
    }

    public function mading()
    {
        $db = Database::connect();
        $data = $db->query(
            "SELECT * FROM tb_mading WHERE status = 'aktif' ORDER BY id DESC"
        )->getResultArray();

        return view('public/mading', [
            'data' => $data,
        ]);
    }
    private function getHariIndo($day)
    {
        $hari = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
        return $hari[$day] ?? $day;
    }

    public function presensiSholat()
    {
        return $this->renderPresensi('sholat');
    }

    public function presensiKegiatan()
    {
        return $this->renderPresensi('kegiatan');
    }

    private function renderPresensi(string $type)
    {
        date_default_timezone_set('Asia/Jakarta');
        $db = Database::connect();
        
        $currentTime = date('H:i:s');
        $currentDate = date('Y-m-d');
        
        $agendaModel = new \App\Models\AgendaIbadahModel();
        if ($type === 'sholat') {
            $agendaAktif = $agendaModel->getActiveAgenda($currentTime);
        } else {
            $agendaAktif = $agendaModel->getActiveKegiatan($currentTime, $this->getHariIndo(date('l')), $currentDate);
        }
        
        $dataHadir = [];
        $dataBelumTap = [];
        $dataDispen = [];

        if ($agendaAktif) {
            $id_agenda = $agendaAktif['id'];
            
            // Get all active students
            $semuaSiswa = $db->query("
                SELECT s.id, s.nama, k.nama_kelas AS kelas, s.gambar, s.status_absen 
                FROM tb_siswa s 
                LEFT JOIN tb_kelas k ON s.id_kelas = k.id 
                ORDER BY k.nama_kelas ASC, s.nama ASC
            ")->getResultArray();
            
            // Get kehadiran
            $hadir = $db->query("
                SELECT id_siswa, waktu_tap 
                FROM tb_absensi_agenda 
                WHERE tanggal = ? AND id_agenda = ? AND status = 'hadir'
            ", [$currentDate, $id_agenda])->getResultArray();
            $hadirMap = [];
            foreach ($hadir as $h) {
                $hadirMap[$h['id_siswa']] = $h['waktu_tap'];
            }
            
            // Get dispensasi
            $dispen = $db->query("
                SELECT id_siswa, alasan 
                FROM tb_dispensasi_agenda 
                WHERE tanggal_mulai <= ? AND tanggal_selesai >= ?
            ", [$currentDate, $currentDate])->getResultArray();
            $dispenMap = [];
            foreach ($dispen as $d) {
                $dispenMap[$d['id_siswa']] = $d['alasan'];
            }
            
            foreach ($semuaSiswa as $siswa) {
                $sid = $siswa['id'];
                
                if (isset($hadirMap[$sid])) {
                    $siswa['waktu_tap'] = $hadirMap[$sid];
                    $dataHadir[] = $siswa;
                } elseif (isset($dispenMap[$sid])) {
                    $siswa['alasan_dispen'] = $dispenMap[$sid];
                    $dataDispen[] = $siswa;
                } elseif (in_array($siswa['status_absen'], ['sakit', 'izin', 'pulang'])) {
                    $siswa['alasan_dispen'] = ($siswa['status_absen'] === 'pulang') ? 'Izin Pulang' : ucfirst($siswa['status_absen']);
                    $dataDispen[] = $siswa;
                } else {
                    $dataBelumTap[] = $siswa;
                }
            }
            
            // Sort dataHadir by waktu_tap desc
            usort($dataHadir, function($a, $b) {
                return strcmp($b['waktu_tap'], $a['waktu_tap']);
            });
        }

        $aturan = $db->query('SELECT * FROM tb_pengaturan_presensi LIMIT 1')->getRowArray();
        return view('public/presensi_agenda', [
            'type' => $type,
            'agendaAktif' => $agendaAktif,
            'dataHadir' => $dataHadir,
            'dataBelumTap' => $dataBelumTap,
            'dataDispen' => $dataDispen,
            'aturan' => $aturan
        ]);
    }
}
