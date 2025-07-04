<?php

namespace App\Controllers;

use App\Models\SuperadminModel;
use CodeIgniter\Controller;

class SuperadminLoginController extends BaseController
{
    public function showLoginForm()
    {
        return view('superadmin/login');
    }

    public function login()
    {
        $session = session();
        $model = new SuperadminModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $superadmin = $model->where('email', $email)->first();

        if (!$superadmin) {
            return redirect()->back()->with('error', 'Invalid credentials.');
        }

        if (!password_verify($password, $superadmin['password'])) {
            return redirect()->back()->with('error', 'Invalid credentials.');
        }

        // Login success
        $session->set('superadmin_id', $superadmin['id']);
        $session->set('superadmin_name', $superadmin['name']);

        return redirect()->to('/superadmin/dashboard'); // you’ll create this later
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/superadmin/login');
    }
}
