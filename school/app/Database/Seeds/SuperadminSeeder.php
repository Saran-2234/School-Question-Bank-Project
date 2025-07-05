<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;


class SuperadminSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'name'       => 'project owner',
            'email'      => 'owner@sqb.com',
            'password'   => password_hash('super123', PASSWORD_DEFAULT), // hashed
            'created_at' => Time::now(),
            'updated_at' => Time::now(),
        ];

        $this->db->table('superadmins')->insert($data);
    }
}
