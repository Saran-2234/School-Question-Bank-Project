<?php

// Working Question Paper Format Seeder
// MCQ: 14, Short Answer I: 10, Short Answer II: 10, Essay: 4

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

// Get existing IDs
$schoolIds = $pdo->query("SELECT id FROM schools")->fetchAll(PDO::FETCH_COLUMN);
$userIds = $pdo->query("SELECT id FROM users LIMIT 20")->fetchAll(PDO::FETCH_COLUMN);

if (empty($schoolIds) || empty($userIds)) {
    die("Error: No schools or users found in database.\n");
}

echo "Creating question papers in proper format...\n";
echo "Format: MCQ (14) + Short Answer I (10) + Short Answer II (10) + Essay (4) = 38 questions per paper\n\n";

// Comprehensive question bank
$subjects = ['Mathematics', 'Physics', 'Chemistry', 'Biology', 'English'];
$standards = [9, 10, 11, 12];

// MCQ Questions (14 per paper)
$mcqQuestions = [
    'Mathematics' => [
        ['q' => 'What is the value of x in 2x + 5 = 15?', 'a' => '5', 'b' => '10', 'c' => '7.5', 'd' => '2.5', 'ans' => 'A'],
        ['q' => 'What is the area of a circle with radius 7 cm?', 'a' => '154 cm²', 'b' => '49π cm²', 'c' => '14π cm²', 'd' => '98 cm²', 'ans' => 'B'],
        ['q' => 'What is the derivative of x²?', 'a' => '2x', 'b' => 'x', 'c' => '2', 'd' => '1', 'ans' => 'A'],
        ['q' => 'What is sin(90°)?', 'a' => '0', 'b' => '1', 'c' => '-1', 'd' => '0.5', 'ans' => 'B'],
        ['q' => 'What is the LCM of 12 and 18?', 'a' => '36', 'b' => '6', 'c' => '216', 'd' => '72', 'ans' => 'A'],
        ['q' => 'What is the square root of 144?', 'a' => '12', 'b' => '14', 'c' => '10', 'd' => '16', 'ans' => 'A'],
        ['q' => 'What is 25% of 80?', 'a' => '20', 'b' => '25', 'c' => '15', 'd' => '30', 'ans' => 'A'],
        ['q' => 'What is the sum of angles in a triangle?', 'a' => '180°', 'b' => '360°', 'c' => '90°', 'd' => '270°', 'ans' => 'A'],
        ['q' => 'What is the value of π (pi) approximately?', 'a' => '3.14', 'b' => '3.41', 'c' => '2.14', 'd' => '4.13', 'ans' => 'A'],
        ['q' => 'What is 7 × 8?', 'a' => '56', 'b' => '54', 'c' => '58', 'd' => '52', 'ans' => 'A'],
        ['q' => 'What is the perimeter of a square with side 5 cm?', 'a' => '20 cm', 'b' => '25 cm', 'c' => '15 cm', 'd' => '10 cm', 'ans' => 'A'],
        ['q' => 'What is 3/4 + 1/4?', 'a' => '1', 'b' => '1/2', 'c' => '3/8', 'd' => '7/8', 'ans' => 'A'],
        ['q' => 'What is the volume of a cube with side 3 cm?', 'a' => '27 cm³', 'b' => '9 cm³', 'c' => '18 cm³', 'd' => '12 cm³', 'ans' => 'A'],
        ['q' => 'What is 15 - 7 × 2?', 'a' => '1', 'b' => '16', 'c' => '8', 'd' => '22', 'ans' => 'A'],
        ['q' => 'What is the HCF of 24 and 36?', 'a' => '12', 'b' => '6', 'c' => '8', 'd' => '4', 'ans' => 'A']
    ],
    'Physics' => [
        ['q' => 'What is the SI unit of force?', 'a' => 'Newton', 'b' => 'Joule', 'c' => 'Watt', 'd' => 'Pascal', 'ans' => 'A'],
        ['q' => 'What is the speed of light in vacuum?', 'a' => '3×10⁸ m/s', 'b' => '3×10⁶ m/s', 'c' => '3×10¹⁰ m/s', 'd' => '3×10⁴ m/s', 'ans' => 'A'],
        ['q' => 'What is the unit of electric current?', 'a' => 'Ampere', 'b' => 'Volt', 'c' => 'Ohm', 'd' => 'Watt', 'ans' => 'A'],
        ['q' => 'What is the formula for kinetic energy?', 'a' => '½mv²', 'b' => 'mv²', 'c' => '2mv²', 'd' => 'mv', 'ans' => 'A'],
        ['q' => 'What causes rainbow formation?', 'a' => 'Dispersion', 'b' => 'Reflection', 'c' => 'Refraction', 'd' => 'Diffraction', 'ans' => 'A'],
        ['q' => 'What is Ohm\'s law?', 'a' => 'V = IR', 'b' => 'P = VI', 'c' => 'E = mc²', 'd' => 'F = ma', 'ans' => 'A'],
        ['q' => 'What is the unit of power?', 'a' => 'Watt', 'b' => 'Joule', 'c' => 'Newton', 'd' => 'Ampere', 'ans' => 'A'],
        ['q' => 'What is the acceleration due to gravity?', 'a' => '9.8 m/s²', 'b' => '10 m/s²', 'c' => '8.9 m/s²', 'd' => '9 m/s²', 'ans' => 'A'],
        ['q' => 'What is the unit of frequency?', 'a' => 'Hertz', 'b' => 'Meter', 'c' => 'Second', 'd' => 'Joule', 'ans' => 'A'],
        ['q' => 'What is the speed of sound in air?', 'a' => '343 m/s', 'b' => '300 m/s', 'c' => '400 m/s', 'd' => '500 m/s', 'ans' => 'A'],
        ['q' => 'What is the unit of electric charge?', 'a' => 'Coulomb', 'b' => 'Ampere', 'c' => 'Volt', 'd' => 'Ohm', 'ans' => 'A'],
        ['q' => 'What is the formula for momentum?', 'a' => 'mv', 'b' => 'm/v', 'c' => 'v/m', 'd' => 'm+v', 'ans' => 'A'],
        ['q' => 'What is the unit of energy?', 'a' => 'Joule', 'b' => 'Watt', 'c' => 'Newton', 'd' => 'Pascal', 'ans' => 'A'],
        ['q' => 'What is the refractive index of water?', 'a' => '1.33', 'b' => '1.5', 'c' => '1.0', 'd' => '2.0', 'ans' => 'A'],
        ['q' => 'What is the unit of resistance?', 'a' => 'Ohm', 'b' => 'Volt', 'c' => 'Ampere', 'd' => 'Watt', 'ans' => 'A']
    ]
];

// Short Answer Questions
$shortAnswers = [
    'Mathematics' => [
        'Solve the equation: 3x + 7 = 22',
        'Find the area of a rectangle with length 12 cm and breadth 8 cm.',
        'Calculate the simple interest on ₹5000 for 2 years at 10% per annum.',
        'Find the median of: 5, 8, 12, 15, 20',
        'Convert 0.75 to a fraction in its simplest form.',
        'Find the circumference of a circle with diameter 14 cm.',
        'Solve: 2x - 5 = 11',
        'Calculate the compound interest on ₹1000 for 2 years at 5% per annum.',
        'Find the mode of: 2, 3, 4, 3, 5, 3, 6',
        'What is 15% of 240?',
        'Prove that the sum of angles in a triangle is 180°.',
        'Derive the formula for the area of a circle.',
        'Explain the method to find the square root of a number by long division.',
        'Solve the quadratic equation: x² - 5x + 6 = 0',
        'Find the coordinates of the midpoint of the line segment joining (2,3) and (6,7).',
        'Prove that √2 is an irrational number.',
        'Find the nth term of the arithmetic progression: 3, 7, 11, 15, ...',
        'Calculate the surface area of a cylinder with radius 7 cm and height 10 cm.',
        'Solve the system of equations: 2x + 3y = 12 and x - y = 1',
        'Find the probability of getting a sum of 7 when two dice are thrown.'
    ],
    'Physics' => [
        'Define velocity and acceleration.',
        'State Newton\'s first law of motion.',
        'What is potential energy? Give an example.',
        'Define electric current and its unit.',
        'Explain the concept of work in physics.',
        'What is the difference between mass and weight?',
        'Define frequency and wavelength.',
        'State the law of conservation of energy.',
        'What is electromagnetic induction?',
        'Define power and its unit.',
        'Derive the equation of motion: v = u + at',
        'Explain the working principle of a simple pendulum.',
        'Describe the construction and working of a galvanometer.',
        'Explain the phenomenon of total internal reflection.',
        'Derive the relation between kinetic energy and momentum.',
        'Describe the working of a transformer.',
        'Explain the concept of electric field and electric potential.',
        'Describe the working principle of a motor.',
        'Explain the laws of reflection of light.',
        'Derive the lens formula for a thin lens.'
    ]
];

// Essay Questions
$essayQuestions = [
    'Mathematics' => [
        'Explain the concept of limits and continuity in calculus with suitable examples.',
        'Discuss the applications of trigonometry in real life with detailed examples.',
        'Derive and explain the quadratic formula. Solve three different types of quadratic equations.',
        'Explain coordinate geometry and its applications. Plot and analyze different types of curves.'
    ],
    'Physics' => [
        'Explain Newton\'s laws of motion with examples and mathematical derivations.',
        'Describe the wave nature of light. Explain interference and diffraction phenomena.',
        'Discuss the concept of electromagnetic waves and their applications in modern technology.',
        'Explain the working principles of electrical machines: generator, motor, and transformer.'
    ]
];

// Generate questions for each subject
$allQuestions = [];
$totalPapers = 3; // Generate 3 papers per subject

foreach ($subjects as $subject) {
    if (!isset($mcqQuestions[$subject])) continue;
    
    echo "Generating question papers for $subject...\n";
    
    for ($paper = 1; $paper <= $totalPapers; $paper++) {
        $standard = $standards[array_rand($standards)];
        $schoolId = $schoolIds[array_rand($schoolIds)];
        $staffId = $userIds[array_rand($userIds)];
        
        echo "  Paper $paper (Class $standard): ";
        
        // MCQ Questions (14)
        $mcqs = $mcqQuestions[$subject];
        shuffle($mcqs);
        $selectedMCQs = array_slice($mcqs, 0, 14);
        
        foreach ($selectedMCQs as $mcq) {
            $allQuestions[] = [
                'school_id' => $schoolId,
                'staff_id' => $staffId,
                'question_text' => $mcq['q'],
                'question_type' => 'MCQ',
                'subject' => $subject,
                'standard' => $standard,
                'chapter' => "$subject Chapter " . rand(1, 10),
                'chapter_name' => "$subject Chapter " . rand(1, 10),
                'topic_name' => "$subject Topic " . rand(1, 5),
                'difficulty' => 'easy',
                'marks' => 1,
                'status' => rand(1, 100) <= 35 ? 'pending' : (rand(1, 100) <= 80 ? 'approved' : 'rejected'),
                'option_a' => $mcq['a'],
                'option_b' => $mcq['b'],
                'option_c' => $mcq['c'],
                'option_d' => $mcq['d'],
                'correct_answer' => $mcq['ans'],
                'answer' => null,
                'admin_feedback' => null,
                'created_at' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 72) . ' hours')),
                'updated_at' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 48) . ' hours'))
            ];
        }
        
        // Short Answer I (10) - 3 marks each
        $shortI = array_slice($shortAnswers[$subject], 0, 10);
        foreach ($shortI as $question) {
            $allQuestions[] = [
                'school_id' => $schoolId,
                'staff_id' => $staffId,
                'question_text' => $question,
                'question_type' => 'Short Answer',
                'subject' => $subject,
                'standard' => $standard,
                'chapter' => "$subject Chapter " . rand(1, 10),
                'chapter_name' => "$subject Chapter " . rand(1, 10),
                'topic_name' => "$subject Topic " . rand(1, 5),
                'difficulty' => 'medium',
                'marks' => 3,
                'status' => rand(1, 100) <= 35 ? 'pending' : (rand(1, 100) <= 80 ? 'approved' : 'rejected'),
                'option_a' => null,
                'option_b' => null,
                'option_c' => null,
                'option_d' => null,
                'correct_answer' => null,
                'answer' => 'This is a sample short answer with proper explanation.',
                'admin_feedback' => null,
                'created_at' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 72) . ' hours')),
                'updated_at' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 48) . ' hours'))
            ];
        }
        
        // Short Answer II (10) - 5 marks each
        $shortII = array_slice($shortAnswers[$subject], 10, 10);
        foreach ($shortII as $question) {
            $allQuestions[] = [
                'school_id' => $schoolId,
                'staff_id' => $staffId,
                'question_text' => $question,
                'question_type' => 'Short Answer',
                'subject' => $subject,
                'standard' => $standard,
                'chapter' => "$subject Chapter " . rand(1, 10),
                'chapter_name' => "$subject Chapter " . rand(1, 10),
                'topic_name' => "$subject Topic " . rand(1, 5),
                'difficulty' => 'medium',
                'marks' => 5,
                'status' => rand(1, 100) <= 35 ? 'pending' : (rand(1, 100) <= 80 ? 'approved' : 'rejected'),
                'option_a' => null,
                'option_b' => null,
                'option_c' => null,
                'option_d' => null,
                'correct_answer' => null,
                'answer' => 'This is a detailed short answer with comprehensive explanation and steps.',
                'admin_feedback' => null,
                'created_at' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 72) . ' hours')),
                'updated_at' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 48) . ' hours'))
            ];
        }
        
        // Essay Questions (4) - 10 marks each
        if (isset($essayQuestions[$subject])) {
            foreach ($essayQuestions[$subject] as $question) {
                $allQuestions[] = [
                    'school_id' => $schoolId,
                    'staff_id' => $staffId,
                    'question_text' => $question,
                    'question_type' => 'Long Answer',
                    'subject' => $subject,
                    'standard' => $standard,
                    'chapter' => "$subject Chapter " . rand(1, 10),
                    'chapter_name' => "$subject Chapter " . rand(1, 10),
                    'topic_name' => "$subject Topic " . rand(1, 5),
                    'difficulty' => 'hard',
                    'marks' => 10,
                    'status' => rand(1, 100) <= 35 ? 'pending' : (rand(1, 100) <= 80 ? 'approved' : 'rejected'),
                    'option_a' => null,
                    'option_b' => null,
                    'option_c' => null,
                    'option_d' => null,
                    'correct_answer' => null,
                    'answer' => 'This is a comprehensive essay-type answer with detailed explanation, examples, diagrams, and proper conclusion.',
                    'admin_feedback' => null,
                    'created_at' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 72) . ' hours')),
                    'updated_at' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 48) . ' hours'))
                ];
            }
        }
        
        echo "✓ MCQ: 14, Short I: 10, Short II: 10, Essay: 4 (Total: 38)\n";
    }
}

echo "\nTotal questions generated: " . count($allQuestions) . "\n";
echo "Inserting into database...\n";

// Insert questions
$sql = "INSERT INTO questions (
    school_id, staff_id, question_text, question_type, subject, standard, 
    chapter, chapter_name, topic_name, difficulty, marks, status, 
    option_a, option_b, option_c, option_d, correct_answer, answer, 
    admin_feedback, created_at, updated_at
) VALUES (
    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
)";

$stmt = $pdo->prepare($sql);
$inserted = 0;

foreach ($allQuestions as $question) {
    try {
        $stmt->execute([
            $question['school_id'],
            $question['staff_id'],
            $question['question_text'],
            $question['question_type'],
            $question['subject'],
            $question['standard'],
            $question['chapter'],
            $question['chapter_name'],
            $question['topic_name'],
            $question['difficulty'],
            $question['marks'],
            $question['status'],
            $question['option_a'],
            $question['option_b'],
            $question['option_c'],
            $question['option_d'],
            $question['correct_answer'],
            $question['answer'],
            $question['admin_feedback'],
            $question['created_at'],
            $question['updated_at']
        ]);
        $inserted++;
        
        if ($inserted % 50 == 0) {
            echo "Inserted $inserted questions...\n";
        }
    } catch (PDOException $e) {
        echo "Error inserting question: " . $e->getMessage() . "\n";
    }
}

echo "\n🎉 Successfully inserted $inserted questions in question paper format!\n";

// Show statistics
$totalQuestions = $pdo->query("SELECT COUNT(*) FROM questions")->fetchColumn();
$pendingCount = $pdo->query("SELECT COUNT(*) FROM questions WHERE status = 'pending'")->fetchColumn();

echo "\n📊 Database Statistics:\n";
echo "Total questions: $totalQuestions\n";
echo "Pending questions: $pendingCount\n";

$typeStats = $pdo->query("
    SELECT question_type, COUNT(*) as count 
    FROM questions 
    GROUP BY question_type 
    ORDER BY count DESC
")->fetchAll(PDO::FETCH_ASSOC);

echo "\nQuestions by type:\n";
foreach ($typeStats as $stat) {
    echo "- {$stat['question_type']}: {$stat['count']}\n";
}

echo "\n✅ Question paper format seeding completed!\n";
echo "Format per paper: MCQ (14) + Short Answer I (10) + Short Answer II (10) + Essay (4) = 38 questions\n";
echo "Generated complete question papers for Mathematics and Physics\n";
echo "Total new questions added: $inserted\n";
