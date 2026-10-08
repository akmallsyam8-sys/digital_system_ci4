<?php

namespace App\Controllers;

class GuruBK extends BaseController
{
    protected function requireGuruBK()
    {
        $session = session();
        if (!$session->get('login') || $session->get('role') !== 'gurubk') {
            return redirect()->to(base_url('login'));
        }
        return null;
    }
}
