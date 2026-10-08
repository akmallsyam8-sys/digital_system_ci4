<?php
namespace App\Controllers;

use App\Controllers\BaseController;

class SetTahun extends BaseController
{
    public function index()
    {
        $id = $this->request->getPost('view_tahun_ajaran_id');
        if ($id) {
            session()->set('view_tahun_ajaran_id', $id);
        }
        
        $referer = $this->request->getHeaderLine('referer');
        if (empty($referer)) {
            // Default to dashboard based on role, or home
            $role = session()->get('role');
            if ($role) {
                return redirect()->to(base_url($role . '/dashboard'));
            }
            return redirect()->to(base_url());
        }
        
        return redirect()->to($referer);
    }
}
