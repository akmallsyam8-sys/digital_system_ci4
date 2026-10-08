<!DOCTYPE html>
<html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:w='urn:schemas-microsoft-com:office:word' xmlns='http://www.w3.org/TR/REC-html40'>
<head>
    <meta charset="UTF-8">
    <title>Export Word Raport</title>
    <!--[if gte mso 9]>
    <xml>
        <w:WordDocument>
            <w:View>Print</w:View>
            <w:Zoom>100</w:Zoom>
            <w:DoNotOptimizeForBrowser/>
        </w:WordDocument>
    </xml>
    <![endif]-->
    <style>
        @page { margin: 1cm 1.5cm 1cm 1.5cm; }
        @page WordSection1 {
            size: 8.5in 14.0in; /* Legal */
            margin: 1.0cm 1.5cm 1.0cm 1.5cm;
            mso-header-margin: 0.5cm;
            mso-footer-margin: 0.5cm;
            mso-paper-source: 0;
        }
        div.WordSection1 { page: WordSection1; }
        body { font-family: "Times New Roman", Times, serif; font-size: 12pt; }
        h4, h5 { font-size: 12pt; margin: 0; padding: 0; }
        .kop-surat { text-align: center; margin-bottom: 10px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 12pt; }
        .table th, .table td { 
            border: 1px solid #000; 
            padding: 2px 4px; 
            text-align: left; 
            vertical-align: middle; 
            mso-cell-vertical-align: center;
            line-height: 1.1;
        }
        .table th *, .table td * {
            margin: 0;
            padding: 0;
            margin-bottom: 0pt;
            mso-para-margin: 0pt;
            mso-para-margin-bottom: 0pt;
        }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .header-info { width: 100%; border: none; margin-bottom: 10px; }
        .header-info td { padding: 1px 3px; border: none; text-align: left; }
    </style>
</head>
<body>
<div class="WordSection1">
    <?php if (!empty($pengaturan_rapor['kop_ijasah'])): ?>
        <div class="kop-surat">
            <img src="<?= base_url('uploads/' . $pengaturan_rapor['kop_ijasah']) ?>" width="680" alt="Kop Surat">
        </div>
    <?php endif; ?>
    
    <div style="text-align: center; margin-bottom: 15px;">
        <h3 style="margin: 0; font-weight: bold; font-size: 14pt;">LAPORAN HASIL BELAJAR SISWA</h3>
        <h4 style="margin: 0; font-weight: normal; font-size: 12pt;">TAHUN AJARAN <?= esc($tahun_aktif['nama_tahun']) ?> (SEMESTER <?= esc($tahun_aktif['semester']) ?>)</h4>
    </div>
    
    <table class="header-info">
        <tr>
            <td width="15%">Nama Siswa</td><td width="35%">: <strong><?= esc($siswa['nama']) ?></strong></td>
            <td width="15%">Kelas</td><td width="35%">: <?= esc($siswa['nama_kelas']) ?></td>
        </tr>
        <tr>
            <td>NIS</td><td>: <?= esc($siswa['nis']) ?></td>
            <td>Semester</td><td>: <?= esc($tahun_aktif['semester']) ?></td>
        </tr>
    </table>

    <h5 style="margin-top: 0; font-weight: bold; margin-bottom: 3px;">1. CAPAIAN HASIL BELAJAR</h5>
    <h6 style="margin-top: 5px; margin-bottom: 3px; font-weight: bold; font-size: 12pt;">A. Pelajaran Pokok</h6>
    <table class="table">
        <tr style="background-color: #f2f2f2;">
            <th width="5%" class="text-center">No</th>
            <th width="35%">Mata Pelajaran</th>
            <th width="10%" class="text-center">KKM</th>
            <th width="15%" class="text-center">Kuis</th>
            <th width="15%" class="text-center">UAS</th>
            <th width="20%" class="text-center">Nilai Akhir</th>
        </tr>
        <?php 
        $no = 1; 
        if(empty($rekap_nilai)): 
        ?>
            <tr><td colspan="6" class="text-center">Belum ada data nilai.</td></tr>
        <?php else: 
            foreach($rekap_nilai as $mapel => $n): 
                $kuis = $n['Kuis'] ?? 0;
                $uas = $n['UAS'] ?? 0;
                $b_kuis = $pengaturan_rapor['bobot_kuis'] / 100;
                $b_uas = $pengaturan_rapor['bobot_uas'] / 100;
                $b_poin = $pengaturan_rapor['bobot_poin'] / 100;
                $poin_siswa = min(max((float)$poin['poin_akhir'], 0), 100);
                $rata = ($kuis * $b_kuis) + ($uas * $b_uas) + ($poin_siswa * $b_poin);
        ?>
        <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td><?= esc($mapel) ?></td>
            <td class="text-center fw-bold"><?= esc($n['kkm'] ?? 75) ?></td>
            <td class="text-center"><?= $kuis ?></td>
            <td class="text-center"><?= $uas ?></td>
            <td class="text-center fw-bold"><?= round($rata, 1) ?></td>
        </tr>
        <?php endforeach; endif; ?>
    </table>

    <?php if (!empty($ujian_lisan) || !empty($ujian_praktek)): ?>
    
    <table style="width: 100%; border: none;">
        <tr>
            <?php if (!empty($ujian_lisan)): ?>
            <td style="width: <?= !empty($ujian_praktek) ? '48%' : '100%' ?>; border: none; padding: 0; vertical-align: top;">
                <h6 style="margin-top: 5px; margin-bottom: 3px; font-weight: bold; font-size: 12pt;">B. Ujian Lisan</h6>
                <table class="table">
                    <tr style="background-color: #f2f2f2;">
                        <th width="10%" class="text-center">No</th>
                        <th width="40%">Materi Ujian</th>
                        <th width="30%" class="text-center">KKM</th>
                        <th width="20%" class="text-center">Nilai</th>
                    </tr>
                    <?php $nu = 1; foreach($ujian_lisan as $ul): ?>
                    <tr>
                        <td class="text-center"><?= $nu++ ?></td>
                        <td><?= esc($ul['nama_ujian']) ?></td>
                        <td class="text-center fw-bold"><?= esc($ul['kkm']) ?></td>
                        <td class="text-center"><?= esc($ul['nilai']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </td>
            <?php endif; ?>
            
            <?php if (!empty($ujian_lisan) && !empty($ujian_praktek)): ?>
            <td style="width: 4%; border: none;"></td>
            <?php endif; ?>

            <?php if (!empty($ujian_praktek)): ?>
            <td style="width: <?= !empty($ujian_lisan) ? '48%' : '100%' ?>; border: none; padding: 0; vertical-align: top;">

                                <h6 style="margin-top: 5px; margin-bottom: 3px; font-weight: bold; font-size: 12pt;">B. Ujian Praktek</h6>
                <table class="table">
                    <tr style="background-color: #f2f2f2;">
                        <th width="10%" class="text-center">No</th>
                        <th width="40%">Materi Ujian</th>
                        <th width="30%" class="text-center">KKM</th>
                        <th width="20%" class="text-center">Nilai</th>
                    </tr>
                    <?php $nu = 1; foreach($ujian_praktek as $up): ?>
                    <tr>
                        <td class="text-center"><?= $nu++ ?></td>
                        <td><?= esc($up['nama_ujian']) ?></td>
                        <td class="text-center fw-bold"><?= esc($up['kkm']) ?></td>
                        <td class="text-center"><?= esc($up['nilai']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </td>
            <?php endif; ?>
        </tr>
    </table>
    
    <?php if (!empty($ujian_lainnya)): ?>
    <table style="width: 100%; border: none;">
        <tr>
            <td style="width: 100%; border: none; padding: 0; vertical-align: top;">
                <h6 style="margin-top: 10px; margin-bottom: 3px; font-weight: bold;">D. Ujian Lainnya</h6>
                <table class="table">
                    <tr style="background-color: #f2f2f2;">
                        <th width="10%" class="text-center">No</th>
                        <th width="40%">Materi Ujian</th>
                        <th width="30%" class="text-center">KKM</th>
                        <th width="20%" class="text-center">Nilai</th>
                    </tr>
                    <?php $nu = 1; foreach($ujian_lainnya as $ulain): ?>
                    <tr>
                        <td class="text-center"><?= $nu++ ?></td>
                        <td><?= esc($ulain['nama_ujian']) ?></td>
                        <td class="text-center fw-bold"><?= esc($ulain['kkm']) ?></td>
                        <td class="text-center"><?= esc($ulain['nilai']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </td>
        </tr>
    </table>
    <?php endif; ?>
    <?php endif; ?>

    

    <h6 style="margin-top: 5px; margin-bottom: 3px; font-weight: bold; font-size: 12pt;">D. Kedisiplinan</h6>
    <table style="width: 100%; border: none;">
        <tr>
            <td style="vertical-align: top; width: 48%; border: none; padding: 0;">
                <table class="table">
                    <tr style="background-color: #f2f2f2;"><th colspan="2" class="text-center">Absensi</th></tr>
                    <tr><td width="60%">Hadir</td><td width="40%" class="text-center"><?= $rekap_presensi['Hadir'] ?> hari</td></tr>
                    <tr><td>Sakit</td><td class="text-center"><?= $rekap_presensi['Sakit'] ?> hari</td></tr>
                    <tr><td>Izin</td><td class="text-center"><?= $rekap_presensi['Izin'] ?> hari</td></tr>
                    <tr><td>Alpha</td><td class="text-center"><?= $rekap_presensi['Alpha'] ?> hari</td></tr>
                </table>
            </td>
            <td style="width: 4%; border: none;"></td>
            <td style="vertical-align: top; width: 48%; border: none; padding: 0;">
                <table class="table">
                    <tr style="background-color: #f2f2f2;"><th colspan="2" class="text-center">Ringkasan</th></tr>
                    <tr><td width="50%">Poin Santri</td><td width="50%" class="text-center fw-bold"><?= (float)$poin['poin_akhir'] ?></td></tr>
                    <tr><td>Jumlah Total Nilai</td><td class="text-center fw-bold"><?= round($total_nilai_akhir, 1) ?></td></tr>
                    <tr><td>Peringkat Kelas</td><td class="text-center fw-bold">Ke-<?= $peringkat ?> dari <?= $total_siswa_kelas ?></td></tr>
                </table>
            </td>
        </tr>
    </table>

    <h6 style="margin-top: 5px; margin-bottom: 3px; font-weight: bold; font-size: 12pt;">E. Catatan Wali Kelas</h6>
    <table class="table">
        <tr>
            <td style="padding: 8px; font-style: italic;">
                <?= empty($catatan) ? 'Belum ada catatan.' : nl2br(esc($catatan)) ?>
            </td>
        </tr>
    </table>
                        <br><br><br><br><br><br><br><br>
    <table style="width: 100%; margin-top: 10px; border: none;">
        <tr>
            <td style="text-align: center; width: 33%; border: none;">
                Mengetahui,<br>Orang Tua/Wali<br><br><br><br>
                <strong>.....................................</strong>
            </td>
            <td style="text-align: center; width: 33%; border: none;">
                <br>Wali Kelas<br><br><br><br>
                <strong>.....................................</strong>
            </td>
            <td style="text-align: center; width: 33%; border: none;">
                <br>Kepala Sekolah<br><br><br><br>
                <strong>.....................................</strong>
            </td>
        </tr>
    </table>

    <br><br><br><br><br><br><br><br>
    <h5 style="margin-top: 5px; margin-bottom: 3px; font-weight: bold;">4. CAPAIAN HAFALAN</h5>
    <?php if (empty($statistik_hafalan)): ?>
        <p>Belum ada data setoran hafalan.</p>
    <?php else: ?>
        <table class="table">
            <tr style="background-color: #f2f2f2;">
                <th class="text-center" width="5%">No</th>
                <th width="35%">Bagian Hafalan</th>
                <th class="text-center" width="20%">Capaian</th>
                <th class="text-center" width="20%">Persentase</th>
                <th class="text-center" width="20%">Setoran Terakhir</th>
            </tr>
            <?php $nh = 1; foreach ($statistik_hafalan as $nama_bagian => $stat): 
                $capaian = (int)$stat['capaian_terakhir'];
                $total = (int)$stat['total_satuan_kecil'];
                $persen = $total > 0 ? round(($capaian / $total) * 100) : 0;
                if($persen > 100) $persen = 100;
            ?>
            <tr>
                <td class="text-center"><?= $nh++ ?></td>
                <td><strong><?= esc($nama_bagian) ?></strong></td>
                <td class="text-center"><?= $capaian ?> / <?= $total ?></td>
                <td class="text-center"><?= $persen ?>%</td>
                <td class="text-center"><?= date('d M Y', strtotime($stat['setoran_terakhir'])) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>
</body>
</html>



