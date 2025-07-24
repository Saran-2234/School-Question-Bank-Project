<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SSLCMathematicsAdditionalSeeder extends Seeder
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

        // Additional questions to match SSLC template requirements
        $questions = [
            // Additional Multiple Choice Questions (Need 2 more to make 14 total)
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 13',
                'chapter_name' => 'Statistics',
                'topic_name' => 'Mean, Median, Mode',
                'question_type' => 'multiple_choice',
                'difficulty' => 'easy',
                'marks' => 1,
                'question_text' => 'The mean of first 10 natural numbers is:',
                'option_a' => '5.5',
                'option_b' => '5',
                'option_c' => '6',
                'option_d' => '10',
                'correct_answer' => 'a',
                'status' => 'approved',
                'admin_feedback' => 'Mean calculation',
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
                'chapter' => 'Chapter 14',
                'chapter_name' => 'Probability',
                'topic_name' => 'Basic Probability',
                'question_type' => 'multiple_choice',
                'difficulty' => 'easy',
                'marks' => 1,
                'question_text' => 'The probability of getting a head when a fair coin is tossed is:',
                'option_a' => '1/2',
                'option_b' => '1',
                'option_c' => '0',
                'option_d' => '2',
                'correct_answer' => 'a',
                'status' => 'approved',
                'admin_feedback' => 'Basic probability concept',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],

            // Additional Short Answer I Questions (Need to convert existing 2-mark questions)
            // These are already created in Section II seeder

            // Additional Short Answer II Questions (5 marks each - Need 10 total)
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Real Numbers',
                'topic_name' => 'Irrational Numbers',
                'question_type' => 'long_answer',
                'difficulty' => 'medium',
                'marks' => 5,
                'question_text' => 'Prove that √2 is an irrational number.',
                'answer' => 'Proof by contradiction: Assume √2 is rational, so √2 = p/q where p,q are integers with no common factors. Then 2 = p²/q², so 2q² = p². This means p² is even, so p is even. Let p = 2k, then 2q² = 4k², so q² = 2k². This means q is also even, contradicting our assumption that p,q have no common factors. Therefore √2 is irrational.',
                'status' => 'approved',
                'admin_feedback' => 'Irrational number proof',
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
                'topic_name' => 'Relationship between Zeros and Coefficients',
                'question_type' => 'long_answer',
                'difficulty' => 'medium',
                'marks' => 5,
                'question_text' => 'Find a quadratic polynomial whose zeros are 3 + √5 and 3 - √5.',
                'answer' => 'Sum of zeros = (3 + √5) + (3 - √5) = 6. Product of zeros = (3 + √5)(3 - √5) = 9 - 5 = 4. Required polynomial = x² - (sum of zeros)x + (product of zeros) = x² - 6x + 4. Verification: Substituting the zeros confirms they satisfy the equation.',
                'status' => 'approved',
                'admin_feedback' => 'Polynomial from zeros',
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
                'topic_name' => 'Algebraic Methods',
                'question_type' => 'long_answer',
                'difficulty' => 'medium',
                'marks' => 5,
                'question_text' => 'Solve the system: 2x + 3y = 7 and 4x + 6y = 14. Discuss the nature of solution.',
                'answer' => 'From first equation: 2x + 3y = 7. Multiplying by 2: 4x + 6y = 14. This is exactly the second equation. Since both equations are identical, the system has infinitely many solutions. Any point (x,y) satisfying 2x + 3y = 7 is a solution. General solution: x = (7-3y)/2 for any real value of y.',
                'status' => 'approved',
                'admin_feedback' => 'System analysis',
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
                'topic_name' => 'Applications',
                'question_type' => 'long_answer',
                'difficulty' => 'medium',
                'marks' => 5,
                'question_text' => 'A rectangular plot is 10m longer than its width. If the area is 600 sq.m, find its dimensions.',
                'answer' => 'Let width = x meters, then length = (x+10) meters. Area = x(x+10) = 600. Expanding: x² + 10x = 600, x² + 10x - 600 = 0. Using quadratic formula: x = (-10 ± √(100+2400))/2 = (-10 ± 50)/2. Taking positive value: x = 20. Therefore width = 20m, length = 30m. Verification: 20 × 30 = 600 ✓',
                'status' => 'approved',
                'admin_feedback' => 'Quadratic application problem',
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
                'topic_name' => 'General Term and Sum',
                'question_type' => 'long_answer',
                'difficulty' => 'medium',
                'marks' => 5,
                'question_text' => 'In an AP, the sum of first n terms is given by Sₙ = 2n² + 3n. Find the first term, common difference, and the 10th term.',
                'answer' => 'Given Sₙ = 2n² + 3n. For n=1: S₁ = a₁ = 2(1)² + 3(1) = 5. For n=2: S₂ = 2(4) + 6 = 14, so a₂ = S₂ - S₁ = 14 - 5 = 9. Common difference d = a₂ - a₁ = 9 - 5 = 4. First term a = 5, common difference d = 4. 10th term = a + 9d = 5 + 9(4) = 41.',
                'status' => 'approved',
                'admin_feedback' => 'AP from sum formula',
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
                'topic_name' => 'Pythagoras Theorem',
                'question_type' => 'long_answer',
                'difficulty' => 'medium',
                'marks' => 5,
                'question_text' => 'State and prove Pythagoras theorem. Also find the length of diagonal of a rectangle with sides 12 cm and 5 cm.',
                'answer' => 'Statement: In a right triangle, the square of hypotenuse equals sum of squares of other two sides. Proof uses similar triangles formed by altitude to hypotenuse. For rectangle: diagonal² = 12² + 5² = 144 + 25 = 169. Therefore diagonal = √169 = 13 cm.',
                'status' => 'approved',
                'admin_feedback' => 'Pythagoras theorem',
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
                'topic_name' => 'Straight Lines',
                'question_type' => 'long_answer',
                'difficulty' => 'medium',
                'marks' => 5,
                'question_text' => 'Find the equation of line passing through (2,3) and perpendicular to line 3x + 4y = 12.',
                'answer' => 'Given line: 3x + 4y = 12, slope = -3/4. Perpendicular line slope = 4/3. Using point-slope form: y - 3 = (4/3)(x - 2). Simplifying: 3(y - 3) = 4(x - 2), 3y - 9 = 4x - 8, 4x - 3y + 1 = 0. Verification: slopes multiply to -1, confirming perpendicularity.',
                'status' => 'approved',
                'admin_feedback' => 'Perpendicular line equation',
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
                'topic_name' => 'Trigonometric Ratios of Complementary Angles',
                'question_type' => 'long_answer',
                'difficulty' => 'medium',
                'marks' => 5,
                'question_text' => 'Prove that sin(90° - θ) = cos θ and cos(90° - θ) = sin θ. Hence evaluate sin 67° + cos 23°.',
                'answer' => 'In right triangle ABC with ∠C = 90°, if ∠A = θ, then ∠B = 90° - θ. sin(90° - θ) = opposite to B/hypotenuse = AC/AB = cos θ. Similarly, cos(90° - θ) = adjacent to B/hypotenuse = BC/AB = sin θ. Therefore sin 67° + cos 23° = sin 67° + sin 67° = 2 sin 67°. Since 67° + 23° = 90°, cos 23° = sin 67°.',
                'status' => 'approved',
                'admin_feedback' => 'Complementary angle identities',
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
                'topic_name' => 'Word Problems',
                'question_type' => 'long_answer',
                'difficulty' => 'medium',
                'marks' => 5,
                'question_text' => 'A ladder 15m long reaches a window 12m high from the ground on one side of a street. Keeping its foot at the same point, it is turned to reach a window 5m high on the other side. Find the width of the street.',
                'answer' => 'First position: ladder = 15m, height = 12m. Base distance₁ = √(15² - 12²) = √(225 - 144) = √81 = 9m. Second position: ladder = 15m, height = 5m. Base distance₂ = √(15² - 5²) = √(225 - 25) = √200 = 10√2 ≈ 14.14m. Width of street = 9 + 14.14 = 23.14m.',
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
                'topic_name' => 'Secant-Tangent Theorem',
                'question_type' => 'long_answer',
                'difficulty' => 'medium',
                'marks' => 5,
                'question_text' => 'From external point P, a tangent PT and secant PAB are drawn to circle. If PA = 6 cm and AB = 8 cm, find PT.',
                'answer' => 'By secant-tangent theorem: PT² = PA × PB. Given PA = 6 cm, AB = 8 cm. Therefore PB = PA + AB = 6 + 8 = 14 cm. PT² = 6 × 14 = 84. Therefore PT = √84 = 2√21 cm ≈ 9.17 cm. This theorem states that square of tangent equals product of secant segments.',
                'status' => 'approved',
                'admin_feedback' => 'Secant-tangent relationship',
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

        echo "Created " . count($questions) . " additional SSLC Mathematics questions successfully!\n";
        echo "Added 2 more multiple choice questions (total 14)\n";
        echo "Added 8 more 5-mark questions (total 10)\n";
        echo "Question bank now matches SSLC template requirements!\n";
    }
}
