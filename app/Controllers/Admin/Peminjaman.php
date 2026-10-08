<?php

namespace App\Controllers\Admin;

use App\Models\BukuModel;
use App\Models\SiswaModel;
use App\Models\PeminjamanModel;
use CodeIgniter\HTTP\ResponseInterface;

class Peminjaman extends \App\Controllers\Admin
{
    public function index()
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        $model = new PeminjamanModel();
        $activeLoans = $model->getActiveLoans();
        
        $aturanModel = new \App\Models\AturanPeminjamanModel();
        $aturan = $aturanModel->getAturan();

        return view('admin/peminjaman/index', [
            'loans' => $activeLoans,
            'denda_per_hari' => $aturan['denda_per_hari']
        ]);
    }

    public function history()
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');

        $model = new PeminjamanModel();
        $history = $model->getHistory($startDate, $endDate);
        
        $aturanModel = new \App\Models\AturanPeminjamanModel();
        $aturan = $aturanModel->getAturan();

        return view('admin/peminjaman/history', [
            'history' => $history,
            'denda_per_hari' => $aturan['denda_per_hari'],
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
    }

    public function pinjam()
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        return view('admin/peminjaman/pinjam');
    }

    public function searchBuku(): ResponseInterface
    {
        if ($redirect = $this->requireAdminOrPustakawan()) { return $redirect; }

        $keyword = $this->request->getGet('keyword') ?? '';
        $db = \Config\Database::connect();
        
        $builder = $db->table('tb_buku');
        $builder->select('id, kode_buku, judul, stok, gambar');
        $builder->groupStart()
                ->like('judul', $keyword)
                ->orLike('kode_buku', $keyword)
                ->groupEnd();
        $builder->limit(5);
        
        $books = $builder->get()->getResultArray();
        
        return $this->response->setJSON($books);
    }

    public function searchSiswa(): ResponseInterface
    {
        if ($redirect = $this->requireAdminOrPustakawan()) { return $redirect; }

        $rfid = $this->request->getGet('rfid') ?? '';
        $db = \Config\Database::connect();
        
        $siswa = $db->table('tb_siswa')
                    ->where('uid_kartu', $rfid)
                    ->get()
                    ->getRowArray();
        
        if ($siswa) {
            return $this->response->setJSON(['status' => 'success', 'data' => $siswa]);
        }
        
        return $this->response->setJSON(['status' => 'error', 'message' => 'Siswa tidak ditemukan']);
    }

    public function searchSiswaManual(): ResponseInterface
    {
        if ($redirect = $this->requireAdminOrPustakawan()) { return $redirect; }

        $keyword = $this->request->getGet('keyword') ?? '';
        $db = \Config\Database::connect();
        
        $siswa = $db->table('tb_siswa')
                    ->like('nama', $keyword)
                    ->limit(5)
                    ->get()
                    ->getResultArray();
        
        return $this->response->setJSON($siswa);
    }

    public function prosesPinjam(): ResponseInterface
    {
        if ($redirect = $this->requireAdminOrPustakawan()) { return $redirect; }

        $idSiswa = $this->request->getPost('id_siswa');
        $idBuku = $this->request->getPost('id_buku');
        
        $bukuModel = new BukuModel();
        $buku = $bukuModel->find($idBuku);
        
        if (!$buku || $buku['stok'] <= 0) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Stok buku habis atau tidak ditemukan']);
        }
        
        $peminjamanModel = new PeminjamanModel();
        
        // Pengecekan duplikat: Apakah buku ini sedang dipinjam?
        $existing = $peminjamanModel->where([
            'id_buku'  => $idBuku,
            'status'   => 'dipinjam'
        ])->first();

        if ($existing) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Buku ini sedang dipinjam dan belum dikembalikan']);
        }

        $aturanModel = new \App\Models\AturanPeminjamanModel();
        $aturan = $aturanModel->getAturan();
        $batasHari = $aturan['batas_hari_pinjam'];

        // Simpan peminjaman
        $data = [
            'id_siswa' => $idSiswa,
            'id_buku' => $idBuku,
            'tanggal_pinjam' => date('Y-m-d'),
            'tanggal_kembali_rencana' => date('Y-m-d', strtotime('+' . $batasHari . ' days')),
            'status' => 'dipinjam',
            'denda' => 0
        ];
        
        if ($peminjamanModel->insert($data)) {
            // Potong stok
            $db = \Config\Database::connect();
            $db->table('tb_buku')->where('id', $idBuku)->decrement('stok', 1);
            
            return $this->response->setJSON(['status' => 'success', 'message' => 'Peminjaman berhasil dicatat']);
        }
        
        return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal mencatat peminjaman']);
    }

    public function kembali($id)
    {
        if ($redirect = $this->requireAdminOrPustakawan()) { return $redirect; }

        $model = new PeminjamanModel();
        $loan = $model->find($id);
        
        if (!$loan || $loan['status'] !== 'dipinjam') {
            return redirect()->back()->with('error', 'Data tidak valid');
        }
        
        $tglKembaliActual = date('Y-m-d H:i:s');
        $tglPinjam = $loan['tanggal_pinjam'];
        $tglKembaliRencana = $loan['tanggal_kembali_rencana'];
        
        $aturanModel = new \App\Models\AturanPeminjamanModel();
        $aturan = $aturanModel->getAturan();
        $dendaPerHari = $aturan['denda_per_hari'];

        // Hitung denda jika terlambat
        $denda = 0;
        $diff = strtotime(date('Y-m-d')) - strtotime((string)$tglKembaliRencana);
        if ($diff > 0) {
            $daysLate = floor($diff / (60 * 60 * 24));
            $denda = $daysLate * $dendaPerHari;
        }
        
        $dataUpdate = [
            'tanggal_kembali_aktual' => $tglKembaliActual,
            'status' => 'dikembalikan',
            'denda' => $denda
        ];
        
        if ($model->update($id, $dataUpdate)) {
            // Kembalikan stok
            $db = \Config\Database::connect();
            $db->table('tb_buku')->where('id', $loan['id_buku'])->increment('stok', 1);
            
            $msg = 'Buku berhasil dikembalikan.';
            if ($denda > 0) {
                $msg .= ' Denda keterlambatan: Rp ' . number_format($denda, 0, ',', '.');
            }
            
            return redirect()->to('/admin/peminjaman')->with('success', $msg);
        }
        
        return redirect()->back()->with('error', 'Gagal memproses pengembalian');
    }
}
