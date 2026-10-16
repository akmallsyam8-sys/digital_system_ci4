<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsensiAgendaModel extends Model
{
    protected $table            = 'tb_absensi_agenda';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_siswa',
        'id_agenda',
        'tanggal',
        'waktu_tap',
        'status'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getRekapAbsensi($tanggal_mulai, $tanggal_akhir, $id_agenda, $filterStatus = '', $filterJk = '')
    {
        $db = \Config\Database::connect();
        
        $qDays = $db->query("SELECT COUNT(DISTINCT tanggal) as t FROM tb_absensi_agenda WHERE tanggal >= ? AND tanggal <= ? AND id_agenda = ?", [$tanggal_mulai, $tanggal_akhir, $id_agenda])->getRowArray();
        $totalAgenda = (int) ($qDays['t'] ?? 0);
        
        $builder = $db->table('tb_siswa');
        $builder->select("tb_siswa.id, tb_siswa.nama, tb_siswa.nis, tb_siswa.jenis_kelamin, tb_siswa.status_absen, tb_kelas.nama_kelas");
        $builder->select("(SELECT COUNT(*) FROM tb_absensi_agenda WHERE id_siswa = tb_siswa.id AND tanggal >= ".$db->escape($tanggal_mulai)." AND tanggal <= ".$db->escape($tanggal_akhir)." AND id_agenda = ".$db->escape($id_agenda)." AND status = 'hadir') as total_hadir", false);
        $builder->select("(SELECT COUNT(*) FROM tb_dispensasi_agenda WHERE id_siswa = tb_siswa.id AND tanggal_mulai <= ".$db->escape($tanggal_akhir)." AND tanggal_selesai >= ".$db->escape($tanggal_mulai).") as has_dispen", false);
        $builder->select("(SELECT COUNT(*) FROM tb_presensi_siswa WHERE id_siswa = tb_siswa.id AND tanggal >= ".$db->escape($tanggal_mulai)." AND tanggal <= ".$db->escape($tanggal_akhir)." AND status = 'sakit') as total_sakit", false);
        $builder->select("(SELECT COUNT(*) FROM tb_presensi_siswa WHERE id_siswa = tb_siswa.id AND tanggal >= ".$db->escape($tanggal_mulai)." AND tanggal <= ".$db->escape($tanggal_akhir)." AND status = 'izin') as total_izin", false);
        $builder->join('tb_kelas', 'tb_kelas.id = tb_siswa.id_kelas', 'left');
        
        if (!empty($filterJk)) {
            $builder->where('tb_siswa.jenis_kelamin', $filterJk);
        }
        
        $builder->orderBy('tb_kelas.nama_kelas', 'ASC');
        $builder->orderBy('tb_siswa.nama', 'ASC');
        
        $allStudents = $builder->get()->getResultArray();
        
        $today = date('Y-m-d');
        $isRangeContainsToday = ($tanggal_mulai <= $today && $tanggal_akhir >= $today);
        $todayPresensiMap = [];
        if ($isRangeContainsToday) {
            $todayPresensi = $db->table('tb_presensi_siswa')->where('tanggal', $today)->get()->getResultArray();
            foreach ($todayPresensi as $tp) {
                $todayPresensiMap[$tp['id_siswa']] = $tp['status'];
            }
        }
        
        $result = [];
        foreach ($allStudents as $row) {
            $row['total_agenda'] = $totalAgenda;
            $row['total_hadir'] = (int)$row['total_hadir'];
            
            $totalSakit = (int)$row['total_sakit'];
            $totalIzin = (int)$row['total_izin'];
            
            if ($isRangeContainsToday && !isset($todayPresensiMap[$row['id']])) {
                if ($row['status_absen'] === 'sakit') {
                    $totalSakit++;
                } elseif ($row['status_absen'] === 'izin') {
                    $totalIzin++;
                }
            }
            
            $row['total_sakit'] = $totalSakit;
            $row['total_izin'] = $totalIzin;
            
            if ($row['has_dispen'] > 0 || $row['status_absen'] === 'pulang') {
                $status = ($row['status_absen'] === 'pulang') ? 'pulang' : 'dispensasi';
                $row['total_alpa'] = 0;
            } else {
                $row['total_alpa'] = $totalAgenda - $row['total_hadir'] - $totalSakit - $totalIzin;
                if ($row['total_alpa'] < 0) {
                    $row['total_alpa'] = 0;
                }
                
                if ($row['total_alpa'] <= 0) {
                    if ($row['total_hadir'] > 0) {
                        $status = 'hadir';
                    } elseif ($totalSakit > 0) {
                        $status = 'sakit';
                    } elseif ($totalIzin > 0) {
                        $status = 'izin';
                    } else {
                        $status = 'hadir';
                    }
                } else {
                    $status = 'alpa';
                }
            }
            
            $row['computed_status'] = $status;
            
            $matchFilter = false;
            if (empty($filterStatus)) {
                $matchFilter = true;
            } else {
                if ($filterStatus === 'hadir' && $row['total_hadir'] > 0) $matchFilter = true;
                elseif ($filterStatus === 'alpa' && $row['total_alpa'] > 0) $matchFilter = true;
                elseif ($filterStatus === 'sakit' && $totalSakit > 0) $matchFilter = true;
                elseif ($filterStatus === 'izin' && $totalIzin > 0) $matchFilter = true;
                elseif ($filterStatus === 'dispensasi' && ($row['has_dispen'] > 0 || $status === 'dispensasi')) $matchFilter = true;
            }
            
            if ($matchFilter) {
                $result[] = $row;
            }
        }
        
        return $result;
    }

    public function getRekapAbsensiAll($tanggal_mulai, $tanggal_akhir, $kategori, $filterStatus = '', $filterJk = '')
    {
        $db = \Config\Database::connect();
        
        $agendas = $db->table('tb_agenda_ibadah')->where('kategori', $kategori)->get()->getResultArray();
        $agendaIds = array_column($agendas, 'id');
        
        if (empty($agendaIds)) return [];

        $qDays = $db->query("SELECT COUNT(DISTINCT tanggal) as t FROM tb_absensi_agenda WHERE tanggal >= ? AND tanggal <= ? AND id_agenda IN (".implode(',', $agendaIds).")", [$tanggal_mulai, $tanggal_akhir])->getRowArray();
        $days = (int) ($qDays['t'] ?? 0);
        $totalAgenda = count($agendaIds) * $days;

        $builder = $db->table('tb_siswa');
        $builder->select("tb_siswa.id, tb_siswa.nama, tb_siswa.nis, tb_siswa.jenis_kelamin, tb_siswa.status_absen, tb_kelas.nama_kelas");
        $builder->select("(SELECT COUNT(*) FROM tb_absensi_agenda WHERE id_siswa = tb_siswa.id AND tanggal >= ".$db->escape($tanggal_mulai)." AND tanggal <= ".$db->escape($tanggal_akhir)." AND status = 'hadir' AND id_agenda IN (".implode(',', $agendaIds).")) as total_hadir", false);
        $builder->select("(SELECT COUNT(*) FROM tb_dispensasi_agenda WHERE id_siswa = tb_siswa.id AND tanggal_mulai <= ".$db->escape($tanggal_akhir)." AND tanggal_selesai >= ".$db->escape($tanggal_mulai).") as has_dispen", false);
        $builder->select("(SELECT COUNT(*) FROM tb_presensi_siswa WHERE id_siswa = tb_siswa.id AND tanggal >= ".$db->escape($tanggal_mulai)." AND tanggal <= ".$db->escape($tanggal_akhir)." AND status = 'sakit') as total_sakit", false);
        $builder->select("(SELECT COUNT(*) FROM tb_presensi_siswa WHERE id_siswa = tb_siswa.id AND tanggal >= ".$db->escape($tanggal_mulai)." AND tanggal <= ".$db->escape($tanggal_akhir)." AND status = 'izin') as total_izin", false);
        $builder->join('tb_kelas', 'tb_kelas.id = tb_siswa.id_kelas', 'left');
        
        if (!empty($filterJk)) {
            $builder->where('tb_siswa.jenis_kelamin', $filterJk);
        }
        
        $builder->orderBy('tb_kelas.nama_kelas', 'ASC');
        $builder->orderBy('tb_siswa.nama', 'ASC');
        
        $allStudents = $builder->get()->getResultArray();
        
        $today = date('Y-m-d');
        $isRangeContainsToday = ($tanggal_mulai <= $today && $tanggal_akhir >= $today);
        $todayPresensiMap = [];
        if ($isRangeContainsToday) {
            $todayPresensi = $db->table('tb_presensi_siswa')->where('tanggal', $today)->get()->getResultArray();
            foreach ($todayPresensi as $tp) {
                $todayPresensiMap[$tp['id_siswa']] = $tp['status'];
            }
        }
        
        $result = [];
        foreach ($allStudents as $row) {
            $row['total_agenda'] = $totalAgenda;
            $row['total_hadir'] = (int)$row['total_hadir'];
            
            $totalSakit = (int)$row['total_sakit'] * count($agendaIds);
            $totalIzin = (int)$row['total_izin'] * count($agendaIds);
            
            if ($isRangeContainsToday && !isset($todayPresensiMap[$row['id']])) {
                if ($row['status_absen'] === 'sakit') {
                    $totalSakit += count($agendaIds);
                } elseif ($row['status_absen'] === 'izin') {
                    $totalIzin += count($agendaIds);
                }
            }
            
            $row['total_sakit'] = $totalSakit;
            $row['total_izin'] = $totalIzin;
            
            if ($row['has_dispen'] > 0 || $row['status_absen'] === 'pulang') {
                $status = ($row['status_absen'] === 'pulang') ? 'pulang' : 'dispensasi';
                $row['total_alpa'] = 0;
            } else {
                $row['total_alpa'] = $totalAgenda - $row['total_hadir'] - $totalSakit - $totalIzin;
                if ($row['total_alpa'] < 0) {
                    $row['total_alpa'] = 0;
                }
                
                if ($row['total_alpa'] <= 0) {
                    if ($row['total_hadir'] > 0) {
                        $status = 'hadir';
                    } elseif ($totalSakit > 0) {
                        $status = 'sakit';
                    } elseif ($totalIzin > 0) {
                        $status = 'izin';
                    } else {
                        $status = 'hadir';
                    }
                } else {
                    $status = 'alpa';
                }
            }
            
            $row['computed_status'] = $status;
            
            $matchFilter = false;
            if (empty($filterStatus)) {
                $matchFilter = true;
            } else {
                if ($filterStatus === 'hadir' && $row['total_hadir'] > 0) $matchFilter = true;
                elseif ($filterStatus === 'alpa' && $row['total_alpa'] > 0) $matchFilter = true;
                elseif ($filterStatus === 'sakit' && $totalSakit > 0) $matchFilter = true;
                elseif ($filterStatus === 'izin' && $totalIzin > 0) $matchFilter = true;
                elseif ($filterStatus === 'dispensasi' && ($row['has_dispen'] > 0 || $status === 'dispensasi')) $matchFilter = true;
            }
            
            if ($matchFilter) {
                $result[] = $row;
            }
        }
        
        return $result;
    }


}
