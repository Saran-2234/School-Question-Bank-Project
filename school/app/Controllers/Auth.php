<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Check for Superadmin
        if ($email === 'superadmin@gmail.com' && $password === '1234') {
            session()->set('isSuperAdmin', true);
            return redirect()->to('/superadmin/dashboard');
        }

        // TODO: Add regular admin checks here later

        return redirect()->back()->withInput()->with('error', 'Invalid credentials.');
    }
}
