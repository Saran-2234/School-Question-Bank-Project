<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class SeedQuestions extends BaseCommand
{
    protected $group       = 'Database';
    protected $name        = 'seed:questions';
    protected $description = 'Seeds the questions table with fake data';

    public function run(array $params)
    {
        $seeder = \Config\Services::seeder();
        
        CLI::write('Seeding questions table...', 'yellow');
        
        try {
            $seeder->call('QuestionSeeder');
            CLI::write('Questions seeded successfully!', 'green');
        } catch (\Exception $e) {
            CLI::write('Error seeding questions: ' . $e->getMessage(), 'red');
        }
    }
}
