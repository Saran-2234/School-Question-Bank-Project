<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class SchoolAdmin extends BaseController
{
    public function dashboard()
    {
             
        // ✅ AUTH CHECK
        if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
            return redirect()->to('/login/schooladmin')->with('error', 'Please login to continue.');
        }

        return view('schooladmin/dashboard');
    }
 
}
