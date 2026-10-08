<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;
use App\Models\SiswaModel;
use App\Models\AgendaIbadahModel;
use App\Models\AbsensiAgendaModel;
use App\Models\DispensasiAgendaModel;

class RfidAgenda extends BaseController
{
    use ResponseTrait;

    public function scan()
    {
        $uid = $this->request->getPost('uid');
        if (empty($uid)) {
            $uid = $this->request->getGet('uid');
        }

        if (empty($uid)) {
            return $this->fail('UID Kartu tidak boleh kosong', 400);
        }

        $siswaModel = new SiswaModel();
        $agendaModel = new AgendaIbadahModel();
        $absensiModel = new AbsensiAgendaModel();
        $dispenModel = new DispensasiAgendaModel();

        // Cari siswa berdasarkan uid_kartu
        $siswa = $siswaModel->where('uid_kartu', $uid)->first();
        
        if (!$siswa) {
            return $this->failNotFound('Siswa dengan kartu tersebut tidak ditemukan');
        }

        if ($siswa['status_absen'] !== 'aktif') {
            $siswaModel->update($siswa['id'], ['status_absen' => 'aktif']);
            $siswa['status_absen'] = 'aktif';
        }

        date_default_timezone_set('Asia/Jakarta');
        $currentTime = date('H:i:s');
        $currentDate = date('Y-m-d');

        $agendaAktif = $agendaModel->getActiveAgenda($currentTime);
        if (!$agendaAktif) {
            $currentDayIndo = $this->getHariIndo(date('l'));
            $agendaAktif = $agendaModel->getActiveKegiatan($currentTime, $currentDayIndo, $currentDate);
        }

        if (!$agendaAktif) {
            return $this->fail('Tidak ada jadwal absensi sholat/kegiatan pada jam ini', 404);
        }

        // Cek apakah siswa sedang dalam masa dispensasi
        $isDispen = $dispenModel->checkDispensasi($siswa['id'], $currentDate);

        if ($isDispen) {
            return $this->respond([
                'status' => 'success',
                'message' => 'Siswa dalam masa dispensasi: ' . $isDispen['alasan'],
                'data' => $siswa
            ], 200);
        }

        // Cek apakah siswa sudah absen
        $cekAbsen = $absensiModel->where('id_siswa', $siswa['id'])
                                 ->where('id_agenda', $agendaAktif['id'])
                                 ->where('tanggal', $currentDate)
                                 ->first();

        if ($cekAbsen) {
            if ($cekAbsen['status'] == 'alpa') {
                $absensiModel->update($cekAbsen['id'], [
                    'waktu_tap' => $currentTime,
                    'status' => 'hadir'
                ]);
                return $this->respond([
                    'status' => 'success',
                    'message' => 'Absensi diperbarui menjadi Hadir untuk ' . $agendaAktif['nama_agenda'],
                    'data' => $siswa
                ], 200);
            }
            return $this->respond([
                'status' => 'success',
                'message' => 'Siswa sudah melakukan absensi untuk ' . $agendaAktif['nama_agenda'],
                'data' => $siswa
            ], 200);
        }

        // Insert absen baru
        $absensiModel->insert([
            'id_siswa' => $siswa['id'],
            'id_agenda' => $agendaAktif['id'],
            'tanggal' => $currentDate,
            'waktu_tap' => $currentTime,
            'status' => 'hadir'
        ]);

        return $this->respondCreated([
            'status' => 'success',
            'message' => 'Berhasil absen untuk ' . $agendaAktif['nama_agenda'],
            'data' => $siswa
        ]);
    }

    private function getHariIndo($day)
    {
        $hari = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        ];
        return $hari[$day] ?? $day;
    }
}
