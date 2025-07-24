<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run()
    {
        $faker = \Faker\Factory::create();
        
        // Sample subjects and their topics
        $subjects = [
            'Mathematics' => [
                'topics' => ['Algebra', 'Geometry', 'Trigonometry', 'Calculus', 'Statistics'],
                'chapters' => ['Linear Equations', 'Quadratic Equations', 'Circles', 'Triangles', 'Probability']
            ],
            'Physics' => [
                'topics' => ['Mechanics', 'Thermodynamics', 'Optics', 'Electricity', 'Magnetism'],
                'chapters' => ['Motion', 'Heat', 'Light', 'Current Electricity', 'Magnetic Effects']
            ],
            'Chemistry' => [
                'topics' => ['Organic Chemistry', 'Inorganic Chemistry', 'Physical Chemistry', 'Analytical Chemistry'],
                'chapters' => ['Acids and Bases', 'Metals and Non-metals', 'Chemical Reactions', 'Periodic Table']
            ],
            'Biology' => [
                'topics' => ['Cell Biology', 'Genetics', 'Evolution', 'Ecology', 'Human Physiology'],
                'chapters' => ['Cell Structure', 'Heredity', 'Natural Selection', 'Ecosystems', 'Respiratory System']
            ],
            'English' => [
                'topics' => ['Grammar', 'Literature', 'Writing', 'Reading Comprehension', 'Poetry'],
                'chapters' => ['Tenses', 'Shakespeare', 'Essay Writing', 'Comprehension', 'Modern Poetry']
            ]
        ];

        $questionTypes = ['MCQ', 'Short Answer', 'Long Answer', 'Fill in the blanks', 'True/False'];
        $difficulties = ['easy', 'medium', 'hard'];
        $standards = [6, 7, 8, 9, 10, 11, 12];
        $statuses = ['pending', 'approved', 'rejected'];
        $statusWeights = [30, 60, 10]; // 60% approved, 30% pending, 10% rejected

        // Sample MCQ options for different subjects
        $mcqSamples = [
            'Mathematics' => [
                'questions' => [
                    'What is the value of x in the equation 2x + 5 = 15?',
                    'What is the area of a circle with radius 7 cm?',
                    'What is the derivative of x²?',
                    'What is the value of sin(90°)?'
                ],
                'options' => [
                    ['5', '10', '7.5', '2.5'],
                    ['154 cm²', '49π cm²', '14π cm²', '98 cm²'],
                    ['2x', 'x', '2', '1'],
                    ['0', '1', '-1', '0.5']
                ]
            ],
            'Physics' => [
                'questions' => [
                    'What is the SI unit of force?',
                    'What is the speed of light in vacuum?',
                    'What is Newton\'s first law of motion?',
                    'What is the formula for kinetic energy?'
                ],
                'options' => [
                    ['Newton', 'Joule', 'Watt', 'Pascal'],
                    ['3×10⁸ m/s', '3×10⁶ m/s', '3×10¹⁰ m/s', '3×10⁴ m/s'],
                    ['F=ma', 'Law of inertia', 'Action-reaction', 'Conservation of energy'],
                    ['½mv²', 'mv²', '2mv²', 'mv']
                ]
            ]
        ];

        $data = [];
        
        // Generate 200 questions
        for ($i = 0; $i < 200; $i++) {
            $subject = $faker->randomElement(array_keys($subjects));
            $subjectData = $subjects[$subject];
            $questionType = $faker->randomElement($questionTypes);
            $difficulty = $faker->randomElement($difficulties);
            $standard = $faker->randomElement($standards);
            
            // Weighted random status selection
            $status = $faker->randomElement($statuses, $statusWeights);
            
            $topic = $faker->randomElement($subjectData['topics']);
            $chapter = $faker->randomElement($subjectData['chapters']);
            
            // Generate question text based on type and subject
            if ($questionType === 'MCQ' && isset($mcqSamples[$subject])) {
                $sampleIndex = $faker->numberBetween(0, count($mcqSamples[$subject]['questions']) - 1);
                $questionText = $mcqSamples[$subject]['questions'][$sampleIndex];
                $options = $mcqSamples[$subject]['options'][$sampleIndex];
                $correctAnswer = $faker->randomElement(['A', 'B', 'C', 'D']);
            } else {
                // Generate generic questions for other types
                $questionText = $this->generateQuestionText($subject, $topic, $questionType, $faker);
                $options = $questionType === 'MCQ' ? $this->generateMCQOptions($faker) : null;
                $correctAnswer = $questionType === 'MCQ' ? $faker->randomElement(['A', 'B', 'C', 'D']) : null;
            }
            
            // Generate marks based on question type and difficulty
            $marks = $this->getMarksForQuestion($questionType, $difficulty);
            
            // Random timestamps within last 30 days
            $createdAt = $faker->dateTimeBetween('-30 days', 'now');
            $updatedAt = $faker->dateTimeBetween($createdAt, 'now');
            
            $questionData = [
                'school_id' => $faker->numberBetween(1, 5), // Assuming 5 schools
                'staff_id' => $faker->numberBetween(1, 20), // Assuming 20 staff members
                'question_text' => $questionText,
                'question_type' => $questionType,
                'subject' => $subject,
                'standard' => $standard,
                'chapter' => $chapter,
                'chapter_name' => $chapter,
                'topic_name' => $topic,
                'difficulty' => $difficulty,
                'marks' => $marks,
                'status' => $status,
                'created_at' => $createdAt->format('Y-m-d H:i:s'),
                'updated_at' => $updatedAt->format('Y-m-d H:i:s')
            ];
            
            // Add MCQ specific fields
            if ($questionType === 'MCQ' && $options) {
                $questionData['option_a'] = $options[0];
                $questionData['option_b'] = $options[1];
                $questionData['option_c'] = $options[2];
                $questionData['option_d'] = $options[3];
                $questionData['correct_answer'] = $correctAnswer;
            } else if ($questionType !== 'MCQ') {
                // For non-MCQ questions, add sample answers
                $questionData['answer'] = $this->generateSampleAnswer($subject, $questionType, $faker);
            }
            
            // Add admin feedback for rejected questions
            if ($status === 'rejected') {
                $questionData['admin_feedback'] = $faker->randomElement([
                    'Question is too ambiguous, please clarify.',
                    'Incorrect answer provided.',
                    'Question difficulty does not match the standard.',
                    'Please provide more detailed explanation.',
                    'Question format needs improvement.'
                ]);
            }
            
            $data[] = $questionData;
        }
        
        // Insert data in batches
        $batchSize = 50;
        $batches = array_chunk($data, $batchSize);
        
        foreach ($batches as $batch) {
            $this->db->table('questions')->insertBatch($batch);
        }
        
        echo "Successfully inserted " . count($data) . " questions.\n";
    }
    
    private function generateQuestionText($subject, $topic, $questionType, $faker)
    {
        $templates = [
            'Mathematics' => [
                'MCQ' => 'What is the result of {operation}?',
                'Short Answer' => 'Solve the equation: {equation}',
                'Long Answer' => 'Prove that {theorem} using mathematical induction.',
                'Fill in the blanks' => 'The formula for {concept} is ______.',
                'True/False' => 'The sum of angles in a triangle is always 180°.'
            ],
            'Physics' => [
                'MCQ' => 'What is the SI unit of {concept}?',
                'Short Answer' => 'Define {concept} and give one example.',
                'Long Answer' => 'Explain the working principle of {device} with a neat diagram.',
                'Fill in the blanks' => 'According to Newton\'s law, F = ______.',
                'True/False' => 'Light travels faster in water than in air.'
            ],
            'Chemistry' => [
                'MCQ' => 'Which element has the symbol {symbol}?',
                'Short Answer' => 'Write the chemical formula for {compound}.',
                'Long Answer' => 'Describe the process of {process} with chemical equations.',
                'Fill in the blanks' => 'The pH of pure water is ______.',
                'True/False' => 'All acids turn blue litmus paper red.'
            ]
        ];
        
        if (isset($templates[$subject][$questionType])) {
            $template = $templates[$subject][$questionType];
            // Replace placeholders with random values
            $template = str_replace('{operation}', '15 + 25 × 2', $template);
            $template = str_replace('{equation}', '2x + 5 = 15', $template);
            $template = str_replace('{concept}', strtolower($topic), $template);
            return $template;
        }
        
        return "What do you know about {$topic} in {$subject}?";
    }
    
    private function generateMCQOptions($faker)
    {
        return [
            $faker->word(),
            $faker->word(),
            $faker->word(),
            $faker->word()
        ];
    }
    
    private function generateSampleAnswer($subject, $questionType, $faker)
    {
        if ($questionType === 'Short Answer') {
            return $faker->sentence(10);
        } elseif ($questionType === 'Long Answer') {
            return $faker->paragraph(5);
        } elseif ($questionType === 'Fill in the blanks') {
            return $faker->word();
        } elseif ($questionType === 'True/False') {
            return $faker->randomElement(['True', 'False']);
        }
        
        return $faker->sentence();
    }
    
    private function getMarksForQuestion($questionType, $difficulty)
    {
        $baseMarks = [
            'MCQ' => 1,
            'True/False' => 1,
            'Fill in the blanks' => 2,
            'Short Answer' => 3,
            'Long Answer' => 5
        ];
        
        $difficultyMultiplier = [
            'easy' => 1,
            'medium' => 1.5,
            'hard' => 2
        ];
        
        $base = $baseMarks[$questionType] ?? 2;
        $multiplier = $difficultyMultiplier[$difficulty] ?? 1;
        
        return (int) ceil($base * $multiplier);
    }
}
