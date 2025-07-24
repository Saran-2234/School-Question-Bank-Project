<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MathematicsQuestionsSeeder extends Seeder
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

        // Mathematics questions with varied marks distribution
        $questions = [
            // 1 Mark Questions (MCQ - Easy)
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Sets and Functions',
                'topic_name' => 'Basic Set Operations',
                'question_type' => 'multiple_choice',
                'difficulty' => 'easy',
                'marks' => 1,
                'question_text' => 'If A = {1, 2, 3} and B = {2, 3, 4}, then A ∩ B = ?',
                'option_a' => '{2, 3}',
                'option_b' => '{1, 2, 3, 4}',
                'option_c' => '{1, 4}',
                'option_d' => '{2}',
                'correct_answer' => 'a',
                'status' => 'approved',
                'admin_feedback' => 'Good basic set theory question',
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
                'topic_name' => 'Domain and Range',
                'question_type' => 'multiple_choice',
                'difficulty' => 'easy',
                'marks' => 1,
                'question_text' => 'The domain of f(x) = 1/x is:',
                'option_a' => 'R - {0}',
                'option_b' => 'R',
                'option_c' => '[0, ∞)',
                'option_d' => '(-∞, 0)',
                'correct_answer' => 'a',
                'status' => 'approved',
                'admin_feedback' => 'Clear domain concept question',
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
                'topic_name' => 'Quadratic Equations',
                'question_type' => 'multiple_choice',
                'difficulty' => 'easy',
                'marks' => 1,
                'question_text' => 'The roots of x² - 5x + 6 = 0 are:',
                'option_a' => '2, 3',
                'option_b' => '1, 6',
                'option_c' => '-2, -3',
                'option_d' => '5, 6',
                'correct_answer' => 'a',
                'status' => 'approved',
                'admin_feedback' => 'Good factorization question',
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
                'topic_name' => 'Distance Formula',
                'question_type' => 'multiple_choice',
                'difficulty' => 'easy',
                'marks' => 1,
                'question_text' => 'Distance between points (0,0) and (3,4) is:',
                'option_a' => '5',
                'option_b' => '7',
                'option_c' => '12',
                'option_d' => '25',
                'correct_answer' => 'a',
                'status' => 'approved',
                'admin_feedback' => 'Basic distance formula application',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],

            // 2 Mark Questions (MCQ - Medium)
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 2',
                'chapter_name' => 'Algebra',
                'topic_name' => 'System of Equations',
                'question_type' => 'multiple_choice',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'Solve the system of equations using matrix method: 2x + 3y = 7, x - y = 1',
                'option_a' => 'x = 2, y = 1',
                'option_b' => 'x = 1, y = 2',
                'option_c' => 'x = 3, y = 1',
                'option_d' => 'x = 1, y = 3',
                'correct_answer' => 'a',
                'status' => 'approved',
                'admin_feedback' => 'Good matrix application question',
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
                'topic_name' => 'Circle Equations',
                'question_type' => 'multiple_choice',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'Find the equation of circle with center (2,3) and radius 5',
                'option_a' => '(x-2)² + (y-3)² = 25',
                'option_b' => '(x+2)² + (y+3)² = 25',
                'option_c' => '(x-2)² + (y-3)² = 5',
                'option_d' => 'x² + y² = 25',
                'correct_answer' => 'a',
                'status' => 'approved',
                'admin_feedback' => 'Standard circle equation question',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],

            // 3 Mark Questions (Short Answer)
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 2',
                'chapter_name' => 'Algebra',
                'topic_name' => 'Polynomial Equations',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 3,
                'question_text' => 'Find all roots of polynomial equation x³ - 6x² + 11x - 6 = 0',
                'answer' => 'Roots are x = 1, 2, 3. Factor as (x-1)(x-2)(x-3) = 0',
                'status' => 'approved',
                'admin_feedback' => 'Good polynomial factorization problem',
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
                'topic_name' => 'Line Equations',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 3,
                'question_text' => 'Find the locus of point equidistant from two given points A(1,2) and B(3,4)',
                'answer' => 'Perpendicular bisector: x + y = 5',
                'status' => 'approved',
                'admin_feedback' => 'Good locus concept question',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],

            // 5 Mark Questions (Long Answer)
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Sets and Functions',
                'topic_name' => 'Function Types',
                'question_type' => 'long_answer',
                'difficulty' => 'hard',
                'marks' => 5,
                'question_text' => 'Define function and explain different types of functions with examples',
                'answer' => 'Complete explanation of one-one, onto, bijective functions with examples and proofs',
                'status' => 'approved',
                'admin_feedback' => 'Comprehensive function theory question',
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
                'topic_name' => 'Matrix Operations',
                'question_type' => 'long_answer',
                'difficulty' => 'hard',
                'marks' => 5,
                'question_text' => 'Prove that composition of functions is associative',
                'answer' => 'Detailed proof showing (f∘g)∘h = f∘(g∘h) with examples',
                'status' => 'approved',
                'admin_feedback' => 'Advanced proof-based question',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],

            // Additional 1 Mark Questions
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Sets and Functions',
                'topic_name' => 'Set Operations',
                'question_type' => 'multiple_choice',
                'difficulty' => 'easy',
                'marks' => 1,
                'question_text' => 'If A = {1, 2} and B = {2, 3}, then A ∪ B = ?',
                'option_a' => '{1, 2, 3}',
                'option_b' => '{2}',
                'option_c' => '{1, 3}',
                'option_d' => '{1, 2, 2, 3}',
                'correct_answer' => 'a',
                'status' => 'approved',
                'admin_feedback' => 'Basic union operation',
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
                'topic_name' => 'Linear Equations',
                'question_type' => 'multiple_choice',
                'difficulty' => 'easy',
                'marks' => 1,
                'question_text' => 'If 2x + 1 = 7, then x = ?',
                'option_a' => '3',
                'option_b' => '4',
                'option_c' => '2',
                'option_d' => '5',
                'correct_answer' => 'a',
                'status' => 'approved',
                'admin_feedback' => 'Simple linear equation',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],

            // Additional 2 Mark Questions
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Sets and Functions',
                'topic_name' => 'Function Composition',
                'question_type' => 'multiple_choice',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'If f(x) = 2x + 1 and g(x) = x², then (f∘g)(2) = ?',
                'option_a' => '9',
                'option_b' => '17',
                'option_c' => '8',
                'option_d' => '5',
                'correct_answer' => 'a',
                'status' => 'approved',
                'admin_feedback' => 'Function composition concept',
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
                'topic_name' => 'Slope of Line',
                'question_type' => 'multiple_choice',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'Find equation of tangent to circle at given point',
                'option_a' => 'x + y = 5',
                'option_b' => 'x - y = 1',
                'option_c' => '2x + y = 7',
                'option_d' => 'x + 2y = 8',
                'correct_answer' => 'a',
                'status' => 'approved',
                'admin_feedback' => 'Tangent to circle concept',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],

            // Additional 3 Mark Questions
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Sets and Functions',
                'topic_name' => 'Inverse Functions',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 3,
                'question_text' => 'Find inverse of function f(x) = (2x+1)/(x-3)',
                'answer' => 'f⁻¹(x) = (3x+1)/(x-2), showing complete working',
                'status' => 'approved',
                'admin_feedback' => 'Good inverse function problem',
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
                'topic_name' => 'Remainder Theorem',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 3,
                'question_text' => 'Find remainder when x³ + 2x² - 5x + 2 is divided by (x-1)',
                'answer' => 'Using remainder theorem: f(1) = 1 + 2 - 5 + 2 = 0',
                'status' => 'approved',
                'admin_feedback' => 'Remainder theorem application',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],

            // Additional 5 Mark Questions
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 3',
                'chapter_name' => 'Coordinate Geometry',
                'topic_name' => 'Conic Sections',
                'question_type' => 'long_answer',
                'difficulty' => 'hard',
                'marks' => 5,
                'question_text' => 'Derive the equation of parabola and explain different types of functions with examples',
                'answer' => 'Complete derivation of parabola equation y² = 4ax with focus, directrix properties',
                'status' => 'approved',
                'admin_feedback' => 'Comprehensive conic section question',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],

            // 4 Mark Questions (New category)
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 2',
                'chapter_name' => 'Algebra',
                'topic_name' => 'Determinants',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 4,
                'question_text' => 'Find the domain and range of f(x) = √(x-1)/(x+2)',
                'answer' => 'Domain: [1,∞) - {-2}, Range: [0,∞) with detailed working',
                'status' => 'approved',
                'admin_feedback' => 'Good domain-range problem',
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
                'topic_name' => 'Area of Triangle',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 4,
                'question_text' => 'Find area of triangle with vertices A(1,2), B(3,4), C(5,1)',
                'answer' => 'Using coordinate formula: Area = 5 square units with complete calculation',
                'status' => 'approved',
                'admin_feedback' => 'Coordinate geometry application',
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

        echo "Created " . count($questions) . " Mathematics questions successfully!\n";
        echo "Questions distribution:\n";
        echo "- 6 questions of 1 mark each (6 marks total)\n";
        echo "- 4 questions of 2 marks each (8 marks total)\n";
        echo "- 4 questions of 3 marks each (12 marks total)\n";
        echo "- 2 questions of 4 marks each (8 marks total)\n";
        echo "- 3 questions of 5 marks each (15 marks total)\n";
        echo "Total: 49 marks available per set\n";
        echo "You can now select combinations to reach exactly 100 marks!\n";
    }
}
