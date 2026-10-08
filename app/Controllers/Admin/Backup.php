<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class Backup extends Admin
{
    public function index()
    {
        if ($err = $this->requireAdmin()) return $err;

        // Fallback jika query parameter type disertakan
        $type = $this->request->getGet('type') ?? $this->request->getPost('type');
        if ($type === 'db') {
            return $this->db();
        }
        if ($type === 'siswa') {
            return $this->siswa();
        }

        $db = \Config\Database::connect();
        $totalSiswa = $db->table('tb_siswa')->countAllResults();
        $kelasList = $db->table('tb_kelas')->orderBy('nama_kelas', 'ASC')->get()->getResultArray();

        return view('admin/backup', [
            'database'   => $db->database,
            'totalSiswa' => $totalSiswa,
            'kelasList'  => $kelasList,
        ]);
    }

    /**
     * Backup database menggunakan query murni PHP (kompatibel penuh dengan shared hosting tanpa exec/mysqldump)
     */
    public function db()
    {
        if ($err = $this->requireAdmin()) return $err;

        @set_time_limit(300);

        try {
            $db = \Config\Database::connect();
            $tables = $db->listTables();

            $backupName = 'backup_' . $db->database . '_' . date('Y-m-d_H-i-s') . '.sql';

            // Bersihkan output buffer jika ada
            while (ob_get_level()) {
                ob_end_clean();
            }

            // Header download
            header('Content-Type: application/sql');
            header('Content-Disposition: attachment; filename="' . $backupName . '"');
            header('Pragma: no-cache');
            header('Expires: 0');

            // Buka output stream langsung
            $out = fopen('php://output', 'w');

            fwrite($out, "-- ========================================================\n");
            fwrite($out, "-- Database Backup: " . $db->database . "\n");
            fwrite($out, "-- Generated: " . date('Y-m-d H:i:s') . "\n");
            fwrite($out, "-- Server Host: " . ($db->hostname ?? 'localhost') . "\n");
            fwrite($out, "-- ========================================================\n\n");
            fwrite($out, "SET FOREIGN_KEY_CHECKS=0;\n");
            fwrite($out, "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n");
            fwrite($out, "SET time_zone = \"+00:00\";\n\n");

            foreach ($tables as $table) {
                fwrite($out, "-- --------------------------------------------------------\n");
                fwrite($out, "-- Table structure for table `" . $table . "`\n");
                fwrite($out, "-- --------------------------------------------------------\n");
                fwrite($out, "DROP TABLE IF EXISTS `" . $table . "`;\n");

                $createRow = $db->query("SHOW CREATE TABLE `" . $table . "`")->getRowArray();
                if (!empty($createRow['Create Table'])) {
                    fwrite($out, $createRow['Create Table'] . ";\n\n");
                }

                $totalRows = $db->table($table)->countAllResults();
                if ($totalRows > 0) {
                    fwrite($out, "-- Dumping data for table `" . $table . "`\n");
                    
                    $limit = 200;
                    for ($offset = 0; $offset < $totalRows; $offset += $limit) {
                        $chunk = $db->table($table)->limit($limit, $offset)->get()->getResultArray();
                        if (empty($chunk)) break;

                        $cols = array_keys($chunk[0]);
                        $colSql = implode(', ', array_map(fn($c) => "`" . $c . "`", $cols));
                        fwrite($out, "INSERT INTO `" . $table . "` (" . $colSql . ") VALUES\n");

                        $valRows = [];
                        foreach ($chunk as $r) {
                            $vals = [];
                            foreach ($r as $val) {
                                if ($val === null) {
                                    $vals[] = "NULL";
                                } else {
                                    $vals[] = $db->escape($val);
                                }
                            }
                            $valRows[] = "  (" . implode(', ', $vals) . ")";
                        }
                        fwrite($out, implode(",\n", $valRows) . ";\n\n");
                    }
                }
            }

            fwrite($out, "SET FOREIGN_KEY_CHECKS=1;\n");
            fclose($out);
            exit(); // Langsung exit agar tidak ada response tambahan dari CI4

        } catch (\Throwable $e) {
            log_message('error', 'Gagal backup DB: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memproses backup database: ' . $e->getMessage());
        }
    }

    /**
     * Backup data siswa ke file Excel (.xlsx / .csv)
     */
    public function siswa()
    {
        if ($err = $this->requireAdmin()) return $err;

        @set_time_limit(300);

        $db = \Config\Database::connect();
        $builder = $db->table('tb_siswa')
            ->select('tb_siswa.*, k.nama_kelas AS kelas')
            ->join('tb_kelas k', 'k.id = tb_siswa.id_kelas', 'left');

        // Pastikan tabel tb_program dan kolom id_program ada sebelum melakukan join
        if ($db->tableExists('tb_program') && $db->fieldExists('id_program', 'tb_siswa')) {
            $builder->select('p.nama_program AS nama_program')
                ->join('tb_program p', 'p.id = tb_siswa.id_program', 'left');
        } else {
            $builder->select("'' AS nama_program");
        }

        $kelasId = $this->request->getGet('kelas_id') ?? $this->request->getPost('kelas_id');
        $namaKelasSuffix = '';
        if (!empty($kelasId)) {
            $builder->where('tb_siswa.id_kelas', (int) $kelasId);
            $kelasRow = $db->table('tb_kelas')->where('id', (int) $kelasId)->get()->getRowArray();
            if ($kelasRow) {
                $namaKelasClean = preg_replace('/[^a-zA-Z0-9_-]/', '_', $kelasRow['nama_kelas']);
                $namaKelasSuffix = '_' . $namaKelasClean;
            }
        }

        $builder->orderBy('k.nama_kelas', 'ASC');
        $builder->orderBy('tb_siswa.nama', 'ASC');
        $siswaList = $builder->get()->getResultArray();

        $format = strtolower((string) ($this->request->getGet('format') ?? $this->request->getPost('format') ?? 'xlsx'));

        // Jika user memilih CSV, atau jika server tidak memiliki ekstensi ZipArchive/PhpSpreadsheet
        if ($format === 'csv' || !class_exists('\ZipArchive') || !class_exists('\PhpOffice\PhpSpreadsheet\Spreadsheet')) {
            return $this->downloadCsvSiswa($siswaList, $namaKelasSuffix);
        }

        try {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Data Siswa');

            // Header (Kompatibel 100% dengan format Import Siswa)
            $headers = [
                'A1' => 'NIS',
                'B1' => 'Nama Siswa',
                'C1' => 'Password',
                'D1' => 'Kelas',
                'E1' => 'UID Kartu',
                'F1' => 'Jenis Kelamin (L/P)',
                'G1' => 'Program (contoh: Tahfidz/Kitab)',
            ];

            foreach ($headers as $cell => $val) {
                $sheet->setCellValue($cell, $val);
            }

            // Header Styling
            $headerStyle = [
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => 'FFFFFFFF'],
                    'size' => 11,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF1E293B'], // Slate 800
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ];
            $sheet->getStyle('A1:G1')->applyFromArray($headerStyle);
            $sheet->getRowDimension(1)->setRowHeight(28);

            // Data Rows
            $rowNum = 2;
            foreach ($siswaList as $s) {
                $sheet->setCellValueExplicit('A' . $rowNum, (string) ($s['nis'] ?? ''), DataType::TYPE_STRING);
                $sheet->setCellValue('B' . $rowNum, (string) ($s['nama'] ?? ''));
                $sheet->setCellValueExplicit('C' . $rowNum, (string) ($s['password'] ?? $s['nis'] ?? '123456'), DataType::TYPE_STRING);
                $sheet->setCellValue('D' . $rowNum, (string) ($s['kelas'] ?? ''));
                $sheet->setCellValueExplicit('E' . $rowNum, (string) ($s['uid_kartu'] ?? ''), DataType::TYPE_STRING);
                $sheet->setCellValue('F' . $rowNum, strtoupper((string) ($s['jenis_kelamin'] ?? 'L')));
                $sheet->setCellValue('G' . $rowNum, (string) ($s['nama_program'] ?? ''));
                
                $sheet->getRowDimension($rowNum)->setRowHeight(22);
                $rowNum++;
            }

            // Auto width columns
            foreach (range('A', 'G') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            // Grid styling if rows exist
            if ($rowNum > 2) {
                $dataRange = 'A1:G' . ($rowNum - 1);
                $sheet->getStyle($dataRange)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                $sheet->getStyle($dataRange)->getBorders()->getAllBorders()->getColor()->setARGB('FFCBD5E1');

                $sheet->getStyle('A2:A' . ($rowNum - 1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('C2:G' . ($rowNum - 1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            }

            $fileName = 'Backup_Data_Siswa' . $namaKelasSuffix . '_' . date('Y-m-d_H-i-s') . '.xlsx';

            // Simpan ke file sementara (temp file) di server untuk menghemat RAM
            $tempFile = tempnam(sys_get_temp_dir(), 'excel_');
            $writer = new Xlsx($spreadsheet);
            $writer->save($tempFile);

            // Bersihkan buffer output
            while (ob_get_level()) {
                ob_end_clean();
            }

            // Stream file langsung ke browser tanpa memuat isinya ke memori (RAM)
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="' . $fileName . '"');
            header('Cache-Control: max-age=0');
            header('Content-Length: ' . filesize($tempFile));

            readfile($tempFile);
            @unlink($tempFile); // Hapus file temporary setelah selesai
            exit();

        } catch (\Throwable $e) {
            log_message('error', 'Gagal membuat file XLSX: ' . $e->getMessage());
            // Fallback otomatis ke format CSV yang dijamin 100% jalan di semua hosting
            return $this->downloadCsvSiswa($siswaList, $namaKelasSuffix);
        }
    }

    /**
     * Download CSV Data Siswa (ringan, cepat, dan 100% kompatibel dengan Microsoft Excel)
     */
    protected function downloadCsvSiswa(array $siswaList, string $namaKelasSuffix)
    {
        $fileName = 'Backup_Data_Siswa' . $namaKelasSuffix . '_' . date('Y-m-d_H-i-s') . '.csv';

        $out = fopen('php://memory', 'w');
        // UTF-8 BOM agar Microsoft Excel otomatis membaca encoding dan karakter dengan benar
        fputs($out, "\xEF\xBB\xBF");
        fputcsv($out, ['NIS', 'Nama Siswa', 'Password', 'Kelas', 'UID Kartu', 'Jenis Kelamin (L/P)', 'Program']);

        foreach ($siswaList as $s) {
            fputcsv($out, [
                (string) ($s['nis'] ?? ''),
                (string) ($s['nama'] ?? ''),
                (string) ($s['password'] ?? $s['nis'] ?? '123456'),
                (string) ($s['kelas'] ?? ''),
                (string) ($s['uid_kartu'] ?? ''),
                strtoupper((string) ($s['jenis_kelamin'] ?? 'L')),
                (string) ($s['nama_program'] ?? ''),
            ]);
        }

        rewind($out);
        $csvContent = stream_get_contents($out);
        fclose($out);

        return service('response')->download($fileName, $csvContent, true);
    }
}
