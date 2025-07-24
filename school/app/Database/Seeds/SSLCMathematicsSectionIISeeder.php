<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SSLCMathematicsSectionIISeeder extends Seeder
{
    public function run()
    {
        // Get school and staff IDs
        $schoolModel = new \App\Models\SchoolModel();
        $userModel = new \App\Models\UserModel();
        
        $school = $schoolModel->first();
        $staffUsers = $userModel->where('status', 'active')->findAll();
        
        if (!$school || empty($staffUsers)) {
            echo "Please run SchoolSeeder and UserSeeder first!\n";
            return;
        }

        // SECTION II - Short Answer Questions (2 marks each) - Need to provide options, select 2
        $questions = [
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Real Numbers',
                'topic_name' => 'Fundamental Theorem of Arithmetic',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'Express 140 as a product of its prime factors.',
                'answer' => '140 = 2² × 5 × 7. Working: 140 = 4 × 35 = 4 × 5 × 7 = 2² × 5 × 7',
                'status' => 'approved',
                'admin_feedback' => 'Prime factorization problem',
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
                'chapter_name' => 'Polynomials',
                'topic_name' => 'Zeros of Polynomial',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'Find the zeros of polynomial p(x) = x² - 5x + 6.',
                'answer' => 'x² - 5x + 6 = 0, (x-2)(x-3) = 0, Therefore zeros are x = 2 and x = 3',
                'status' => 'approved',
                'admin_feedback' => 'Polynomial zeros calculation',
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
                'chapter_name' => 'Pair of Linear Equations',
                'topic_name' => 'Substitution Method',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'Solve: x + y = 5 and 2x - y = 1 by substitution method.',
                'answer' => 'From equation 1: y = 5-x. Substituting in equation 2: 2x-(5-x) = 1, 3x = 6, x = 2. Therefore y = 3. Solution: x = 2, y = 3',
                'status' => 'approved',
                'admin_feedback' => 'Linear equations solving',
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
                'chapter' => 'Chapter 4',
                'chapter_name' => 'Quadratic Equations',
                'topic_name' => 'Quadratic Formula',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'Solve x² - 4x + 3 = 0 using quadratic formula.',
                'answer' => 'Using x = (-b ± √(b²-4ac))/2a where a=1, b=-4, c=3. x = (4 ± √(16-12))/2 = (4 ± 2)/2. Therefore x = 3 or x = 1',
                'status' => 'approved',
                'admin_feedback' => 'Quadratic formula application',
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
                'chapter' => 'Chapter 5',
                'chapter_name' => 'Arithmetic Progressions',
                'topic_name' => 'Sum of n Terms',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'Find the sum of first 10 terms of AP: 3, 7, 11, 15, ...',
                'answer' => 'a = 3, d = 4, n = 10. Using Sₙ = n/2[2a + (n-1)d] = 10/2[6 + 9×4] = 5[6 + 36] = 5 × 42 = 210',
                'status' => 'approved',
                'admin_feedback' => 'AP sum formula',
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
                'chapter' => 'Chapter 6',
                'chapter_name' => 'Triangles',
                'topic_name' => 'Basic Proportionality Theorem',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'State and prove Basic Proportionality Theorem (Thales Theorem).',
                'answer' => 'Statement: If a line is drawn parallel to one side of a triangle, then it divides the other two sides proportionally. Proof involves similar triangles and area relationships.',
                'status' => 'approved',
                'admin_feedback' => 'Geometry theorem',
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
                'chapter' => 'Chapter 7',
                'chapter_name' => 'Coordinate Geometry',
                'topic_name' => 'Section Formula',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'Find the coordinates of point that divides line segment joining (2,3) and (6,7) in ratio 1:3.',
                'answer' => 'Using section formula: ((m₁x₂+m₂x₁)/(m₁+m₂), (m₁y₂+m₂y₁)/(m₁+m₂)) = ((1×6+3×2)/(1+3), (1×7+3×3)/(1+3)) = (12/4, 16/4) = (3, 4)',
                'status' => 'approved',
                'admin_feedback' => 'Section formula application',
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
                'chapter' => 'Chapter 8',
                'chapter_name' => 'Introduction to Trigonometry',
                'topic_name' => 'Trigonometric Values',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'Find the value of sin 30° + cos 60° - tan 45°.',
                'answer' => 'sin 30° = 1/2, cos 60° = 1/2, tan 45° = 1. Therefore: 1/2 + 1/2 - 1 = 1 - 1 = 0',
                'status' => 'approved',
                'admin_feedback' => 'Trigonometric values',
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
                'chapter' => 'Chapter 9',
                'chapter_name' => 'Applications of Trigonometry',
                'topic_name' => 'Angle of Depression',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'From the top of a 20m high building, the angle of depression to a point on ground is 30°. Find the distance of the point from the base.',
                'answer' => 'Let distance = x. tan 30° = 20/x, 1/√3 = 20/x, x = 20√3 meters',
                'status' => 'approved',
                'admin_feedback' => 'Trigonometry application',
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
                'chapter' => 'Chapter 10',
                'chapter_name' => 'Circles',
                'topic_name' => 'Tangent Length',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'Find the length of tangent from external point P(5,0) to circle x² + y² = 9.',
                'answer' => 'Circle center O(0,0), radius r = 3. Distance OP = 5. Tangent length = √(OP² - r²) = √(25 - 9) = √16 = 4',
                'status' => 'approved',
                'admin_feedback' => 'Tangent length calculation',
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
                'chapter' => 'Chapter 11',
                'chapter_name' => 'Areas Related to Circles',
                'topic_name' => 'Sector Area',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'Find the area of sector of circle with radius 7 cm and central angle 60°.',
                'answer' => 'Area of sector = (θ/360°) × πr² = (60°/360°) × π × 7² = (1/6) × π × 49 = 49π/6 cm²',
                'status' => 'approved',
                'admin_feedback' => 'Sector area calculation',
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
                'chapter' => 'Chapter 12',
                'chapter_name' => 'Surface Areas and Volumes',
                'topic_name' => 'Combination of Solids',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'A cone of height 12 cm and base radius 5 cm is placed on a cylinder of same radius and height 8 cm. Find total surface area.',
                'answer' => 'Cylinder CSA = 2πrh = 2π×5×8 = 80π. Cone CSA = πrl where l = √(12²+5²) = 13, so πrl = π×5×13 = 65π. Base area = π×5² = 25π. Total = 80π + 65π + 25π = 170π cm²',
                'status' => 'approved',
                'admin_feedback' => 'Combined solid surface area',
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

        echo "Created " . count($questions) . " SSLC Mathematics Section II questions successfully!\n";
        echo "Section II: 12 questions of 2 marks each (24 marks total)\n";
        echo "Students need to select any 2 questions from these 12\n";
        echo "Covers short answer questions from all SSLC chapters\n";
    }
}
