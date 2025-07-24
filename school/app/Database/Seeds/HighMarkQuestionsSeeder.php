<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class HighMarkQuestionsSeeder extends Seeder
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

        // High mark questions for flexible combinations
        $questions = [
            // 6 Mark Questions
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Sets and Functions',
                'topic_name' => 'Advanced Function Theory',
                'question_type' => 'long_answer',
                'difficulty' => 'hard',
                'marks' => 6,
                'question_text' => 'Prove that every finite set is bounded and find the supremum and infimum',
                'answer' => 'Complete proof with examples showing boundedness of finite sets and calculation of sup/inf',
                'status' => 'approved',
                'admin_feedback' => 'Advanced set theory question',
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
                'topic_name' => 'Advanced Matrix Theory',
                'question_type' => 'long_answer',
                'difficulty' => 'hard',
                'marks' => 6,
                'question_text' => 'Find the inverse of a 3x3 matrix using adjoint method and verify the result',
                'answer' => 'Complete solution showing adjoint calculation, determinant, and verification A⁻¹A = I',
                'status' => 'approved',
                'admin_feedback' => 'Comprehensive matrix operations',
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
                'topic_name' => 'Advanced Conic Sections',
                'question_type' => 'long_answer',
                'difficulty' => 'hard',
                'marks' => 6,
                'question_text' => 'Derive the equation of ellipse and find its eccentricity, foci, and directrices',
                'answer' => 'Complete derivation of x²/a² + y²/b² = 1 with all geometric properties',
                'status' => 'approved',
                'admin_feedback' => 'Comprehensive ellipse theory',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],

            // 8 Mark Questions
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Sets and Functions',
                'topic_name' => 'Function Analysis',
                'question_type' => 'essay',
                'difficulty' => 'hard',
                'marks' => 8,
                'question_text' => 'Analyze the continuity and differentiability of piecewise functions with detailed examples',
                'answer' => 'Complete analysis with multiple examples, limit calculations, and graphical representations',
                'status' => 'approved',
                'admin_feedback' => 'Advanced calculus application',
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
                'topic_name' => 'System Analysis',
                'question_type' => 'essay',
                'difficulty' => 'hard',
                'marks' => 8,
                'question_text' => 'Solve system of linear equations using multiple methods and compare their efficiency',
                'answer' => 'Solutions using Gaussian elimination, Cramer\'s rule, and matrix inversion with comparison',
                'status' => 'approved',
                'admin_feedback' => 'Comprehensive system solving',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],

            // 10 Mark Questions (Ultimate high-value questions)
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 3',
                'chapter_name' => 'Coordinate Geometry',
                'topic_name' => 'Complete Geometric Analysis',
                'question_type' => 'essay',
                'difficulty' => 'hard',
                'marks' => 10,
                'question_text' => 'Comprehensive analysis of all conic sections: derive equations, find properties, and solve application problems',
                'answer' => 'Complete treatment of circle, parabola, ellipse, and hyperbola with derivations, properties, and applications',
                'status' => 'approved',
                'admin_feedback' => 'Ultimate comprehensive question',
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
                'topic_name' => 'Advanced Algebraic Structures',
                'question_type' => 'essay',
                'difficulty' => 'hard',
                'marks' => 10,
                'question_text' => 'Comprehensive study of polynomial equations: factorization, roots, and applications in real-world problems',
                'answer' => 'Complete analysis including synthetic division, rational root theorem, and practical applications',
                'status' => 'approved',
                'admin_feedback' => 'Ultimate algebra question',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],

            // Additional varied mark questions for flexibility
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Sets and Functions',
                'topic_name' => 'Set Theory Applications',
                'question_type' => 'long_answer',
                'difficulty' => 'medium',
                'marks' => 7,
                'question_text' => 'Apply set theory to solve probability problems with Venn diagrams',
                'answer' => 'Complete solution using set operations and probability calculations',
                'status' => 'approved',
                'admin_feedback' => 'Good application question',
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
                'topic_name' => 'Optimization Problems',
                'question_type' => 'long_answer',
                'difficulty' => 'medium',
                'marks' => 9,
                'question_text' => 'Solve optimization problems using algebraic methods and graphical analysis',
                'answer' => 'Complete solution with algebraic manipulation and graphical verification',
                'status' => 'approved',
                'admin_feedback' => 'Practical optimization question',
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

        echo "Created " . count($questions) . " high-mark Mathematics questions successfully!\n";
        echo "High-mark questions distribution:\n";
        echo "- 3 questions of 6 marks each (18 marks)\n";
        echo "- 2 questions of 8 marks each (16 marks)\n";
        echo "- 2 questions of 10 marks each (20 marks)\n";
        echo "- 1 question of 7 marks (7 marks)\n";
        echo "- 1 question of 9 marks (9 marks)\n";
        echo "Total additional: 70 marks\n";
        echo "Now you have plenty of combinations to reach exactly 100 marks!\n";
    }
}
