<?php

if (!function_exists('get_tahun_aktif')) {
    /**
     * Mengambil tahun ajaran aktif berdasarkan session view atau default aktif global.
     * 
     * @return array|null Associative array of tb_tahun_ajaran or null
     */
    function get_tahun_aktif()
    {
        $db = \Config\Database::connect();
        
        // Cek jika ada session override
        $viewTahunId = session()->get('view_tahun_ajaran_id');
        if ($viewTahunId) {
            $tahun = $db->table('tb_tahun_ajaran')
                        ->where('id', $viewTahunId)
                        ->get()
                        ->getRowArray();
            if ($tahun) {
                return $tahun;
            }
        }

        // Jika tidak ada session override atau tidak ditemukan, kembalikan yang aktif global
        return $db->table('tb_tahun_ajaran')
                  ->where('is_active', 1)
                  ->get()
                  ->getRowArray();
    }
}
