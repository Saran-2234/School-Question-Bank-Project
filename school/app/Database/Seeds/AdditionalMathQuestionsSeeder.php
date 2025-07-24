<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdditionalMathQuestionsSeeder extends Seeder
{
    public function run()
    {
        // Get school and staff IDs
        $schoolModel = new \App\Models\SchoolModel();
        $userModel = new \App\Models\UserModel();

        $school = $schoolModel->first();
        $staffUsers = $userModel->where('status', 'active')->findAll(); // Get all active users as staff
        
        if (!$school || empty($staffUsers)) {
            echo "Please run SchoolSeeder and UserSeeder first!\n";
            return;
        }

        // Additional Mathematics questions for reaching 100 marks
        $questions = [
            // More 1 Mark Questions (Total: 10 x 1 = 10 marks)
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Sets and Functions',
                'topic_name' => 'Relations',
                'question_type' => 'multiple_choice',
                'difficulty' => 'easy',
                'marks' => 1,
                'question_text' => 'Which of the following is a reflexive relation?',
                'option_a' => 'R = {(a,a), (b,b), (c,c)}',
                'option_b' => 'R = {(a,b), (b,c)}',
                'option_c' => 'R = {(a,b), (b,a)}',
                'option_d' => 'R = {(a,c)}',
                'correct_answer' => 'a',
                'status' => 'approved',
                'admin_feedback' => 'Basic relation property',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 2',
                'chapter_name' => 'Algebra',
                'topic_name' => 'Binomial Theorem',
                'question_type' => 'multiple_choice',
                'difficulty' => 'easy',
                'marks' => 1,
                'question_text' => 'The coefficient of x² in (1+x)⁵ is:',
                'option_a' => '10',
                'option_b' => '5',
                'option_c' => '15',
                'option_d' => '20',
                'correct_answer' => 'a',
                'status' => 'approved',
                'admin_feedback' => 'Binomial coefficient question',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 3',
                'chapter_name' => 'Coordinate Geometry',
                'topic_name' => 'Section Formula',
                'question_type' => 'multiple_choice',
                'difficulty' => 'easy',
                'marks' => 1,
                'question_text' => 'Midpoint of line segment joining (2,3) and (4,7) is:',
                'option_a' => '(3,5)',
                'option_b' => '(6,10)',
                'option_c' => '(2,4)',
                'option_d' => '(1,2)',
                'correct_answer' => 'a',
                'status' => 'approved',
                'admin_feedback' => 'Midpoint formula application',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Sets and Functions',
                'topic_name' => 'Function Types',
                'question_type' => 'multiple_choice',
                'difficulty' => 'easy',
                'marks' => 1,
                'question_text' => 'A function f: A → B is onto if:',
                'option_a' => 'Range of f = B',
                'option_b' => 'f is one-one',
                'option_c' => 'A = B',
                'option_d' => 'f is bijective',
                'correct_answer' => 'a',
                'status' => 'approved',
                'admin_feedback' => 'Onto function definition',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 2',
                'chapter_name' => 'Algebra',
                'topic_name' => 'Sequences',
                'question_type' => 'multiple_choice',
                'difficulty' => 'easy',
                'marks' => 1,
                'question_text' => 'The 5th term of arithmetic sequence 2, 5, 8, ... is:',
                'option_a' => '14',
                'option_b' => '17',
                'option_c' => '11',
                'option_d' => '20',
                'correct_answer' => 'a',
                'status' => 'approved',
                'admin_feedback' => 'Arithmetic progression',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],

            // More 2 Mark Questions (Total: 10 x 2 = 20 marks)
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 2',
                'chapter_name' => 'Algebra',
                'topic_name' => 'Complex Numbers',
                'question_type' => 'multiple_choice',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'Find the modulus of complex number 3 + 4i',
                'option_a' => '5',
                'option_b' => '7',
                'option_c' => '25',
                'option_d' => '12',
                'correct_answer' => 'a',
                'status' => 'approved',
                'admin_feedback' => 'Complex number modulus',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 3',
                'chapter_name' => 'Coordinate Geometry',
                'topic_name' => 'Straight Lines',
                'question_type' => 'multiple_choice',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'Find slope of line passing through (1,2) and (3,8)',
                'option_a' => '3',
                'option_b' => '2',
                'option_c' => '4',
                'option_d' => '1',
                'correct_answer' => 'a',
                'status' => 'approved',
                'admin_feedback' => 'Slope calculation',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],

            // More 3 Mark Questions (Total: 10 x 3 = 30 marks)
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 2',
                'chapter_name' => 'Algebra',
                'topic_name' => 'Logarithms',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 3,
                'question_text' => 'Solve: log₂(x+1) + log₂(x-1) = 3',
                'answer' => 'x = 3, showing complete algebraic steps and verification',
                'status' => 'approved',
                'admin_feedback' => 'Logarithmic equation solving',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],

            // More 5 Mark Questions (Total: 8 x 5 = 40 marks)
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Sets and Functions',
                'topic_name' => 'Mathematical Induction',
                'question_type' => 'long_answer',
                'difficulty' => 'hard',
                'marks' => 5,
                'question_text' => 'Prove by mathematical induction: 1² + 2² + 3² + ... + n² = n(n+1)(2n+1)/6',
                'answer' => 'Complete proof using mathematical induction with base case and inductive step',
                'status' => 'approved',
                'admin_feedback' => 'Mathematical induction proof',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 3',
                'chapter_name' => 'Coordinate Geometry',
                'topic_name' => 'Hyperbola',
                'question_type' => 'long_answer',
                'difficulty' => 'hard',
                'marks' => 5,
                'question_text' => 'Derive the standard equation of hyperbola and find its eccentricity',
                'answer' => 'Complete derivation of x²/a² - y²/b² = 1 and eccentricity e = √(1 + b²/a²)',
                'status' => 'approved',
                'admin_feedback' => 'Hyperbola equation derivation',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        // Insert questions
        $questionModel = new \App\Models\QuestionModel();
        foreach ($questions as $question) {
            $questionModel->insert($question);
        }

        echo "Created " . count($questions) . " additional Mathematics questions successfully!\n";
        echo "Additional questions distribution:\n";
        echo "- 5 questions of 1 mark each (5 marks)\n";
        echo "- 2 questions of 2 marks each (4 marks)\n";
        echo "- 1 question of 3 marks (3 marks)\n";
        echo "- 2 questions of 5 marks each (10 marks)\n";
        echo "Total additional: 22 marks\n";
        echo "Combined with previous seeder: 71 marks total available\n";
        echo "Run this seeder multiple times or create more questions to reach 100+ marks!\n";
    }
}
