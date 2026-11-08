<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Keterangan Kelulusan (SKL) - <?= esc($peserta['nama']) ?></title>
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
            line-height: 1.35;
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
            padding: 4mm 12mm 8mm 12mm;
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
        .title-area, .content-body, .footer-signatures, .kop-table, .kop-png-container, .kop-divider-double {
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
            margin-bottom: 12px;
        }
        .kop-png-container {
            width: 100%;
            margin-top: 0;
            margin-bottom: 4px;
            text-align: center;
        }
        .kop-png-img {
            width: 100%;
            max-height: 125px;
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }

        /* JUDUL DOKUMEN */
        .title-area {
            text-align: center;
            margin-bottom: 12px;
        }
        .arabic-title {
            font-family: 'Amiri', serif;
            font-size: 19pt;
            font-weight: bold;
            direction: rtl;
            margin-bottom: 1px;
        }
        .latin-title {
            font-size: 12.5pt;
            font-weight: bold;
            margin-bottom: 1px;
        }
        .academic-year {
            font-size: 11pt;
            font-weight: bold;
        }

        /* PARAGRAF & BIODATA */
        .content-body {
            font-size: 11pt;
            color: #000000;
        }
        .text-justify {
            text-align: justify;
            text-justify: inter-word;
            margin-bottom: 10px;
        }
        .bio-table {
            width: 100%;
            margin: 8px 0 14px 0;
            font-size: 11pt;
            border-collapse: collapse;
        }
        .bio-table td {
            padding: 3px 0;
            vertical-align: top;
        }
        .bio-label {
            width: 160px;
            font-weight: 500;
        }
        .bio-sep {
            width: 16px;
            text-align: center;
        }
        .bio-val {
            font-weight: normal;
        }

        /* KOTAK PREDIKAT BESAR TENGAH */
        .box-predikat-wrapper {
            text-align: center;
            margin: 10px 0 14px 0;
        }
        .box-predikat {
            display: inline-block;
            border: 2px solid #000000;
            padding: 8px 36px;
            font-size: 15pt;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
            min-width: 200px;
            background: #ffffff;
        }
        .box-predikat .box-predikat-arab {
            text-transform: none;
            letter-spacing: normal;
            font-weight: normal;
            white-space: nowrap;
            margin-left: 6px;
        }
        .box-predikat .font-arab {
            font-family: 'Amiri', 'Traditional Arabic', serif;
            font-size: 1.15em;
            font-weight: bold;
        }

        /* BAGIAN BAWAH (FOTO & TANDA TANGAN) */
        .footer-signatures {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 15px;
            padding: 0 10px;
        }
        .photo-box {
            width: 30mm;
            height: 40mm;
            border: 1.5px solid #000000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10pt;
            color: #444;
            text-align: center;
            line-height: 1.3;
        }
        .signature-box {
            text-align: center;
            width: 250px;
            font-size: 11pt;
        }
        .signature-date {
            margin-bottom: 4px;
        }
        .signature-title {
            margin-bottom: 55px;
        }
        .signature-name {
            font-weight: bold;
            text-decoration: underline;
        }
        .signature-nip {
            font-size: 10pt;
            margin-top: 2px;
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
        }
    </style>
</head>
<body>

<?php
// Helper Format Tanggal Indonesia
function tgl_indo_skl($tgl) {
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

// Format Tempat Tanggal Lahir (Mendukung alamat kota santri)
$kota_asal = !empty($peserta['alamat']) ? $peserta['alamat'] : (!empty($peserta['tempat_lahir']) ? $peserta['tempat_lahir'] : '');
$ttl_text = '-';
if (!empty($kota_asal) && !empty($peserta['tanggal_lahir'])) {
    $ttl_text = esc($kota_asal) . ', ' . tgl_indo_skl($peserta['tanggal_lahir']);
} elseif (!empty($kota_asal)) {
    $ttl_text = esc($kota_asal);
} elseif (!empty($peserta['tanggal_lahir'])) {
    $ttl_text = tgl_indo_skl($peserta['tanggal_lahir']);
}

// Pengaturan Dokumen Global Terpusat
$kop_image           = $pengaturan['kop_image'] ?? null;
$has_kop_image       = !empty($kop_image) && file_exists(FCPATH . 'uploads/nihai/' . $kop_image);
$watermark_image     = $pengaturan['watermark_image'] ?? null;
$watermark_url       = (!empty($watermark_image) && file_exists(FCPATH . 'uploads/nihai/' . $watermark_image))
    ? base_url('uploads/nihai/' . $watermark_image)
    : base_url('assets/img/icon-192x192.png');
$satuan_pendidikan   = !empty($pengaturan['satuan_pendidikan']) ? $pengaturan['satuan_pendidikan'] : (!empty($peserta['satuan_pendidikan']) ? $peserta['satuan_pendidikan'] : 'Pondok Pesantren Salaf Modern Nurul Iman Al Hasanah');
$jabatan_pimpinan    = !empty($pengaturan['jabatan_pimpinan']) ? $pengaturan['jabatan_pimpinan'] : (!empty($peserta['jabatan_pimpinan']) ? $peserta['jabatan_pimpinan'] : 'Pengasuh Pondok Pesantren');
$nama_pimpinan       = !empty($pengaturan['nama_pimpinan']) ? $pengaturan['nama_pimpinan'] : (!empty($peserta['nama_pimpinan']) ? $peserta['nama_pimpinan'] : 'Pimpinan Pondok Pesantren');
$nip_pimpinan        = !empty($pengaturan['nip_pimpinan']) ? $pengaturan['nip_pimpinan'] : ($peserta['nip_pimpinan'] ?? null);
$tempat_titimangsa   = !empty($pengaturan['tempat_titimangsa']) ? $pengaturan['tempat_titimangsa'] : (!empty($peserta['tempat_titimangsa']) ? $peserta['tempat_titimangsa'] : 'Bogor');
$teks_pembuka        = !empty($pengaturan['teks_pembuka_skl']) ? $pengaturan['teks_pembuka_skl'] : ($peserta['teks_pembuka_skl'] ?? null);
$teks_penutup        = !empty($pengaturan['teks_penutup_skl']) ? $pengaturan['teks_penutup_skl'] : ($peserta['teks_penutup_skl'] ?? null);

// Tahun Ajaran Aktif (Selalu ambil nama tahun aktif atau fallback ke data peserta)
helper('tahun');
$tahun_aktif = get_tahun_aktif();
$tahun_ajaran_text = !empty($tahun_aktif['nama_tahun']) ? $tahun_aktif['nama_tahun'] : (!empty($peserta['nama_tahun']) ? $peserta['nama_tahun'] : date('Y') . '/' . (date('Y') + 1));

// Rentang Tanggal Ujian Dinamis (dari Pengaturan Dokumen atau Periode Peserta)
$tgl_mulai_ujian   = !empty($pengaturan['tgl_mulai_ujian']) ? $pengaturan['tgl_mulai_ujian'] : (!empty($peserta['tgl_mulai']) ? $peserta['tgl_mulai'] : null);
$tgl_selesai_ujian = !empty($pengaturan['tgl_selesai_ujian']) ? $pengaturan['tgl_selesai_ujian'] : (!empty($peserta['tgl_selesai']) ? $peserta['tgl_selesai'] : null);

if (!empty($tgl_mulai_ujian) && !empty($tgl_selesai_ujian)) {
    $rentang_ujian = 'dari tanggal ' . tgl_indo_skl($tgl_mulai_ujian) . ' s.d. ' . tgl_indo_skl($tgl_selesai_ujian);
} else {
    $rentang_ujian = 'tahun ajaran ' . esc($tahun_ajaran_text);
}

// Titimangsa Tanggal
$tgl_titimangsa = !empty($peserta['tgl_titimangsa']) ? tgl_indo_skl($peserta['tgl_titimangsa']) : tgl_indo_skl(date('Y-m-d'));

// Predikat Global & Arab
$predikat_global = 'BAIK';
$predikat_arab   = '';
if (!empty($peserta['nama_predikat']) && $peserta['nama_predikat'] !== '-') {
    $predikat_global = $peserta['nama_predikat'];
    $predikat_arab   = !empty($peserta['nama_predikat_arab']) && $peserta['nama_predikat_arab'] !== '-' ? $peserta['nama_predikat_arab'] : '';
} elseif ($peserta['status_kelulusan'] === 'Tidak Lulus') {
    $predikat_global = 'Rasib';
    $predikat_arab   = 'راسب';
}

// Fallback mapping nama arab jika di database belum ada
if (empty($predikat_arab)) {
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
    $norm = strtolower(trim($predikat_global));
    if (isset($map_arab[$norm])) {
        $predikat_arab = $map_arab[$norm];
    }
}
?>

<!-- TOMBOL AKSI CETAK (HILANG SAAT PRINT) -->
<div class="print-btn-bar">
    <div>
        <a href="javascript:history.back()" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('admin/nihai/export_skl_word/' . $peserta['id']) ?>" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold shadow-sm">
            <i class="bi bi-file-earmark-word-fill me-1"></i> Export Word (.docx)
        </a>
        <a href="<?= base_url('admin/nihai/cetak_transkrip_id/' . $peserta['id']) ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3">
            <i class="bi bi-file-earmark-text me-1"></i> Buka Transkrip Nilai (Hal 2)
        </a>
        <button onclick="window.print()" class="btn btn-sm btn-primary rounded-pill px-4 fw-semibold shadow-sm">
            <i class="bi bi-printer-fill me-1"></i> Cetak / Simpan PDF (F4 / Folio)
        </button>
    </div>
</div>

<!-- CONTAINER DOKUMEN F4 -->
<div class="sheet-container">
    <div class="outer-frame">
        <div class="inner-frame">
            <!-- WATERMARK LOGO DI TENGAH LEMBAR -->
            <div class="watermark-overlay">
                <img src="<?= $watermark_url ?>" alt="Watermark Lembaga">
            </div>

            <div>
                <!-- KOP SURAT RESMI (GAMBAR PNG ATAU DEFAULT) -->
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
                <!-- DUA GARIS HORIZONTAL SETELAH KOP (TEBAL & TIPIS) -->
                <div class="kop-divider-double"></div>

                <!-- JUDUL SURAT -->
                <div class="title-area">
                    <div class="arabic-title">شهادة نتائج الامتحان النهائي</div>
                    <div class="latin-title">(Surat Keterangan Nilai Ujian Akhir)</div>
                    <div class="academic-year">Tahun Ajaran <?= esc($tahun_ajaran_text) ?></div>
                </div>

                <!-- ISI BODY SURAT -->
                <div class="content-body">
                    <p class="text-justify">
                        <?php if (!empty($teks_pembuka)): ?>
                            <?= nl2br(esc($teks_pembuka)) ?>
                        <?php else: ?>
                            Yang bertanda tangan di bawah ini, Kepala Pengasuh / Pimpinan <?= esc($satuan_pendidikan) ?> Leuwiliang, Bogor, Jawa Barat, dengan ini menerangkan bahwa santri yang tersebut di bawah ini:
                        <?php endif; ?>
                    </p>

                    <!-- TABEL BIODATA SANTRI -->
                    <table class="bio-table">
                        <tr>
                            <td class="bio-label">Nama Santri</td>
                            <td class="bio-sep">:</td>
                            <td class="bio-val fw-bold"><?= esc($peserta['nama']) ?></td>
                        </tr>
                        <tr>
                            <td class="bio-label">NIS</td>
                            <td class="bio-sep">:</td>
                            <td class="bio-val"><?= esc($peserta['nis'] ?: '-') ?></td>
                        </tr>
                        <?php if (!empty($kota_asal) || !empty($peserta['tanggal_lahir'])): ?>
                        <tr>
                            <td class="bio-label">Tempat, Tanggal Lahir</td>
                            <td class="bio-sep">:</td>
                            <td class="bio-val"><?= $ttl_text ?></td>
                        </tr>
                        <?php endif; ?>
                        <tr>
                            <td class="bio-label">Kelas</td>
                            <td class="bio-sep">:</td>
                            <td class="bio-val"><?= esc($peserta['nama_kelas']) ?></td>
                        </tr>
                        <tr>
                            <td class="bio-label">Program</td>
                            <td class="bio-sep">:</td>
                            <td class="bio-val"><?= esc($peserta['nama_program']) ?></td>
                        </tr>
                        <tr>
                            <td class="bio-label">Satuan Pendidikan</td>
                            <td class="bio-sep">:</td>
                            <td class="bio-val"><?= esc($satuan_pendidikan) ?></td>
                        </tr>
                    </table>

                    <!-- PERNYATAAN SELESAI UJIAN -->
                    <p class="text-justify">
                        Adalah benar telah mengikuti dan <strong>SELESAI</strong> menempuh seluruh rangkaian Ujian Akhir Pondok (<em>Imtihan Niha'i</em>) baik lisan (<em>syafahi</em>) maupun tulis (<em>tahriri</em>) tahun ajaran <?= esc($tahun_ajaran_text) ?> yang diselenggarakan <?= $rentang_ujian ?> dengan predikat
                    </p>

                    <!-- KOTAK PREDIKAT BESAR TENGAH (MURNI TANPA TULISAN LABEL) -->
                    <div class="box-predikat-wrapper">
                        <div class="box-predikat">
                            <?= strtoupper(esc($predikat_global)) ?><?php if (!empty($predikat_arab)): ?> <span class="box-predikat-arab">(<bdi class="font-arab" dir="rtl"><?= esc($predikat_arab) ?></bdi>)</span><?php endif; ?>
                        </div>
                    </div>

                    <!-- PARAGRAF PENUTUP -->
                    <p class="text-justify" style="margin-top: 14px;">
                        <?php if (!empty($teks_penutup)): ?>
                            <?= nl2br(esc($teks_penutup)) ?>
                        <?php else: ?>
                            Surat keterangan ini dilampiri dengan rekapitulasi nilai hasil ujian (Rapor Akhir) yang tercantum pada halaman sebalik surat ini. Demikian Surat Keterangan Nilai Ujian Akhir ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.
                        <?php endif; ?>
                    </p>
                </div>
            </div>

            <!-- BAGIAN BAWAH: FOTO 3X4 & TANDA TANGAN -->
            <div class="footer-signatures">
                <div class="photo-box">
                    Foto<br>3x4
                </div>
                <div class="signature-box">
                    <div class="signature-date"><?= esc($tempat_titimangsa) ?>, <?= $tgl_titimangsa ?></div>
                    <div class="signature-title"><?= esc($jabatan_pimpinan) ?></div>
                    <div class="signature-name"><?= esc($nama_pimpinan) ?></div>
                    <?php if (!empty($nip_pimpinan)): ?>
                        <div class="signature-nip">NIP. <?= esc($nip_pimpinan) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
