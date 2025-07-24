<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class StaffDashboardQuestionsSeeder extends Seeder
{
    public function run()
    {
        // Get school and staff IDs
        $schoolModel = new \App\Models\SchoolModel();
        $userModel = new \App\Models\UserModel();

        $schools = $schoolModel->findAll();
        
        if (empty($schools)) {
            echo "Please run SchoolSeeder first!\n";
            return;
        }

        foreach ($schools as $school) {
            $staffUsers = $userModel->where('school_id', $school['id'])
                                   ->where('status', 'active')
                                   ->findAll();
            
            if (empty($staffUsers)) {
                echo "No staff users found for school {$school['name']}. Skipping...\n";
                continue;
            }

            echo "Creating questions for school: {$school['name']}\n";
            $this->createDummyQuestions($school['id'], $staffUsers);
        }

        echo "Staff dashboard questions created successfully!\n";
    }

    private function createDummyQuestions($schoolId, $staffUsers)
    {
        $questions = [
            // Mathematics Questions
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 6,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Knowing Our Numbers',
                'topic_name' => 'Place Value',
                'question_type' => 'multiple_choice',
                'difficulty' => 'easy',
                'marks' => 1,
                'question_text' => 'What is the place value of 7 in 47,832?',
                'option_a' => '7000',
                'option_b' => '700',
                'option_c' => '70',
                'option_d' => '7',
                'correct_answer' => 'a',
                'answer' => null,
                'status' => 'approved',
                'admin_feedback' => 'Good basic place value question',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 8,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 2',
                'chapter_name' => 'Algebra',
                'topic_name' => 'Linear Equations',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 3,
                'question_text' => 'Solve for x: 2x + 5 = 13',
                'option_a' => null,
                'option_b' => null,
                'option_c' => null,
                'option_d' => null,
                'correct_answer' => null,
                'answer' => 'x = 4 (2x = 13 - 5 = 8, so x = 4)',
                'status' => 'pending',
                'admin_feedback' => null,
                'reviewed_by' => null,
                'reviewed_at' => null
            ],
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 3',
                'chapter_name' => 'Quadratic Equations',
                'topic_name' => 'Factorization',
                'question_type' => 'multiple_choice',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'The roots of x² - 5x + 6 = 0 are:',
                'option_a' => '2, 3',
                'option_b' => '1, 6',
                'option_c' => '-2, -3',
                'option_d' => '5, 6',
                'correct_answer' => 'a',
                'answer' => null,
                'status' => 'approved',
                'admin_feedback' => 'Good factorization question',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s')
            ],

            // English Questions
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 7,
                'subject' => 'English',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Grammar',
                'topic_name' => 'Parts of Speech',
                'question_type' => 'multiple_choice',
                'difficulty' => 'easy',
                'marks' => 1,
                'question_text' => 'Identify the noun in: "The beautiful flower bloomed."',
                'option_a' => 'beautiful',
                'option_b' => 'flower',
                'option_c' => 'bloomed',
                'option_d' => 'the',
                'correct_answer' => 'b',
                'answer' => null,
                'status' => 'approved',
                'admin_feedback' => 'Good basic grammar question',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 9,
                'subject' => 'English',
                'chapter' => 'Chapter 2',
                'chapter_name' => 'Poetry',
                'topic_name' => 'Literary Devices',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 3,
                'question_text' => 'What literary device is used in "The wind whispered"?',
                'option_a' => null,
                'option_b' => null,
                'option_c' => null,
                'option_d' => null,
                'correct_answer' => null,
                'answer' => 'Personification - giving human qualities to non-human things',
                'status' => 'pending',
                'admin_feedback' => null,
                'reviewed_by' => null,
                'reviewed_at' => null
            ],

            // Science Questions
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 8,
                'subject' => 'Science',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Force and Pressure',
                'topic_name' => 'Types of Forces',
                'question_type' => 'multiple_choice',
                'difficulty' => 'easy',
                'marks' => 1,
                'question_text' => 'Which force pulls objects towards Earth?',
                'option_a' => 'Magnetic force',
                'option_b' => 'Gravitational force',
                'option_c' => 'Frictional force',
                'option_d' => 'Muscular force',
                'correct_answer' => 'b',
                'answer' => null,
                'status' => 'approved',
                'admin_feedback' => 'Clear concept question',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 10,
                'subject' => 'Science',
                'chapter' => 'Chapter 2',
                'chapter_name' => 'Life Processes',
                'topic_name' => 'Respiration',
                'question_type' => 'long_answer',
                'difficulty' => 'hard',
                'marks' => 5,
                'question_text' => 'Explain the process of aerobic respiration in plants.',
                'option_a' => null,
                'option_b' => null,
                'option_c' => null,
                'option_d' => null,
                'correct_answer' => null,
                'answer' => 'Aerobic respiration occurs in mitochondria using oxygen to break down glucose into CO2, water, and ATP energy. The process involves glycolysis, Krebs cycle, and electron transport chain.',
                'status' => 'approved',
                'admin_feedback' => 'Comprehensive biology question',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s')
            ],

            // Social Science Questions
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 9,
                'subject' => 'Social Science',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'The French Revolution',
                'topic_name' => 'Causes of Revolution',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 3,
                'question_text' => 'What were the main causes of the French Revolution?',
                'option_a' => null,
                'option_b' => null,
                'option_c' => null,
                'option_d' => null,
                'correct_answer' => null,
                'answer' => 'Social inequality, economic crisis, political corruption, and influence of Enlightenment ideas were the main causes.',
                'status' => 'pending',
                'admin_feedback' => null,
                'reviewed_by' => null,
                'reviewed_at' => null
            ],

            // Physics Questions (Grade 11-12)
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 11,
                'subject' => 'Physics',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Motion in a Straight Line',
                'topic_name' => 'Kinematic Equations',
                'question_type' => 'multiple_choice',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'A car accelerates from rest at 2 m/s². Velocity after 5s?',
                'option_a' => '5 m/s',
                'option_b' => '10 m/s',
                'option_c' => '15 m/s',
                'option_d' => '20 m/s',
                'correct_answer' => 'b',
                'answer' => null,
                'status' => 'approved',
                'admin_feedback' => 'Good application of v = u + at',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('questions')->insertBatch($questions);
        echo "Created " . count($questions) . " dummy questions.\n";
    }
}
