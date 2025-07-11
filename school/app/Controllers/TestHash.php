<?php

namespace App\Controllers;

class TestHash extends \CodeIgniter\Controller
{
    public function index()
    {
        $password = '1234';
        echo "Plain: $password<br><br>";
        echo "Hashed: " . password_hash($password, PASSWORD_DEFAULT);
    }
}
