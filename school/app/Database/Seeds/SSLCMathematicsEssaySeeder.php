<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SSLCMathematicsEssaySeeder extends Seeder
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

        // Essay Type Questions (8 marks each) - Part IV
        $questions = [
            [
                'school_id' => $school['id'],
                'staff_id' => $staffUsers[0]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 11',
                'chapter_name' => 'Constructions',
                'topic_name' => 'Division of Line Segment',
                'question_type' => 'essay',
                'difficulty' => 'hard',
                'marks' => 8,
                'question_text' => 'Construct a triangle ABC with sides BC = 6 cm, AB = 5 cm and AC = 4 cm. Then construct a triangle whose sides are 3/4 of the corresponding sides of triangle ABC. Justify the construction.',
                'answer' => 'Step 1: Draw BC = 6 cm. Step 2: With B as center, draw arc of radius 5 cm. Step 3: With C as center, draw arc of radius 4 cm. Step 4: Mark intersection as A and join AB, AC. Step 5: Draw ray BX making acute angle with BC. Step 6: Mark 4 equal divisions on BX (since 4 is larger of 3,4). Step 7: Join B₄C. Step 8: From B₃, draw line parallel to B₄C meeting BC at C\'. Step 9: From C\', draw line parallel to CA meeting BA at A\'. Triangle A\'BC\' is required triangle. Justification: By basic proportionality theorem, A\'B/AB = BC\'/BC = A\'C\'/AC = 3/4.',
                'status' => 'approved',
                'admin_feedback' => 'Construction with scale factor',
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
                'chapter_name' => 'Areas Related to Circles',
                'topic_name' => 'Combination of Figures',
                'question_type' => 'essay',
                'difficulty' => 'hard',
                'marks' => 8,
                'question_text' => 'A horse is tied to one corner of a square plot of side 15m by a rope 7m long. Find the area that can be grazed by the horse if the horse is tied at (i) inside the plot (ii) outside the plot.',
                'answer' => '(i) Inside the plot: Horse can graze a quarter circle of radius 7m. Area = (1/4)π(7)² = (49π/4) = 12.25π sq.m ≈ 38.48 sq.m. (ii) Outside the plot: Horse can graze three-quarters of circle of radius 7m. Area = (3/4)π(7)² = (147π/4) = 36.75π sq.m ≈ 115.44 sq.m. The difference occurs because inside the plot, two sides of square restrict movement, while outside only one side restricts movement.',
                'status' => 'approved',
                'admin_feedback' => 'Area calculation with constraints',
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
                'chapter' => 'Chapter 13',
                'chapter_name' => 'Surface Areas and Volumes',
                'topic_name' => 'Combination of Solids',
                'question_type' => 'essay',
                'difficulty' => 'hard',
                'marks' => 8,
                'question_text' => 'A solid toy is in the form of a hemisphere surmounted by a right circular cone. Height of cone is 2 cm and diameter of base is 4 cm. Determine the volume of the toy. If a right circular cylinder circumscribes the toy, find the difference of their volumes.',
                'answer' => 'Given: Radius = 2 cm, height of cone = 2 cm. Volume of hemisphere = (2/3)πr³ = (2/3)π(2)³ = (16π/3) cu.cm. Volume of cone = (1/3)πr²h = (1/3)π(2)²(2) = (8π/3) cu.cm. Total volume of toy = (16π/3) + (8π/3) = (24π/3) = 8π cu.cm. Circumscribing cylinder: radius = 2 cm, height = 2 + 2 = 4 cm. Volume of cylinder = πr²h = π(2)²(4) = 16π cu.cm. Difference = 16π - 8π = 8π cu.cm ≈ 25.13 cu.cm.',
                'status' => 'approved',
                'admin_feedback' => 'Volume of composite solid',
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
                'chapter_name' => 'Statistics',
                'topic_name' => 'Mean of Grouped Data',
                'question_type' => 'essay',
                'difficulty' => 'hard',
                'marks' => 8,
                'question_text' => 'The following table shows the distribution of heights of 60 students. Find the mean height using step deviation method. Also find the modal class and median class.',
                'answer' => 'Class intervals: 150-155, 155-160, 160-165, 165-170, 170-175, 175-180. Frequencies: 15, 13, 20, 8, 2, 2. For step deviation method: Choose A = 162.5 (middle of 160-165), h = 5. Calculate uᵢ = (xᵢ - A)/h for each class. Find Σfᵢuᵢ and apply formula: Mean = A + h(Σfᵢuᵢ/Σfᵢ). Modal class: 160-165 (highest frequency 20). For median: N/2 = 30. Cumulative frequency shows median lies in 160-165 class. Median class: 160-165.',
                'status' => 'approved',
                'admin_feedback' => 'Statistics comprehensive problem',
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

        echo "Created " . count($questions) . " SSLC Mathematics Essay Type questions successfully!\n";
        echo "Part IV: 4 Essay Type questions (8 marks each) = 32 marks\n";
        echo "These are comprehensive questions requiring detailed solutions\n";
    }
}
