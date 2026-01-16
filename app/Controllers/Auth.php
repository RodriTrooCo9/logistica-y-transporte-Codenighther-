<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        return view('auth/login');
    }

    public function login()
    {
        $session = session();
        $model = new UserModel();
        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');

        // For this demo, we are not hashing passwords as per request simplicity, 
        // but in real app MUST hash. 
        // Also user provided data has no password column? 
        // SQL: create table users(name, email, create_at). No password.
        // I'll assume login via Email only for demo or add hardcoded check.
        // Or I should add password column? 
        // The user SQL did NOT have password column.
        // I will just check if email exists.
        
        $data = $model->where('email', $email)->first();

        if ($data) {
            $ses_data = [
                'id'       => $data['id'],
                'name'     => $data['name'],
                'email'    => $data['email'],
                'logged_in'     => TRUE
            ];
            $session->set($ses_data);
            return redirect()->to('/dashboard');
        } else {
            $session->setFlashdata('msg', 'Email no encontrado');
            return redirect()->to('/');
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/');
    }
}
