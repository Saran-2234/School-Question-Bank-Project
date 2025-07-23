<?php

// Simple script to seed questions table with fake data
// Run this from the school directory: php seed_questions.php

require_once 'vendor/autoload.php';

// Load CodeIgniter
$app = require_once FCPATH . '../app/Config/Paths.php';
$app = new \CodeIgniter\CodeIgniter($app);
$app->initialize();

// Get database connection
$db = \Config\Database::connect();

echo "Starting to seed questions table...\n";

// Sample data arrays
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
        'topics' => ['Organic Chemistry', 'Inorganic Chemistry', 'Physical Chemistry'],
        'chapters' => ['Acids and Bases', 'Metals and Non-metals', 'Chemical Reactions']
    ],
    'Biology' => [
        'topics' => ['Cell Biology', 'Genetics', 'Evolution', 'Ecology', 'Human Physiology'],
        'chapters' => ['Cell Structure', 'Heredity', 'Natural Selection', 'Ecosystems']
    ],
    'English' => [
        'topics' => ['Grammar', 'Literature', 'Writing', 'Reading Comprehension'],
        'chapters' => ['Tenses', 'Shakespeare', 'Essay Writing', 'Comprehension']
    ]
];

$questionTypes = ['MCQ', 'Short Answer', 'Long Answer', 'Fill in the blanks', 'True/False'];
$difficulties = ['easy', 'medium', 'hard'];
$standards = [6, 7, 8, 9, 10, 11, 12];
$statuses = ['pending', 'approved', 'rejected'];

// Sample questions for each subject
$sampleQuestions = [
    'Mathematics' => [
        'What is the value of x in the equation 2x + 5 = 15?',
        'Find the area of a circle with radius 7 cm.',
        'What is the derivative of x²?',
        'Solve the quadratic equation x² - 5x + 6 = 0',
        'What is the value of sin(90°)?'
    ],
    'Physics' => [
        'What is the SI unit of force?',
        'Define velocity and acceleration.',
        'Explain Newton\'s first law of motion.',
        'What is the speed of light in vacuum?',
        'Calculate the kinetic energy of a 2kg object moving at 10m/s.'
    ],
    'Chemistry' => [
        'What is the chemical formula for water?',
        'Define an acid and give two examples.',
        'What happens when sodium reacts with water?',
        'Explain the process of photosynthesis.',
        'What is the pH of pure water?'
    ],
    'Biology' => [
        'What is the basic unit of life?',
        'Explain the process of mitosis.',
        'What are the functions of the heart?',
        'Define photosynthesis and its importance.',
        'What is DNA and where is it found?'
    ],
    'English' => [
        'What is a noun? Give three examples.',
        'Identify the tense: "She has been reading for two hours."',
        'Write a paragraph about your favorite book.',
        'What is the theme of Romeo and Juliet?',
        'Define metaphor and give an example.'
    ]
];

// MCQ options
$mcqOptions = [
    'Mathematics' => [
        ['5', '10', '7.5', '2.5'],
        ['154 cm²', '49π cm²', '14π cm²', '98 cm²'],
        ['2x', 'x', '2', '1'],
        ['x=2,3', 'x=1,6', 'x=2,6', 'x=3,2'],
        ['0', '1', '-1', '0.5']
    ],
    'Physics' => [
        ['Newton', 'Joule', 'Watt', 'Pascal'],
        ['Rate of change of position', 'Rate of change of velocity', 'Both A and B', 'None'],
        ['F=ma', 'Law of inertia', 'Action-reaction', 'Conservation'],
        ['3×10⁸ m/s', '3×10⁶ m/s', '3×10¹⁰ m/s', '3×10⁴ m/s'],
        ['100 J', '200 J', '50 J', '150 J']
    ]
];

$data = [];
$totalQuestions = 150;

for ($i = 0; $i < $totalQuestions; $i++) {
    $subject = array_rand($subjects);
    $subjectData = $subjects[$subject];
    $questionType = $questionTypes[array_rand($questionTypes)];
    $difficulty = $difficulties[array_rand($difficulties)];
    $standard = $standards[array_rand($standards)];
    
    // Weighted status selection (more approved questions)
    $rand = rand(1, 100);
    if ($rand <= 65) {
        $status = 'approved';
    } elseif ($rand <= 85) {
        $status = 'pending';
    } else {
        $status = 'rejected';
    }
    
    $topic = $subjectData['topics'][array_rand($subjectData['topics'])];
    $chapter = $subjectData['chapters'][array_rand($subjectData['chapters'])];
    
    // Get question text
    $questionIndex = array_rand($sampleQuestions[$subject]);
    $questionText = $sampleQuestions[$subject][$questionIndex];
    
    // Generate marks based on question type
    $marksMap = [
        'MCQ' => rand(1, 2),
        'True/False' => 1,
        'Fill in the blanks' => rand(1, 3),
        'Short Answer' => rand(2, 5),
        'Long Answer' => rand(5, 10)
    ];
    $marks = $marksMap[$questionType];
    
    // Random timestamps within last 30 days
    $createdAt = date('Y-m-d H:i:s', strtotime('-' . rand(1, 30) . ' days'));
    $updatedAt = date('Y-m-d H:i:s', strtotime($createdAt . ' +' . rand(0, 5) . ' hours'));
    
    $questionData = [
        'school_id' => rand(1, 3), // Assuming 3 schools
        'staff_id' => rand(1, 15), // Assuming 15 staff members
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
        'created_at' => $createdAt,
        'updated_at' => $updatedAt
    ];
    
    // Add MCQ specific fields
    if ($questionType === 'MCQ' && isset($mcqOptions[$subject][$questionIndex])) {
        $options = $mcqOptions[$subject][$questionIndex];
        $questionData['option_a'] = $options[0];
        $questionData['option_b'] = $options[1];
        $questionData['option_c'] = $options[2];
        $questionData['option_d'] = $options[3];
        $questionData['correct_answer'] = ['A', 'B', 'C', 'D'][array_rand(['A', 'B', 'C', 'D'])];
    } else if ($questionType !== 'MCQ') {
        // Add sample answers for non-MCQ questions
        $sampleAnswers = [
            'Short Answer' => 'This is a sample short answer explaining the concept.',
            'Long Answer' => 'This is a detailed long answer that explains the concept thoroughly with examples and proper reasoning.',
            'Fill in the blanks' => 'answer',
            'True/False' => rand(0, 1) ? 'True' : 'False'
        ];
        $questionData['answer'] = $sampleAnswers[$questionType] ?? 'Sample answer';
    }
    
    // Add admin feedback for rejected questions
    if ($status === 'rejected') {
        $feedbacks = [
            'Question is too ambiguous, please clarify.',
            'Incorrect answer provided.',
            'Question difficulty does not match the standard.',
            'Please provide more detailed explanation.',
            'Question format needs improvement.'
        ];
        $questionData['admin_feedback'] = $feedbacks[array_rand($feedbacks)];
    }
    
    $data[] = $questionData;
    
    // Show progress
    if (($i + 1) % 25 == 0) {
        echo "Generated " . ($i + 1) . " questions...\n";
    }
}

// Insert data in batches
echo "Inserting questions into database...\n";
$batchSize = 25;
$batches = array_chunk($data, $batchSize);
$inserted = 0;

foreach ($batches as $batch) {
    try {
        $db->table('questions')->insertBatch($batch);
        $inserted += count($batch);
        echo "Inserted batch of " . count($batch) . " questions. Total: $inserted\n";
    } catch (Exception $e) {
        echo "Error inserting batch: " . $e->getMessage() . "\n";
    }
}

echo "\n✅ Successfully inserted $inserted questions into the database!\n";
echo "Questions breakdown:\n";

// Show statistics
$stats = $db->query("
    SELECT 
        status,
        COUNT(*) as count,
        ROUND(COUNT(*) * 100.0 / (SELECT COUNT(*) FROM questions), 1) as percentage
    FROM questions 
    GROUP BY status
")->getResultArray();

foreach ($stats as $stat) {
    echo "- {$stat['status']}: {$stat['count']} ({$stat['percentage']}%)\n";
}

$subjectStats = $db->query("
    SELECT 
        subject,
        COUNT(*) as count
    FROM questions 
    GROUP BY subject 
    ORDER BY count DESC
")->getResultArray();

echo "\nQuestions by subject:\n";
foreach ($subjectStats as $stat) {
    echo "- {$stat['subject']}: {$stat['count']}\n";
}

echo "\n🎉 Database seeding completed!\n";
