<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class SchoolAdmin extends BaseController
{
    public function dashboard()
    {
             
        // ✅ AUTH CHECK
          if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
        return redirect()->to('/login/superadmin')->with('error', 'Please login first.');
    }

        return view('schooladmin/dashboard');
    }
 
}
