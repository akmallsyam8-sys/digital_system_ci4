<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transkrip Nilai Ujian Akhir (Nihai) - <?= esc($peserta['nama']) ?></title>
    <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@700&display=swap" rel="stylesheet">
    <style>
        @page {
            size: 215mm 330mm; /* Standar Ukuran Kertas F4 / Folio Portrait */
            margin: 8mm 12mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            background-color: #f1f5f9;
            color: #000000;
            margin: 0;
            padding: 20px 0;
            line-height: 1.3;
        }
        .print-btn-bar {
            width: 215mm;
            margin: 0 auto 15px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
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
            text-align: left;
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
            margin-bottom: 8px;
        }
        .arabic-title {
            font-family: 'Amiri', serif;
            font-size: 19pt;
            font-weight: bold;
            line-height: 1.1;
            color: #000000;
            direction: rtl;
            margin-bottom: 1px;
        }
        .latin-title {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #000000;
        }
        .sub-title {
            font-size: 9pt;
            font-style: italic;
            color: #222222;
            margin-top: 1px;
        }

        /* TABEL BIODATA */
        .bio-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5pt;
            margin-bottom: 8px;
        }
        .bio-table td {
            padding: 2px 4px;
            vertical-align: top;
        }
        .bio-label {
            font-weight: 600;
            color: #000000;
        }
        .bio-sep {
            width: 12px;
            text-align: center;
        }
        .bio-val {
            color: #000000;
        }

        /* TABEL NILAI MATRIKS */
        .score-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
            line-height: 1.25;
            margin-bottom: 8px;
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
            padding: 4px;
        }
        .score-table td.center {
            text-align: center;
        }
        .score-table td.subject-name {
            text-align: left;
            padding-left: 6px;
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
            font-size: 9.5pt;
        }
        .signature-col {
            width: 32%;
            text-align: center;
            line-height: 1.3;
        }
        .sig-titimangsa {
            font-size: 9.5pt;
            margin-bottom: 2px;
            min-height: 16px;
        }
        .sig-role {
            font-size: 9.5pt;
            font-weight: bold;
            margin-bottom: 42px;
        }
        .sig-name {
            font-size: 10pt;
            font-weight: bold;
            text-decoration: underline;
        }
        .sig-nip {
            font-size: 8.5pt;
            margin-top: 1px;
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
// Helper Format Tanggal Indonesia
function tgl_indo_transkrip($tgl) {
    if (!$tgl || $tgl === '0000-00-00') return '';
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $timestamp = strtotime($tgl);
    $d = date('j', $timestamp);
    $m = (int)date('n', $timestamp);
    $y = date('Y', $timestamp);
    return $d . ' ' . ($bulan[$m] ?? '') . ' ' . $y;
}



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
$tgl_titimangsa = !empty($peserta['tgl_titimangsa']) ? tgl_indo_transkrip($peserta['tgl_titimangsa']) : tgl_indo_transkrip(date('Y-m-d'));

// Tahun Ajaran
helper('tahun');
$tahun_aktif = get_tahun_aktif();
$tahun_ajaran_text = !empty($tahun_aktif['nama_tahun']) ? $tahun_aktif['nama_tahun'] : (!empty($peserta['nama_tahun']) ? $peserta['nama_tahun'] : date('Y') . '/' . (date('Y') + 1));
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
        <a href="<?= base_url('admin/nihai/cetak_transkrip_arab/' . $peserta['id']) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
            <i class="bi bi-translate me-1"></i> Versi Arab (كشف الدرجات)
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

                <!-- JUDUL TRANSKRIP -->
                <div class="title-area">
                    <div class="arabic-title">كشف درجات امتحانات نهاية الدراسة</div>
                    <div class="latin-title">TRANSKRIP HASIL PENILAIAN IMTIHAN NIHAI</div>
                    <div class="sub-title fw-bold" style="font-size: 10pt; letter-spacing: 0.5px; margin-top: 3px;">
                        Nomor Syahadah: <?= esc($peserta['nomor_syahadah'] ?: '-') ?>
                    </div>
                </div>

                <?php
                $kota_asal = !empty($peserta['alamat']) ? $peserta['alamat'] : (!empty($peserta['tempat_lahir']) ? $peserta['tempat_lahir'] : '');
                $ttl_text = '-';
                if (!empty($kota_asal) && !empty($peserta['tanggal_lahir'])) {
                    $ttl_text = esc($kota_asal) . ', ' . tgl_indo_transkrip($peserta['tanggal_lahir']);
                } elseif (!empty($kota_asal)) {
                    $ttl_text = esc($kota_asal);
                } elseif (!empty($peserta['tanggal_lahir'])) {
                    $ttl_text = tgl_indo_transkrip($peserta['tanggal_lahir']);
                }
                ?>
                <!-- TABEL BIODATA SANTRI -->
                <table class="bio-table">
                    <tr>
                        <td class="bio-label" style="width: 22%;">Nama Santri</td>
                        <td class="bio-sep">:</td>
                        <td class="bio-val fw-bold" style="font-size: 10.5pt;"><?= esc($peserta['nama']) ?></td>
                    </tr>
                    <tr>
                        <td class="bio-label">Tempat, Tanggal Lahir</td>
                        <td class="bio-sep">:</td>
                        <td class="bio-val"><?= $ttl_text ?></td>
                    </tr>
                    <tr>
                        <td class="bio-label">Nomor Induk (NIS)</td>
                        <td class="bio-sep">:</td>
                        <td class="bio-val"><?= esc($peserta['nis'] ?: '-') ?></td>
                    </tr>
                    <tr>
                        <td class="bio-label">Program Studi</td>
                        <td class="bio-sep">:</td>
                        <td class="bio-val"><?= esc($peserta['nama_program']) ?></td>
                    </tr>
                </table>

                <!-- TABEL NILAI HASIL UJIAN -->
                <table class="score-table">
                    <thead>
                        <tr>
                            <th style="width: 42px;">No</th>
                            <th>Mata Ujian Akhir</th>
                            <th style="width: 100px;">KKM</th>
                            <th style="width: 120px;">Nilai Angka</th>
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
                                    <strong><?= esc($u['nama_ujian']) ?></strong>
                                    <?php if (!empty($u['nama_ujian_arab'])): ?>
                                        <span class="text-muted ms-1" dir="rtl" style="font-family: 'Amiri', serif; font-size: 11pt;">(<?= esc($u['nama_ujian_arab']) ?>)</span>
                                    <?php endif; ?>
                                </td>
                                <td class="center"><?= number_format((float)($u['kkm'] ?? 60), 0) ?></td>
                                <td class="center fw-bold" style="font-size: 10.5pt;">
                                    <?= number_format((float)$n, 1) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" style="text-align: right; padding-right: 14px;">Total Akumulasi Poin</td>
                            <td class="center fw-bold" style="font-size: 11pt;"><?= number_format($peserta['total_poin_akhir'], 2) ?></td>
                        </tr>
                        <tr>
                            <td colspan="3" style="text-align: right; padding-right: 14px;">Nilai Rata-rata</td>
                            <td class="center fw-bold" style="font-size: 11pt;"><?= number_format($peserta['rata_rata_akhir'], 2) ?></td>
                        </tr>
                        <tr style="font-size: 10pt;">
                            <td colspan="3" style="text-align: right; padding-right: 14px;">Predikat Kelulusan Akhir</td>
                            <td class="center fw-bold">
                                <?= esc($peserta['nama_predikat'] ?: '-') ?> 
                                (<?= esc($peserta['status_kelulusan']) ?>)
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- 3 BLOK TANDA TANGAN: WALI MURID, WALI KELAS, PIMPINAN PONDOK -->
            <div class="footer-signatures">
                <!-- 1. WALI MURID (KIRI) -->
                <div class="signature-col">
                    <div class="sig-titimangsa">&nbsp;</div>
                    <div class="sig-role">Orang Tua / Wali Santri</div>
                    <div class="sig-name">( ........................................ )</div>
                    <div class="sig-nip">&nbsp;</div>
                </div>

                <!-- 2. WALI KELAS (TENGAH) -->
                <div class="signature-col">
                    <div class="sig-titimangsa">&nbsp;</div>
                    <div class="sig-role">Wali Kelas</div>
                    <div class="sig-name">
                        <?= !empty($peserta['nama_wali_kelas']) ? esc($peserta['nama_wali_kelas']) : '( ........................................ )' ?>
                    </div>
                    <div class="sig-nip">
                        <?= !empty($peserta['nip_wali_kelas']) ? 'NIP: ' . esc($peserta['nip_wali_kelas']) : '&nbsp;' ?>
                    </div>
                </div>

                <!-- 3. PIMPINAN PONDOK (KANAN) -->
                <div class="signature-col">
                    <div class="sig-titimangsa">
                        <?= esc($tempat_titimangsa) ?>, <?= $tgl_titimangsa ?>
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
            </div>

        </div>
    </div>
</div>

</body>
</html>
