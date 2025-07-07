<?php

namespace App\Controllers;

class Landing extends BaseController
{
    public function index()
    {
        return view('landing');
    }
    public function register()
    {
        return view('Auth/register');
    }
    public function login()
    {
        return view('Auth/login');
    }
    public function logout()
{
    session()->setFlashdata('message', 'You have been logged out successfully');
    session()->remove(['user_id', 'user_role']); // Only clear login-related session data
    return redirect()->to('/');
}

}
