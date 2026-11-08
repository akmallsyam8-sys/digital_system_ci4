<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>كشف درجات امتحانات نهاية الدراسة - <?= esc($peserta['nama']) ?></title>
    <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Scheherazade+New:wght@400;700&display=swap" rel="stylesheet">
    <style>
        @page {
            size: 215mm 330mm; /* Standar Ukuran Kertas F4 / Folio Portrait */
            margin: 8mm 12mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Amiri', 'Scheherazade New', 'Times New Roman', serif;
            background-color: #f1f5f9;
            color: #000000;
            margin: 0;
            padding: 20px 0;
            line-height: 1.3;
            direction: rtl;
        }
        .print-btn-bar {
            width: 215mm;
            margin: 0 auto 15px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            direction: ltr;
        }
        .sheet-container {
            width: 215mm;
            min-height: 330mm;
            margin: 0 auto;
            background: #ffffff;
            box-sizing: border-box;
            padding: 6mm;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .outer-frame {
            border: 2.5px solid #000000;
            padding: 3px;
            box-sizing: border-box;
            min-height: 314mm;
        }
        .inner-frame {
            border: 1px solid #000000;
            padding: 4mm 12mm 6mm 12mm;
            box-sizing: border-box;
            min-height: 310mm;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        /* WATERMARK LOGO DI TENGAH LEMBAR */
        .watermark-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 125mm;
            opacity: 0.08;
            pointer-events: none;
            z-index: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .watermark-overlay img {
            width: 100%;
            height: auto;
            object-fit: contain;
        }
        .title-area, .content-body, .footer-signatures, .kop-table, .kop-png-container, .kop-divider-double, .bio-table, .score-table {
            position: relative;
            z-index: 1;
        }
        
        /* KOP SURAT */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 3px;
        }
        .kop-logo {
            width: 75px;
            vertical-align: middle;
            text-align: right;
        }
        .kop-logo img {
            width: 68px;
            height: auto;
        }
        .kop-text-area {
            text-align: center;
            vertical-align: middle;
        }
        .kop-kaligrafi {
            font-family: 'Amiri', serif;
            font-size: 24pt;
            font-weight: bold;
            color: #000000;
            line-height: 1.1;
            direction: rtl;
            margin-bottom: 4px;
        }
        .kop-alamat {
            font-family: 'Times New Roman', Times, serif;
            font-size: 9pt;
            color: #000000;
            letter-spacing: 0.2px;
            margin-top: 2px;
            direction: ltr;
        }
        .kop-divider-double {
            border-top: 2.5px solid #000000;
            border-bottom: 1px solid #000000;
            height: 3px;
            margin-top: 4px;
            margin-bottom: 10px;
        }
        .kop-png-container {
            width: 100%;
            margin-top: 0;
            margin-bottom: 4px;
            text-align: center;
        }
        .kop-png-img {
            width: 100%;
            max-height: 105px;
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }

        /* JUDUL DOKUMEN */
        .title-area {
            text-align: center;
            margin-bottom: 6px;
        }
        .bismillah-text {
            font-family: 'Amiri', serif;
            font-size: 13.5pt;
            margin-bottom: 2px;
            color: #000000;
        }
        .arabic-title {
            font-family: 'Amiri', serif;
            font-size: 19pt;
            font-weight: bold;
            line-height: 1.1;
            color: #000000;
            margin-bottom: 1px;
        }
        .latin-title {
            font-family: 'Times New Roman', Times, serif;
            font-size: 10.5pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #000000;
            direction: ltr;
        }
        .sub-title {
            font-family: 'Times New Roman', Times, serif;
            font-size: 8.5pt;
            color: #333333;
            margin-top: 1px;
            direction: ltr;
        }

        /* TABEL BIODATA */
        .bio-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
            margin-bottom: 6px;
        }
        .bio-table td {
            padding: 1.5px 4px;
            vertical-align: top;
        }
        .bio-label {
            font-weight: bold;
            color: #000000;
        }
        .bio-sep {
            width: 12px;
            text-align: center;
        }
        .bio-val {
            color: #000000;
        }
        .latin-sub {
            font-family: 'Times New Roman', Times, serif;
            font-size: 8pt;
            color: #444444;
            display: block;
            direction: ltr;
            text-align: right;
            font-weight: normal;
        }

        /* TABEL NILAI MATRIKS */
        .score-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9pt;
            line-height: 1.25;
            margin-bottom: 6px;
        }
        .score-table th, .score-table td {
            border: 1px solid #000000;
            padding: 2px 5px;
            vertical-align: middle;
        }
        .score-table th {
            background-color: #f8fafc;
            font-weight: bold;
            text-align: center;
            color: #000000;
            padding: 3px;
        }
        .score-table td.center {
            text-align: center;
            font-family: 'Times New Roman', Times, serif;
        }
        .score-table td.subject-name {
            text-align: right;
            padding-right: 6px;
        }
        .score-table tfoot tr {
            font-weight: bold;
            background-color: #f8fafc;
        }

        /* 3 BLOK TANDA TANGAN (WALI MURID, WALI KELAS, PIMPINAN) */
        .footer-signatures {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 8px;
            font-size: 10pt;
        }
        .signature-col {
            width: 32%;
            text-align: center;
            line-height: 1.3;
        }
        .sig-titimangsa {
            font-size: 10pt;
            margin-bottom: 2px;
            min-height: 16px;
        }
        .sig-role {
            font-size: 10pt;
            font-weight: bold;
            margin-bottom: 40px;
        }
        .sig-name {
            font-size: 11pt;
            font-weight: bold;
            text-decoration: underline;
        }
        .sig-nip {
            font-family: 'Times New Roman', Times, serif;
            font-size: 8.5pt;
            margin-top: 1px;
            direction: ltr;
            min-height: 14px;
        }

        @media print {
            body {
                background: none;
                padding: 0;
            }
            .print-btn-bar {
                display: none !important;
            }
            .sheet-container {
                box-shadow: none;
                margin: 0;
                padding: 0;
                width: 100%;
                min-height: 100%;
            }
            .outer-frame {
                min-height: 312mm;
            }
            .inner-frame {
                min-height: 308mm;
            }
            .score-table th {
                background-color: #f1f5f9 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .score-table tfoot tr {
                background-color: #f1f5f9 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

<?php
// Ambil Pengaturan Dokumen Terpusat (dengan fallback)
$kop_image         = $pengaturan['kop_image'] ?? null;
$has_kop_image     = !empty($kop_image) && file_exists(FCPATH . 'uploads/nihai/' . $kop_image);
$watermark_image   = $pengaturan['watermark_image'] ?? null;
$watermark_url     = (!empty($watermark_image) && file_exists(FCPATH . 'uploads/nihai/' . $watermark_image))
    ? base_url('uploads/nihai/' . $watermark_image)
    : base_url('assets/img/icon-192x192.png');

$satuan_pendidikan = !empty($pengaturan['satuan_pendidikan']) ? $pengaturan['satuan_pendidikan'] : (!empty($peserta['satuan_pendidikan']) ? $peserta['satuan_pendidikan'] : 'Pondok Pesantren Salaf Modern Nurul Iman Al Hasanah');
$jabatan_pimpinan  = !empty($pengaturan['jabatan_pimpinan']) ? $pengaturan['jabatan_pimpinan'] : (!empty($peserta['jabatan_pimpinan']) ? $peserta['jabatan_pimpinan'] : 'Pengasuh Pondok Pesantren');
$nama_pimpinan     = !empty($pengaturan['nama_pimpinan']) ? $pengaturan['nama_pimpinan'] : (!empty($peserta['nama_pimpinan']) ? $peserta['nama_pimpinan'] : 'Pimpinan Pondok Pesantren');
$nip_pimpinan      = !empty($pengaturan['nip_pimpinan']) ? $pengaturan['nip_pimpinan'] : ($peserta['nip_pimpinan'] ?? null);
$tempat_titimangsa = !empty($pengaturan['tempat_titimangsa']) ? $pengaturan['tempat_titimangsa'] : (!empty($peserta['tempat_titimangsa']) ? $peserta['tempat_titimangsa'] : 'Bogor');

// Titimangsa Tanggal
$tgl_titimangsa = !empty($peserta['tgl_titimangsa']) ? date('d-m-Y', strtotime($peserta['tgl_titimangsa'])) : date('d-m-Y');

// Tahun Ajaran
helper('tahun');
$tahun_aktif = get_tahun_aktif();
$tahun_ajaran_text = !empty($tahun_aktif['nama_tahun']) ? $tahun_aktif['nama_tahun'] : (!empty($peserta['nama_tahun']) ? $peserta['nama_tahun'] : date('Y') . '/' . (date('Y') + 1));

// Fallback mapping nama predikat arab jika belum ada
$predikat_arab = $peserta['nama_predikat_arab'] ?? '';
if (empty($predikat_arab) || $predikat_arab === '-') {
    $map_arab = [
        'mumtaz'        => 'ممتاز',
        'jayyid jiddan' => 'جيد جدا',
        'jayyid'        => 'جيد',
        'maqbul'        => 'مقبول',
        'rasib'         => 'راسب',
        'tidak lulus'   => 'راسب',
        'lulus'         => 'ناجح',
        'baik'          => 'جيد',
        'sangat baik'   => 'جيد جدا',
        'istimewa'      => 'ممتاز',
        'cukup'         => 'مقبول',
    ];
    $norm = strtolower(trim($peserta['nama_predikat'] ?? ''));
    $predikat_arab = $map_arab[$norm] ?? ($peserta['nama_predikat'] ?: 'ناجح');
}
?>

<!-- TOMBOL AKSI CETAK (HILANG SAAT PRINT) -->
<div class="print-btn-bar">
    <div>
        <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="window.close()">
            <i class="bi bi-x-circle me-1"></i> Tutup
        </button>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('admin/nihai/cetak_skl/' . $peserta['id']) ?>" class="btn btn-sm btn-outline-success rounded-pill px-3">
            <i class="bi bi-file-earmark-check me-1"></i> Buka SKL (Hal 1)
        </a>
        <a href="<?= base_url('admin/nihai/cetak_transkrip_id/' . $peserta['id']) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
            <i class="bi bi-translate me-1"></i> Versi Indonesia
        </a>
        <a href="<?= base_url('admin/nihai/export_transkrip_word/' . $peserta['id']) ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm" style="background-color: #2b579a; border-color: #2b579a;">
            <i class="bi bi-file-earmark-word-fill me-1"></i> Export Word (.docx)
        </a>
        <button onclick="window.print()" class="btn btn-sm btn-dark rounded-pill px-4 fw-semibold shadow-sm">
            <i class="bi bi-printer-fill me-1"></i> Cetak Dokumen (F4 / Folio)
        </button>
    </div>
</div>

<!-- CONTAINER LEMBAR DOKUMEN F4 -->
<div class="sheet-container">
    <div class="outer-frame">
        <div class="inner-frame">
            <!-- WATERMARK LOGO DI TENGAH LEMBAR -->
            <div class="watermark-overlay">
                <img src="<?= $watermark_url ?>" alt="Watermark Lembaga">
            </div>

            <div>
                <!-- KOP SURAT RESMI -->
                <?php if ($has_kop_image): ?>
                    <div class="kop-png-container">
                        <img src="<?= base_url('uploads/nihai/' . $kop_image) ?>" alt="Kop Surat Resmi" class="kop-png-img">
                    </div>
                <?php else: ?>
                    <table class="kop-table">
                        <tr>
                            <td class="kop-logo">
                                <img src="<?= base_url('assets/img/icon-192x192.png') ?>" alt="Logo Pesantren">
                            </td>
                            <td class="kop-text-area">
                                <div class="kop-kaligrafi">المعهد نور الإيمان الحسنة السلفي و الحديث</div>
                                <div class="kop-alamat"><?= esc($peserta['alamat_kop'] ?: 'JL.Raya Leuwiliang-Karacak KM.03 No. 11 Kp.Geledug Ds.Barengkok Kec.Leuwiliang,Bogor 16640') ?></div>
                            </td>
                        </tr>
                    </table>
                <?php endif; ?>
                <div class="kop-divider-double"></div>

                <!-- JUDUL TRANSKRIP ARAB -->
                <div class="title-area">
                    <div class="bismillah-text">بِسْمِ اللهِ الرَّحْمٰنِ الرَّحِيْمِ</div>
                    <div class="arabic-title">كشف درجات امتحانات نهاية الدراسة</div>
                    <div class="latin-title">TRANSKRIP NILAI UJIAN AKHIR (IMTIHAN NIHAI)</div>
                    <div class="sub-title fw-bold" style="font-size: 10pt; letter-spacing: 0.5px; margin-top: 3px;">
                        رقم الشهادة (No. Syahadah): <span style="font-family: 'Times New Roman', serif;"><?= esc($peserta['nomor_syahadah'] ?: '-') ?></span>
                    </div>
                </div>

                <?php
                $kota_asal = !empty($peserta['alamat']) ? $peserta['alamat'] : (!empty($peserta['tempat_lahir']) ? $peserta['tempat_lahir'] : '');
                $ttl_text = '-';
                if (!empty($kota_asal) && !empty($peserta['tanggal_lahir'])) {
                    $ttl_text = esc($kota_asal) . ', ' . date('d-m-Y', strtotime($peserta['tanggal_lahir']));
                } elseif (!empty($kota_asal)) {
                    $ttl_text = esc($kota_asal);
                } elseif (!empty($peserta['tanggal_lahir'])) {
                    $ttl_text = date('d-m-Y', strtotime($peserta['tanggal_lahir']));
                }
                ?>
                <!-- TABEL BIODATA SANTRI (RTL) -->
                <table class="bio-table">
                    <tr>
                        <td class="bio-label" style="width: 25%;">
                            الاسم الكامل
                            <span class="latin-sub">Nama Lengkap</span>
                        </td>
                        <td class="bio-sep">:</td>
                        <td class="bio-val fw-bold" style="font-size: 11.5pt;"><?= esc($peserta['nama']) ?></td>
                    </tr>
                    <tr>
                        <td class="bio-label">
                            مكان وتاريخ الميلاد
                            <span class="latin-sub">Tempat, Tanggal Lahir</span>
                        </td>
                        <td class="bio-sep">:</td>
                        <td class="bio-val" style="font-family: 'Times New Roman', serif;"><?= $ttl_text ?></td>
                    </tr>
                    <tr>
                        <td class="bio-label">
                            رقم القيد (NIS)
                            <span class="latin-sub">Nomor Induk</span>
                        </td>
                        <td class="bio-sep">:</td>
                        <td class="bio-val" style="font-family: 'Times New Roman', serif;"><?= esc($peserta['nis'] ?: '-') ?></td>
                    </tr>
                    <tr>
                        <td class="bio-label">
                            البرنامج الدراسي
                            <span class="latin-sub">Program Studi</span>
                        </td>
                        <td class="bio-sep">:</td>
                        <td class="bio-val"><?= esc($peserta['nama_program_arab'] ?: $peserta['nama_program']) ?></td>
                    </tr>
                </table>

                <!-- TABEL NILAI HASIL UJIAN (RTL) -->
                <table class="score-table">
                    <thead>
                        <tr>
                            <th style="width: 45px;">
                                الرقم
                                <div style="font-family: 'Times New Roman', serif; font-size: 8pt; font-weight: normal; direction: ltr;">No</div>
                            </th>
                            <th>
                                المواد الدراسية الممتحنة
                                <div style="font-family: 'Times New Roman', serif; font-size: 8pt; font-weight: normal; direction: ltr;">Mata Ujian Akhir</div>
                            </th>
                            <th style="width: 100px;">
                                حد الأدنى
                                <div style="font-family: 'Times New Roman', serif; font-size: 8pt; font-weight: normal; direction: ltr;">KKM</div>
                            </th>
                            <th style="width: 130px;">
                                الدرجة بالأرقام
                                <div style="font-family: 'Times New Roman', serif; font-size: 8pt; font-weight: normal; direction: ltr;">Nilai Angka</div>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $no = 1;
                            $sum_score = 0;
                        ?>
                        <?php foreach ($ujian_list as $u): ?>
                            <?php 
                                $n = $nilai_map[$u['id']] ?? 0.00;
                                $sum_score += (float)$n;
                            ?>
                            <tr>
                                <td class="center"><?= $no++ ?></td>
                                <td class="subject-name">
                                    <strong style="font-size: 11.5pt;"><?= esc($u['nama_ujian_arab'] ?: $u['nama_ujian']) ?></strong>
                                    <?php if (!empty($u['nama_ujian_arab'])): ?>
                                        <span class="latin-sub ms-1 d-inline">(<?= esc($u['nama_ujian']) ?>)</span>
                                    <?php endif; ?>
                                </td>
                                <td class="center"><?= number_format((float)($u['kkm'] ?? 60), 0) ?></td>
                                <td class="center fw-bold" style="font-size: 11pt;">
                                    <?= number_format((float)$n, 1) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" style="text-align: left; padding-left: 12px;">
                                مجموع الدرجات <span style="font-family: 'Times New Roman', serif; font-size: 8.5pt; font-weight: normal;">(Total Akumulasi Poin)</span>
                            </td>
                            <td class="center fw-bold" style="font-size: 11pt;"><?= number_format($peserta['total_poin_akhir'], 2) ?></td>
                        </tr>
                        <tr>
                            <td colspan="3" style="text-align: left; padding-left: 12px;">
                                المعدل العام <span style="font-family: 'Times New Roman', serif; font-size: 8.5pt; font-weight: normal;">(Nilai Rata-rata)</span>
                            </td>
                            <td class="center fw-bold" style="font-size: 11pt;"><?= number_format($peserta['rata_rata_akhir'], 2) ?></td>
                        </tr>
                        <tr style="font-size: 11pt;">
                            <td colspan="3" style="text-align: left; padding-left: 12px;">
                                التقدير العام والنتيجة <span style="font-family: 'Times New Roman', serif; font-size: 8.5pt; font-weight: normal;">(Predikat Kelulusan Akhir)</span>
                            </td>
                            <td class="center fw-bold">
                                <?= esc($predikat_arab) ?> 
                                <span style="font-family: 'Times New Roman', serif; font-weight: normal; font-size: 9.5pt;">(<?= esc($peserta['status_kelulusan']) ?>)</span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- 3 BLOK TANDA TANGAN: PIMPINAN (KANAN), WALI KELAS (TENGAH), WALI SANTRI (KIRI) -->
            <div class="footer-signatures">
                <!-- 1. PIMPINAN PONDOK (KANAN DALAM RTL) -->
                <div class="signature-col">
                    <div class="sig-titimangsa">
                        تحريراً في: <?= esc($tempat_titimangsa) ?>، بتاريخ: <span style="font-family: 'Times New Roman', serif;"><?= $tgl_titimangsa ?></span>
                    </div>
                    <div class="sig-role">
                        <?= esc($jabatan_pimpinan) ?>
                    </div>
                    <div class="sig-name">
                        <?= esc($nama_pimpinan) ?>
                    </div>
                    <?php if (!empty($nip_pimpinan)): ?>
                        <div class="sig-nip">NIP: <?= esc($nip_pimpinan) ?></div>
                    <?php else: ?>
                        <div class="sig-nip">&nbsp;</div>
                    <?php endif; ?>
                </div>

                <!-- 2. WALI KELAS (TENGAH) -->
                <div class="signature-col">
                    <div class="sig-titimangsa">&nbsp;</div>
                    <div class="sig-role">
                        ولي الفصل
                        <span class="latin-sub" style="text-align: center;">Wali Kelas</span>
                    </div>
                    <div class="sig-name">
                        <?= !empty($peserta['nama_wali_kelas']) ? esc($peserta['nama_wali_kelas']) : '( ........................................ )' ?>
                    </div>
                    <div class="sig-nip">
                        <?= !empty($peserta['nip_wali_kelas']) ? 'NIP: ' . esc($peserta['nip_wali_kelas']) : '&nbsp;' ?>
                    </div>
                </div>

                <!-- 3. WALI SANTRI (KIRI DALAM RTL) -->
                <div class="signature-col">
                    <div class="sig-titimangsa">&nbsp;</div>
                    <div class="sig-role">
                        ولي أمر الطالب
                        <span class="latin-sub" style="text-align: center;">Orang Tua / Wali Santri</span>
                    </div>
                    <div class="sig-name" style="font-family: 'Times New Roman', serif;">( ........................................ )</div>
                    <div class="sig-nip">&nbsp;</div>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
