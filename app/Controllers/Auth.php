<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function attemptLogin()
    {
        $session = session();
        $model = new UserModel();
        
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        
        // Kita tes apakah dia sanggup nyari data ke database tanpa nge-hang
        $user = $model->where('username', $username)->first();
        
        if ($user) {
            // Verifikasi password hash
            if (password_verify($password, $user['password'])) {
                $ses_data = [
                    'id'           => $user['id'],
                    'username'     => $user['username'],
                    'nama_lengkap' => $user['nama_lengkap'], // Sesuai tabel
                    'nrp'          => $user['nrp'],
                    'role'         => $user['role'],
                    'logged_in'    => TRUE
                ];
                $session->set($ses_data);
                return redirect()->to('/dashboard');
            } else {
                $session->setFlashdata('msg', 'Password salah!');
                return redirect()->to('/login');
            }
        } else {
            $session->setFlashdata('msg', 'Username tidak ditemukan!');
            return redirect()->to('/login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function perbaiki_password()
    {
        $model = new UserModel();
        
        // Bikin hash asli lewat sistem CodeIgniter
        $hashAdmin = password_hash('admin123', PASSWORD_DEFAULT);
        $hashPimpinan = password_hash('pimpinan123', PASSWORD_DEFAULT);
        
        // Timpa password lama yang error
        $model->where('username', 'admin')->set(['password' => $hashAdmin])->update();
        $model->where('username', 'pimpinan')->set(['password' => $hashPimpinan])->update();
        
        return "SUKSES! Password udah dibenerin. Silakan balik ke halaman login.";
    }
}