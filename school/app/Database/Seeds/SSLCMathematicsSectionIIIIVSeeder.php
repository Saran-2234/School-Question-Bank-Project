<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SSLCMathematicsSectionIIIIVSeeder extends Seeder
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

        // SECTION III & IV - Long Answer Questions
        $questions = [
            // SECTION III - 3 marks questions (Answer any 3 out of 5)
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Real Numbers',
                'topic_name' => 'Euclid\'s Division Algorithm',
                'question_type' => 'long_answer',
                'difficulty' => 'medium',
                'marks' => 3,
                'question_text' => 'Use Euclid\'s division algorithm to find HCF of 867 and 255.',
                'answer' => '867 = 255 × 3 + 102, 255 = 102 × 2 + 51, 102 = 51 × 2 + 0. Therefore HCF(867, 255) = 51. Complete step-by-step division process shown.',
                'status' => 'approved',
                'admin_feedback' => 'Euclid\'s algorithm application',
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
                'topic_name' => 'Division Algorithm',
                'question_type' => 'long_answer',
                'difficulty' => 'medium',
                'marks' => 3,
                'question_text' => 'Divide polynomial 2x⁴ + x³ - 14x² + 5x + 6 by x² + 2x - 3 and verify division algorithm.',
                'answer' => 'Using long division: Quotient = 2x² - 3x - 2, Remainder = 7x. Verification: Dividend = Divisor × Quotient + Remainder. Complete division steps shown.',
                'status' => 'approved',
                'admin_feedback' => 'Polynomial division',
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
                'topic_name' => 'Cross Multiplication Method',
                'question_type' => 'long_answer',
                'difficulty' => 'medium',
                'marks' => 3,
                'question_text' => 'Solve using cross multiplication method: 2x + 3y = 11 and 2x - 4y = -24.',
                'answer' => 'Using cross multiplication: x/(3×(-24) - 11×(-4)) = y/(11×2 - (-24)×2) = 1/(2×(-4) - 3×2). Solving: x = -1, y = 5. Complete verification included.',
                'status' => 'approved',
                'admin_feedback' => 'Cross multiplication method',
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
                'topic_name' => 'Word Problems',
                'question_type' => 'long_answer',
                'difficulty' => 'medium',
                'marks' => 3,
                'question_text' => 'The sum of squares of two consecutive positive integers is 365. Find the integers.',
                'answer' => 'Let integers be x and x+1. Then x² + (x+1)² = 365. Expanding: 2x² + 2x + 1 = 365, 2x² + 2x - 364 = 0, x² + x - 182 = 0. Solving: x = 13. Therefore integers are 13 and 14.',
                'status' => 'approved',
                'admin_feedback' => 'Quadratic word problem',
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
                'topic_name' => 'AP Word Problems',
                'question_type' => 'long_answer',
                'difficulty' => 'medium',
                'marks' => 3,
                'question_text' => 'The sum of first n terms of an AP is 3n² + 5n. Find the AP and its 20th term.',
                'answer' => 'Given Sₙ = 3n² + 5n. For n=1: S₁ = a₁ = 8. For n=2: S₂ = 22, so a₂ = 14. Common difference d = 6. AP: 8, 14, 20, 26, ... 20th term = a + 19d = 8 + 19×6 = 122.',
                'status' => 'approved',
                'admin_feedback' => 'AP from sum formula',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],

            // SECTION IV - 5 marks questions (Answer any 4 out of 6)
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 6',
                'chapter_name' => 'Triangles',
                'topic_name' => 'Similarity Proofs',
                'question_type' => 'essay',
                'difficulty' => 'hard',
                'marks' => 5,
                'question_text' => 'Prove that if a perpendicular is drawn from the vertex of the right angle to the hypotenuse, then triangles on both sides are similar to the whole triangle and to each other.',
                'answer' => 'Complete proof using AA similarity criterion. Shows △ABC ~ △ADB ~ △BDC where D is foot of perpendicular from A to BC in right triangle ABC. Includes all angle relationships and similarity ratios.',
                'status' => 'approved',
                'admin_feedback' => 'Advanced similarity proof',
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
                'topic_name' => 'Area of Triangle',
                'question_type' => 'essay',
                'difficulty' => 'hard',
                'marks' => 5,
                'question_text' => 'Find the area of triangle formed by points A(1,1), B(4,6), C(8,4). Also find the equation of line through A parallel to BC.',
                'answer' => 'Area = ½|x₁(y₂-y₃) + x₂(y₃-y₁) + x₃(y₁-y₂)| = ½|1(6-4) + 4(4-1) + 8(1-6)| = ½|2 + 12 - 40| = 13. Slope of BC = -2/4 = -1/2. Line through A: y-1 = -1/2(x-1), i.e., x + 2y = 3.',
                'status' => 'approved',
                'admin_feedback' => 'Coordinate geometry application',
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
                'topic_name' => 'Trigonometric Identities',
                'question_type' => 'essay',
                'difficulty' => 'hard',
                'marks' => 5,
                'question_text' => 'Prove that (sin θ + cos θ)² + (sin θ - cos θ)² = 2. Also find the value of sin⁶θ + cos⁶θ.',
                'answer' => 'LHS = sin²θ + 2sinθcosθ + cos²θ + sin²θ - 2sinθcosθ + cos²θ = 2(sin²θ + cos²θ) = 2×1 = 2 = RHS. For second part: sin⁶θ + cos⁶θ = (sin²θ)³ + (cos²θ)³ = (sin²θ + cos²θ)³ - 3sin²θcos²θ(sin²θ + cos²θ) = 1 - 3sin²θcos²θ.',
                'status' => 'approved',
                'admin_feedback' => 'Trigonometric identity proof',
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
                'topic_name' => 'Heights and Distances',
                'question_type' => 'essay',
                'difficulty' => 'hard',
                'marks' => 5,
                'question_text' => 'A tower stands vertically on the ground. From two points on the ground at distances a and b from the foot of the tower, the angles of elevation are complementary. Prove that the height of tower is √(ab).',
                'answer' => 'Let height = h, angles be θ and (90°-θ). From first point: tan θ = h/a, so h = a tan θ. From second point: tan(90°-θ) = cot θ = h/b, so h = b cot θ = b/tan θ. Therefore h² = a tan θ × b/tan θ = ab. Hence h = √(ab).',
                'status' => 'approved',
                'admin_feedback' => 'Advanced trigonometry problem',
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
                'topic_name' => 'Tangent Properties',
                'question_type' => 'essay',
                'difficulty' => 'hard',
                'marks' => 5,
                'question_text' => 'Prove that tangent segments drawn from an external point to a circle are equal. Also solve: Two tangents PA and PB are drawn from external point P to circle with center O. If ∠APB = 60°, find ∠AOB.',
                'answer' => 'Proof: In △OAP and △OBP, OA = OB (radii), OP = OP (common), ∠OAP = ∠OBP = 90°. By RHS, △OAP ≅ △OBP. Hence PA = PB. For second part: In quadrilateral OAPB, ∠OAP + ∠APB + ∠PBO + ∠AOB = 360°. So 90° + 60° + 90° + ∠AOB = 360°. Therefore ∠AOB = 120°.',
                'status' => 'approved',
                'admin_feedback' => 'Circle theorem proof and application',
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
                'topic_name' => 'Area Problems',
                'question_type' => 'essay',
                'difficulty' => 'hard',
                'marks' => 5,
                'question_text' => 'A horse is tied to one corner of a square plot of side 15m by a rope 7m long. Find the area that the horse can graze. Also find the area it cannot graze.',
                'answer' => 'Horse can graze in a quarter circle of radius 7m. Grazeable area = ¼π(7)² = 49π/4 m². Total plot area = 15² = 225 m². Area that cannot be grazed = 225 - 49π/4 = (900 - 49π)/4 m². Numerical values: Grazeable ≈ 38.48 m², Cannot graze ≈ 186.52 m².',
                'status' => 'approved',
                'admin_feedback' => 'Practical area application',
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

        echo "Created " . count($questions) . " SSLC Mathematics Section III & IV questions successfully!\n";
        echo "Section III: 5 questions of 3 marks each (Answer any 3 = 9 marks)\n";
        echo "Section IV: 6 questions of 5 marks each (Answer any 4 = 20 marks)\n";
        echo "Total sections coverage complete for SSLC Mathematics!\n";
    }
}
