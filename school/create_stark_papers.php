<?php
/**
 * Create Question Papers as Stark and Submit for Review
 */

echo "📝 Creating Question Papers as Stark\n";
echo "===================================\n\n";

$pdo = new PDO('mysql:host=localhost;dbname=school', 'root', '');

// Get Stark's info
$stark = $pdo->query("SELECT id, school_id FROM users WHERE email = 'stark@gmail.com'")->fetch(PDO::FETCH_ASSOC);

if (!$stark) {
    echo "❌ Stark user not found!\n";
    exit(1);
}

echo "👤 Creating papers as Stark (ID: {$stark['id']}, School: {$stark['school_id']})\n\n";

// Get some approved questions for each subject
$mathQuestions = $pdo->query("
    SELECT id FROM questions 
    WHERE staff_id = {$stark['id']} AND subject = 'Mathematics' AND status = 'approved' 
    LIMIT 10
")->fetchAll(PDO::FETCH_COLUMN);

$csQuestions = $pdo->query("
    SELECT id FROM questions 
    WHERE staff_id = {$stark['id']} AND subject = 'Computer Science' AND status = 'approved' 
    LIMIT 20
")->fetchAll(PDO::FETCH_COLUMN);

echo "📊 Available Questions:\n";
echo "• Mathematics: " . count($mathQuestions) . " questions\n";
echo "• Computer Science: " . count($csQuestions) . " questions\n\n";

// Paper 1: SSLC Mathematics
echo "📋 Creating Paper 1: SSLC Mathematics\n";
$paper1Data = [
    'school_id' => $stark['school_id'],
    'created_by' => $stark['id'],
    'title' => 'SSLC Mathematics Mid-term Examination 2024',
    'subject' => 'Mathematics',
    'standard' => '10',
    'duration' => 2.5,
    'total_marks' => 100,
    'exam_date' => '2024-08-15',
    'instructions' => 'Read all questions carefully. Answer all questions. Time allowed: 2.5 hours.',
    'status' => 'draft',
    'academic_year' => '2024-25',
    'exam_type' => 'Mid-term',
    'created_at' => date('Y-m-d H:i:s'),
    'updated_at' => date('Y-m-d H:i:s')
];

$pdo->prepare("INSERT INTO question_papers (school_id, created_by, title, subject, standard, duration, total_marks, exam_date, instructions, status, academic_year, exam_type, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")
    ->execute(array_values($paper1Data));

$paper1Id = $pdo->lastInsertId();
echo "✅ Created Paper 1 (ID: {$paper1Id})\n";

// Add some questions to paper 1
if (count($mathQuestions) > 0) {
    foreach (array_slice($mathQuestions, 0, 5) as $index => $questionId) {
        $pdo->prepare("INSERT INTO paper_questions (paper_id, question_id, question_order, marks, created_at) VALUES (?, ?, ?, ?, ?)")
            ->execute([$paper1Id, $questionId, $index + 1, 2, date('Y-m-d H:i:s')]);
    }
    echo "   Added " . min(5, count($mathQuestions)) . " questions\n";
}

// Paper 2: HSC 1 Computer Science
echo "\n📋 Creating Paper 2: HSC 1 Computer Science\n";
$paper2Data = [
    'school_id' => $stark['school_id'],
    'created_by' => $stark['id'],
    'title' => 'HSC 1 Computer Science Annual Examination 2024',
    'subject' => 'Computer Science',
    'standard' => '11',
    'duration' => 3.0,
    'total_marks' => 100,
    'exam_date' => '2024-09-10',
    'instructions' => 'Read all questions carefully. Answer all questions. Time allowed: 3 hours. Use proper programming syntax.',
    'status' => 'draft',
    'academic_year' => '2024-25',
    'exam_type' => 'Annual',
    'created_at' => date('Y-m-d H:i:s'),
    'updated_at' => date('Y-m-d H:i:s')
];

$pdo->prepare("INSERT INTO question_papers (school_id, created_by, title, subject, standard, duration, total_marks, exam_date, instructions, status, academic_year, exam_type, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")
    ->execute(array_values($paper2Data));

$paper2Id = $pdo->lastInsertId();
echo "✅ Created Paper 2 (ID: {$paper2Id})\n";

// Add some questions to paper 2
if (count($csQuestions) > 0) {
    foreach (array_slice($csQuestions, 0, 8) as $index => $questionId) {
        $pdo->prepare("INSERT INTO paper_questions (paper_id, question_id, question_order, marks, created_at) VALUES (?, ?, ?, ?, ?)")
            ->execute([$paper2Id, $questionId, $index + 1, 3, date('Y-m-d H:i:s')]);
    }
    echo "   Added " . min(8, count($csQuestions)) . " questions\n";
}

// Paper 3: HSC 2 Computer Science
echo "\n📋 Creating Paper 3: HSC 2 Computer Science\n";
$paper3Data = [
    'school_id' => $stark['school_id'],
    'created_by' => $stark['id'],
    'title' => 'HSC 2 Computer Science Board Examination 2024',
    'subject' => 'Computer Science',
    'standard' => '12',
    'duration' => 3.0,
    'total_marks' => 100,
    'exam_date' => '2024-10-05',
    'instructions' => 'Read all questions carefully. Answer all questions. Time allowed: 3 hours. Show all working for programming questions.',
    'status' => 'draft',
    'academic_year' => '2024-25',
    'exam_type' => 'Board',
    'created_at' => date('Y-m-d H:i:s'),
    'updated_at' => date('Y-m-d H:i:s')
];

$pdo->prepare("INSERT INTO question_papers (school_id, created_by, title, subject, standard, duration, total_marks, exam_date, instructions, status, academic_year, exam_type, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")
    ->execute(array_values($paper3Data));

$paper3Id = $pdo->lastInsertId();
echo "✅ Created Paper 3 (ID: {$paper3Id})\n";

// Add some questions to paper 3
if (count($csQuestions) > 8) {
    foreach (array_slice($csQuestions, 8, 10) as $index => $questionId) {
        $pdo->prepare("INSERT INTO paper_questions (paper_id, question_id, question_order, marks, created_at) VALUES (?, ?, ?, ?, ?)")
            ->execute([$paper3Id, $questionId, $index + 1, 5, date('Y-m-d H:i:s')]);
    }
    echo "   Added " . min(10, count($csQuestions) - 8) . " questions\n";
}

echo "\n🎉 SUCCESS! Created 3 Question Papers for Review\n";
echo "===============================================\n";
echo "📋 Papers submitted to School Admin:\n\n";

echo "1. 📄 SSLC Mathematics Mid-term Examination 2024\n";
echo "   • ID: {$paper1Id}\n";
echo "   • Subject: Mathematics (Standard 10)\n";
echo "   • Status: draft (ready for admin review)\n";
echo "   • Total Marks: 100\n";
echo "   • Exam Date: 2024-08-15\n\n";

echo "2. 📄 HSC 1 Computer Science Annual Examination 2024\n";
echo "   • ID: {$paper2Id}\n";
echo "   • Subject: Computer Science (Standard 11)\n";
echo "   • Status: draft (ready for admin review)\n";
echo "   • Total Marks: 100\n";
echo "   • Exam Date: 2024-09-10\n\n";

echo "3. 📄 HSC 2 Computer Science Board Examination 2024\n";
echo "   • ID: {$paper3Id}\n";
echo "   • Subject: Computer Science (Standard 12)\n";
echo "   • Status: draft (ready for admin review)\n";
echo "   • Total Marks: 100\n";
echo "   • Exam Date: 2024-10-05\n\n";

echo "✅ All papers are now visible in School Admin dashboard!\n";
echo "🔍 Check the 'Question Papers Review' section in admin panel.\n";
echo "⏳ Awaiting School Admin approval...\n";
?>
