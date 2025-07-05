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
}
