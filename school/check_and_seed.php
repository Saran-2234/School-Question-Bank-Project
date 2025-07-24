<?php

// Check existing IDs and seed more questions
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'school';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected to database successfully!\n";
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage() . "\n");
}

// Get existing school IDs
$schoolIds = $pdo->query("SELECT id FROM schools")->fetchAll(PDO::FETCH_COLUMN);
echo "Available school IDs: " . implode(', ', $schoolIds) . "\n";

// Get existing user IDs (any users)
$userIds = $pdo->query("SELECT id FROM users LIMIT 20")->fetchAll(PDO::FETCH_COLUMN);
echo "Available user IDs: " . implode(', ', array_slice($userIds, 0, 10)) . "\n";

// Check current question count
$currentCount = $pdo->query("SELECT COUNT(*) FROM questions")->fetchColumn();
echo "Current questions in database: $currentCount\n";

if (empty($schoolIds) || empty($userIds)) {
    echo "Error: No schools or users found. Please ensure you have schools and users in the database first.\n";
    exit;
}

// Sample data for more realistic questions
$subjects = ['Mathematics', 'Physics', 'Chemistry', 'Biology', 'English'];
$questionTypes = ['MCQ', 'Short Answer', 'Long Answer', 'Fill in the blanks', 'True/False'];
$difficulties = ['easy', 'medium', 'hard'];
$standards = [6, 7, 8, 9, 10, 11, 12];
$statuses = ['pending', 'approved', 'rejected'];

$recentQuestions = [
    'Mathematics' => [
        'What is the value of x in 3x + 7 = 22?',
        'Find the area of a rectangle with length 8cm and width 5cm.',
        'What is 15% of 200?',
        'Solve: 2x - 3 = 11',
        'What is the perimeter of a square with side 6cm?',
        'Calculate: 7 × 8 + 12 ÷ 4',
        'What is the square root of 144?',
        'Find the volume of a cube with side 4cm.',
        'What is 3/4 + 1/8?',
        'Convert 0.75 to a fraction.'
    ],
    'Physics' => [
        'What is the unit of electric current?',
        'Define kinetic energy.',
        'What is the speed of sound in air?',
        'State Ohm\'s law.',
        'What causes lightning?',
        'Define potential difference.',
        'What is the unit of power?',
        'Explain reflection of light.',
        'What is gravitational force?',
        'Define frequency of a wave.'
    ],
    'Chemistry' => [
        'What is the symbol for gold?',
        'How many electrons does carbon have?',
        'What is the pH of lemon juice?',
        'Define oxidation.',
        'What is the formula for methane?',
        'Name three noble gases.',
        'What is an ionic bond?',
        'Define catalyst.',
        'What is the atomic mass of hydrogen?',
        'Explain the water cycle.'
    ],
    'Biology' => [
        'What is photosynthesis?',
        'Name the four chambers of the heart.',
        'What is the function of red blood cells?',
        'Define ecosystem.',
        'What is mitosis?',
        'Name the parts of a flower.',
        'What is the largest organ in human body?',
        'Define heredity.',
        'What is the function of kidneys?',
        'Explain the digestive system.'
    ],
    'English' => [
        'What is a verb?',
        'Define past continuous tense.',
        'What is the plural of "child"?',
        'Identify the adjective in: "The red car is fast."',
        'What is a synonym for "happy"?',
        'Define metaphor.',
        'What is the opposite of "ancient"?',
        'Correct the sentence: "She don\'t like apples."',
        'What is alliteration?',
        'Define autobiography.'
    ]
];

// Generate more questions with valid IDs
$newQuestions = [];
$questionsToAdd = 50;

echo "Generating $questionsToAdd new questions...\n";

for ($i = 0; $i < $questionsToAdd; $i++) {
    $subject = $subjects[array_rand($subjects)];
    $questionType = $questionTypes[array_rand($questionTypes)];
    $difficulty = $difficulties[array_rand($difficulties)];
    $standard = $standards[array_rand($standards)];
    
    // Use valid IDs
    $schoolId = $schoolIds[array_rand($schoolIds)];
    $staffId = $userIds[array_rand($userIds)];
    
    // Weighted status (more pending for notifications)
    $rand = rand(1, 100);
    if ($rand <= 40) {
        $status = 'pending';  // 40% pending for notifications
    } elseif ($rand <= 85) {
        $status = 'approved'; // 45% approved
    } else {
        $status = 'rejected'; // 15% rejected
    }
    
    $questionText = $recentQuestions[$subject][array_rand($recentQuestions[$subject])];
    
    // Generate marks
    $marksMap = [
        'MCQ' => rand(1, 2),
        'True/False' => 1,
        'Fill in the blanks' => rand(1, 3),
        'Short Answer' => rand(2, 5),
        'Long Answer' => rand(5, 10)
    ];
    $marks = $marksMap[$questionType];
    
    // Recent timestamps (last few hours to days)
    $hoursAgo = rand(1, 72); // Last 3 days
    $createdAt = date('Y-m-d H:i:s', strtotime("-$hoursAgo hours"));
    $updatedAt = date('Y-m-d H:i:s', strtotime($createdAt . ' +' . rand(0, 2) . ' hours'));
    
    $questionData = [
        'school_id' => $schoolId,
        'staff_id' => $staffId,
        'question_text' => $questionText,
        'question_type' => $questionType,
        'subject' => $subject,
        'standard' => $standard,
        'chapter' => ucfirst(strtolower($subject)) . ' Chapter ' . rand(1, 10),
        'chapter_name' => ucfirst(strtolower($subject)) . ' Chapter ' . rand(1, 10),
        'topic_name' => $subject . ' Topic ' . rand(1, 5),
        'difficulty' => $difficulty,
        'marks' => $marks,
        'status' => $status,
        'created_at' => $createdAt,
        'updated_at' => $updatedAt
    ];
    
    // Add MCQ options for MCQ questions
    if ($questionType === 'MCQ') {
        $questionData['option_a'] = 'Option A';
        $questionData['option_b'] = 'Option B';
        $questionData['option_c'] = 'Option C';
        $questionData['option_d'] = 'Option D';
        $questionData['correct_answer'] = ['A', 'B', 'C', 'D'][array_rand(['A', 'B', 'C', 'D'])];
    } else {
        $questionData['option_a'] = null;
        $questionData['option_b'] = null;
        $questionData['option_c'] = null;
        $questionData['option_d'] = null;
        $questionData['correct_answer'] = null;
    }
    
    // Add answers for non-MCQ
    if ($questionType !== 'MCQ') {
        $answers = [
            'Short Answer' => 'This is a sample short answer.',
            'Long Answer' => 'This is a detailed long answer with proper explanation.',
            'Fill in the blanks' => 'answer',
            'True/False' => rand(0, 1) ? 'True' : 'False'
        ];
        $questionData['answer'] = $answers[$questionType] ?? 'Sample answer';
    } else {
        $questionData['answer'] = null;
    }
    
    // Add feedback for rejected questions
    if ($status === 'rejected') {
        $feedbacks = [
            'Question needs more clarity.',
            'Answer is incorrect.',
            'Difficulty level mismatch.',
            'Please provide better explanation.'
        ];
        $questionData['admin_feedback'] = $feedbacks[array_rand($feedbacks)];
    } else {
        $questionData['admin_feedback'] = null;
    }
    
    $newQuestions[] = $questionData;
}

// Insert the new questions
$sql = "INSERT INTO questions (
    school_id, staff_id, question_text, question_type, subject, standard, 
    chapter, chapter_name, topic_name, difficulty, marks, status, 
    option_a, option_b, option_c, option_d, correct_answer, answer, 
    admin_feedback, created_at, updated_at
) VALUES (
    :school_id, :staff_id, :question_text, :question_type, :subject, :standard,
    :chapter, :chapter_name, :topic_name, :difficulty, :marks, :status,
    :option_a, :option_b, :option_c, :option_d, :correct_answer, :answer,
    :admin_feedback, :created_at, :updated_at
)";

$stmt = $pdo->prepare($sql);
$inserted = 0;

echo "Inserting questions into database...\n";

foreach ($newQuestions as $question) {
    try {
        $stmt->execute($question);
        $inserted++;
        
        if ($inserted % 10 == 0) {
            echo "Inserted $inserted questions...\n";
        }
    } catch (PDOException $e) {
        echo "Error inserting question: " . $e->getMessage() . "\n";
    }
}

echo "\n✅ Successfully inserted $inserted new questions!\n";

// Show updated statistics
$totalQuestions = $pdo->query("SELECT COUNT(*) FROM questions")->fetchColumn();
echo "Total questions in database: $totalQuestions\n";

$pendingCount = $pdo->query("SELECT COUNT(*) FROM questions WHERE status = 'pending'")->fetchColumn();
echo "Pending questions (for notifications): $pendingCount\n";

$recentPending = $pdo->query("
    SELECT COUNT(*) FROM questions
    WHERE status = 'pending'
    AND created_at >= DATE_SUB(NOW(), INTERVAL 1 DAY)
")->fetchColumn();
echo "Pending questions from last 24 hours: $recentPending\n";

echo "\n🎉 Database seeding completed! You should now see notifications in the dashboard.\n";
