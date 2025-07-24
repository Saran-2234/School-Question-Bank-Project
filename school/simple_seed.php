<?php

// Simple database seeder for questions table
// Run this file directly: php simple_seed.php

// Database configuration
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

// Sample data
$subjects = ['Mathematics', 'Physics', 'Chemistry', 'Biology', 'English'];
$questionTypes = ['MCQ', 'Short Answer', 'Long Answer', 'Fill in the blanks', 'True/False'];
$difficulties = ['easy', 'medium', 'hard'];
$standards = [6, 7, 8, 9, 10, 11, 12];
$statuses = ['pending', 'approved', 'rejected'];

$questions = [
    'Mathematics' => [
        'What is the value of x in the equation 2x + 5 = 15?',
        'Find the area of a circle with radius 7 cm.',
        'What is the derivative of x²?',
        'Solve: x² - 5x + 6 = 0',
        'What is sin(90°)?',
        'Calculate the volume of a cube with side 5 cm.',
        'What is the sum of first 10 natural numbers?',
        'Find the LCM of 12 and 18.',
        'What is the value of π (pi)?',
        'Solve: 3x + 7 = 22'
    ],
    'Physics' => [
        'What is the SI unit of force?',
        'Define velocity and acceleration.',
        'State Newton\'s first law of motion.',
        'What is the speed of light in vacuum?',
        'Calculate kinetic energy of 2kg object at 10m/s.',
        'What is the unit of electric current?',
        'Define potential energy.',
        'What is Ohm\'s law?',
        'What causes rainbow formation?',
        'Define frequency and wavelength.'
    ],
    'Chemistry' => [
        'What is the chemical formula for water?',
        'Define an acid and give examples.',
        'What happens when sodium reacts with water?',
        'What is the atomic number of carbon?',
        'What is the pH of pure water?',
        'Name the three states of matter.',
        'What is photosynthesis?',
        'Define oxidation and reduction.',
        'What is the periodic table?',
        'What are noble gases?'
    ],
    'Biology' => [
        'What is the basic unit of life?',
        'Explain the process of mitosis.',
        'What are the functions of the heart?',
        'Define photosynthesis.',
        'What is DNA and where is it found?',
        'Name the five senses.',
        'What is the respiratory system?',
        'Define ecosystem.',
        'What are chromosomes?',
        'Explain food chain.'
    ],
    'English' => [
        'What is a noun? Give examples.',
        'Identify the tense: "She has been reading."',
        'What is a metaphor?',
        'Define past perfect tense.',
        'What is the difference between "their" and "there"?',
        'What is an adjective?',
        'Define active and passive voice.',
        'What is a compound sentence?',
        'Explain the use of apostrophes.',
        'What is alliteration?'
    ]
];

$mcqOptions = [
    'Mathematics' => [
        ['5', '10', '7.5', '2.5'],
        ['154 cm²', '49π cm²', '14π cm²', '98 cm²'],
        ['2x', 'x', '2', '1'],
        ['x=2,3', 'x=1,6', 'x=2,6', 'x=3,2'],
        ['0', '1', '-1', '0.5'],
        ['125 cm³', '25 cm³', '75 cm³', '100 cm³'],
        ['45', '50', '55', '60'],
        ['36', '6', '30', '18'],
        ['3.14', '3.41', '2.14', '4.13'],
        ['5', '7', '15', '3']
    ],
    'Physics' => [
        ['Newton', 'Joule', 'Watt', 'Pascal'],
        ['Speed with direction', 'Rate of change of velocity', 'Both', 'None'],
        ['F=ma', 'Law of inertia', 'Action-reaction', 'Conservation'],
        ['3×10⁸ m/s', '3×10⁶ m/s', '3×10¹⁰ m/s', '3×10⁴ m/s'],
        ['100 J', '200 J', '50 J', '150 J'],
        ['Ampere', 'Volt', 'Ohm', 'Watt'],
        ['Energy due to position', 'Energy due to motion', 'Both', 'None'],
        ['V=IR', 'P=VI', 'E=mc²', 'F=ma'],
        ['Refraction', 'Reflection', 'Dispersion', 'Diffraction'],
        ['Cycles per second', 'Distance between waves', 'Both', 'None']
    ]
];

$chapters = [
    'Mathematics' => ['Algebra', 'Geometry', 'Trigonometry', 'Calculus', 'Statistics'],
    'Physics' => ['Mechanics', 'Heat', 'Light', 'Electricity', 'Magnetism'],
    'Chemistry' => ['Acids & Bases', 'Metals', 'Reactions', 'Periodic Table', 'Organic'],
    'Biology' => ['Cell Biology', 'Genetics', 'Evolution', 'Ecology', 'Physiology'],
    'English' => ['Grammar', 'Literature', 'Writing', 'Reading', 'Poetry']
];

echo "Starting to generate questions...\n";

$totalQuestions = 100;
$data = [];

for ($i = 0; $i < $totalQuestions; $i++) {
    $subject = $subjects[array_rand($subjects)];
    $questionType = $questionTypes[array_rand($questionTypes)];
    $difficulty = $difficulties[array_rand($difficulties)];
    $standard = $standards[array_rand($standards)];
    
    // Weighted status (more approved)
    $rand = rand(1, 100);
    if ($rand <= 70) {
        $status = 'approved';
    } elseif ($rand <= 90) {
        $status = 'pending';
    } else {
        $status = 'rejected';
    }
    
    $questionIndex = array_rand($questions[$subject]);
    $questionText = $questions[$subject][$questionIndex];
    $chapter = $chapters[$subject][array_rand($chapters[$subject])];
    
    // Generate marks
    $marksMap = [
        'MCQ' => rand(1, 2),
        'True/False' => 1,
        'Fill in the blanks' => rand(1, 3),
        'Short Answer' => rand(2, 5),
        'Long Answer' => rand(5, 10)
    ];
    $marks = $marksMap[$questionType];
    
    // Random dates within last 30 days
    $daysAgo = rand(1, 30);
    $hoursAgo = rand(0, 23);
    $createdAt = date('Y-m-d H:i:s', strtotime("-$daysAgo days -$hoursAgo hours"));
    $updatedAt = date('Y-m-d H:i:s', strtotime($createdAt . ' +' . rand(0, 5) . ' hours'));
    
    $questionData = [
        'school_id' => rand(1, 3),
        'staff_id' => rand(1, 15),
        'question_text' => $questionText,
        'question_type' => $questionType,
        'subject' => $subject,
        'standard' => $standard,
        'chapter' => $chapter,
        'chapter_name' => $chapter,
        'topic_name' => $chapter,
        'difficulty' => $difficulty,
        'marks' => $marks,
        'status' => $status,
        'created_at' => $createdAt,
        'updated_at' => $updatedAt
    ];
    
    // Add MCQ options
    if ($questionType === 'MCQ' && isset($mcqOptions[$subject][$questionIndex])) {
        $options = $mcqOptions[$subject][$questionIndex];
        $questionData['option_a'] = $options[0];
        $questionData['option_b'] = $options[1];
        $questionData['option_c'] = $options[2];
        $questionData['option_d'] = $options[3];
        $questionData['correct_answer'] = ['A', 'B', 'C', 'D'][array_rand(['A', 'B', 'C', 'D'])];
    } else if ($questionType !== 'MCQ') {
        $answers = [
            'Short Answer' => 'This is a sample short answer.',
            'Long Answer' => 'This is a detailed explanation with proper reasoning and examples.',
            'Fill in the blanks' => 'answer',
            'True/False' => rand(0, 1) ? 'True' : 'False'
        ];
        $questionData['answer'] = $answers[$questionType] ?? 'Sample answer';
    }
    
    // Add feedback for rejected questions
    if ($status === 'rejected') {
        $feedbacks = [
            'Question needs more clarity.',
            'Answer is incorrect.',
            'Difficulty level mismatch.',
            'Please provide better explanation.',
            'Format needs improvement.'
        ];
        $questionData['admin_feedback'] = $feedbacks[array_rand($feedbacks)];
    }
    
    $data[] = $questionData;
    
    if (($i + 1) % 20 == 0) {
        echo "Generated " . ($i + 1) . " questions...\n";
    }
}

// Prepare SQL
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

foreach ($data as $question) {
    try {
        // Set null values for missing fields
        $question['option_a'] = $question['option_a'] ?? null;
        $question['option_b'] = $question['option_b'] ?? null;
        $question['option_c'] = $question['option_c'] ?? null;
        $question['option_d'] = $question['option_d'] ?? null;
        $question['correct_answer'] = $question['correct_answer'] ?? null;
        $question['answer'] = $question['answer'] ?? null;
        $question['admin_feedback'] = $question['admin_feedback'] ?? null;
        
        $stmt->execute($question);
        $inserted++;
        
        if ($inserted % 25 == 0) {
            echo "Inserted $inserted questions...\n";
        }
    } catch (PDOException $e) {
        echo "Error inserting question: " . $e->getMessage() . "\n";
    }
}

echo "\n✅ Successfully inserted $inserted questions!\n";

// Show statistics
$stats = $pdo->query("
    SELECT 
        status,
        COUNT(*) as count,
        ROUND(COUNT(*) * 100.0 / (SELECT COUNT(*) FROM questions), 1) as percentage
    FROM questions 
    GROUP BY status
")->fetchAll(PDO::FETCH_ASSOC);

echo "\nQuestions by status:\n";
foreach ($stats as $stat) {
    echo "- {$stat['status']}: {$stat['count']} ({$stat['percentage']}%)\n";
}

$subjectStats = $pdo->query("
    SELECT 
        subject,
        COUNT(*) as count
    FROM questions 
    GROUP BY subject 
    ORDER BY count DESC
")->fetchAll(PDO::FETCH_ASSOC);

echo "\nQuestions by subject:\n";
foreach ($subjectStats as $stat) {
    echo "- {$stat['subject']}: {$stat['count']}\n";
}

echo "\n🎉 Database seeding completed successfully!\n";
echo "You can now refresh your dashboard to see the new notifications.\n";
