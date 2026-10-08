<?php

namespace App\Controllers\Pengawas;

class Dashboard extends \App\Controllers\Pengawas
{
    public function index()
    {
        if ($redirect = $this->requirePengawas()) {
            return $redirect;
        }

        return view('pengawas/dashboard');
    }
}
