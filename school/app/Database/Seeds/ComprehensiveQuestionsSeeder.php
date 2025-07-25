<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ComprehensiveQuestionsSeeder extends Seeder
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
            
            // Create questions for different subjects
            $this->createMathematicsQuestions($school['id'], $staffUsers);
            $this->createEnglishQuestions($school['id'], $staffUsers);
            $this->createScienceQuestions($school['id'], $staffUsers);
            $this->createSocialScienceQuestions($school['id'], $staffUsers);
            $this->createPhysicsQuestions($school['id'], $staffUsers);
            $this->createChemistryQuestions($school['id'], $staffUsers);
            $this->createBiologyQuestions($school['id'], $staffUsers);
            $this->createComputerScienceQuestions($school['id'], $staffUsers);
        }

        echo "Comprehensive questions database created successfully!\n";
    }

    private function createMathematicsQuestions($schoolId, $staffUsers)
    {
        $questions = [
            // Grade 6 Mathematics - MCQ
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
            // Grade 8 Mathematics - MCQ
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 8,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Rational Numbers',
                'topic_name' => 'Operations on Rational Numbers',
                'question_type' => 'multiple_choice',
                'difficulty' => 'medium',
                'marks' => 1,
                'question_text' => 'What is (-3/4) + (5/6)?',
                'option_a' => '1/12',
                'option_b' => '-1/12',
                'option_c' => '2/12',
                'option_d' => '-2/12',
                'correct_answer' => 'a',
                'answer' => null,
                'status' => 'pending',
                'admin_feedback' => null,
                'reviewed_by' => null,
                'reviewed_at' => null
            ],
            // Grade 6 Mathematics - Short Answer
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 6,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 2',
                'chapter_name' => 'Whole Numbers',
                'topic_name' => 'Properties of Addition',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'Find the sum using properties: 297 + 0 + 703',
                'option_a' => null,
                'option_b' => null,
                'option_c' => null,
                'option_d' => null,
                'correct_answer' => null,
                'answer' => '1000 (Using commutative and identity properties: 297 + 703 + 0 = 1000 + 0 = 1000)',
                'status' => 'approved',
                'admin_feedback' => 'Tests understanding of number properties',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s')
            ],
            // Grade 8 Mathematics
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 8,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Rational Numbers',
                'topic_name' => 'Operations on Rational Numbers',
                'question_type' => 'multiple_choice',
                'difficulty' => 'medium',
                'marks' => 1,
                'question_text' => 'What is (-3/4) + (5/6)?',
                'option_a' => '1/12',
                'option_b' => '-1/12',
                'option_c' => '2/12',
                'option_d' => '-2/12',
                'correct_answer' => 'a',
                'status' => 'pending',
                'admin_feedback' => null,
                'reviewed_by' => null,
                'reviewed_at' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 8,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 3',
                'chapter_name' => 'Understanding Quadrilaterals',
                'topic_name' => 'Properties of Parallelogram',
                'question_type' => 'long_answer',
                'difficulty' => 'hard',
                'marks' => 5,
                'question_text' => 'Prove that the diagonals of a parallelogram bisect each other.',
                'answer' => 'Given: ABCD is a parallelogram with diagonals AC and BD intersecting at O.\nTo Prove: O is the midpoint of both AC and BD.\nProof: In triangles AOB and COD:\n∠AOB = ∠COD (vertically opposite angles)\nAB = CD (opposite sides of parallelogram)\n∠BAO = ∠DCO (alternate angles, AB || CD)\nTherefore, △AOB ≅ △COD (ASA)\nHence, AO = CO and BO = DO\nTherefore, O is the midpoint of both diagonals.',
                'status' => 'approved',
                'admin_feedback' => 'Excellent geometry proof question',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            // Grade 10 Mathematics
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 10,
                'subject' => 'Mathematics',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Real Numbers',
                'topic_name' => 'Euclid\'s Division Algorithm',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 3,
                'question_text' => 'Use Euclid\'s division algorithm to find the HCF of 135 and 225.',
                'answer' => '225 = 135 × 1 + 90\n135 = 90 × 1 + 45\n90 = 45 × 2 + 0\nTherefore, HCF(135, 225) = 45',
                'status' => 'approved',
                'admin_feedback' => 'Good application of Euclid\'s algorithm',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('questions')->insertBatch($questions);
        echo "Mathematics questions created.\n";
    }

    private function createEnglishQuestions($schoolId, $staffUsers)
    {
        $questions = [
            // Grade 6 English
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 6,
                'subject' => 'English',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Grammar',
                'topic_name' => 'Parts of Speech',
                'question_type' => 'multiple_choice',
                'difficulty' => 'easy',
                'marks' => 1,
                'question_text' => 'Identify the noun in the sentence: "The beautiful flower bloomed in the garden."',
                'option_a' => 'beautiful',
                'option_b' => 'flower',
                'option_c' => 'bloomed',
                'option_d' => 'garden',
                'correct_answer' => 'b',
                'status' => 'approved',
                'admin_feedback' => 'Good basic grammar question',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 7,
                'subject' => 'English',
                'chapter' => 'Chapter 2',
                'chapter_name' => 'Reading Comprehension',
                'topic_name' => 'Main Idea',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 3,
                'question_text' => 'Read the passage and answer: "The rainforest is home to millions of species. Many animals depend on trees for shelter and food. Deforestation threatens their survival." What is the main idea of this passage?',
                'answer' => 'The main idea is that deforestation threatens the survival of millions of species in the rainforest who depend on trees for shelter and food.',
                'status' => 'pending',
                'admin_feedback' => null,
                'reviewed_by' => null,
                'reviewed_at' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 8,
                'subject' => 'English',
                'chapter' => 'Chapter 3',
                'chapter_name' => 'Poetry',
                'topic_name' => 'Literary Devices',
                'question_type' => 'multiple_choice',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'What literary device is used in "The wind whispered through the trees"?',
                'option_a' => 'Metaphor',
                'option_b' => 'Simile',
                'option_c' => 'Personification',
                'option_d' => 'Alliteration',
                'correct_answer' => 'c',
                'status' => 'approved',
                'admin_feedback' => 'Tests understanding of personification',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 10,
                'subject' => 'English',
                'chapter' => 'Chapter 4',
                'chapter_name' => 'Writing Skills',
                'topic_name' => 'Essay Writing',
                'question_type' => 'long_answer',
                'difficulty' => 'hard',
                'marks' => 10,
                'question_text' => 'Write an essay on "The Importance of Education in Modern Society" (200-250 words).',
                'answer' => 'Sample essay structure: Introduction - Define education and its role. Body - Discuss economic benefits, social development, personal growth, technological advancement. Conclusion - Summarize importance and future implications.',
                'status' => 'approved',
                'admin_feedback' => 'Good essay topic for critical thinking',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('questions')->insertBatch($questions);
        echo "English questions created.\n";
    }

    private function createScienceQuestions($schoolId, $staffUsers)
    {
        $questions = [
            // Grade 6 Science
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 6,
                'subject' => 'Science',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Food: Where Does It Come From?',
                'topic_name' => 'Plant and Animal Products',
                'question_type' => 'multiple_choice',
                'difficulty' => 'easy',
                'marks' => 1,
                'question_text' => 'Which of the following is obtained from plants?',
                'option_a' => 'Milk',
                'option_b' => 'Honey',
                'option_c' => 'Cotton',
                'option_d' => 'Eggs',
                'correct_answer' => 'c',
                'status' => 'approved',
                'admin_feedback' => 'Good basic classification question',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 7,
                'subject' => 'Science',
                'chapter' => 'Chapter 2',
                'chapter_name' => 'Nutrition in Animals',
                'topic_name' => 'Digestive System',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 3,
                'question_text' => 'Explain the function of the small intestine in digestion.',
                'answer' => 'The small intestine completes the digestion of food with help from pancreatic juice and bile. It absorbs digested nutrients through villi into the bloodstream. It is the longest part of the digestive system.',
                'status' => 'approved',
                'admin_feedback' => 'Tests understanding of digestive process',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 8,
                'subject' => 'Science',
                'chapter' => 'Chapter 3',
                'chapter_name' => 'Force and Pressure',
                'topic_name' => 'Types of Forces',
                'question_type' => 'multiple_choice',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => 'Which force is responsible for objects falling towards Earth?',
                'option_a' => 'Magnetic force',
                'option_b' => 'Gravitational force',
                'option_c' => 'Frictional force',
                'option_d' => 'Muscular force',
                'correct_answer' => 'b',
                'status' => 'pending',
                'admin_feedback' => null,
                'reviewed_by' => null,
                'reviewed_at' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 9,
                'subject' => 'Science',
                'chapter' => 'Chapter 4',
                'chapter_name' => 'Structure of the Atom',
                'topic_name' => 'Atomic Structure',
                'question_type' => 'long_answer',
                'difficulty' => 'hard',
                'marks' => 5,
                'question_text' => 'Describe Rutherford\'s atomic model and its limitations.',
                'answer' => 'Rutherford\'s model: Atom has a dense, positively charged nucleus at center with electrons revolving around it. Limitations: 1) Could not explain stability of atom 2) Could not explain line spectra 3) According to classical physics, revolving electrons should lose energy and spiral into nucleus.',
                'status' => 'approved',
                'admin_feedback' => 'Comprehensive atomic theory question',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('questions')->insertBatch($questions);
        echo "Science questions created.\n";
    }

    private function createSocialScienceQuestions($schoolId, $staffUsers)
    {
        $questions = [
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 6,
                'subject' => 'Social Science',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'What, Where, How and When?',
                'topic_name' => 'Sources of History',
                'question_type' => 'multiple_choice',
                'difficulty' => 'easy',
                'marks' => 1,
                'question_text' => 'Which of these is a primary source of history?',
                'option_a' => 'History textbook',
                'option_b' => 'Ancient coins',
                'option_c' => 'Encyclopedia',
                'option_d' => 'Documentary film',
                'correct_answer' => 'b',
                'status' => 'approved',
                'admin_feedback' => 'Good question on historical sources',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 8,
                'subject' => 'Social Science',
                'chapter' => 'Chapter 2',
                'chapter_name' => 'From Trade to Territory',
                'topic_name' => 'British East India Company',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 3,
                'question_text' => 'Why did the British East India Company come to India?',
                'answer' => 'The British East India Company came to India for trade, especially to buy spices, cotton, silk, and other valuable goods. They established trading posts and gradually gained political control.',
                'status' => 'pending',
                'admin_feedback' => null,
                'reviewed_by' => null,
                'reviewed_at' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 10,
                'subject' => 'Social Science',
                'chapter' => 'Chapter 3',
                'chapter_name' => 'Democracy and Diversity',
                'topic_name' => 'Social Divisions',
                'question_type' => 'long_answer',
                'difficulty' => 'hard',
                'marks' => 5,
                'question_text' => 'Explain how social divisions affect politics. Give examples.',
                'answer' => 'Social divisions can influence politics in various ways: 1) They can lead to political competition based on social differences 2) Political parties may appeal to specific social groups 3) Can create conflicts if not managed properly. Examples: Caste-based politics in India, racial divisions in USA, religious divisions in Northern Ireland.',
                'status' => 'approved',
                'admin_feedback' => 'Excellent analysis of social-political dynamics',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('questions')->insertBatch($questions);
        echo "Social Science questions created.\n";
    }

    private function createPhysicsQuestions($schoolId, $staffUsers)
    {
        $questions = [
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
                'question_text' => 'A car accelerates from rest at 2 m/s². What is its velocity after 5 seconds?',
                'option_a' => '5 m/s',
                'option_b' => '10 m/s',
                'option_c' => '15 m/s',
                'option_d' => '20 m/s',
                'correct_answer' => 'b',
                'status' => 'approved',
                'admin_feedback' => 'Good application of v = u + at',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 12,
                'subject' => 'Physics',
                'chapter' => 'Chapter 2',
                'chapter_name' => 'Electric Charges and Fields',
                'topic_name' => 'Coulomb\'s Law',
                'question_type' => 'long_answer',
                'difficulty' => 'hard',
                'marks' => 5,
                'question_text' => 'Derive the expression for electric field due to a point charge.',
                'answer' => 'Consider a point charge Q at origin. Electric field at distance r: E = F/q₀ = (1/4πε₀) × (Q/r²) × r̂. Direction: away from positive charge, towards negative charge. Units: N/C or V/m.',
                'status' => 'pending',
                'admin_feedback' => null,
                'reviewed_by' => null,
                'reviewed_at' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('questions')->insertBatch($questions);
        echo "Physics questions created.\n";
    }

    private function createChemistryQuestions($schoolId, $staffUsers)
    {
        $questions = [
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 11,
                'subject' => 'Chemistry',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Some Basic Concepts of Chemistry',
                'topic_name' => 'Mole Concept',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 3,
                'question_text' => 'Calculate the number of molecules in 18g of water (H₂O).',
                'answer' => 'Molar mass of H₂O = 18 g/mol. Number of moles = 18/18 = 1 mol. Number of molecules = 1 × 6.022 × 10²³ = 6.022 × 10²³ molecules.',
                'status' => 'approved',
                'admin_feedback' => 'Good mole concept application',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('questions')->insertBatch($questions);
        echo "Chemistry questions created.\n";
    }

    private function createBiologyQuestions($schoolId, $staffUsers)
    {
        $questions = [
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 11,
                'subject' => 'Biology',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'The Living World',
                'topic_name' => 'Characteristics of Living Organisms',
                'question_type' => 'multiple_choice',
                'difficulty' => 'easy',
                'marks' => 1,
                'question_text' => 'Which is NOT a characteristic of living organisms?',
                'option_a' => 'Growth',
                'option_b' => 'Reproduction',
                'option_c' => 'Metabolism',
                'option_d' => 'Crystallization',
                'correct_answer' => 'd',
                'status' => 'approved',
                'admin_feedback' => 'Tests basic biology concepts',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 12,
                'subject' => 'Biology',
                'chapter' => 'Chapter 2',
                'chapter_name' => 'Reproduction in Organisms',
                'topic_name' => 'Sexual vs Asexual Reproduction',
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 3,
                'question_text' => 'Distinguish between sexual and asexual reproduction.',
                'answer' => 'Sexual reproduction involves two parents and gamete fusion, produces genetically diverse offspring. Asexual reproduction involves one parent, no gamete fusion, produces genetically identical offspring.',
                'status' => 'pending',
                'admin_feedback' => null,
                'reviewed_by' => null,
                'reviewed_at' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('questions')->insertBatch($questions);
        echo "Biology questions created.\n";
    }

    private function createComputerScienceQuestions($schoolId, $staffUsers)
    {
        $questions = [
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 11,
                'subject' => 'Computer Science',
                'chapter' => 'Chapter 1',
                'chapter_name' => 'Computer System',
                'topic_name' => 'Hardware and Software',
                'question_type' => 'multiple_choice',
                'difficulty' => 'easy',
                'marks' => 1,
                'question_text' => 'Which of the following is system software?',
                'option_a' => 'MS Word',
                'option_b' => 'Operating System',
                'option_c' => 'Calculator',
                'option_d' => 'Web Browser',
                'correct_answer' => 'b',
                'status' => 'approved',
                'admin_feedback' => 'Good software classification question',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId,
                'staff_id' => $staffUsers[array_rand($staffUsers)]['id'],
                'standard' => 12,
                'subject' => 'Computer Science',
                'chapter' => 'Chapter 2',
                'chapter_name' => 'Programming in Python',
                'topic_name' => 'Data Structures',
                'question_type' => 'long_answer',
                'difficulty' => 'hard',
                'marks' => 5,
                'question_text' => 'Write a Python program to find the largest element in a list.',
                'answer' => 'def find_largest(lst):\n    if not lst:\n        return None\n    largest = lst[0]\n    for num in lst[1:]:\n        if num > largest:\n            largest = num\n    return largest\n\n# Alternative: return max(lst)',
                'status' => 'approved',
                'admin_feedback' => 'Good programming logic question',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('questions')->insertBatch($questions);
        echo "Computer Science questions created.\n";
    }
}
