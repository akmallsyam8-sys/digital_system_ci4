<?php

namespace App\Controllers;

class Pengawas extends BaseController
{
    protected function requirePengawas()
    {
        $session = session();
        if (!$session->get('login') || $session->get('role') !== 'pengawas') {
            return redirect()->to(base_url('login'));
        }
        return null;
    }
}
