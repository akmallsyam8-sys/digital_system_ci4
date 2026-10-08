<?php
if (!function_exists('toArabicNum')) {
    function toArabicNum($num) {
        $western = ['0','1','2','3','4','5','6','7','8','9'];
        $eastern = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩'];
        return str_replace($western, $eastern, (string)$num);
    }
}
?>
<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Export PDF Raport Arab</title>
    <style>
        @page { margin: 1cm 1.5cm 1cm 1.5cm; }
        body { font-family: "Times New Roman", Times, serif; font-size: 14pt; direction: rtl; text-align: right; }
        h4, h5 { font-size: 14pt; margin: 0; padding: 0; }
        .kop-surat { text-align: center; margin-bottom: 10px; margin-top: -0.5cm; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 14pt; }
        .table th, .table td { 
            border: 1px solid #000; 
            padding: 2px 4px; 
            text-align: right; 
            vertical-align: middle; 
            line-height: 1.1;
        }
        .table th *, .table td * {
            margin: 0;
            padding: 0;
        }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .header-info { width: 100%; border: none; margin-bottom: 10px; }
        .header-info td { padding: 1px 3px; border: none; text-align: right; }
    </style>
</head>
<body>
    <?php if (!empty($pengaturan_rapor['kop_ijasah'])): ?>
        <div class="kop-surat">
            <img src="<?= base_url('uploads/' . $pengaturan_rapor['kop_ijasah']) ?>" width="100%" style="width: 100%; max-height: 120px;" alt="Kop Surat">
        </div>
    <?php endif; ?>
    
    <div style="text-align: center; margin-bottom: 20px;">
        <h3 style="margin: 0; font-weight: bold; font-size: 18pt;">تقرير نتيجة الطالب</h3>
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
    
    <table style="width: 100%; border: none;" dir="rtl">
        <tr>
            <?php if (!empty($ujian_lisan)): ?>
            <td style="width: <?= !empty($ujian_praktek) ? '48%' : '100%' ?>; border: none; padding: 0; vertical-align: top;">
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
            <td style="width: <?= !empty($ujian_lisan) ? '48%' : '100%' ?>; border: none; padding: 0; vertical-align: top;">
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
            <td style="width: 100%; border: none; padding: 0; vertical-align: top;">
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
                    <tr><td width="60%">حاضر </td><td width="40%" class="text-center"><?= toArabicNum($rekap_presensi['Hadir']) ?> يوم</td></tr>
                    <tr><td>مريض </td><td class="text-center"><?= toArabicNum($rekap_presensi['Sakit']) ?> يوم</td></tr>
                    <tr><td>إذن </td><td class="text-center"><?= toArabicNum($rekap_presensi['Izin']) ?> يوم</td></tr>
                    <tr><td>غائب </td><td class="text-center"><?= toArabicNum($rekap_presensi['Alpha']) ?> يوم</td></tr>
                </table>
            </td>
            <td style="width: 4%; border: none;"></td>
            <td style="vertical-align: top; width: 48%; border: none; padding: 0;">
                <table class="table">
                    <tr><th colspan="2" class="text-center">الخلاصة </th></tr>
                    <tr><td width="50%">نقاط الطالب </td><td width="50%" class="text-center fw-bold"><?= toArabicNum((float)$poin['poin_akhir']) ?></td></tr>
                    <tr><td>المجموع الكلي </td><td class="text-center fw-bold"><?= toArabicNum(round($total_nilai_akhir, 1)) ?></td></tr>
                    <tr><td>الترتيب في الفصل </td><td class="text-center fw-bold"><?= toArabicNum($peringkat) ?> / <?= toArabicNum($total_siswa_kelas) ?></td></tr>
                </table>
            </td>
        </tr>
    </table>

    <h4 style="margin-top: 5px; margin-bottom: 5px; font-weight: bold;">هـ. ملاحظات مربي الفصل </h4>
    <table class="table">
        <tr>
            <td style="padding: 10px; font-style: italic;">
                <?= empty($catatan) ? 'لا توجد ملاحظات (Belum ada catatan).' : nl2br(esc($catatan)) ?>
            </td>
        </tr>
    </table>

    <table style="width: 100%; margin-top: 15px; border: none;" dir="rtl">
        <tr>
            <td style="text-align: center; width: 33%; border: none;">
                ولي أمر الطالب<br><br><br><br>
                <strong>.....................................</strong>
            </td>
            <td style="text-align: center; width: 33%; border: none;">
                مربي الفصل<br><br><br><br>
                <strong>.....................................</strong>
            </td>
            <td style="text-align: center; width: 33%; border: none;">
                رئيس المدرسة<br><br><br><br>
                <strong>.....................................</strong>
            </td>
        </tr>
    </table>

    <h5 style="margin-top: 5px; margin-bottom: 5px; font-weight: bold;">و. إنجازات الحفظ </h5>
    <?php if (empty($statistik_hafalan)): ?>
        <p>لا توجد بيانات حفظ (Belum ada data setoran hafalan).</p>
    <?php else: ?>
        <table class="table" dir="rtl">
            <tr style="background-color: #f2f2f2;">
                <th class="text-center" width="5%">الرقم</th>
                <th width="35%">الجزء المحفوظ</th>
                <th class="text-center" width="20%">الإنجاز</th>
                <th class="text-center" width="20%">النسبة</th>
                <th class="text-center" width="20%">تاريخ آخر تسميع</th>
            </tr>
            <?php $nh = 1; foreach ($statistik_hafalan as $nama_bagian => $stat): 
                $capaian = (int)$stat['capaian_terakhir'];
                $total = (int)$stat['total_satuan_kecil'];
                $persen = $total > 0 ? round(($capaian / $total) * 100) : 0;
                if($persen > 100) $persen = 100;
            ?>
            <tr>
                <td class="text-center"><?= toArabicNum($nh++) ?></td>
                <td><strong><?= esc($nama_bagian) ?></strong></td>
                <td class="text-center"><?= toArabicNum($capaian) ?> / <?= toArabicNum($total) ?></td>
                <td class="text-center"><?= toArabicNum($persen) ?>%</td>
                <td class="text-center"><?= toArabicNum(date('d M Y', strtotime($stat['setoran_terakhir']))) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>



