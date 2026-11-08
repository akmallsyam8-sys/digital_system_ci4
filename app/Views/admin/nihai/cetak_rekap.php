<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapitulasi Hasil Imtihan Nihai - <?= esc($periode['nama_periode']) ?></title>
    <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            color: #111827;
            margin: 0;
            padding: 20px 0;
            font-size: 11pt;
        }
        .print-btn-bar {
            width: 280mm;
            margin: 0 auto 15px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .sheet-container {
            width: 297mm;
            min-height: 210mm;
            margin: 0 auto;
            background: #ffffff;
            padding: 15mm 15mm 15mm 15mm;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            box-sizing: border-box;
            border-radius: 4px;
        }
        .header-title {
            text-align: center;
            border-bottom: 2px solid #1a365d;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header-title h2 {
            font-size: 1.35rem;
            font-weight: 700;
            margin: 0 0 4px 0;
            color: #1a365d;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .header-title h4 {
            font-size: 1rem;
            font-weight: 600;
            margin: 0 0 3px 0;
            color: #374151;
        }
        .header-title .meta-info {
            font-size: 0.85rem;
            color: #6b7280;
        }
        .matrix-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 8.5pt;
        }
        .matrix-table th, .matrix-table td {
            border: 1px solid #4b5563;
            padding: 4px 6px;
            vertical-align: middle;
        }
        .matrix-table th {
            background-color: #f1f5f9;
            color: #0f172a;
            font-weight: 700;
            text-align: center;
        }
        .signature-box {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-top: 25px;
            font-size: 9.5pt;
            page-break-inside: avoid;
        }
        .signature-col {
            text-align: center;
            min-width: 220px;
        }
        .stat-badge-lulus {
            color: #15803d;
            font-weight: 700;
        }
        .stat-badge-tidak {
            color: #b91c1c;
            font-weight: 700;
        }
        .stat-badge-belum {
            color: #b45309;
            font-weight: 600;
        }

        @media print {
            body {
                background: none;
                padding: 0;
                margin: 0;
            }
            .print-btn-bar {
                display: none !important;
            }
            .sheet-container {
                width: 100%;
                margin: 0;
                padding: 0;
                box-shadow: none;
                border: none;
            }
            @page {
                size: landscape;
                margin: 10mm 10mm 10mm 10mm;
            }
        }
    </style>
</head>
<body>

    <!-- TOOLBAR BUTTONS (HIDDEN ON PRINT) -->
    <div class="print-btn-bar">
        <a href="<?= base_url('admin/nihai/rekap/' . $periode['id']) ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard Rekap
        </a>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/nihai/export_excel/' . $periode['id']) ?>" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm fw-semibold">
                <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel
            </a>
            <button class="btn btn-sm btn-primary rounded-pill px-4 shadow-sm fw-semibold" onclick="window.print()">
                <i class="bi bi-printer-fill me-1"></i> Cetak Dokumen / Simpan PDF
            </button>
        </div>
    </div>

    <!-- MAIN SHEET -->
    <div class="sheet-container">
        <!-- HEADER KOP -->
        <div class="header-title">
            <h2>Lembar Rekapitulasi Hasil Imtihan Nihai (Ujian Kelulusan)</h2>
            <h4><?= esc($periode['nama_program']) ?> &bull; <?= esc($periode['nama_periode']) ?></h4>
            <div class="meta-info">
                Tahun Ajaran: <strong><?= esc($periode['nama_tahun']) ?> (<?= esc($periode['semester']) ?>)</strong> &bull;
                Standar Kelulusan Minimal: <strong><?= number_format((float)$periode['min_total_poin_lulus'], 2) ?> Poin</strong> &bull;
                Dicetak: <?= date('d/m/Y H:i') ?> WIB
            </div>
        </div>

        <!-- MATRIX TABLE -->
        <table class="matrix-table">
            <thead>
                <tr>
                    <th rowspan="2" style="width: 25px;">No</th>
                    <th rowspan="2" style="min-width: 80px;">No. Syahadah</th>
                    <th rowspan="2" style="min-width: 65px;">NIS</th>
                    <th rowspan="2" style="min-width: 140px; text-align: left; padding-left: 8px;">Nama Lengkap Santri</th>
                    <th rowspan="2" style="width: 30px;">L/P</th>
                    <th rowspan="2" style="min-width: 55px;">Kelas</th>
                    <th colspan="<?= max(1, count($ujian_list)) ?>">Daftar Nilai Mata Ujian Nihai</th>
                    <th rowspan="2" style="min-width: 65px;">Total Poin</th>
                    <th rowspan="2" style="min-width: 50px;">Rata-rata</th>
                    <th rowspan="2" style="min-width: 75px;">Predikat</th>
                    <th rowspan="2" style="min-width: 70px;">Status</th>
                </tr>
                <tr>
                    <?php if (empty($ujian_list)): ?>
                        <th>Belum Ada Ujian</th>
                    <?php else: ?>
                        <?php foreach ($ujian_list as $u): ?>
                            <th style="font-size: 7.5pt; max-width: 70px; word-break: break-word;">
                                <?= esc($u['nama_ujian']) ?>
                            </th>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($peserta)): ?>
                    <tr>
                        <td colspan="<?= 10 + max(1, count($ujian_list)) ?>" class="text-center py-4 text-muted">
                            Belum ada santri yang terdaftar di periode ini.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php 
                        $totalLulus = 0;
                        $totalTidakLulus = 0;
                        $totalBelum = 0;
                    ?>
                    <?php foreach ($peserta as $idx => $p): ?>
                        <?php
                            if ($p['status_kelulusan'] === 'Lulus') $totalLulus++;
                            elseif ($p['status_kelulusan'] === 'Tidak Lulus') $totalTidakLulus++;
                            else $totalBelum++;
                        ?>
                        <tr>
                            <td class="text-center"><?= $idx + 1 ?></td>
                            <td class="text-center font-monospace" style="font-size: 8pt;"><?= esc($p['nomor_syahadah'] ?: '-') ?></td>
                            <td class="text-center font-monospace" style="font-size: 8pt;"><?= esc($p['nis']) ?></td>
                            <td style="font-weight: 600; padding-left: 8px;"><?= esc($p['nama']) ?></td>
                            <td class="text-center"><?= esc($p['jenis_kelamin'] ?: '-') ?></td>
                            <td class="text-center"><?= esc($p['nama_kelas'] ?: '-') ?></td>

                            <!-- Nilai Ujian -->
                            <?php foreach ($ujian_list as $u): ?>
                                <?php $nVal = $nilai_map[$p['id']][$u['id']] ?? null; ?>
                                <td class="text-center" style="<?= $nVal !== null && (float)$nVal < (float)$u['kkm'] ? 'color: #b91c1c; font-weight: bold;' : '' ?>">
                                    <?= $nVal !== null ? number_format((float)$nVal, 1) : '-' ?>
                                </td>
                            <?php endforeach; ?>

                            <!-- Summary -->
                            <td class="text-center" style="font-weight: 700;"><?= number_format($p['total_poin_akhir'], 2) ?></td>
                            <td class="text-center"><?= number_format($p['rata_rata_akhir'], 2) ?></td>
                            <td class="text-center" style="font-weight: 600; font-size: 8pt;"><?= esc($p['nama_predikat']) ?></td>
                            <td class="text-center">
                                <?php if ($p['status_kelulusan'] === 'Lulus'): ?>
                                    <span class="stat-badge-lulus">LULUS</span>
                                <?php elseif ($p['status_kelulusan'] === 'Tidak Lulus'): ?>
                                    <span class="stat-badge-tidak">TIDAK LULUS</span>
                                <?php else: ?>
                                    <span class="stat-badge-belum">PROSES</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- STATISTIK DAN TANDA TANGAN -->
        <div class="signature-box">
            <!-- REKAP KELULUSAN KIRI -->
            <div style="font-size: 8.5pt;">
                <div style="font-weight: 700; text-decoration: underline; margin-bottom: 4px;">STATISTIK KELULUSAN:</div>
                <table style="border: none;">
                    <tr><td style="padding: 2px 6px;">Total Peserta</td><td style="padding: 2px 6px;">: <strong><?= count($peserta) ?></strong> Santri</td></tr>
                    <tr><td style="padding: 2px 6px; color: #15803d;">Dinyatakan Lulus</td><td style="padding: 2px 6px; color: #15803d;">: <strong><?= $totalLulus ?? 0 ?></strong> Santri</td></tr>
                    <tr><td style="padding: 2px 6px; color: #b91c1c;">Tidak Lulus</td><td style="padding: 2px 6px; color: #b91c1c;">: <strong><?= $totalTidakLulus ?? 0 ?></strong> Santri</td></tr>
                    <tr><td style="padding: 2px 6px; color: #b45309;">Belum Lengkap</td><td style="padding: 2px 6px; color: #b45309;">: <strong><?= $totalBelum ?? 0 ?></strong> Santri</td></tr>
                </table>
            </div>

            <!-- TANDA TANGAN KANAN -->
            <div class="signature-col">
                <div><?= esc($periode['tempat_titimangsa'] ?: 'Pekalongan') ?>, <?= esc($periode['tgl_titimangsa'] ?: date('d F Y')) ?></div>
                <div style="font-weight: 600; margin-top: 3px;">Mengetahui,</div>
                <div style="font-weight: 600; margin-bottom: 50px;">Pimpinan Pondok Pesantren</div>
                <div style="font-weight: 700; text-decoration: underline;"><?= esc($periode['nama_pimpinan'] ?: '( ..................................... )') ?></div>
                <?php if (!empty($periode['nip_pimpinan'])): ?>
                    <div style="font-size: 8pt; color: #4b5563;">NIP/NIY: <?= esc($periode['nip_pimpinan']) ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>
