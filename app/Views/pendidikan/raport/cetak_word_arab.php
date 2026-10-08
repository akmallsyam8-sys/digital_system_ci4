<!DOCTYPE html>
<?php
if (!function_exists('toArabicNum')) {
    function toArabicNum($num) {
        $western = ['0','1','2','3','4','5','6','7','8','9'];
        $eastern = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩'];
        return str_replace($western, $eastern, (string)$num);
    }
}
?>
<html dir="rtl" xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:w='urn:schemas-microsoft-com:office:word' xmlns='http://www.w3.org/TR/REC-html40'>
<head>
    <meta charset="UTF-8">
    <title>Export Word Raport Arab</title>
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
        div.WordSection1 { page: WordSection1; direction: rtl; text-align: right; }
        body { font-family: "Times New Roman", Times, serif; font-size: 14pt; direction: rtl; }
        h4, h5 { font-size: 14pt; margin: 0; padding: 0; }
        .kop-surat { text-align: center; margin-bottom: 10px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 14pt; }
        .table th, .table td { 
            border: 1px solid #000; 
            padding: 2px 4px; 
            text-align: right; 
            vertical-align: middle; 
            mso-cell-vertical-align: center;
            line-height: 1.1;
        }
        /* Reset spacing untuk elemen di dalam tabel agar tidak ada jarak bawah berlebih */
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
        .header-info td { padding: 1px 3px; border: none; text-align: right; }
    </style>
</head>
<body>
<div class="WordSection1">
    <?php if (!empty($pengaturan_rapor['kop_ijasah'])): ?>
        <div class="kop-surat">
            <img src="<?= base_url('uploads/' . $pengaturan_rapor['kop_ijasah']) ?>" width="680" alt="Kop Surat">
        </div>
    <?php endif; ?>
    
    <div style="text-align: center; margin-bottom: 20px;">
        <h3 style="margin: 0; font-weight: bold; font-size: 18pt;">تقرير نتيجة الطالب</h3>
        <!-- <h4 style="margin: 0; font-weight: bold;">(RAPORT SISWA)</h4> -->
    </div>
    
    <table class="header-info" dir="rtl">
        <tr>
            <td width="15%">اسم الطالب</td><td width="35%">: <strong><?= esc($siswa['nama']) ?></strong></td>
            <td width="15%">الفصل</td><td width="35%">: <?= esc($siswa['nama_kelas']) ?></td>
        </tr>
        <tr>
            <td>رقم القيد</td><td>: <?= esc($siswa['nis']) ?></td>
            <td>الفصل الدراسي</td><td>: <?= esc($tahun_aktif['semester']) ?> (<?= esc($tahun_aktif['nama_tahun']) ?>)</td>
        </tr>
    </table>

    <!-- <h4 style="margin-bottom: 5px; font-weight: bold;"> أ. الدرس الرئيسي</h4> -->
    <h5 style="margin-top: 0; font-weight: bold;">أ. الدرس الرئيسي</h5>
    <table class="table" dir="rtl">
        <tr style="background-color: #f2f2f2;">
            <th width="5%" class="text-center">الرقم</th>
            <th width="25%">المادة الدراسية</th>
            <th width="10%" class="text-center">الحد الأدنى</th>
            <th width="12%" class="text-center">الاختبار</th>
            <th width="12%" class="text-center">الامتحان</th>
            <th width="12%" class="text-center">المتوسط</th>
        </tr>
        <?php 
        $no = 1; 
        if(empty($rekap_nilai)): 
        ?>
            <tr><td colspan="6" class="text-center">لا توجد بيانات (Belum ada data nilai)</td></tr>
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
            <td class="text-center"><?= toArabicNum($no++) ?></td>
            <td><?= esc($n['nama_mapel_arab'] ?: $mapel) ?></td>
            <td class="text-center fw-bold"><?= esc($n['kkm'] ?? 75) ?></td>
            <td class="text-center"><?= $kuis ?></td>
            <td class="text-center"><?= $uas ?></td>
            <td class="text-center fw-bold"><?= round($rata, 1) ?></td>
        </tr>
        <?php endforeach; endif; ?>
    </table>

    <?php if (!empty($ujian_lisan) || !empty($ujian_praktek)): ?>
    <!-- <h4 style="margin-bottom: 5px; font-weight: bold;">2. HASIL UJIAN KHUSUS</h4> -->
    
    <table style="width: 100%; border: none;" dir="rtl">
        <tr>
            <?php if (!empty($ujian_lisan)): ?>
            <td style="width: <?= !empty($ujian_praktek) ? '48%' : '100%' ?>; border: none; padding: 0;">
                <h5 style="margin-top: 10px; margin-bottom: 5px; font-weight: bold;">ب. الامتحان الشفهي </h5>
                <table class="table">
                    <tr>
                        <th width="10%" class="text-center">الرقم</th>
                        <th width="40%">المادة</th>
                        <th width="30%" class="text-center">الحد الأدنى</th>
                        <th width="20%" class="text-center">النتيجة</th>
                    </tr>
                    <?php $nu = 1; foreach($ujian_lisan as $ul): ?>
                    <tr>
                        <td class="text-center"><?= toArabicNum($nu++) ?></td>
                        <td><?= esc($ul['nama_ujian_arab'] ?: $ul['nama_ujian']) ?></td>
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
            <td style="width: <?= !empty($ujian_lisan) ? '48%' : '100%' ?>; vertical-align: top; border: none; padding: 0;">
                <h5 style="margin-top: 10px; margin-bottom: 5px; font-weight: bold;">ج. الامتحان العملي </h5>
                <table class="table">
                    <tr>
                        <th width="10%" class="text-center">الرقم</th>
                        <th width="40%">المادة</th>
                        <th width="30%" class="text-center">الحد الأدنى</th>
                        <th width="20%" class="text-center">النتيجة</th>
                    </tr>
                    <?php $nu = 1; foreach($ujian_praktek as $up): ?>
                    <tr>
                        <td class="text-center"><?= toArabicNum($nu++) ?></td>
                        <td><?= esc($up['nama_ujian_arab'] ?: $up['nama_ujian']) ?></td>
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
    <table style="width: 100%; border: none;" dir="rtl">
        <tr>
            <td style="width: 100%; vertical-align: top; border: none; padding: 0;">
                <h5 style="margin-top: 10px; margin-bottom: 5px; font-weight: bold;">د. امتحانات أخرى </h5>
                <table class="table">
                    <tr>
                        <th width="10%" class="text-center">الرقم</th>
                        <th width="40%">المادة</th>
                        <th width="30%" class="text-center">الحد الأدنى</th>
                        <th width="20%" class="text-center">النتيجة</th>
                    </tr>
                    <?php $nu = 1; foreach($ujian_lainnya as $ulain): ?>
                    <tr>
                        <td class="text-center"><?= toArabicNum($nu++) ?></td>
                        <td><?= esc($ulain['nama_ujian_arab'] ?: $ulain['nama_ujian']) ?></td>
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
    
    <h4 style="margin-bottom: 5px; font-weight: bold;">هـ. الانضباط والإنجازات </h4>
    <table style="width: 100%; border: none;" dir="rtl">
        <tr>
            <td style="vertical-align: top; width: 48%; border: none; padding: 0;">
                <table class="table">
                    <tr><th colspan="2" class="text-center">الغياب </th></tr>
                    <tr><td width="60%">حاضر </td><td width="40%" class="text-center"><?= $rekap_presensi['Hadir'] ?> يوم</td></tr>
                    <tr><td>مريض </td><td class="text-center"><?= $rekap_presensi['Sakit'] ?> يوم</td></tr>
                    <tr><td>إذن </td><td class="text-center"><?= $rekap_presensi['Izin'] ?> يوم</td></tr>
                    <tr><td>غائب </td><td class="text-center"><?= $rekap_presensi['Alpha'] ?> يوم</td></tr>
                </table>
            </td>
            <td style="width: 4%; border: none;"></td>
            <td style="vertical-align: top; width: 48%; border: none; padding: 0;">
                <table class="table">
                    <tr><th colspan="2" class="text-center">الخلاصة </th></tr>
                    <tr><td width="50%">نقاط الطالب </td><td width="50%" class="text-center fw-bold"><?= (float)$poin['poin_akhir'] ?></td></tr>
                    <tr><td>المجموع الكلي </td><td class="text-center fw-bold"><?= round($total_nilai_akhir, 1) ?></td></tr>
                    <tr><td>الرتبة في الفصل </td><td class="text-center fw-bold">رقم <?= $peringkat ?> من <?= $total_siswa_kelas ?></td></tr>
                </table>
            </td>
        </tr>
    </table>

    <h4 style="margin-top: 5px; margin-bottom: 5px; font-weight: bold;">٤. ملاحظات معلم الفصل (CATATAN WALI KELAS)</h4>
    <table class="table" dir="rtl">
        <tr>
            <td style="padding: 10px; font-style: italic; text-align: right;">
                <?= empty($catatan) ? 'لا توجد ملاحظات (Belum ada catatan).' : nl2br(esc($catatan)) ?>
            </td>
        </tr>
    </table>

    <br><br>

    <table style="width: 100%; margin-top: 10px; border: none;" dir="rtl">
        <tr>
            <td style="text-align: center; width: 33%; border: none;">
                معلم الفصل<br>(Wali Kelas)<br><br><br><br>
                <strong>.....................................</strong>
            </td>
            <td style="text-align: center; width: 33%; border: none;">
                معلم الفصل<br>(wali Murid)<br><br><br><br>
                <strong>.....................................</strong>
            </td>
            <td style="text-align: center; width: 33%; border: none;">
                مدير المدرسة<br>(Kepala Sekolah)<br><br><br><br>
                <strong>.....................................</strong>
            </td>
        </tr>
    </table>
</div>
</body>
</html>



