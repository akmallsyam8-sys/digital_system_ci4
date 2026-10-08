<?php

namespace App\Controllers\Pendidikan;

use CodeIgniter\HTTP\ResponseInterface;

class Dashboard extends \App\Controllers\Pendidikan
{
    public function index()
    {
        if ($redirect = $this->requirePendidikan()) {
            return $redirect;
        }

        return view('pendidikan/dashboard');
    }
}
