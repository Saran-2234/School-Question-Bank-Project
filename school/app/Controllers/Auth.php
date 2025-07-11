<?php

namespace App\Controllers;

use App\Models\SchoolModel;

class Auth extends BaseController
{
    // SuperAdmin login view
    public function superadminLogin()
    {
        return view('auth/superadmin_login');
    }

    // SchoolAdmin login view
    public function schooladminLogin()
    {
        return view('auth/schooladmin_login');
    }

    public function login()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Determine role based on email
        $role = ($email === 'superadmin@gmail.com') ? 'superadmin' : 'schooladmin';

        if ($role === 'superadmin') {
            if ($email === 'superadmin@gmail.com' && $password === '1234') {
                session()->set([
                    'role'         => 'superadmin',
                    'isSuperAdmin' => true,
                    'email'        => $email,
                    'logged_in'    => true
                ]);
                session()->setFlashdata('success', 'SuperAdmin login successful.');
                return redirect()->to('/superadmin/dashboard');
            } else {
                return redirect()->back()->withInput()->with('error', 'Invalid SuperAdmin credentials.');
            }
        }

        // SchoolAdmin login logic
        if ($role === 'schooladmin') {
            $schoolModel = new SchoolModel();
            $school = $schoolModel->where('email', $email)->first();

            if (!$school) {
                return redirect()->back()->withInput()->with('error', 'No school account found for this email.');
            }

            if ($school['status'] !== 'active') {
                $reason = $school['rejection_reason'] ? ' Reason: ' . $school['rejection_reason'] : '';
                return redirect()->back()->withInput()->with('error', 'Account inactive.' . $reason);
            }
if (!password_verify($password, trim($school['password']))) {
    return redirect()->back()->withInput()->with('error', 'Incorrect password.');
}



            session()->set([
                'school_id'    => $school['id'],
                'school_name'  => $school['name'],
                'email'        => $school['email'],
                'role'         => 'schooladmin',
                'logged_in'    => true
            ]);

           session()->setFlashdata('success', 'Login successful.');
        
            return redirect()->to('/schooladmin/dashboard');

        }

        return redirect()->back()->withInput()->with('error', 'Something went wrong.');
    }

   public function logout()
{
    $role = session()->get('role');
    session()->destroy();

    if ($role === 'superadmin') {
        return redirect()->to('/login/superadmin');
    } elseif ($role === 'schooladmin') {
        return redirect()->to('/login/schooladmin');
    }

    return redirect()->to('/');
}

}
