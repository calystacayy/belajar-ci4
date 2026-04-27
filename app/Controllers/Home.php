<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
{
    $session = session();
    
    // Tambahin baris ini buat ngetes:
    $session->set('nama', 'Calysta');

    $data = [
        'title' => 'Home | CodeIgniter 4',
    ];

    return view('pages/home', $data);
}

    public function cobaSession()
    {
        session()->set('nama', 'Calysta');
        return redirect()->to('/');
    }
}