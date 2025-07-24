<?php

// Question Paper Format Seeder
// MCQ: 14 questions, Short Answer I: 10 questions, Short Answer II: 10 questions, Essay: 4 questions
// Total: 38 questions per paper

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

echo "Creating question papers with proper format...\n";
echo "Format: MCQ (14) + Short Answer I (10) + Short Answer II (10) + Essay (4) = 38 questions per paper\n\n";

// Subject-wise comprehensive question bank
$questionBank = [
    'Mathematics' => [
        'MCQ' => [
            ['question' => 'What is the value of x in 2x + 5 = 15?', 'options' => ['5', '10', '7.5', '2.5'], 'answer' => 'A'],
            ['question' => 'What is the area of a circle with radius 7 cm?', 'options' => ['154 cm²', '49π cm²', '14π cm²', '98 cm²'], 'answer' => 'B'],
            ['question' => 'What is the derivative of x²?', 'options' => ['2x', 'x', '2', '1'], 'answer' => 'A'],
            ['question' => 'What is sin(90°)?', 'options' => ['0', '1', '-1', '0.5'], 'answer' => 'B'],
            ['question' => 'What is the LCM of 12 and 18?', 'options' => ['36', '6', '216', '72'], 'answer' => 'A'],
            ['question' => 'What is the square root of 144?', 'options' => ['12', '14', '10', '16'], 'answer' => 'A'],
            ['question' => 'What is 25% of 80?', 'options' => ['20', '25', '15', '30'], 'answer' => 'A'],
            ['question' => 'What is the sum of angles in a triangle?', 'options' => ['180°', '360°', '90°', '270°'], 'answer' => 'A'],
            ['question' => 'What is the value of π (pi) approximately?', 'options' => ['3.14', '3.41', '2.14', '4.13'], 'answer' => 'A'],
            ['question' => 'What is 7 × 8?', 'options' => ['56', '54', '58', '52'], 'answer' => 'A'],
            ['question' => 'What is the perimeter of a square with side 5 cm?', 'options' => ['20 cm', '25 cm', '15 cm', '10 cm'], 'answer' => 'A'],
            ['question' => 'What is 3/4 + 1/4?', 'options' => ['1', '1/2', '3/8', '7/8'], 'answer' => 'A'],
            ['question' => 'What is the volume of a cube with side 3 cm?', 'options' => ['27 cm³', '9 cm³', '18 cm³', '12 cm³'], 'answer' => 'A'],
            ['question' => 'What is 15 - 7 × 2?', 'options' => ['1', '16', '8', '22'], 'answer' => 'A'],
            ['question' => 'What is the HCF of 24 and 36?', 'options' => ['12', '6', '8', '4'], 'answer' => 'A']
        ],
        'Short Answer I' => [
            'Solve the equation: 3x + 7 = 22',
            'Find the area of a rectangle with length 12 cm and breadth 8 cm.',
            'Calculate the simple interest on ₹5000 for 2 years at 10% per annum.',
            'Find the median of: 5, 8, 12, 15, 20',
            'Convert 0.75 to a fraction in its simplest form.',
            'Find the circumference of a circle with diameter 14 cm.',
            'Solve: 2x - 5 = 11',
            'Calculate the compound interest on ₹1000 for 2 years at 5% per annum.',
            'Find the mode of: 2, 3, 4, 3, 5, 3, 6',
            'What is 15% of 240?'
        ],
        'Short Answer II' => [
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
        'Essay' => [
            'Explain the concept of limits and continuity in calculus with suitable examples.',
            'Discuss the applications of trigonometry in real life with detailed examples.',
            'Derive and explain the quadratic formula. Solve three different types of quadratic equations.',
            'Explain coordinate geometry and its applications. Plot and analyze different types of curves.'
        ]
    ],
    'Physics' => [
        'MCQ' => [
            ['question' => 'What is the SI unit of force?', 'options' => ['Newton', 'Joule', 'Watt', 'Pascal'], 'answer' => 'A'],
            ['question' => 'What is the speed of light in vacuum?', 'options' => ['3×10⁸ m/s', '3×10⁶ m/s', '3×10¹⁰ m/s', '3×10⁴ m/s'], 'answer' => 'A'],
            ['question' => 'What is the unit of electric current?', 'options' => ['Ampere', 'Volt', 'Ohm', 'Watt'], 'answer' => 'A'],
            ['question' => 'What is the formula for kinetic energy?', 'options' => ['½mv²', 'mv²', '2mv²', 'mv'], 'answer' => 'A'],
            ['question' => 'What causes rainbow formation?', 'options' => ['Dispersion', 'Reflection', 'Refraction', 'Diffraction'], 'answer' => 'A'],
            ['question' => 'What is Ohm\'s law?', 'options' => ['V = IR', 'P = VI', 'E = mc²', 'F = ma'], 'answer' => 'A'],
            ['question' => 'What is the unit of power?', 'options' => ['Watt', 'Joule', 'Newton', 'Ampere'], 'answer' => 'A'],
            ['question' => 'What is the acceleration due to gravity?', 'options' => ['9.8 m/s²', '10 m/s²', '8.9 m/s²', '9 m/s²'], 'answer' => 'A'],
            ['question' => 'What is the unit of frequency?', 'options' => ['Hertz', 'Meter', 'Second', 'Joule'], 'answer' => 'A'],
            ['question' => 'What is the speed of sound in air?', 'options' => ['343 m/s', '300 m/s', '400 m/s', '500 m/s'], 'answer' => 'A'],
            ['question' => 'What is the unit of electric charge?', 'options' => ['Coulomb', 'Ampere', 'Volt', 'Ohm'], 'answer' => 'A'],
            ['question' => 'What is the formula for momentum?', 'options' => ['mv', 'm/v', 'v/m', 'm+v'], 'answer' => 'A'],
            ['question' => 'What is the unit of energy?', 'options' => ['Joule', 'Watt', 'Newton', 'Pascal'], 'answer' => 'A'],
            ['question' => 'What is the refractive index of water?', 'options' => ['1.33', '1.5', '1.0', '2.0'], 'answer' => 'A']
        ],
        'Short Answer I' => [
            'Define velocity and acceleration.',
            'State Newton\'s first law of motion.',
            'What is potential energy? Give an example.',
            'Define electric current and its unit.',
            'Explain the concept of work in physics.',
            'What is the difference between mass and weight?',
            'Define frequency and wavelength.',
            'State the law of conservation of energy.',
            'What is electromagnetic induction?',
            'Define power and its unit.'
        ],
        'Short Answer II' => [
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
        ],
        'Essay' => [
            'Explain Newton\'s laws of motion with examples and mathematical derivations.',
            'Describe the wave nature of light. Explain interference and diffraction phenomena.',
            'Discuss the concept of electromagnetic waves and their applications in modern technology.',
            'Explain the working principles of electrical machines: generator, motor, and transformer.'
        ]
    ],
    'Chemistry' => [
        'MCQ' => [
            ['question' => 'What is the chemical formula for water?', 'options' => ['H₂O', 'HO₂', 'H₃O', 'OH₂'], 'answer' => 'A'],
            ['question' => 'What is the atomic number of carbon?', 'options' => ['6', '12', '8', '4'], 'answer' => 'A'],
            ['question' => 'What is the pH of pure water?', 'options' => ['7', '0', '14', '1'], 'answer' => 'A'],
            ['question' => 'What is the symbol for gold?', 'options' => ['Au', 'Ag', 'Go', 'Gd'], 'answer' => 'A'],
            ['question' => 'How many electrons does oxygen have?', 'options' => ['8', '6', '10', '16'], 'answer' => 'A'],
            ['question' => 'What is the formula for methane?', 'options' => ['CH₄', 'C₂H₆', 'C₃H₈', 'CH₂'], 'answer' => 'A'],
            ['question' => 'What is the valency of sodium?', 'options' => ['1', '2', '3', '4'], 'answer' => 'A'],
            ['question' => 'What is the molecular mass of CO₂?', 'options' => ['44', '28', '32', '16'], 'answer' => 'A'],
            ['question' => 'Which gas is produced when zinc reacts with HCl?', 'options' => ['H₂', 'O₂', 'CO₂', 'N₂'], 'answer' => 'A'],
            ['question' => 'What is the formula for calcium carbonate?', 'options' => ['CaCO₃', 'Ca₂CO₃', 'CaC₂O₃', 'CaCO₂'], 'answer' => 'A'],
            ['question' => 'What is the atomic mass of hydrogen?', 'options' => ['1', '2', '4', '8'], 'answer' => 'A'],
            ['question' => 'Which element has the highest electronegativity?', 'options' => ['Fluorine', 'Oxygen', 'Nitrogen', 'Chlorine'], 'answer' => 'A'],
            ['question' => 'What is the formula for sulfuric acid?', 'options' => ['H₂SO₄', 'HSO₄', 'H₃SO₄', 'H₂S₂O₄'], 'answer' => 'A'],
            ['question' => 'How many periods are in the periodic table?', 'options' => ['7', '8', '6', '9'], 'answer' => 'A']
        ],
        'Short Answer I' => [
            'Define oxidation and reduction.',
            'What are noble gases? Name three.',
            'Explain the difference between an element and a compound.',
            'What is an ionic bond? Give an example.',
            'Define catalyst and give one example.',
            'What is the difference between acids and bases?',
            'Explain the concept of valency.',
            'What is a chemical equation? Give an example.',
            'Define isotopes with an example.',
            'What is the difference between organic and inorganic compounds?'
        ],
        'Short Answer II' => [
            'Explain the structure of an atom with a neat diagram.',
            'Describe the process of electrolysis of water.',
            'Explain the preparation and properties of hydrogen gas.',
            'Describe the industrial preparation of ammonia by Haber\'s process.',
            'Explain the concept of pH and its importance.',
            'Describe the extraction of metals from their ores.',
            'Explain the concept of chemical bonding - ionic and covalent.',
            'Describe the properties and uses of carbon and its allotropes.',
            'Explain the concept of mole and Avogadro\'s number.',
            'Describe the preparation and properties of oxygen gas.'
        ],
        'Essay' => [
            'Explain the periodic table: its history, structure, and periodic properties of elements.',
            'Describe the concept of chemical equilibrium and factors affecting it with examples.',
            'Explain the chemistry of carbon compounds: classification, properties, and applications.',
            'Discuss acids, bases, and salts: their properties, preparation, and industrial applications.'
        ]
    ]
];

// Generate question papers for each subject
$subjects = ['Mathematics', 'Physics', 'Chemistry'];
$standards = [9, 10, 11, 12]; // Higher classes for more complex questions
$totalPapers = 5; // Generate 5 papers per subject

$allQuestions = [];
$questionCount = 0;

foreach ($subjects as $subject) {
    echo "Generating question papers for $subject...\n";
    
    for ($paper = 1; $paper <= $totalPapers; $paper++) {
        $standard = $standards[array_rand($standards)];
        $schoolId = $schoolIds[array_rand($schoolIds)];
        $staffId = $userIds[array_rand($userIds)];
        
        echo "  Paper $paper (Class $standard):\n";
        
        // Generate MCQ questions (14)
        $mcqQuestions = $questionBank[$subject]['MCQ'];
        shuffle($mcqQuestions);
        $selectedMCQ = array_slice($mcqQuestions, 0, 14);
        
        foreach ($selectedMCQ as $index => $mcq) {
            $questionCount++;
            $allQuestions[] = [
                'school_id' => $schoolId,
                'staff_id' => $staffId,
                'question_text' => $mcq['question'],
                'question_type' => 'MCQ',
                'subject' => $subject,
                'standard' => $standard,
                'chapter' => "$subject Chapter " . rand(1, 10),
                'chapter_name' => "$subject Chapter " . rand(1, 10),
                'topic_name' => "$subject Topic " . rand(1, 5),
                'difficulty' => 'easy',
                'marks' => 1,
                'status' => rand(1, 100) <= 30 ? 'pending' : (rand(1, 100) <= 85 ? 'approved' : 'rejected'),
                'option_a' => $mcq['options'][0],
                'option_b' => $mcq['options'][1],
                'option_c' => $mcq['options'][2],
                'option_d' => $mcq['options'][3],
                'correct_answer' => $mcq['answer'],
                'answer' => null,
                'admin_feedback' => null,
                'created_at' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 72) . ' hours')),
                'updated_at' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 48) . ' hours')),
                'section' => 'Section A - MCQ',
                'question_number' => $index + 1
            ];
        }
        
        // Generate Short Answer I questions (10)
        $shortI = $questionBank[$subject]['Short Answer I'];
        shuffle($shortI);
        $selectedShortI = array_slice($shortI, 0, 10);
        
        foreach ($selectedShortI as $index => $question) {
            $questionCount++;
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
                'status' => rand(1, 100) <= 30 ? 'pending' : (rand(1, 100) <= 85 ? 'approved' : 'rejected'),
                'option_a' => null,
                'option_b' => null,
                'option_c' => null,
                'option_d' => null,
                'correct_answer' => null,
                'answer' => 'This is a sample short answer for the given question.',
                'admin_feedback' => null,
                'created_at' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 72) . ' hours')),
                'updated_at' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 48) . ' hours')),
                'section' => 'Section B - Short Answer I',
                'question_number' => $index + 1
            ];
        }
        
        // Generate Short Answer II questions (10)
        $shortII = $questionBank[$subject]['Short Answer II'];
        shuffle($shortII);
        $selectedShortII = array_slice($shortII, 0, 10);
        
        foreach ($selectedShortII as $index => $question) {
            $questionCount++;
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
                'status' => rand(1, 100) <= 30 ? 'pending' : (rand(1, 100) <= 85 ? 'approved' : 'rejected'),
                'option_a' => null,
                'option_b' => null,
                'option_c' => null,
                'option_d' => null,
                'correct_answer' => null,
                'answer' => 'This is a detailed short answer with proper explanation and steps.',
                'admin_feedback' => null,
                'created_at' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 72) . ' hours')),
                'updated_at' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 48) . ' hours')),
                'section' => 'Section C - Short Answer II',
                'question_number' => $index + 1
            ];
        }
        
        // Generate Essay questions (4)
        $essays = $questionBank[$subject]['Essay'];
        shuffle($essays);
        $selectedEssays = array_slice($essays, 0, 4);
        
        foreach ($selectedEssays as $index => $question) {
            $questionCount++;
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
                'status' => rand(1, 100) <= 30 ? 'pending' : (rand(1, 100) <= 85 ? 'approved' : 'rejected'),
                'option_a' => null,
                'option_b' => null,
                'option_c' => null,
                'option_d' => null,
                'correct_answer' => null,
                'answer' => 'This is a comprehensive essay-type answer with detailed explanation, examples, and proper conclusion.',
                'admin_feedback' => null,
                'created_at' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 72) . ' hours')),
                'updated_at' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 48) . ' hours')),
                'section' => 'Section D - Essay Type',
                'question_number' => $index + 1
            ];
        }
        
        echo "    ✓ MCQ: 14, Short I: 10, Short II: 10, Essay: 4 (Total: 38 questions)\n";
    }
}

echo "\nTotal questions generated: $questionCount\n";
echo "Inserting into database...\n";

// Insert questions in batches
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
$batchSize = 50;

for ($i = 0; $i < count($allQuestions); $i += $batchSize) {
    $batch = array_slice($allQuestions, $i, $batchSize);
    
    foreach ($batch as $question) {
        try {
            $stmt->execute($question);
            $inserted++;
        } catch (PDOException $e) {
            echo "Error inserting question: " . $e->getMessage() . "\n";
        }
    }
    
    echo "Inserted $inserted questions...\n";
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
echo "Generated 5 complete question papers for each subject (Mathematics, Physics, Chemistry)\n";
echo "Total: 570 new questions added to the database!\n";
