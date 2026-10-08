<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;

class PengaturanRapor extends \App\Controllers\Admin {
    public function index() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        
        $model = new \App\Models\PengaturanRaporModel();
        $pengaturan = $model->getPengaturan();
        
        return view('admin/pengaturan_rapor', ['pengaturan' => $pengaturan]);
    }
    
    public function save() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        
        $model = new \App\Models\PengaturanRaporModel();
        $id = $this->request->getPost('id');
        $kuis = (int)$this->request->getPost('bobot_kuis');
        $uas = (int)$this->request->getPost('bobot_uas');
        $poin = (int)$this->request->getPost('bobot_poin');
        
        if (($kuis + $uas + $poin) !== 100) {
            return redirect()->back()->with('error', 'Total bobot harus tepat 100%!');
        }
        
        $data = [
            'bobot_kuis' => $kuis,
            'bobot_uas' => $uas,
            'bobot_poin' => $poin
        ];
        
        $kop = $this->request->getFile('kop_ijasah');
        if ($kop && $kop->isValid() && !$kop->hasMoved()) {
            $newName = $kop->getRandomName();
            $kop->move(FCPATH . 'uploads', $newName);
            
            // Hapus kop lama
            $old = $model->find($id);
            if (!empty($old['kop_ijasah']) && file_exists(FCPATH . 'uploads/' . $old['kop_ijasah'])) {
                unlink(FCPATH . 'uploads/' . $old['kop_ijasah']);
            }
            
            $data['kop_ijasah'] = $newName;
        }
        
        $model->update($id, $data);
        
        return redirect()->back()->with('success', 'Pengaturan Rapor berhasil disimpan.');
    }
}
