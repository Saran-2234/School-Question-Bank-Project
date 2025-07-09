<?php

namespace App\Controllers;

use App\Models\SchoolModel;

class Auth extends BaseController
{
    public function login()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // SUPERADMIN LOGIN (hardcoded)
        if ($email === 'superadmin@gmail.com' && $password === '1234') {
            session()->set([
                'role' => 'superadmin',
                'isSuperAdmin' => true,
                'email' => $email,
                'logged_in' => true
            ]);
            return redirect()->to('/superadmin/dashboard');
        }

        // SCHOOLADMIN LOGIN (from DB)
        $schoolModel = new SchoolModel();
        $school = $schoolModel->where('email', $email)->first();

        if ($school) {
            if ($school['status'] !== 'active') {
                $reason = $school['rejection_reason'] ? ' Reason: ' . $school['rejection_reason'] : '';
                return redirect()->back()->withInput()->with('error', 'Account inactive.' . $reason);
            }

            if (password_verify($password, $school['password'])) {
                session()->set([
                    'school_id'   => $school['id'],
                    'school_name' => $school['name'],
                    'email'       => $school['email'],
                    'role'        => 'schooladmin',
                    'logged_in'   => true
                ]);
                return redirect()->to('/schooladmin/dashboard');
            }
        }

        return redirect()->back()->withInput()->with('error', 'Invalid credentials.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
