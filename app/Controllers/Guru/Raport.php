<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Raport extends \App\Controllers\Guru
{
    public function index()
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $db = \Config\Database::connect();
        $id_guru = session()->get('id');
        $tahun_aktif = get_tahun_aktif();

        if (!$tahun_aktif) {
            return view('guru/raport/index', ['kelas' => []]);
        }

        // Get classes taught by this guru
        $kelas = $db->query("
            SELECT DISTINCT k.id, k.nama_kelas, k.tingkat
            FROM tb_jadwal_mengajar j
            JOIN tb_kelas k ON FIND_IN_SET(k.id, j.id_kelas)
            WHERE j.id_guru = ? AND j.id_tahun_ajaran = ?
            ORDER BY k.tingkat ASC, k.nama_kelas ASC
        ", [$id_guru, $tahun_aktif['id']])->getResultArray();

        return view('guru/raport/index', ['kelas' => $kelas]);
    }

    public function siswa($id_kelas)
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $db = \Config\Database::connect();
        $id_guru = session()->get('id');
        $tahun_aktif = get_tahun_aktif();

        // Verify guru teaches this class
        $cek = $db->query("
            SELECT id FROM tb_jadwal_mengajar 
            WHERE id_guru = ? AND id_tahun_ajaran = ? AND FIND_IN_SET(?, id_kelas)
        ", [$id_guru, $tahun_aktif['id'], $id_kelas])->getRowArray();
        
        if (!$cek) {
            return redirect()->to('/guru/raport')->with('error', 'Akses ditolak.');
        }

        $kelas = $db->table('tb_kelas')->where('id', $id_kelas)->get()->getRowArray();
        $siswa = $db->table('tb_siswa')->where('id_kelas', $id_kelas)->orderBy('nama', 'ASC')->get()->getResultArray();

        return view('guru/raport/siswa', ['kelas' => $kelas, 'siswa' => $siswa]);
    }

    public function detail($id_siswa)
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $data = $this->getRaportData($id_siswa);
        if (!$data) {
            return redirect()->to('/guru/raport')->with('error', 'Siswa tidak ditemukan.');
        }
        return view('guru/raport/detail', $data);
    }

    public function saveCatatan()
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $db = \Config\Database::connect();
        $id_siswa = $this->request->getPost('id_siswa');
        $catatan = $this->request->getPost('catatan');
        $tahun_aktif = get_tahun_aktif();

        $cek = $db->table('tb_catatan_wali_kelas')
                  ->where('id_siswa', $id_siswa)
                  ->where('id_tahun_ajaran', $tahun_aktif['id'])
                  ->get()->getRowArray();

        if ($cek) {
            $db->table('tb_catatan_wali_kelas')->where('id', $cek['id'])->update([
                'catatan' => $catatan,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        } else {
            $db->table('tb_catatan_wali_kelas')->insert([
                'id_siswa' => $id_siswa,
                'id_tahun_ajaran' => $tahun_aktif['id'],
                'catatan' => $catatan,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }

        return redirect()->back()->with('success', 'Catatan berhasil disimpan.');
    }

    private function getRaportData($id_siswa)
    {
        return \App\Libraries\RaportService::getRaportData($id_siswa);
    }

    public function export_pdf($id_siswa)
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $data = $this->getRaportData($id_siswa);
        if (!$data) return redirect()->back()->with('error', 'Siswa tidak ditemukan.');

        $html = view('guru/raport/cetak_pdf', $data);

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('legal', 'portrait');
        $dompdf->render();
        
        $dompdf->stream("Raport_" . str_replace(' ', '_', $data['siswa']['nama']) . ".pdf", ["Attachment" => true]);
    }

    public function export_excel($id_siswa)
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $data = $this->getRaportData($id_siswa);
        if (!$data) return redirect()->back()->with('error', 'Siswa tidak ditemukan.');

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Define styles
        $styleHeader = [
            'font' => ['bold' => true, 'size' => 14],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]
        ];
        $styleTableHeader = [
            'font' => ['bold' => true],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFEAEAEA']]
        ];
        $styleBorderAll = [
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]]
        ];
        $styleCenter = [
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]
        ];
        $styleBold = ['font' => ['bold' => true]];

        // Column widths
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(35);
        $sheet->getColumnDimension('C')->setWidth(10);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(15);
        
        // Title
        $sheet->setCellValue('A1', 'RAPORT SISWA');
        $sheet->mergeCells('A1:F1');
        $sheet->getStyle('A1:F1')->applyFromArray($styleHeader);

        // Header Info
        $sheet->setCellValue('A3', 'Nama Siswa'); $sheet->setCellValue('B3', ': ' . $data['siswa']['nama']);
        $sheet->setCellValue('A4', 'NIS'); $sheet->setCellValue('B4', ': ' . $data['siswa']['nis']);
        $sheet->setCellValue('A5', 'Kelas'); $sheet->setCellValue('B5', ': ' . $data['siswa']['nama_kelas']);
        $sheet->setCellValue('E3', 'Tahun Ajaran'); $sheet->setCellValue('F3', ': ' . $data['tahun_aktif']['nama_tahun']);
        $sheet->setCellValue('E4', 'Semester'); $sheet->setCellValue('F4', ': ' . $data['tahun_aktif']['semester']);
        $sheet->getStyle('A3:A5')->applyFromArray($styleBold);
        $sheet->getStyle('E3:E4')->applyFromArray($styleBold);

        // 1. CAPAIAN HASIL BELAJAR
        $row = 7;
        $sheet->setCellValue('A'.$row, 'CAPAIAN HASIL BELAJAR');
        $sheet->mergeCells('A'.$row.':F'.$row);
        $sheet->getStyle('A'.$row.':F'.$row)->applyFromArray($styleBold);
        
        $row++;
        $sheet->setCellValue('A'.$row, 'No');
        $sheet->setCellValue('B'.$row, 'Mata Pelajaran');
        $sheet->setCellValue('C'.$row, 'KKM');
        $sheet->setCellValue('D'.$row, 'Kuis');
        $sheet->setCellValue('E'.$row, 'UAS');
        $sheet->setCellValue('F'.$row, 'Rata-rata');
        $sheet->getStyle('A'.$row.':F'.$row)->applyFromArray($styleTableHeader);

        $row++;
        $no = 1;
        $startRow = $row;
        foreach ($data['rekap_nilai'] as $mapel => $n) {
            $kuis = $n['Kuis'] ?? 0;
            $uas = $n['UAS'] ?? 0;
            $b_kuis = $data['pengaturan_rapor']['bobot_kuis'] / 100;
            $b_uas = $data['pengaturan_rapor']['bobot_uas'] / 100;
            $b_poin = $data['pengaturan_rapor']['bobot_poin'] / 100;
            $poin_siswa = min(max($data['poin']['poin_akhir'], 0), 100); 
            $rata = ($kuis * $b_kuis) + ($uas * $b_uas) + ($poin_siswa * $b_poin);

            $sheet->setCellValue('A'.$row, $no++);
            $sheet->setCellValue('B'.$row, $mapel);
            $sheet->setCellValue('C'.$row, $n['kkm'] ?? 75);
            $sheet->setCellValue('D'.$row, $kuis);
            $sheet->setCellValue('E'.$row, $uas);
            $sheet->setCellValue('F'.$row, number_format($rata, 1));
            
            $sheet->getStyle('A'.$row.':C'.$row)->applyFromArray($styleCenter);
            $sheet->getStyle('D'.$row.':F'.$row)->applyFromArray($styleCenter);
            $row++;
        }
        $sheet->getStyle('A'.$startRow.':F'.($row-1))->applyFromArray($styleBorderAll);

        // 2. HASIL UJIAN KHUSUS
        if (!empty($data['ujian_lisan']) || !empty($data['ujian_praktek'])) {
            $row += 2;
            $sheet->setCellValue('A'.$row, 'HASIL UJIAN KHUSUS');
            $sheet->mergeCells('A'.$row.':D'.$row);
            $sheet->getStyle('A'.$row.':D'.$row)->applyFromArray($styleBold);
            
            if (!empty($data['ujian_lisan'])) {
                $row++;
                $sheet->setCellValue('A'.$row, 'A. Ujian Lisan (Syafahi)');
                $sheet->mergeCells('A'.$row.':D'.$row);
                $sheet->getStyle('A'.$row.':D'.$row)->applyFromArray($styleBold);
                
                $row++;
                $sheet->setCellValue('A'.$row, 'No');
                $sheet->setCellValue('B'.$row, 'Materi Ujian');
                $sheet->setCellValue('C'.$row, 'KKM');
                $sheet->setCellValue('D'.$row, 'Nilai');
                $sheet->getStyle('A'.$row.':D'.$row)->applyFromArray($styleTableHeader);
                
                $row++;
                $startRow = $row;
                $nu = 1;
                foreach($data['ujian_lisan'] as $ul) {
                    $sheet->setCellValue('A'.$row, $nu++);
                    $sheet->setCellValue('B'.$row, $ul['nama_ujian']);
                    $sheet->setCellValue('C'.$row, $ul['kkm']);
                    $sheet->setCellValue('D'.$row, $ul['nilai']);
                    $sheet->getStyle('A'.$row.':A'.$row)->applyFromArray($styleCenter);
                    $sheet->getStyle('C'.$row.':D'.$row)->applyFromArray($styleCenter);
                    $row++;
                }
                $sheet->getStyle('A'.$startRow.':D'.($row-1))->applyFromArray($styleBorderAll);
            }

            if (!empty($data['ujian_praktek'])) {
                $row++;
                $sheet->setCellValue('A'.$row, 'B. Ujian Praktek (Amali)');
                $sheet->mergeCells('A'.$row.':D'.$row);
                $sheet->getStyle('A'.$row.':D'.$row)->applyFromArray($styleBold);
                
                $row++;
                $sheet->setCellValue('A'.$row, 'No');
                $sheet->setCellValue('B'.$row, 'Materi Ujian');
                $sheet->setCellValue('C'.$row, 'KKM');
                $sheet->setCellValue('D'.$row, 'Nilai');
                $sheet->getStyle('A'.$row.':D'.$row)->applyFromArray($styleTableHeader);
                
                $row++;
                $startRow = $row;
                $nu = 1;
                foreach($data['ujian_praktek'] as $up) {
                    $sheet->setCellValue('A'.$row, $nu++);
                    $sheet->setCellValue('B'.$row, $up['nama_ujian']);
                    $sheet->setCellValue('C'.$row, $up['kkm']);
                    $sheet->setCellValue('D'.$row, $up['nilai']);
                    $sheet->getStyle('A'.$row.':A'.$row)->applyFromArray($styleCenter);
                    $sheet->getStyle('C'.$row.':D'.$row)->applyFromArray($styleCenter);
                    $row++;
                }
                $sheet->getStyle('A'.$startRow.':D'.($row-1))->applyFromArray($styleBorderAll);
            }

            if (!empty($data['ujian_lainnya'])) {
                $row++;
                $sheet->setCellValue('A'.$row, 'C. Ujian Lainnya');
                $sheet->mergeCells('A'.$row.':D'.$row);
                $sheet->getStyle('A'.$row.':D'.$row)->applyFromArray($styleBold);
                
                $row++;
                $sheet->setCellValue('A'.$row, 'No');
                $sheet->setCellValue('B'.$row, 'Materi Ujian');
                $sheet->setCellValue('C'.$row, 'KKM');
                $sheet->setCellValue('D'.$row, 'Nilai');
                $sheet->getStyle('A'.$row.':D'.$row)->applyFromArray($styleTableHeader);
                
                $row++;
                $startRow = $row;
                $nu = 1;
                foreach($data['ujian_lainnya'] as $ulain) {
                    $sheet->setCellValue('A'.$row, $nu++);
                    $sheet->setCellValue('B'.$row, $ulain['nama_ujian']);
                    $sheet->setCellValue('C'.$row, $ulain['kkm']);
                    $sheet->setCellValue('D'.$row, $ulain['nilai']);
                    $sheet->getStyle('A'.$row.':A'.$row)->applyFromArray($styleCenter);
                    $sheet->getStyle('C'.$row.':D'.$row)->applyFromArray($styleCenter);
                    $row++;
                }
                $sheet->getStyle('A'.$startRow.':D'.($row-1))->applyFromArray($styleBorderAll);
            }
        }

        // 3. KEDISIPLINAN & RINGKASAN
        $row += 2;
        $sheet->setCellValue('A'.$row, 'KEDISIPLINAN & PRESTASI');
        $sheet->mergeCells('A'.$row.':F'.$row);
        $sheet->getStyle('A'.$row.':F'.$row)->applyFromArray($styleBold);
        
        $row++;
        $sheet->setCellValue('A'.$row, 'Absensi');
        $sheet->setCellValue('B'.$row, 'Hari');
        $sheet->setCellValue('D'.$row, 'Ringkasan');
        $sheet->getStyle('A'.$row.':B'.$row)->applyFromArray($styleTableHeader);
        $sheet->getStyle('D'.$row.':F'.$row)->applyFromArray($styleTableHeader);
        $sheet->mergeCells('D'.$row.':E'.$row);
        
        $row++;
        $startRow = $row;
        $sheet->setCellValue('A'.$row, 'Hadir');
        $sheet->setCellValue('B'.$row, $data['rekap_presensi']['Hadir']);
        $sheet->setCellValue('D'.$row, 'Poin Santri');
        $sheet->mergeCells('D'.$row.':E'.$row);
        $sheet->setCellValue('F'.$row, $data['poin']['poin_akhir']);
        $row++;
        $sheet->setCellValue('A'.$row, 'Sakit');
        $sheet->setCellValue('B'.$row, $data['rekap_presensi']['Sakit']);
        $sheet->setCellValue('D'.$row, 'Jumlah Total Nilai');
        $sheet->mergeCells('D'.$row.':E'.$row);
        $sheet->setCellValue('F'.$row, number_format($data['total_nilai_akhir'], 1));
        $row++;
        $sheet->setCellValue('A'.$row, 'Izin');
        $sheet->setCellValue('B'.$row, $data['rekap_presensi']['Izin']);
        $sheet->setCellValue('D'.$row, 'Peringkat Kelas');
        $sheet->mergeCells('D'.$row.':E'.$row);
        $sheet->setCellValue('F'.$row, 'Ke-'.$data['peringkat'] . ' dari ' . $data['total_siswa_kelas']);
        $row++;
        $sheet->setCellValue('A'.$row, 'Alpha');
        $sheet->setCellValue('B'.$row, $data['rekap_presensi']['Alpha']);
        
        $sheet->getStyle('A'.$startRow.':B'.$row)->applyFromArray($styleBorderAll);
        $sheet->getStyle('D'.$startRow.':F'.($row-1))->applyFromArray($styleBorderAll);
        $sheet->getStyle('B'.$startRow.':B'.$row)->applyFromArray($styleCenter);
        $sheet->getStyle('F'.$startRow.':F'.($row-1))->applyFromArray($styleCenter);
        $sheet->getStyle('F'.$startRow.':F'.($row-1))->applyFromArray($styleBold);

        // 4. CATATAN WALI KELAS
        $row += 2;
        $sheet->setCellValue('A'.$row, 'CATATAN WALI KELAS');
        $sheet->mergeCells('A'.$row.':F'.$row);
        $sheet->getStyle('A'.$row.':F'.$row)->applyFromArray($styleBold);
        
        $row++;
        $sheet->setCellValue('A'.$row, empty($data['catatan']) ? 'Belum ada catatan.' : $data['catatan']);
        $sheet->mergeCells('A'.$row.':F'.($row+2));
        $sheet->getStyle('A'.$row.':F'.($row+2))->applyFromArray($styleBorderAll);
        $sheet->getStyle('A'.$row.':F'.($row+2))->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);
        $sheet->getStyle('A'.$row.':F'.($row+2))->getAlignment()->setWrapText(true);

        $writer = new Xlsx($spreadsheet);
        $filename = "Raport_" . str_replace(' ', '_', $data['siswa']['nama']) . ".xlsx";
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'. $filename .'"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }

    public function export_word($id_siswa)
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $data = $this->getRaportData($id_siswa);
        if (!$data) return redirect()->back()->with('error', 'Siswa tidak ditemukan.');

        $html = view('guru/raport/cetak_word', $data); // Use simplified HTML table layout optimized for MS Word
        
        $filename = "Raport_" . str_replace(' ', '_', $data['siswa']['nama']) . ".doc";
        header("Content-Type: application/vnd.ms-word");
        header("Expires: 0");
        header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
        header("Content-disposition: attachment; filename=\"$filename\"");
        
        echo $html;
        exit;
    }

    public function export_pdf_arab($id_siswa)
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $data = $this->getRaportData($id_siswa);
        if (!$data) return redirect()->back()->with('error', 'Siswa tidak ditemukan.');

        $html = view('guru/raport/cetak_pdf_arab', $data);

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('legal', 'portrait');
        $dompdf->render();
        
        $dompdf->stream("Raport_Arab_" . str_replace(' ', '_', $data['siswa']['nama']) . ".pdf", ["Attachment" => true]);
    }

    public function export_word_arab($id_siswa)
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $data = $this->getRaportData($id_siswa);
        if (!$data) return redirect()->back()->with('error', 'Siswa tidak ditemukan.');

        $html = view('guru/raport/cetak_word_arab', $data); // Use simplified HTML table layout optimized for MS Word
        
        $filename = "Raport_Arab_" . str_replace(' ', '_', $data['siswa']['nama']) . ".doc";
        header("Content-Type: application/vnd.ms-word");
        header("Expires: 0");
        header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
        header("Content-disposition: attachment; filename=\"$filename\"");
        
        echo $html;
        exit;
    }
}
