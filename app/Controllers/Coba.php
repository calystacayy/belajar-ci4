<?php

namespace App\Controllers;

class Coba extends BaseController
{
    public function index()
    {
        echo "Halo! Ini halaman dari Controller Coba.";
    }

    public function profil($nama = "")
    {
        echo "Halo, nama saya adalah $nama.";
    }
}