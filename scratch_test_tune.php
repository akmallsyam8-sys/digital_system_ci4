<?php
require 'vendor/autoload.php';

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Shared\Converter;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\VerticalJc;
use PhpOffice\PhpWord\Settings;
use PhpOffice\PhpWord\IOFactory;

Settings::setOutputEscapingEnabled(true);

$phpWord = new PhpWord();
$phpWord->setDefaultFontName('Times New Roman');
$phpWord->setDefaultFontSize(11);

// Folio F4: 21.5cm x 33.0cm
// Margin Narrow: Left 1.27cm, Right 1.27cm, Bottom 1.27cm
// Top margin small: 0.4cm so kop is "sedikit nempel dengan garis atas"
$section = $phpWord->addSection([
    'pageSizeW'          => Converter::cmToTwip(21.5),
    'pageSizeH'          => Converter::cmToTwip(33.0),
    'marginTop'          => Converter::cmToTwip(0.4),
    'marginBottom'       => Converter::cmToTwip(1.27),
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

// Available width = 21.5 - 2 * 1.27 = 18.96 cm
$contentWidthCm = 18.96;
$contentWidthTwip = Converter::cmToTwip($contentWidthCm);

// Kop fallback table
$kopTable = $section->addTable(['alignment' => Jc::CENTER, 'cellMarginTop' => 0, 'cellMarginBottom' => 0]);
$kopTable->addRow();
$logoCell = $kopTable->addCell(Converter::cmToTwip(2.2));
$logoPath = 'c:/xampp/htdocs/digital_system_ci4/public/assets/img/icon-192x192.png';
if (file_exists($logoPath)) {
    $logoCell->addImage($logoPath, ['width' => 52, 'height' => 52, 'alignment' => Jc::CENTER]);
}
$textCell = $kopTable->addCell(Converter::cmToTwip(16.76));
$textCell->addText('المعهد نور الإيمان الحسنة السلفي و الحديث', ['name' => 'Amiri', 'size' => 18, 'bold' => true], ['alignment' => Jc::CENTER, 'spaceAfter' => 20]);
$textCell->addText('JL.Raya Leuwiliang-Karacak KM.03 No. 11 Kp.Geledug Ds.Barengkok Kec.Leuwiliang,Bogor 16640', ['size' => 9], ['alignment' => Jc::CENTER, 'spaceAfter' => 20]);

// Divider double line
$divTable = $section->addTable(['alignment' => Jc::CENTER]);
$divTable->addRow(Converter::cmToTwip(0.04));
$divCell = $divTable->addCell($contentWidthTwip, [
    'borderBottomStyle' => 'double',
    'borderBottomSize'  => 12,
    'borderBottomColor' => '000000',
]);
$divCell->addText('', [], ['spaceAfter' => 0, 'spaceBefore' => 0]);

// Title
$section->addText('كشف درجات امتحانات نهاية الدراسة', ['name' => 'Amiri', 'size' => 16, 'bold' => true], ['alignment' => Jc::CENTER, 'spaceBefore' => 50, 'spaceAfter' => 10]);
$section->addText('TRANSKRIP HASIL PENILAIAN IMTIHAN NIHAI', ['size' => 12, 'bold' => true], ['alignment' => Jc::CENTER, 'spaceBefore' => 0, 'spaceAfter' => 10]);
$section->addText('Program: Takhassus Tafsir & Hadits • Tahun Ajaran 2025/2026', ['size' => 10, 'italic' => true], ['alignment' => Jc::CENTER, 'spaceBefore' => 0, 'spaceAfter' => 50]);

// Biodata (11pt)
$bioTable = $section->addTable(['alignment' => Jc::CENTER]);
$biodata = [
    ['No. Syahadah', ':', 'SYH-2026-002', false],
    ['Nama Santri', ':', 'Siti Holipah', true],
    ['Nomor Induk (NIS)', ':', '2023002', false],
    ['Program Studi', ':', 'Takhassus Tafsir & Hadits', false],
];

foreach ($biodata as $row) {
    $bioTable->addRow(Converter::cmToTwip(0.38));
    $c1 = $bioTable->addCell(Converter::cmToTwip(4.2));
    $c1->addText($row[0], ['bold' => true, 'size' => 11], ['spaceAfter' => 0, 'spaceBefore' => 0]);
    $c2 = $bioTable->addCell(Converter::cmToTwip(0.4));
    $c2->addText($row[1], ['size' => 11], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);
    $c3 = $bioTable->addCell(Converter::cmToTwip(14.36));
    $c3->addText($row[2], ['bold' => $row[3], 'size' => $row[3] ? 11.5 : 11], ['spaceAfter' => 0, 'spaceBefore' => 0]);
}

$section->addText('', [], ['spaceBefore' => 30, 'spaceAfter' => 30]);

// Score table (4 columns: No, Mata Ujian Akhir, KKM, Nilai Angka)
// Col 1: 1.1cm, Col 2: 11.5cm, Col 3: 2.5cm, Col 4: 3.86cm (Total = 18.96cm)
$wNo = Converter::cmToTwip(1.1);
$wName = Converter::cmToTwip(11.5);
$wKkm = Converter::cmToTwip(2.5);
$wVal = Converter::cmToTwip(3.86);
$wSpan3 = Converter::cmToTwip(1.1 + 11.5 + 2.5); // 15.1cm

$cellBorder = ['borderSize' => 6, 'borderColor' => '000000'];
$tableStyle = [
    'alignment'          => Jc::CENTER,
    'borderTopSize'      => 6, 'borderTopColor' => '000000',
    'borderBottomSize'   => 6, 'borderBottomColor' => '000000',
    'borderLeftSize'     => 6, 'borderLeftColor' => '000000',
    'borderRightSize'    => 6, 'borderRightColor' => '000000',
    'borderInsideHSize'  => 6, 'borderInsideHColor' => '000000',
    'borderInsideVSize'  => 6, 'borderInsideVColor' => '000000',
    'cellMarginTop'      => Converter::cmToTwip(0.05),
    'cellMarginBottom'   => Converter::cmToTwip(0.05),
    'cellMarginLeft'     => Converter::cmToTwip(0.12),
    'cellMarginRight'    => Converter::cmToTwip(0.12),
];

$scoreTable = $section->addTable($tableStyle);

// Header
$scoreTable->addRow(Converter::cmToTwip(0.52), ['tblHeader' => true]);
$h1 = $scoreTable->addCell($wNo, array_merge($cellBorder, ['bgColor' => 'F2F4F7', 'vAlign' => VerticalJc::CENTER]));
$h1->addText('No', ['bold' => true, 'size' => 11], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);

$h2 = $scoreTable->addCell($wName, array_merge($cellBorder, ['bgColor' => 'F2F4F7', 'vAlign' => VerticalJc::CENTER]));
$h2->addText('Mata Ujian Akhir', ['bold' => true, 'size' => 11], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);

$h3 = $scoreTable->addCell($wKkm, array_merge($cellBorder, ['bgColor' => 'F2F4F7', 'vAlign' => VerticalJc::CENTER]));
$h3->addText('KKM', ['bold' => true, 'size' => 11], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);

$h4 = $scoreTable->addCell($wVal, array_merge($cellBorder, ['bgColor' => 'F2F4F7', 'vAlign' => VerticalJc::CENTER]));
$h4->addText('Nilai Angka', ['bold' => true, 'size' => 11], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);

// Sample Rows
for ($i = 1; $i <= 5; $i++) {
    $scoreTable->addRow(Converter::cmToTwip(0.42));
    $cNo = $scoreTable->addCell($wNo, array_merge($cellBorder, ['vAlign' => VerticalJc::CENTER]));
    $cNo->addText($i, ['size' => 11], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);

    $cName = $scoreTable->addCell($wName, array_merge($cellBorder, ['vAlign' => VerticalJc::CENTER]));
    $textRun = $cName->addTextRun(['spaceAfter' => 0, 'spaceBefore' => 0]);
    $textRun->addText("Mata Ujian $i ", ['bold' => true, 'size' => 11]);
    $textRun->addText("(المادة $i)", ['name' => 'Amiri', 'size' => 11, 'color' => '444444']);

    $cKkm = $scoreTable->addCell($wKkm, array_merge($cellBorder, ['vAlign' => VerticalJc::CENTER]));
    $cKkm->addText('60', ['size' => 11], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);

    $cVal = $scoreTable->addCell($wVal, array_merge($cellBorder, ['vAlign' => VerticalJc::CENTER]));
    $cVal->addText('85.0', ['bold' => true, 'size' => 11], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);
}

// Footers (3 rows)
// 1. Total Akumulasi Poin
$scoreTable->addRow(Converter::cmToTwip(0.45));
$f1 = $scoreTable->addCell($wSpan3, array_merge($cellBorder, ['gridSpan' => 3, 'vAlign' => VerticalJc::CENTER]));
$f1->addText('Total Akumulasi Poin', ['bold' => true, 'size' => 11], ['alignment' => Jc::RIGHT, 'spaceAfter' => 0, 'spaceBefore' => 0]);
$f2 = $scoreTable->addCell($wVal, array_merge($cellBorder, ['vAlign' => VerticalJc::CENTER]));
$f2->addText('425.00', ['bold' => true, 'size' => 11], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);

// 2. Nilai Rata-rata
$scoreTable->addRow(Converter::cmToTwip(0.45));
$r1 = $scoreTable->addCell($wSpan3, array_merge($cellBorder, ['gridSpan' => 3, 'vAlign' => VerticalJc::CENTER]));
$r1->addText('Nilai Rata-rata', ['bold' => true, 'size' => 11], ['alignment' => Jc::RIGHT, 'spaceAfter' => 0, 'spaceBefore' => 0]);
$r2 = $scoreTable->addCell($wVal, array_merge($cellBorder, ['vAlign' => VerticalJc::CENTER]));
$r2->addText('85.00', ['bold' => true, 'size' => 11], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);

// 3. Predikat Kelulusan Akhir
$scoreTable->addRow(Converter::cmToTwip(0.45));
$p1 = $scoreTable->addCell($wSpan3, array_merge($cellBorder, ['gridSpan' => 3, 'vAlign' => VerticalJc::CENTER]));
$p1->addText('Predikat Kelulusan Akhir', ['bold' => true, 'size' => 11], ['alignment' => Jc::RIGHT, 'spaceAfter' => 0, 'spaceBefore' => 0]);
$p2 = $scoreTable->addCell($wVal, array_merge($cellBorder, ['bgColor' => 'F9FAFB', 'vAlign' => VerticalJc::CENTER]));
$p2->addText('Mumtaz (Lulus)', ['bold' => true, 'size' => 11], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);

$section->addText('', [], ['spaceBefore' => 35, 'spaceAfter' => 35]);

// 3 Signatures (6.32cm each)
$wSig = Converter::cmToTwip(6.32);
$sigTable = $section->addTable(['alignment' => Jc::CENTER]);
$sigTable->addRow();

$s1 = $sigTable->addCell($wSig);
$s1->addText('Orang Tua / Wali Santri', ['bold' => true, 'size' => 11], ['alignment' => Jc::CENTER]);
$s1->addText('', [], ['spaceBefore' => 450, 'spaceAfter' => 0]);
$s1->addText('( ........................................ )', ['bold' => true, 'size' => 11], ['alignment' => Jc::CENTER]);

$s2 = $sigTable->addCell($wSig);
$s2->addText('Wali Kelas', ['bold' => true, 'size' => 11], ['alignment' => Jc::CENTER]);
$s2->addText('', [], ['spaceBefore' => 450, 'spaceAfter' => 0]);
$s2->addText('Ustadz Fulan, S.Pd.', ['bold' => true, 'size' => 11], ['alignment' => Jc::CENTER]);
$s2->addText('NIP: 198001012005011001', ['size' => 9.5], ['alignment' => Jc::CENTER]);

$s3 = $sigTable->addCell($wSig);
$s3->addText('Bogor, 24 Oktober 2026', ['size' => 11], ['alignment' => Jc::CENTER]);
$s3->addText('Pimpinan Pondok Pesantren', ['bold' => true, 'size' => 11], ['alignment' => Jc::CENTER]);
$s3->addText('', [], ['spaceBefore' => 450, 'spaceAfter' => 0]);
$s3->addText('KH. M. Syukron Katsir', ['bold' => true, 'underline' => 'single', 'size' => 11.5], ['alignment' => Jc::CENTER]);
$s3->addText('NIP: -', ['size' => 9.5], ['alignment' => Jc::CENTER]);

$out = __DIR__ . '/test_tuned_output.docx';
$writer = IOFactory::createWriter($phpWord, 'Word2007');
$writer->save($out);

echo "SUCCESS: Saved to $out (" . filesize($out) . " bytes)\n";
