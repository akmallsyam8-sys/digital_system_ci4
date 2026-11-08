<?php

namespace App\Controllers\Admin;

use App\Models\SiswaModel;
use CodeIgniter\HTTP\ResponseInterface;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Siswa extends \App\Controllers\Admin
{
    public function index()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $db = \Config\Database::connect();
        $kelas = $db->table('tb_kelas')->orderBy('nama_kelas', 'ASC')->get()->getResultArray();
        $program = $db->table('tb_program')->orderBy('nama_program', 'ASC')->get()->getResultArray();

        return view('admin/siswa', ['kelas' => $kelas, 'program' => $program]);
    }

    public function action()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $siswaModel = new SiswaModel();
        $aksi = $this->request->getPost('aksi') ?? $this->request->getGet('aksi');

        if ($aksi === 'tambah') {
            $nis = trim((string) $this->request->getPost('nis'));
            $nama = trim((string) $this->request->getPost('nama'));
            $password = trim((string) $this->request->getPost('password'));

            $siswaModel->saveSiswa(0, [
                'nis' => $nis,
                'nama' => $nama,
                'password' => $password,
            ]);

            return redirect()->to('/admin/siswa');
        }

        if ($aksi === 'edit') {
            $id = (int) $this->request->getPost('id');
            $nis = trim((string) $this->request->getPost('nis'));
            $nama = trim((string) $this->request->getPost('nama'));
            $password = trim((string) $this->request->getPost('password'));

            $siswaModel->saveSiswa($id, [
                'nis' => $nis,
                'nama' => $nama,
                'password' => $password,
            ]);

            return redirect()->to('/admin/siswa');
        }

        if ($aksi === 'hapus') {
            $id = (int) $this->request->getGet('id');
            $siswaModel->deleteById($id);
            return redirect()->to('/admin/siswa');
        }

        return redirect()->to('/admin/siswa');
    }

    public function ajax(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $siswaModel = new SiswaModel();
        $keyword = trim((string) $this->request->getGet('keyword'));
        $id_kelas = trim((string) $this->request->getGet('id_kelas'));
        $id_program = trim((string) $this->request->getGet('id_program'));

        $rows = $siswaModel->getFiltered($keyword, $id_kelas, $id_program);

        $html = '';
        $no = 1;
        foreach ($rows as $row) {
            $id = (int) $row['id'];
            $nis = esc($row['nis'] ?? '');
            $nama = esc($row['nama'] ?? '');
            $password = esc($row['password'] ?? '');
            $jenis_kelamin = esc($row['jenis_kelamin'] ?? 'L');
            $id_program = (int) ($row['id_program'] ?? 0);
            $nama_program = esc($row['nama_program'] ?? '-');

            $html .= "<tr>
                <td>{$no}</td>
                <td>{$nis}</td>
                <td>{$nama}</td>
                <td>" . ($jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan') . "</td>
                <td><span class='badge bg-secondary'>{$nama_program}</span></td>
                <td>
                    <button class='btn btn-warning btn-sm'
                        data-bs-toggle='modal'
                        data-bs-target='#modalSiswa'
                        onclick=\"editMode({$id},'{$nis}','{$nama}','{$password}','{$jenis_kelamin}','{$id_program}')\">
                        <i class='bi bi-pencil'></i>
                    </button>
                    <a href='/admin/siswa/action?aksi=hapus&id={$id}'
                       onclick=\"return confirm('Yakin hapus data?')\"
                       class='btn btn-danger btn-sm'>
                        <i class='bi bi-trash'></i>
                    </a>
                </td>
              </tr>";
            $no++;
        }

        return $this->response->setBody($html);
    }

    public function data(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $siswaModel = new SiswaModel();
        $keyword = trim((string) $this->request->getGet('keyword'));
        $id_kelas = trim((string) $this->request->getGet('id_kelas'));
        $id_program = trim((string) $this->request->getGet('id_program'));

        $rows = $siswaModel->getFiltered($keyword, $id_kelas, $id_program);

        return $this->response->setJSON([
            'data' => $rows,
        ]);
    }

    public function save(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $siswaModel = new SiswaModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        $nis = trim((string) $this->request->getPost('nis'));
        $nama = trim((string) $this->request->getPost('nama'));
        $password = trim((string) $this->request->getPost('password'));
        $id_kelas = (int) $this->request->getPost('id_kelas');
        $uid = trim((string) $this->request->getPost('uid_kartu'));
        $jenis_kelamin = trim((string) $this->request->getPost('jenis_kelamin')) ?: 'L';
        $alamat = trim((string) $this->request->getPost('alamat'));
        $tanggal_lahir = trim((string) $this->request->getPost('tanggal_lahir'));
        $id_program = (int) $this->request->getPost('id_program');

        if ($nis === '' || $nama === '' || $password === '') {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'NIS, Nama, dan Password wajib diisi.',
            ]);
        }

        $data = [
            'nis' => $nis,
            'nama' => $nama,
            'password' => $password,
            'id_kelas' => $id_kelas,
            'uid_kartu' => $uid,
            'jenis_kelamin' => $jenis_kelamin,
            'alamat' => $alamat ?: null,
            'tanggal_lahir' => $tanggal_lahir ?: null,
            'id_program' => $id_program ?: null,
        ];

        // Handle Upload Gambar
        $img = $this->request->getFile('gambar');
        if ($img && $img->isValid() && !$img->hasMoved()) {
            $newName = $img->getRandomName();
            $img->move('uploads/siswa', $newName);
            $data['gambar'] = $newName;
        }

        $siswaModel->saveSiswa($id, $data);

        return $this->response->setJSON(['ok' => true]);
    }

    public function delete(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $siswaModel = new SiswaModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        if ($id <= 0) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'ID siswa tidak valid.',
            ]);
        }

        $siswaModel->deleteById($id);

        return $this->response->setJSON([
            'ok' => true,
        ]);
    }

    public function downloadTemplate()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'NIS');
        $sheet->setCellValue('B1', 'Nama Siswa');
        $sheet->setCellValue('C1', 'Password');
        $sheet->setCellValue('D1', 'Kelas');
        $sheet->setCellValue('E1', 'UID Kartu');
        $sheet->setCellValue('F1', 'Jenis Kelamin (L/P)');
        $sheet->setCellValue('G1', 'Program (contoh: Tahfidz/Kitab)');
        $sheet->setCellValue('H1', 'Alamat / Kota (Opsional)');
        $sheet->setCellValue('I1', 'Tanggal Lahir (YYYY-MM-DD) (Opsional)');

        // Contoh Data
        $sheet->setCellValue('A2', '1001');
        $sheet->setCellValue('B2', 'Budi Santoso');
        $sheet->setCellValue('C2', '1001');
        $sheet->setCellValue('D2', 'X RPL 1');
        $sheet->setCellValue('E2', 'A1B2C3D4');
        $sheet->setCellValue('F2', 'L');
        $sheet->setCellValue('G2', 'tahfidz');
        $sheet->setCellValue('H2', 'Bogor');
        $sheet->setCellValue('I2', '2008-05-12');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $fileName = 'Format_Data_Siswa.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="'. urlencode($fileName).'"');
        $writer->save('php://output');
        exit();
    }

    public function import(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $file = $this->request->getFile('file_excel');
        if (!$file || !$file->isValid()) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'File Excel tidak valid atau tidak dipilih.',
            ]);
        }

        $extension = $file->getClientExtension();
        if (!in_array($extension, ['xls', 'xlsx'])) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Format file harus xls atau xlsx.',
            ]);
        }

        try {
            $spreadsheet = IOFactory::load($file->getTempName());
            $sheet = $spreadsheet->getActiveSheet();
            $highestRow = $sheet->getHighestDataRow();

            $siswaModel = new SiswaModel();
            
            $db = \Config\Database::connect();
            $db->transStart();
            
            // Cache nama_kelas => id untuk lookup cepat
            $kelasMap = [];
            $kelasRows = $db->table('tb_kelas')->get()->getResultArray();
            foreach ($kelasRows as $kr) {
                $kelasMap[strtoupper(trim((string)$kr['nama_kelas']))] = (int)$kr['id'];
            }
            
            // Cache nama_program => id
            $programMap = [];
            $programRows = $db->table('tb_program')->get()->getResultArray();
            foreach ($programRows as $pr) {
                $programMap[strtoupper(trim((string)$pr['nama_program']))] = (int)$pr['id'];
            }

            $inserted = 0;
            $failedRows = [];

            // Asumsi baris 1 adalah header, mulai dari baris 2
            for ($row = 2; $row <= $highestRow; $row++) {
                $nis = trim((string) $sheet->getCell('A' . $row)->getValue());
                $nama = trim((string) $sheet->getCell('B' . $row)->getValue());
                $password = trim((string) $sheet->getCell('C' . $row)->getValue());
                $kelas = trim((string) $sheet->getCell('D' . $row)->getValue());
                $uid = trim((string) $sheet->getCell('E' . $row)->getValue());
                $jk = strtoupper(trim((string) $sheet->getCell('F' . $row)->getValue()));
                if (!in_array($jk, ['L', 'P'])) {
                    $jk = 'L'; // default
                }
                $programName = trim((string) $sheet->getCell('G' . $row)->getValue());
                $alamat = trim((string) $sheet->getCell('H' . $row)->getValue());
                $cellTglLahir = $sheet->getCell('I' . $row);
                $rawTglLahir = $cellTglLahir ? $cellTglLahir->getValue() : null;
                $tanggalLahir = null;

                if (!empty($rawTglLahir)) {
                    if (\PhpOffice\PhpSpreadsheet\Shared\Date::isDateTime($cellTglLahir)) {
                        try {
                            $tanggalLahir = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($rawTglLahir)->format('Y-m-d');
                        } catch (\Exception $e) {
                            $tanggalLahir = null;
                        }
                    } else {
                        $strDate = trim((string) $rawTglLahir);
                        if ($strDate !== '') {
                            $timestamp = strtotime(str_replace('/', '-', $strDate));
                            if ($timestamp !== false && $timestamp > 0) {
                                $tanggalLahir = date('Y-m-d', $timestamp);
                            }
                        }
                    }
                }

                if ($nis === '' && $nama === '') {
                    continue;
                }

                if ($nis === '') {
                    $failedRows[] = ['row' => $row, 'nis' => '-', 'nama' => $nama, 'reason' => 'NIS tidak boleh kosong.'];
                    continue;
                }

                if ($nama === '') {
                    $failedRows[] = ['row' => $row, 'nis' => $nis, 'nama' => '-', 'reason' => 'Nama tidak boleh kosong.'];
                    continue;
                }

                if ($password === '') {
                    $password = $nis;
                }
                
                $id_kelas = null;
                if ($kelas !== '') {
                    $kelasKey = strtoupper($kelas);
                    if (isset($kelasMap[$kelasKey])) {
                        $id_kelas = $kelasMap[$kelasKey];
                    }
                }
                
                $id_program = null;
                if ($programName !== '') {
                    $progKey = strtoupper($programName);
                    if (isset($programMap[$progKey])) {
                        $id_program = $programMap[$progKey];
                    }
                }

                $data = [
                    'nis' => $nis,
                    'nama' => $nama,
                    'password' => $password,
                    'id_kelas' => $id_kelas,
                    'uid_kartu' => $uid,
                    'jenis_kelamin' => $jk,
                    'id_program' => $id_program,
                ];

                if ($alamat !== '') {
                    $data['alamat'] = $alamat;
                }
                if ($tanggalLahir !== null) {
                    $data['tanggal_lahir'] = $tanggalLahir;
                }

                $existing = $siswaModel->where('nis', $nis)->first();
                if ($existing) {
                    $siswaModel->saveSiswa((int)$existing['id'], $data);
                } else {
                    $siswaModel->saveSiswa(0, $data);
                }
                $inserted++;
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->response->setJSON([
                    'ok' => false,
                    'message' => 'Gagal mengimpor data ke database.',
                ]);
            }

            return $this->response->setJSON([
                'ok' => true,
                'message' => "Berhasil mengimpor $inserted data siswa.",
                'failed_rows' => $failedRows
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Terjadi kesalahan saat memproses file Excel: ' . $e->getMessage(),
            ]);
        }
    }
}
