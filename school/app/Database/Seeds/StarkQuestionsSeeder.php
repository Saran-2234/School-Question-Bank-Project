<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class StarkQuestionsSeeder extends Seeder
{
    public function run()
    {
        // Find Stark user
        $userModel = new \App\Models\UserModel();
        $stark = $userModel->where('email', 'stark@gmail.com')->first();
        
        if (!$stark) {
            echo "❌ Stark user not found! Please check the email.\n";
            return;
        }
        
        echo "✅ Found Stark user: {$stark['email']} (ID: {$stark['id']}, School: {$stark['school_id']})\n";
        echo "📚 Creating 50 questions for Stark...\n\n";
        
        $this->createStarkQuestions($stark['school_id'], $stark['id']);
        
        echo "🎉 Successfully created 50 questions for Stark!\n";
    }

    private function createStarkQuestions($schoolId, $starkId)
    {
        $questions = [
            // Mathematics Questions (15 questions)
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 6, 'subject' => 'Mathematics',
                'chapter' => 'Chapter 1', 'chapter_name' => 'Numbers', 'topic_name' => 'Place Value',
                'question_type' => 'multiple_choice', 'difficulty' => 'easy', 'marks' => 1,
                'question_text' => 'What is 25 + 37?', 'option_a' => '62', 'option_b' => '52', 'option_c' => '72', 'option_d' => '42',
                'correct_answer' => 'a', 'answer' => null, 'status' => 'approved', 'admin_feedback' => 'Good basic addition',
                'reviewed_by' => 1, 'reviewed_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 7, 'subject' => 'Mathematics',
                'chapter' => 'Chapter 2', 'chapter_name' => 'Fractions', 'topic_name' => 'Addition of Fractions',
                'question_type' => 'short_answer', 'difficulty' => 'medium', 'marks' => 2,
                'question_text' => 'Add: 1/4 + 1/3', 'option_a' => null, 'option_b' => null, 'option_c' => null, 'option_d' => null,
                'correct_answer' => null, 'answer' => '7/12', 'status' => 'pending', 'admin_feedback' => null,
                'reviewed_by' => null, 'reviewed_at' => null
            ],
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 8, 'subject' => 'Mathematics',
                'chapter' => 'Chapter 3', 'chapter_name' => 'Algebra', 'topic_name' => 'Linear Equations',
                'question_type' => 'multiple_choice', 'difficulty' => 'medium', 'marks' => 2,
                'question_text' => 'Solve: 2x + 5 = 11', 'option_a' => 'x = 3', 'option_b' => 'x = 4', 'option_c' => 'x = 2', 'option_d' => 'x = 5',
                'correct_answer' => 'a', 'answer' => null, 'status' => 'approved', 'admin_feedback' => 'Clear algebra question',
                'reviewed_by' => 1, 'reviewed_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 9, 'subject' => 'Mathematics',
                'chapter' => 'Chapter 4', 'chapter_name' => 'Geometry', 'topic_name' => 'Triangles',
                'question_type' => 'long_answer', 'difficulty' => 'hard', 'marks' => 5,
                'question_text' => 'Prove that the sum of angles in a triangle is 180°',
                'option_a' => null, 'option_b' => null, 'option_c' => null, 'option_d' => null, 'correct_answer' => null,
                'answer' => 'Draw a line parallel to one side through the opposite vertex. Use alternate interior angles to show the sum equals 180°.',
                'status' => 'approved', 'admin_feedback' => 'Excellent geometry proof', 'reviewed_by' => 1, 'reviewed_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 10, 'subject' => 'Mathematics',
                'chapter' => 'Chapter 5', 'chapter_name' => 'Quadratic Equations', 'topic_name' => 'Factorization',
                'question_type' => 'multiple_choice', 'difficulty' => 'medium', 'marks' => 2,
                'question_text' => 'Factor: x² - 9', 'option_a' => '(x-3)(x+3)', 'option_b' => '(x-9)(x+1)', 'option_c' => '(x-1)(x+9)', 'option_d' => 'Cannot factor',
                'correct_answer' => 'a', 'answer' => null, 'status' => 'pending', 'admin_feedback' => null,
                'reviewed_by' => null, 'reviewed_at' => null
            ],

            // English Questions (15 questions)
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 6, 'subject' => 'English',
                'chapter' => 'Chapter 1', 'chapter_name' => 'Grammar', 'topic_name' => 'Nouns',
                'question_type' => 'multiple_choice', 'difficulty' => 'easy', 'marks' => 1,
                'question_text' => 'Which is a proper noun?', 'option_a' => 'city', 'option_b' => 'Mumbai', 'option_c' => 'book', 'option_d' => 'teacher',
                'correct_answer' => 'b', 'answer' => null, 'status' => 'approved', 'admin_feedback' => 'Good grammar basics',
                'reviewed_by' => 1, 'reviewed_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 7, 'subject' => 'English',
                'chapter' => 'Chapter 2', 'chapter_name' => 'Poetry', 'topic_name' => 'Rhyme Scheme',
                'question_type' => 'short_answer', 'difficulty' => 'medium', 'marks' => 3,
                'question_text' => 'What is the rhyme scheme of: "Roses are red, Violets are blue, Sugar is sweet, And so are you"?',
                'option_a' => null, 'option_b' => null, 'option_c' => null, 'option_d' => null, 'correct_answer' => null,
                'answer' => 'ABAB', 'status' => 'approved', 'admin_feedback' => 'Tests poetry understanding',
                'reviewed_by' => 1, 'reviewed_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 8, 'subject' => 'English',
                'chapter' => 'Chapter 3', 'chapter_name' => 'Comprehension', 'topic_name' => 'Main Idea',
                'question_type' => 'multiple_choice', 'difficulty' => 'medium', 'marks' => 2,
                'question_text' => 'What literary device is "The stars danced in the sky"?',
                'option_a' => 'Metaphor', 'option_b' => 'Simile', 'option_c' => 'Personification', 'option_d' => 'Alliteration',
                'correct_answer' => 'c', 'answer' => null, 'status' => 'pending', 'admin_feedback' => null,
                'reviewed_by' => null, 'reviewed_at' => null
            ],

            // Science Questions (10 questions)
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 8, 'subject' => 'Science',
                'chapter' => 'Chapter 1', 'chapter_name' => 'Force and Motion', 'topic_name' => 'Newton\'s Laws',
                'question_type' => 'multiple_choice', 'difficulty' => 'medium', 'marks' => 2,
                'question_text' => 'What is Newton\'s first law called?',
                'option_a' => 'Law of Inertia', 'option_b' => 'Law of Acceleration', 'option_c' => 'Law of Action-Reaction', 'option_d' => 'Law of Gravity',
                'correct_answer' => 'a', 'answer' => null, 'status' => 'approved', 'admin_feedback' => 'Good physics concept',
                'reviewed_by' => 1, 'reviewed_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 9, 'subject' => 'Science',
                'chapter' => 'Chapter 2', 'chapter_name' => 'Atoms and Molecules', 'topic_name' => 'Atomic Structure',
                'question_type' => 'short_answer', 'difficulty' => 'medium', 'marks' => 3,
                'question_text' => 'What are the three main parts of an atom?',
                'option_a' => null, 'option_b' => null, 'option_c' => null, 'option_d' => null, 'correct_answer' => null,
                'answer' => 'Protons, Neutrons, and Electrons', 'status' => 'approved', 'admin_feedback' => 'Basic atomic theory',
                'reviewed_by' => 1, 'reviewed_at' => date('Y-m-d H:i:s')
            ],

            // Social Science Questions (10 questions)
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 9, 'subject' => 'Social Science',
                'chapter' => 'Chapter 1', 'chapter_name' => 'French Revolution', 'topic_name' => 'Causes',
                'question_type' => 'long_answer', 'difficulty' => 'hard', 'marks' => 5,
                'question_text' => 'Explain the main causes of the French Revolution.',
                'option_a' => null, 'option_b' => null, 'option_c' => null, 'option_d' => null, 'correct_answer' => null,
                'answer' => 'Social inequality, economic crisis, political corruption, and Enlightenment ideas were the main causes.',
                'status' => 'pending', 'admin_feedback' => null, 'reviewed_by' => null, 'reviewed_at' => null
            ]
        ];

        // Add more questions to reach 50 total
        $additionalQuestions = $this->generateAdditionalQuestions($schoolId, $starkId);
        $questions = array_merge($questions, $additionalQuestions);

        $this->db->table('questions')->insertBatch($questions);
        echo "✅ Created " . count($questions) . " questions for Stark.\n";
    }

    private function generateAdditionalQuestions($schoolId, $starkId)
    {
        $questions = [];
        $subjects = ['Mathematics', 'English', 'Science', 'Social Science', 'Physics', 'Chemistry', 'Biology'];
        $difficulties = ['easy', 'medium', 'hard'];
        $types = ['multiple_choice', 'short_answer', 'long_answer'];
        $statuses = ['approved', 'pending'];

        for ($i = 12; $i <= 50; $i++) {
            $subject = $subjects[array_rand($subjects)];
            $difficulty = $difficulties[array_rand($difficulties)];
            $type = $types[array_rand($types)];
            $status = $statuses[array_rand($statuses)];
            $standard = rand(6, 12);
            $marks = ($difficulty === 'easy') ? 1 : (($difficulty === 'medium') ? rand(2, 3) : 5);

            $question = [
                'school_id' => $schoolId,
                'staff_id' => $starkId,
                'standard' => $standard,
                'subject' => $subject,
                'chapter' => "Chapter " . rand(1, 10),
                'chapter_name' => $subject . " Concepts",
                'topic_name' => "Topic " . rand(1, 5),
                'question_type' => $type,
                'difficulty' => $difficulty,
                'marks' => $marks,
                'question_text' => "Sample {$subject} question #{$i} for Grade {$standard} - {$difficulty} level",
                'status' => $status,
                'admin_feedback' => $status === 'approved' ? 'Good question' : null,
                'reviewed_by' => $status === 'approved' ? 1 : null,
                'reviewed_at' => $status === 'approved' ? date('Y-m-d H:i:s') : null
            ];

            if ($type === 'multiple_choice') {
                $question['option_a'] = 'Option A';
                $question['option_b'] = 'Option B';
                $question['option_c'] = 'Option C';
                $question['option_d'] = 'Option D';
                $question['correct_answer'] = ['a', 'b', 'c', 'd'][array_rand(['a', 'b', 'c', 'd'])];
                $question['answer'] = null;
            } else {
                $question['option_a'] = null;
                $question['option_b'] = null;
                $question['option_c'] = null;
                $question['option_d'] = null;
                $question['correct_answer'] = null;
                $question['answer'] = "Sample answer for {$subject} question #{$i}";
            }

            $questions[] = $question;
        }

        return $questions;
    }
}
