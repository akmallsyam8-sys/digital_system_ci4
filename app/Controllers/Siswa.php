<?php

namespace App\Controllers;

class Siswa extends BaseController
{
    protected function requireSiswa()
    {
        $session = session();
        if (!$session->get('login') || $session->get('role') !== 'siswa') {
            return redirect()->to(base_url('login'));
        }
        return null;
    }
}
