<?php

namespace App\Libraries;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Shared\Converter;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\VerticalJc;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Settings;

class NihaiWordExporter
{
    public function __construct()
    {
        $this->ensurePhpWordLoaded();
    }

    /**
     * Memastikan class-class PhpOffice\PhpWord dan PhpOffice\Math ter-load otomatis
     * meskipun autoloader composer di hosting belum terindeks secara sempurna.
     */
    protected function ensurePhpWordLoaded()
    {
        if (!class_exists('PhpOffice\PhpWord\Settings')) {
            $baseVendor = defined('ROOTPATH') ? ROOTPATH . 'vendor/' : (defined('FCPATH') ? rtrim(FCPATH, '/\\') . '/../vendor/' : __DIR__ . '/../../vendor/');
            $realVendor = realpath($baseVendor);
            $vendorDir = $realVendor ? (rtrim($realVendor, '/\\') . DIRECTORY_SEPARATOR) : $baseVendor;

            spl_autoload_register(function ($class) use ($vendorDir) {
                if (str_starts_with($class, 'PhpOffice\\PhpWord\\')) {
                    $rel = substr($class, strlen('PhpOffice\\PhpWord\\'));
                    $file = $vendorDir . 'phpoffice' . DIRECTORY_SEPARATOR . 'phpword' . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'PhpWord' . DIRECTORY_SEPARATOR . str_replace('\\', DIRECTORY_SEPARATOR, $rel) . '.php';
                    if (file_exists($file)) {
                        require_once $file;
                    }
                } elseif (str_starts_with($class, 'PhpOffice\\Math\\')) {
                    $rel = substr($class, strlen('PhpOffice\\Math\\'));
                    $file = $vendorDir . 'phpoffice' . DIRECTORY_SEPARATOR . 'math' . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'Math' . DIRECTORY_SEPARATOR . str_replace('\\', DIRECTORY_SEPARATOR, $rel) . '.php';
                    if (file_exists($file)) {
                        require_once $file;
                    }
                }
            });
        }
    }

    /**
     * Membuat file gambar PNG sementara dengan tingkat transparansi/opacity tertentu
     * agar watermark di Word tampil redup/transparan (watermark effect) seperti di web.
     */
    protected function createWatermarkWithOpacity($sourcePath, $opacity = 0.12)
    {
        if (!file_exists($sourcePath) || !function_exists('imagecreatefrompng')) {
            return $sourcePath;
        }

        $info = @getimagesize($sourcePath);
        if (!$info) {
            return $sourcePath;
        }

        $mime = $info['mime'] ?? '';
        if ($mime === 'image/png') {
            $src = @imagecreatefrompng($sourcePath);
        } elseif ($mime === 'image/jpeg') {
            $src = @imagecreatefromjpeg($sourcePath);
        } else {
            return $sourcePath;
        }

        if (!$src) {
            return $sourcePath;
        }

        $width  = imagesx($src);
        $height = imagesy($src);

        // Resize jika resolusi terlalu tinggi agar proses cepat & file docx ringan
        $maxDim = 450;
        if ($width > $maxDim || $height > $maxDim) {
            $scale = min($maxDim / $width, $maxDim / $height);
            $newW = (int)round($width * $scale);
            $newH = (int)round($height * $scale);
            $resized = imagecreatetruecolor($newW, $newH);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $src, 0, 0, 0, 0, $newW, $newH, $width, $height);
            imagedestroy($src);
            $src = $resized;
            $width = $newW;
            $height = $newH;
        }

        $dst = imagecreatetruecolor($width, $height);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
        imagefilledrectangle($dst, 0, 0, $width, $height, $transparent);

        for ($x = 0; $x < $width; $x++) {
            for ($y = 0; $y < $height; $y++) {
                $color = imagecolorat($src, $x, $y);
                $alpha = ($color >> 24) & 0x7F;
                $r = ($color >> 16) & 0xFF;
                $g = ($color >> 8) & 0xFF;
                $b = $color & 0xFF;

                $origOpacity = (127 - $alpha) / 127;
                $newOpacity  = $origOpacity * $opacity;
                $newAlpha    = (int)round(127 - ($newOpacity * 127));
                $newAlpha    = max(0, min(127, $newAlpha));

                $newColor = imagecolorallocatealpha($dst, $r, $g, $b, $newAlpha);
                imagesetpixel($dst, $x, $y, $newColor);
            }
        }

        $tempDir = defined('WRITEPATH') ? WRITEPATH . 'cache/' : sys_get_temp_dir();
        if (!is_dir($tempDir) || !is_writable($tempDir)) {
            $tempDir = sys_get_temp_dir();
        }
        $targetFile = tempnam($tempDir, 'wm_trans_') . '.png';
        imagepng($dst, $targetFile);

        imagedestroy($src);
        imagedestroy($dst);

        return $targetFile;
    }

    /**
     * Format tanggal Indonesia
     */
    protected function formatTglIndo($tgl)
    {
        if (empty($tgl)) {
            $tgl = date('Y-m-d');
        }
        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $timestamp = strtotime($tgl);
        $d = date('j', $timestamp);
        $m = (int)date('n', $timestamp);
        $y = date('Y', $timestamp);
        return $d . ' ' . ($bulan[$m] ?? '') . ' ' . $y;
    }

    /**
     * Export Transkrip Nilai Nihai ke format Word (.docx)
     * Format dan garis identik dengan cetak PDF Folio/F4
     */
    public function exportTranskrip(array $peserta, array $ujian_list, array $nilai_map, array $pengaturan = [])
    {
        $this->ensurePhpWordLoaded();

        // Pastikan XML output escaping aktif agar karakter khusus seperti '&', '<', '>' tidak merusak file docx
        Settings::setOutputEscapingEnabled(true);

        $phpWord = new PhpWord();

        // Font default dokumen: Times New Roman 11pt
        $phpWord->setDefaultFontName('Times New Roman');
        $phpWord->setDefaultFontSize(11);

        // Pengaturan Dokumen & Titimangsa
        $satuan_pendidikan = !empty($pengaturan['satuan_pendidikan']) ? $pengaturan['satuan_pendidikan'] : (!empty($peserta['satuan_pendidikan']) ? $peserta['satuan_pendidikan'] : 'Pondok Pesantren Salaf Modern Nurul Iman Al Hasanah');
        $jabatan_pimpinan  = !empty($pengaturan['jabatan_pimpinan']) ? $pengaturan['jabatan_pimpinan'] : (!empty($peserta['jabatan_pimpinan']) ? $peserta['jabatan_pimpinan'] : 'Pengasuh Pondok Pesantren');
        $nama_pimpinan     = !empty($pengaturan['nama_pimpinan']) ? $pengaturan['nama_pimpinan'] : (!empty($peserta['nama_pimpinan']) ? $peserta['nama_pimpinan'] : 'Pimpinan Pondok Pesantren');
        $nip_pimpinan      = !empty($pengaturan['nip_pimpinan']) ? $pengaturan['nip_pimpinan'] : ($peserta['nip_pimpinan'] ?? null);
        $tempat_titimangsa = !empty($pengaturan['tempat_titimangsa']) ? $pengaturan['tempat_titimangsa'] : (!empty($peserta['tempat_titimangsa']) ? $peserta['tempat_titimangsa'] : 'Bogor');
        $tgl_titimangsa    = !empty($peserta['tgl_titimangsa']) ? $this->formatTglIndo($peserta['tgl_titimangsa']) : $this->formatTglIndo(date('Y-m-d'));
        
        $tahun_ajaran_text = !empty($peserta['nama_tahun']) ? $peserta['nama_tahun'] : date('Y') . '/' . (date('Y') + 1);

        // Lebar halaman F4 (21.5 cm) dengan Margin Narrow (Kiri & Kanan 1.27 cm)
        // Margin Atas dibuat sangat kecil (0.45 cm) agar kop nempel dekat dengan garis bingkai atas
        $contentWidthCm = 18.96; // 21.5 - (1.27 * 2)
        $contentWidthTwip = Converter::cmToTwip($contentWidthCm);

        $section = $phpWord->addSection([
            'pageSizeW'          => Converter::cmToTwip(21.5),
            'pageSizeH'          => Converter::cmToTwip(33.0),
            'marginTop'          => Converter::cmToTwip(0.45),
            'marginBottom'       => Converter::cmToTwip(0.8),
            'marginLeft'         => Converter::cmToTwip(1.27),
            'marginRight'        => Converter::cmToTwip(1.27),
            'headerHeight'       => Converter::cmToTwip(0.1),
            'borderTopStyle'     => 'double',
            'borderTopSize'      => 12,
            'borderTopColor'     => '000000',
            'borderBottomStyle'  => 'double',
            'borderBottomSize'   => 12,
            'borderBottomColor'  => '000000',
            'borderLeftStyle'    => 'double',
            'borderLeftSize'     => 12,
            'borderLeftColor'    => '000000',
            'borderRightStyle'   => 'double',
            'borderRightSize'    => 12,
            'borderRightColor'   => '000000',
        ]);

        // 1. WATERMARK LATAR BELAKANG
        $watermark_img = $pengaturan['watermark_image'] ?? null;
        $watermarkPath = null;
        if (!empty($watermark_img) && file_exists(FCPATH . 'uploads/nihai/' . $watermark_img)) {
            $watermarkPath = FCPATH . 'uploads/nihai/' . $watermark_img;
        } elseif (file_exists(FCPATH . 'assets/img/icon-192x192.png')) {
            $watermarkPath = FCPATH . 'assets/img/icon-192x192.png';
        }

        $tempWatermarkFile = null;
        if ($watermarkPath && file_exists($watermarkPath)) {
            // =========================================================================
            // PENGATURAN TINGKAT OPACITY / TRANSPARANSI WATERMARK (0.00 s/d 1.00)
            // Nilai: 0.08 (sangat samar), 0.12 (standar/lembut), 0.25 (agak tegas)
            // =========================================================================
            $watermarkOpacity = 0.11;

            $watermarkProcessPath = $this->createWatermarkWithOpacity($watermarkPath, $watermarkOpacity);
            if ($watermarkProcessPath !== $watermarkPath) {
                $tempWatermarkFile = $watermarkProcessPath;
            }

            $header = $section->addHeader();
            $header->addWatermark($watermarkProcessPath, [
                'width'     => 280,
                'height'    => 320,
                'hPos'      => 'center',
                'vPos'      => 'center',
                'hPosRelTo' => 'page',
                'vPosRelTo' => 'page',
            ]);
        }

        // 2. KOP SURAT RESMI (Menempel dekat garis bingkai atas)
        $kop_img = $pengaturan['kop_image'] ?? null;
        $kopPath = (!empty($kop_img) && file_exists(FCPATH . 'uploads/nihai/' . $kop_img)) ? (FCPATH . 'uploads/nihai/' . $kop_img) : null;

        if ($kopPath) {
            $imgInfo = @getimagesize($kopPath);
            $targetWidth = 535;
            $targetHeight = 90;
            if ($imgInfo && !empty($imgInfo[0]) && !empty($imgInfo[1])) {
                $origW = $imgInfo[0];
                $origH = $imgInfo[1];
                $ratioH = round(($origH / $origW) * $targetWidth);
                if ($ratioH > 105) {
                    $targetHeight = 105;
                    $targetWidth = round(($origW / $origH) * $targetHeight);
                } else {
                    $targetHeight = $ratioH;
                }
            }

            $section->addImage($kopPath, [
                'width'     => $targetWidth,
                'height'    => $targetHeight,
                'alignment' => Jc::CENTER,
            ]);
        } else {
            // Fallback Kop Surat Teks & Logo
            $kopTable = $section->addTable(['alignment' => Jc::CENTER, 'cellMarginTop' => 0, 'cellMarginBottom' => 0]);
            $kopTable->addRow();
            
            $logoCell = $kopTable->addCell(Converter::cmToTwip(2.2));
            $logoPath = FCPATH . 'assets/img/icon-192x192.png';
            if (file_exists($logoPath)) {
                $logoCell->addImage($logoPath, ['width' => 52, 'height' => 52, 'alignment' => Jc::CENTER]);
            }

            $textCell = $kopTable->addCell(Converter::cmToTwip(16.76));
            $textCell->addText('المعهد نور الإيمان الحسنة السلفي و الحديث', ['name' => 'Amiri', 'size' => 18, 'bold' => true], ['alignment' => Jc::CENTER, 'spaceAfter' => 15]);
            $alamat = $peserta['alamat_kop'] ?: 'JL.Raya Leuwiliang-Karacak KM.03 No. 11 Kp.Geledug Ds.Barengkok Kec.Leuwiliang,Bogor 16640';
            $textCell->addText($alamat, ['size' => 9], ['alignment' => Jc::CENTER, 'spaceAfter' => 15]);
        }

        // Garis Pembatas Kop Surat Ganda (Double Divider Line - Posisi Lebih Atas Menempel Kop)
        $divTable = $section->addTable([
            'alignment'        => Jc::CENTER,
            'cellMarginTop'    => 0,
            'cellMarginBottom' => 0,
            'cellMarginLeft'   => 0,
            'cellMarginRight'  => 0,
        ]);
        $divTable->addRow(Converter::cmToTwip(0.01));
        $divCell = $divTable->addCell($contentWidthTwip, [
            'borderTopStyle' => 'double',
            'borderTopSize'  => 10,
            'borderTopColor' => '000000',
        ]);
        $divCell->addText('', ['size' => 1], ['spaceAfter' => 0, 'spaceBefore' => 0]);

        // 3. JUDUL TRANSKRIP
        $section->addText('كشف درجات امتحانات نهاية الدراسة', ['name' => 'Amiri', 'size' => 15, 'bold' => true], ['alignment' => Jc::CENTER, 'spaceBefore' => 20, 'spaceAfter' => 4]);
        $section->addText('TRANSKRIP HASIL PENILAIAN IMTIHAN NIHAI', ['size' => 11.5, 'bold' => true], ['alignment' => Jc::CENTER, 'spaceBefore' => 0, 'spaceAfter' => 4]);
        $subTitle = 'Nomor Syahadah: ' . ($peserta['nomor_syahadah'] ?: '-');
        $section->addText($subTitle, ['size' => 10, 'bold' => true], ['alignment' => Jc::CENTER, 'spaceBefore' => 0, 'spaceAfter' => 16]);

        // Format Tempat, Tanggal Lahir
        $kotaLahir = !empty($peserta['alamat']) ? $peserta['alamat'] : (!empty($peserta['tempat_lahir']) ? $peserta['tempat_lahir'] : '');
        $tglLahirText = !empty($peserta['tanggal_lahir']) ? $this->formatTglIndo($peserta['tanggal_lahir']) : '';
        $ttlText = '-';
        if (!empty($kotaLahir) && !empty($tglLahirText)) {
            $ttlText = $kotaLahir . ', ' . $tglLahirText;
        } elseif (!empty($kotaLahir)) {
            $ttlText = $kotaLahir;
        } elseif (!empty($tglLahirText)) {
            $ttlText = $tglLahirText;
        }

        // 4. TABEL BIODATA SANTRI (4 Baris: Nama Santri, Tempat Tanggal Lahir, NIS, Program Studi)
        $bioTable = $section->addTable(['alignment' => Jc::CENTER]);
        $biodata = [
            ['Nama Santri', ':', $peserta['nama'] ?: '-', true],
            ['Tempat, Tanggal Lahir', ':', $ttlText, false],
            ['Nomor Induk (NIS)', ':', $peserta['nis'] ?: '-', false],
            ['Program Studi', ':', $peserta['nama_program'] ?: '-', false],
        ];

        foreach ($biodata as $row) {
            $bioTable->addRow(Converter::cmToTwip(0.36));
            $c1 = $bioTable->addCell(Converter::cmToTwip(4.5));
            $c1->addText($row[0], ['bold' => true, 'size' => 10.5], ['spaceAfter' => 0, 'spaceBefore' => 0]);
            $c2 = $bioTable->addCell(Converter::cmToTwip(0.4));
            $c2->addText($row[1], ['size' => 10.5], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);
            $c3 = $bioTable->addCell(Converter::cmToTwip(14.06));
            $c3->addText($row[2], ['bold' => $row[3], 'size' => $row[3] ? 11 : 10.5], ['spaceAfter' => 0, 'spaceBefore' => 0]);
        }

        $section->addText('', [], ['spaceBefore' => 10, 'spaceAfter' => 10]);

        // 5. TABEL NILAI MATRIKS (4 Kolom: No, Mata Ujian Akhir, KKM, Nilai Angka)
        // Predikat per mata ujian dihilangkan sesuai permintaan user
        $wNo    = Converter::cmToTwip(1.1);
        $wName  = Converter::cmToTwip(11.5);
        $wKkm   = Converter::cmToTwip(2.5);
        $wVal   = Converter::cmToTwip(3.86);
        $wSpan3 = Converter::cmToTwip(1.1 + 11.5 + 2.5); // 15.1 cm

        $cellBorder = ['borderSize' => 6, 'borderColor' => '000000'];
        $tableStyle = [
            'alignment'          => Jc::CENTER,
            'borderTopSize'      => 6, 'borderTopColor' => '000000',
            'borderBottomSize'   => 6, 'borderBottomColor' => '000000',
            'borderLeftSize'     => 6, 'borderLeftColor' => '000000',
            'borderRightSize'    => 6, 'borderRightColor' => '000000',
            'borderInsideHSize'  => 6, 'borderInsideHColor' => '000000',
            'borderInsideVSize'  => 6, 'borderInsideVColor' => '000000',
            'cellMarginTop'      => Converter::cmToTwip(0.03),
            'cellMarginBottom'   => Converter::cmToTwip(0.03),
            'cellMarginLeft'     => Converter::cmToTwip(0.12),
            'cellMarginRight'    => Converter::cmToTwip(0.12),
        ];
        $scoreTable = $section->addTable($tableStyle);

        // Baris Header Tabel
        $scoreTable->addRow(Converter::cmToTwip(0.52), ['tblHeader' => true]);
        $h1 = $scoreTable->addCell($wNo, array_merge($cellBorder, ['bgColor' => 'F2F4F7', 'vAlign' => VerticalJc::CENTER]));
        $h1->addText('No', ['bold' => true, 'size' => 11], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);

        $h2 = $scoreTable->addCell($wName, array_merge($cellBorder, ['bgColor' => 'F2F4F7', 'vAlign' => VerticalJc::CENTER]));
        $h2->addText('Mata Ujian Akhir', ['bold' => true, 'size' => 11], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);

        $h3 = $scoreTable->addCell($wKkm, array_merge($cellBorder, ['bgColor' => 'F2F4F7', 'vAlign' => VerticalJc::CENTER]));
        $h3->addText('KKM', ['bold' => true, 'size' => 11], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);

        $h4 = $scoreTable->addCell($wVal, array_merge($cellBorder, ['bgColor' => 'F2F4F7', 'vAlign' => VerticalJc::CENTER]));
        $h4->addText('Nilai Angka', ['bold' => true, 'size' => 11], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);

        // Baris-baris Nilai
        $no = 1;
        $sum_score = 0;
        foreach ($ujian_list as $u) {
            $n = $nilai_map[$u['id']] ?? 0.00;
            $sum_score += (float)$n;

            $scoreTable->addRow(Converter::cmToTwip(0.36));
            
            $cNo = $scoreTable->addCell($wNo, array_merge($cellBorder, ['vAlign' => VerticalJc::CENTER]));
            $cNo->addText($no++, ['size' => 10], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);

            $cName = $scoreTable->addCell($wName, array_merge($cellBorder, ['vAlign' => VerticalJc::CENTER]));
            $textRun = $cName->addTextRun(['spaceAfter' => 0, 'spaceBefore' => 0]);
            $textRun->addText($u['nama_ujian'], ['bold' => true, 'size' => 10.5]);
            if (!empty($u['nama_ujian_arab'])) {
                $textRun->addText(' (' . $u['nama_ujian_arab'] . ')', ['name' => 'Amiri', 'size' => 9, 'color' => '444444']);
            }

            $cKkm = $scoreTable->addCell($wKkm, array_merge($cellBorder, ['vAlign' => VerticalJc::CENTER]));
            $cKkm->addText(number_format((float)($u['kkm'] ?? 60), 0), ['size' => 10], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);

            $cVal = $scoreTable->addCell($wVal, array_merge($cellBorder, ['vAlign' => VerticalJc::CENTER]));
            $cVal->addText(number_format((float)$n, 1), ['bold' => true, 'size' => 10.5], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);
        }

        // Baris Footer Tabel Nilai (Akumulasi, Rata-rata, Predikat Kelulusan)
        // 1. Total Poin
        $scoreTable->addRow(Converter::cmToTwip(0.40));
        $f1 = $scoreTable->addCell($wSpan3, array_merge($cellBorder, ['gridSpan' => 3, 'vAlign' => VerticalJc::CENTER]));
        $f1->addText('Total Akumulasi Poin', ['bold' => true, 'size' => 10.5], ['alignment' => Jc::RIGHT, 'spaceAfter' => 0, 'spaceBefore' => 0]);
        $f2 = $scoreTable->addCell($wVal, array_merge($cellBorder, ['vAlign' => VerticalJc::CENTER]));
        $f2->addText(number_format((float)$peserta['total_poin_akhir'], 2), ['bold' => true, 'size' => 10.5], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);

        // 2. Rata-rata
        $scoreTable->addRow(Converter::cmToTwip(0.40));
        $r1 = $scoreTable->addCell($wSpan3, array_merge($cellBorder, ['gridSpan' => 3, 'vAlign' => VerticalJc::CENTER]));
        $r1->addText('Nilai Rata-rata', ['bold' => true, 'size' => 10.5], ['alignment' => Jc::RIGHT, 'spaceAfter' => 0, 'spaceBefore' => 0]);
        $r2 = $scoreTable->addCell($wVal, array_merge($cellBorder, ['vAlign' => VerticalJc::CENTER]));
        $r2->addText(number_format((float)$peserta['rata_rata_akhir'], 2), ['bold' => true, 'size' => 10.5], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);

        // 3. Predikat Kelulusan Akhir
        $scoreTable->addRow(Converter::cmToTwip(0.40));
        $p1 = $scoreTable->addCell($wSpan3, array_merge($cellBorder, ['gridSpan' => 3, 'vAlign' => VerticalJc::CENTER]));
        $p1->addText('Predikat Kelulusan Akhir', ['bold' => true, 'size' => 10.5], ['alignment' => Jc::RIGHT, 'spaceAfter' => 0, 'spaceBefore' => 0]);
        $p2 = $scoreTable->addCell($wVal, array_merge($cellBorder, ['bgColor' => 'F9FAFB', 'vAlign' => VerticalJc::CENTER]));
        $predText = ($peserta['nama_predikat'] ?: '-') . ' (' . ($peserta['status_kelulusan'] ?: '-') . ')';
        $p2->addText($predText, ['bold' => true, 'size' => 10.5], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);

        $section->addText('', [], ['spaceBefore' => 15, 'spaceAfter' => 10]);

        // 6. TIGA BLOK TANDA TANGAN: WALI SANTRI (KIRI), WALI KELAS (TENGAH), PIMPINAN PONDOK (KANAN)
        $wSig = Converter::cmToTwip($contentWidthCm / 3);
        $sigTable = $section->addTable(['alignment' => Jc::CENTER]);
        $sigTable->addRow();

        // 1. Wali Santri (Kiri)
        $s1 = $sigTable->addCell($wSig);
        $s1->addText('Orang Tua / Wali Santri', ['bold' => true, 'size' => 10.5], ['alignment' => Jc::CENTER, 'spaceBefore' => 0, 'spaceAfter' => 0]);
        $s1->addText('', [], ['spaceBefore' => 280, 'spaceAfter' => 0]);
        $s1->addText('( ........................................ )', ['bold' => true, 'size' => 10.5], ['alignment' => Jc::CENTER, 'spaceBefore' => 0, 'spaceAfter' => 0]);

        // 2. Wali Kelas (Tengah)
        $s2 = $sigTable->addCell($wSig);
        $s2->addText('Wali Kelas', ['bold' => true, 'size' => 10.5], ['alignment' => Jc::CENTER, 'spaceBefore' => 0, 'spaceAfter' => 0]);
        $s2->addText('', [], ['spaceBefore' => 280, 'spaceAfter' => 0]);
        $waliName = !empty($peserta['nama_wali_kelas']) ? $peserta['nama_wali_kelas'] : '( ........................................ )';
        $s2->addText($waliName, ['bold' => true, 'size' => 10.5], ['alignment' => Jc::CENTER, 'spaceBefore' => 0, 'spaceAfter' => 0]);
        $waliNip = !empty($peserta['nip_wali_kelas']) ? 'NIP: ' . $peserta['nip_wali_kelas'] : ' ';
        $s2->addText($waliNip, ['size' => 9], ['alignment' => Jc::CENTER, 'spaceBefore' => 0, 'spaceAfter' => 0]);

        // 3. Pimpinan Pondok (Kanan)
        $s3 = $sigTable->addCell($wSig);
        $s3->addText($tempat_titimangsa . ', ' . $tgl_titimangsa, ['size' => 10.5], ['alignment' => Jc::CENTER, 'spaceBefore' => 0, 'spaceAfter' => 0]);
        $s3->addText($jabatan_pimpinan, ['bold' => true, 'size' => 10.5], ['alignment' => Jc::CENTER, 'spaceBefore' => 0, 'spaceAfter' => 0]);
        $s3->addText('', [], ['spaceBefore' => 280, 'spaceAfter' => 0]);
        $s3->addText($nama_pimpinan, ['bold' => true, 'underline' => 'single', 'size' => 11], ['alignment' => Jc::CENTER, 'spaceBefore' => 0, 'spaceAfter' => 0]);
        $pimpNip = !empty($nip_pimpinan) ? 'NIP: ' . $nip_pimpinan : ' ';
        $s3->addText($pimpNip, ['size' => 9], ['alignment' => Jc::CENTER, 'spaceBefore' => 0, 'spaceAfter' => 0]);

        // Nama file Word bersih
        $cleanNama = preg_replace('/[^a-zA-Z0-9_-]/', '_', $peserta['nama'] ?? 'Santri');
        $cleanNis  = preg_replace('/[^a-zA-Z0-9_-]/', '', $peserta['nis'] ?? '0');
        $filename  = 'Transkrip_Nihai_' . $cleanNama . '_' . $cleanNis . '.docx';

        // Simpan ke temporary file di direktori cache writable agar aman dari restriksi open_basedir hosting
        $tempDir = defined('WRITEPATH') ? WRITEPATH . 'cache/' : sys_get_temp_dir();
        if (!is_dir($tempDir) || !is_writable($tempDir)) {
            $tempDir = sys_get_temp_dir();
        }
        $tempBase = tempnam($tempDir, 'transkrip_nihai_');
        $tempFile = $tempBase . '.docx';
        @unlink($tempBase);

        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tempFile);

        // Bersihkan seluruh output buffer yang masih aktif agar tidak mencemari stream zip
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        if (!headers_sent()) {
            header('Content-Description: File Transfer');
            header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Content-Transfer-Encoding: binary');
            header('Expires: 0');
            header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
            header('Pragma: public');
            header('Content-Length: ' . filesize($tempFile));
        }

        readfile($tempFile);
        @unlink($tempFile);
        if ($tempWatermarkFile && file_exists($tempWatermarkFile)) {
            @unlink($tempWatermarkFile);
        }
        exit();
    }
}
