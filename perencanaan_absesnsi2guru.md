# DOKUMEN PERENCANAAN & WALKTHROUGH SISTEM
## Fitur: Jadwal Multi-Guru (Team Teaching) & Absensi Multi-Mapel

**Tanggal Dokumen:** 22 Oktober 2026  
**Status:** Draf Perencanaan Siap Uji / Tahap Review  
**Penulis:** Antigravity AI & Tim Pengembang  

---

## 1. Latar Belakang & Masalah Riil di Lapangan

### A. Kondisi Lapangan (Halaqoh Al-Qur'an / Talaqqi)
* Pada mata pelajaran **Al-Qur'an (Tahsin/Tahfidz)**, sistem pembelajaran dilakukan secara tatap muka langsung satu per satu (*one-on-one* / talaqqi simak setoran).
* Dalam 1 kelas rombel (misalnya 20–30 santri), durasi jam pelajaran tidak cukup jika hanya diampu oleh 1 orang guru.
* Di lapangan, santri dalam 1 kelas tersebut **dibagi menjadi 2 kelompok** yang disimak bersamaan oleh **2 guru pengampu** (Ustadz A dan Ustadz B) di waktu yang sama.
* Pembagian santri di lapangan bersifat fleksibel: santri yang antreannya kosong bisa langsung maju ke ustadz yang sedang luang.

### B. Tantangan Teknis Saat Ini
1. **Jadwal Guru Tunggal:** Tabel `tb_jadwal_mengajar` saat ini hanya mendukung 1 `id_guru` (tipe `INT`). Jika dibuat 2 jadwal terpisah, santri tercatat ganda dan harus diabsen 2 kali.
2. **Multi-Mapel Tanpa Rekap Independen:** 1 sesi waktu bisa memuat 2–3 mapel (misal: *Al-Qur'an* & *Tajwid*), namun tabel `tb_absensi_pelajaran` belum memiliki kolom `id_mapel`.
3. **Risiko Saling Timpa (Data Overwrite):** Jika Ustadz A mengabsen 10 santri pertama dan Ustadz B mengabsen 10 santri sisanya, form absensi konvensional berisiko menimpa data ustadz sebelumnya jika tidak dirancang menggunakan mekanisme *partial save* (simpan bertahap).
4. **Keputusan Sistem Poin (Pilihan B):** Jika santri Alpa pada sesi yang memuat beberapa mapel, pemotongan poin kedisiplinan dan rekap kehadiran dihitung **per masing-masing mapel** yang ada di jadwal tersebut.

---

## 2. Rencana Perubahan Database (Database Architecture)

### 2.1. Tabel `tb_jadwal_mengajar`
* Ubah kolom `id_guru` dari `INT(11)` menjadi `VARCHAR(255)` (sama seperti kolom `id_mapel` dan `id_kelas` yang sudah berjalan dengan format koma: contoh `'3,7'`).
* **Dampak:** 1 jadwal mengajar kini dapat memiliki 1 guru utama ATAU 2 guru pengampu (team teaching).

### 2.2. Tabel `tb_absensi_pelajaran`
* Tambahkan kolom:
  1. `id_mapel` (`INT(11)` NULL) -> Menyimpan ID mata pelajaran spesifik untuk setiap baris absensi santri (mendukung Pilihan B).
  2. `diabsen_oleh` (`INT(11)` NULL) -> Menyimpan ID guru yang melakukan pencatatan absensi (audit trail/transparansi antar-guru).
* Tambahkan indeks pada `(id_jadwal, id_mapel, id_siswa, tanggal)` untuk mempercepat pencarian data rekap.

---

## 3. Walkthrough Alur Kerja Sistem (Step-by-Step)

```
[ ADMIN / PENDIDIKAN ]
       │
       ▼
Atur Jadwal Mengajar:
- Mapel: Al-Qur'an & Tajwid (2 Mapel)
- Kelas: 7A (20 Siswa)
- Guru Pengampu: Ustadz Ahmad & Ustadz Zaki (2 Guru)
       │
       ├─────────────────────────────────────────┐
       ▼                                         ▼
[ PORTAL USTADZ A ]                       [ PORTAL USTADZ B ]
- Buka Menu Absensi                       - Buka Menu Absensi
- Jadwal 7A otomatis muncul               - Jadwal 7A otomatis muncul
       │                                         │
       ▼                                         ▼
Menyimak 10 Santri Pertama:               Klik Tab "Belum Diabsen (10)":
- Pilih status Hadir/Sakit/Alpa           - Hanya santri sisa yang muncul
- Klik "Simpan Absensi"                   - Menyimak & absen 10 santri sisa
- Data 10 santri tersimpan                - Klik "Simpan Absensi"
- Tersimpan keterangan:                   - Data 10 santri sisa tersimpan
  "Diabsen oleh Ustadz Ahmad"             - Tersimpan keterangan:
                                            "Diabsen oleh Ustadz Zaki"
       │                                         │
       └────────────────────┬────────────────────┘
                            │
                            ▼
              [ HASIL SINKRONISASI AKHIR ]
              - Total 20/20 Santri lengkap terabsen tanpa bentrok
              - Santri tercatat hadir di Mapel Al-Qur'an & Tajwid
              - Rapor & Buku Induk Nilai otomatis terisi akurat
              - Poin kedisiplinan Alpa terhitung per mapel (Pilihan B)
```

---

### Langkah 1: Pengaturan Jadwal oleh Admin / Pendidikan
1. Admin membuka menu **Jadwal Mengajar**.
2. Klik tombol **Tambah Jadwal**.
3. Di bagian **Guru Pengampu**:
   * Admin dapat memilih 1 guru (standar) ATAU mencentang guru pendamping (maksimal 2 guru untuk pelajaran talaqqi Al-Qur'an).
4. Di bagian **Mata Pelajaran**:
   * Admin mencentang 1 atau lebih mapel (misal: *Al-Qur'an* dan *Tajwid*).
5. Di bagian **Kelas & Waktu**:
   * Pilih kelas dan jam seperti biasa, lalu klik **Simpan Jadwal**.

---

### Langkah 2: Tampilan di Akun Ustadz A & Ustadz B
* Sistem mengecek jadwal dengan query:
  ```sql
  WHERE FIND_IN_SET(?, j.id_guru) OR j.id_guru = ?
  ```
* Jadwal kelas tersebut otomatis muncul di dashboard Ustadz A dan dashboard Ustadz B tanpa perlu membuat jadwal ganda.

---

### Langkah 3: Pengabsenan Santri oleh Ustadz A
1. Ustadz A masuk ke menu **Input Kehadiran** pada tanggal tersebut.
2. Tampilan dilengkapi tab filter cerdas:
   * **`Semua (20)`**
   * **`Belum Diabsen (20)`** (warna oranye/abu-abu)
   * **`Sudah Diabsen (0)`** (warna hijau)
3. Ustadz A menyimak 10 santri kelompoknya, memilih status (Hadir/Sakit/Izin/Alpa).
4. Ustadz A menekan tombol **Simpan Absensi**.
5. **Mekanisme Simpan Parsial:**
   * Sistem hanya menyimpan data 10 santri yang dipilih oleh Ustadz A.
   * Santri lainnya yang belum disentuh **tidak di-generate otomatis menjadi Hadir/Alpa**, melainkan tetap berstatus belum terabsen.
   * Rekord absensi menyimpan `diabsen_oleh = id_ustadz_ahmad`.

---

### Langkah 4: Sinkronisasi oleh Ustadz B (Tanpa Bentrok)
1. Ustadz B membuka halaman input absensi jadwal yang sama di HP-nya.
2. Ustadz B cukup mengklik tab **`Belum Diabsen (10)`**.
3. Yang tampil di layar Ustadz B **hanya 10 santri yang belum diabsen**.
4. 10 santri yang sudah diabsen Ustadz A tadi ditandai lencana hijau:
   * `✓ Hadir (Ustadz Ahmad)`
5. Ustadz B menyimak dan mencentang 10 santri sisanya, lalu klik **Simpan Absensi**.
6. Sistem menyimpan 10 santri kedua dengan keterangan `diabsen_oleh = id_ustadz_zaki`.
7. Tab *Belum Diabsen* berubah menjadi `0` (semua tuntas 20/20 santri).

---

### Langkah 5: Integrasi Multi-Mapel & Poin Santri (Pilihan B)
* Karena jadwal memuat 2 mapel (*Al-Qur'an* & *Tajwid*), saat absensi santri disimpan:
  * Santri mendapatkan 1 entri absensi untuk mapel *Al-Qur'an*.
  * Santri mendapatkan 1 entri absensi untuk mapel *Tajwid*.
* **Hasil:**
  * Di **Portal Siswa** & **Rapor**: Rekap kehadiran *Al-Qur'an* bertambah 1, rekap kehadiran *Tajwid* bertambah 1.
  * Di **Sistem Poin BK**: Jika santri dinyatakan *Alpa*, santri terkena sanksi alpa untuk kedua mata pelajaran tersebut (sesuai Pilihan B).

---

## 4. Rencana Tahapan Eksekusi Teknis (Roadmap)

| Tahap | Aktivitas Utama | File Terkait |
|---|---|---|
| **Tahap 1** | Migrasi Database: ubah `id_guru` multi di jadwal & tambah `id_mapel`, `diabsen_oleh` di absensi pelajaran | `app/Database/Migrations/` |
| **Tahap 2** | Update Form Jadwal Admin: UI searchable combobox untuk multi-guru (1 atau 2 guru) | `app/Views/admin/jadwal.php`, `app/Controllers/Admin/Jadwal.php` |
| **Tahap 3** | Update Portal Guru Absensi: query multi-guru, tab filter (Belum/Sudah Diabsen), mekanisme simpan parsial | `app/Controllers/Guru/Absensi.php`, `app/Views/guru/absensi_input.php` |
| **Tahap 4** | Update Rekap & Rapor: sinkronisasi filter `id_mapel` di portal Siswa, BK, dan Pengawas | `app/Controllers/Siswa/Kehadiran.php`, `app/Controllers/GuruBK/Siswa.php`, `app/Helpers/poin_helper.php` |
| **Tahap 5** | Pengujian Skenario & Validasi Menyeluruh | Browser Subagent / Manual Testing |

---

## 5. Status & Tindak Lanjut

> Dokumen ini disusun sebagai panduan arsitektur dan alur operasional sistem. Sistem saat ini dalam status **standby untuk pengetesan awal oleh pengguna** sebelum implementasi kode dilakukan.
