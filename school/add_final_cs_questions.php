<?php
/**
 * Add Final Set of Computer Science Questions
 * Focus on filling gaps to ensure adequate questions for all sections
 */

echo "🎯 ADDING FINAL SET OF CS QUESTIONS\n";
echo "===================================\n\n";

$pdo = new PDO('mysql:host=localhost;dbname=school', 'root', '');

// Get Stark's details
$stark = $pdo->query("SELECT id, school_id FROM users WHERE email = 'stark@gmail.com'")->fetch(PDO::FETCH_ASSOC);
$staffId = $stark['id'];
$schoolId = $stark['school_id'];

// Check current counts
$currentCounts = $pdo->query("
    SELECT question_type, COUNT(*) as count 
    FROM questions 
    WHERE staff_id = {$staffId} 
    AND subject = 'Computer Science' 
    AND status = 'approved'
    GROUP BY question_type
")->fetchAll(PDO::FETCH_KEY_PAIR);

echo "📊 Current Question Counts:\n";
echo "   MCQ (1 mark): " . ($currentCounts['multiple_choice'] ?? 0) . "\n";
echo "   Short Answer (2 mark): " . ($currentCounts['short_answer'] ?? 0) . "\n";
echo "   Long Answer (5 mark): " . ($currentCounts['long_answer'] ?? 0) . "\n\n";

// Need: 25 MCQ, 17 Short Answer, 8 Long Answer minimum
$additionalQuestions = [];

// Add more MCQ questions (1 mark each) - targeting 40+ total
$mcqQuestions = [
    [
        'chapter' => 'Chapter 6',
        'chapter_name' => 'Object Oriented Programming',
        'topic_name' => 'Classes and Objects',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'Which keyword is used to create a class in Python?',
        'option_a' => 'class',
        'option_b' => 'Class',
        'option_c' => 'define',
        'option_d' => 'object',
        'correct_answer' => 'a'
    ],
    [
        'chapter' => 'Chapter 6',
        'chapter_name' => 'Object Oriented Programming',
        'topic_name' => 'Inheritance',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'What is inheritance in OOP?',
        'option_a' => 'Creating new objects',
        'option_b' => 'Acquiring properties from parent class',
        'option_c' => 'Deleting objects',
        'option_d' => 'Modifying objects',
        'correct_answer' => 'b'
    ],
    [
        'chapter' => 'Chapter 7',
        'chapter_name' => 'Database Management',
        'topic_name' => 'SQL Basics',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'Which SQL command is used to retrieve data from a database?',
        'option_a' => 'GET',
        'option_b' => 'SELECT',
        'option_c' => 'RETRIEVE',
        'option_d' => 'FETCH',
        'correct_answer' => 'b'
    ],
    [
        'chapter' => 'Chapter 7',
        'chapter_name' => 'Database Management',
        'topic_name' => 'Database Keys',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'What is a primary key in a database?',
        'option_a' => 'First column',
        'option_b' => 'Unique identifier',
        'option_c' => 'Last column',
        'option_d' => 'Optional field',
        'correct_answer' => 'b'
    ],
    [
        'chapter' => 'Chapter 8',
        'chapter_name' => 'Computer Networks',
        'topic_name' => 'Network Basics',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'What does HTTP stand for?',
        'option_a' => 'HyperText Transfer Protocol',
        'option_b' => 'High Transfer Text Protocol',
        'option_c' => 'HyperText Transport Protocol',
        'option_d' => 'High Text Transfer Protocol',
        'correct_answer' => 'a'
    ],
    [
        'chapter' => 'Chapter 8',
        'chapter_name' => 'Computer Networks',
        'topic_name' => 'Internet Protocols',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'Which protocol is used for sending emails?',
        'option_a' => 'HTTP',
        'option_b' => 'FTP',
        'option_c' => 'SMTP',
        'option_d' => 'TCP',
        'correct_answer' => 'c'
    ],
    [
        'chapter' => 'Chapter 9',
        'chapter_name' => 'Data Science',
        'topic_name' => 'Data Analysis',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'Which Python library is commonly used for data analysis?',
        'option_a' => 'pandas',
        'option_b' => 'requests',
        'option_c' => 'flask',
        'option_d' => 'django',
        'correct_answer' => 'a'
    ],
    [
        'chapter' => 'Chapter 9',
        'chapter_name' => 'Data Science',
        'topic_name' => 'Data Visualization',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'Which library is used for creating plots in Python?',
        'option_a' => 'numpy',
        'option_b' => 'matplotlib',
        'option_c' => 'scipy',
        'option_d' => 'pandas',
        'correct_answer' => 'b'
    ],
    [
        'chapter' => 'Chapter 10',
        'chapter_name' => 'Web Development',
        'topic_name' => 'HTML Basics',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'What does HTML stand for?',
        'option_a' => 'HyperText Markup Language',
        'option_b' => 'High Tech Modern Language',
        'option_c' => 'HyperText Modern Language',
        'option_d' => 'High Text Markup Language',
        'correct_answer' => 'a'
    ],
    [
        'chapter' => 'Chapter 10',
        'chapter_name' => 'Web Development',
        'topic_name' => 'CSS Basics',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'What does CSS stand for?',
        'option_a' => 'Computer Style Sheets',
        'option_b' => 'Cascading Style Sheets',
        'option_c' => 'Creative Style Sheets',
        'option_d' => 'Colorful Style Sheets',
        'correct_answer' => 'b'
    ]
];

// Add more Short Answer questions (2 marks each) - targeting 25+ total
$shortAnswerQuestions = [
    [
        'chapter' => 'Chapter 6',
        'chapter_name' => 'Object Oriented Programming',
        'topic_name' => 'Encapsulation',
        'question_type' => 'short_answer',
        'difficulty' => 'medium',
        'marks' => 2,
        'question_text' => 'What is encapsulation in OOP? Give an example.',
        'answer' => 'Encapsulation is the bundling of data and methods that operate on that data within a single unit (class). It restricts direct access to some components.\n\nExample:\nclass BankAccount:\n    def __init__(self):\n        self.__balance = 0  # Private attribute\n    \n    def deposit(self, amount):\n        self.__balance += amount\n    \n    def get_balance(self):\n        return self.__balance'
    ],
    [
        'chapter' => 'Chapter 6',
        'chapter_name' => 'Object Oriented Programming',
        'topic_name' => 'Polymorphism',
        'question_type' => 'short_answer',
        'difficulty' => 'medium',
        'marks' => 2,
        'question_text' => 'Explain method overriding in Python with an example.',
        'answer' => 'Method overriding allows a child class to provide a specific implementation of a method that is already defined in its parent class.\n\nExample:\nclass Animal:\n    def sound(self):\n        return "Some sound"\n\nclass Dog(Animal):\n    def sound(self):  # Overriding parent method\n        return "Woof!"\n\ndog = Dog()\nprint(dog.sound())  # Output: Woof!'
    ],
    [
        'chapter' => 'Chapter 7',
        'chapter_name' => 'Database Management',
        'topic_name' => 'SQL Operations',
        'question_type' => 'short_answer',
        'difficulty' => 'medium',
        'marks' => 2,
        'question_text' => 'Write SQL commands to create a table and insert data.',
        'answer' => 'CREATE TABLE students (\n    id INT PRIMARY KEY,\n    name VARCHAR(50),\n    age INT,\n    grade CHAR(1)\n);\n\nINSERT INTO students VALUES \n(1, \'Alice\', 18, \'A\'),\n(2, \'Bob\', 19, \'B\'),\n(3, \'Charlie\', 18, \'A\');'
    ],
    [
        'chapter' => 'Chapter 8',
        'chapter_name' => 'Computer Networks',
        'topic_name' => 'Network Topologies',
        'question_type' => 'short_answer',
        'difficulty' => 'medium',
        'marks' => 2,
        'question_text' => 'Compare star and bus network topologies.',
        'answer' => 'Star Topology:\n- All devices connect to central hub\n- If hub fails, entire network fails\n- Easy to troubleshoot\n- More expensive (more cables)\n\nBus Topology:\n- All devices connect to single cable\n- If main cable fails, network fails\n- Difficult to troubleshoot\n- Less expensive (single cable)'
    ],
    [
        'chapter' => 'Chapter 9',
        'chapter_name' => 'Data Science',
        'topic_name' => 'NumPy Arrays',
        'question_type' => 'short_answer',
        'difficulty' => 'medium',
        'marks' => 2,
        'question_text' => 'Write Python code to create and manipulate NumPy arrays.',
        'answer' => 'import numpy as np\n\n# Create arrays\narr1 = np.array([1, 2, 3, 4, 5])\narr2 = np.array([[1, 2], [3, 4]])\n\n# Array operations\nprint(arr1 * 2)  # Multiply by scalar\nprint(arr1 + 10)  # Add scalar\nprint(np.sum(arr1))  # Sum of elements\nprint(arr2.shape)  # Shape of array'
    ]
];

// Combine all questions
$additionalQuestions = array_merge($mcqQuestions, $shortAnswerQuestions);

echo "📝 Adding " . count($additionalQuestions) . " more questions...\n\n";

// Insert questions
$insertedCount = 0;
$stmt = $pdo->prepare("
    INSERT INTO questions (
        school_id, staff_id, standard, subject, chapter, chapter_name, topic_name,
        question_type, difficulty, marks, question_text, option_a, option_b, 
        option_c, option_d, correct_answer, answer, status, admin_feedback, 
        reviewed_by, reviewed_at, created_at, updated_at
    ) VALUES (
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
    )
");

foreach ($additionalQuestions as $question) {
    try {
        $stmt->execute([
            $schoolId, $staffId, '12', 'Computer Science',
            $question['chapter'], $question['chapter_name'], $question['topic_name'],
            $question['question_type'], $question['difficulty'], $question['marks'],
            $question['question_text'],
            $question['option_a'] ?? null, $question['option_b'] ?? null,
            $question['option_c'] ?? null, $question['option_d'] ?? null,
            $question['correct_answer'] ?? null, $question['answer'] ?? null,
            'approved', 'Auto-approved final question', 1,
            date('Y-m-d H:i:s'), date('Y-m-d H:i:s'), date('Y-m-d H:i:s')
        ]);
        
        $insertedCount++;
        echo "✅ Added: {$question['chapter_name']} - " . substr($question['question_text'], 0, 50) . "...\n";
        
    } catch (Exception $e) {
        echo "❌ Error: " . $e->getMessage() . "\n";
    }
}

// Final summary
$finalCounts = $pdo->query("
    SELECT question_type, COUNT(*) as count 
    FROM questions 
    WHERE staff_id = {$staffId} 
    AND subject = 'Computer Science' 
    AND status = 'approved'
    GROUP BY question_type
")->fetchAll(PDO::FETCH_KEY_PAIR);

$total = array_sum($finalCounts);

echo "\n" . str_repeat("=", 60) . "\n";
echo "🎉 FINAL QUESTION BANK READY!\n";
echo "📊 Final Counts:\n";
echo "   • MCQ (1 mark): " . ($finalCounts['multiple_choice'] ?? 0) . " questions\n";
echo "   • Short Answer (2 mark): " . ($finalCounts['short_answer'] ?? 0) . " questions\n";
echo "   • Long Answer (5 mark): " . ($finalCounts['long_answer'] ?? 0) . " questions\n";
echo "   • TOTAL: {$total} questions\n\n";

echo "✅ HSC 2 Template Requirements:\n";
echo "   • Section A needs 25 MCQ (1 mark each) - " . (($finalCounts['multiple_choice'] ?? 0) >= 25 ? "✅ SUFFICIENT" : "⚠️ NEED MORE") . "\n";
echo "   • Section B needs 17 Short Answer (2 marks each) - " . (($finalCounts['short_answer'] ?? 0) >= 17 ? "✅ SUFFICIENT" : "⚠️ NEED MORE") . "\n";
echo "   • Section C needs 8 Long Answer (5 marks each) - " . (($finalCounts['long_answer'] ?? 0) >= 8 ? "✅ SUFFICIENT" : "⚠️ NEED MORE") . "\n";

echo "\n🚀 Ready for comprehensive question paper creation!\n";
?>
