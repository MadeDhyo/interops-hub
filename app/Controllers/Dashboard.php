<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        return view('dashboard');
    }

    public function surat_masuk()
    {
        return view('surat_masuk');
    }

    public function surat_keluar()
    {
        return view('surat_keluar');
    }

    public function settings()
    {
        return view('settings');
    }
}