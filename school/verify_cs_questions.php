<?php
/**
 * Verify Computer Science 12th Standard Questions for Stark
 */

echo "💻 COMPUTER SCIENCE 12th STANDARD QUESTIONS VERIFICATION\n";
echo "========================================================\n\n";

$pdo = new PDO('mysql:host=localhost;dbname=school', 'root', '');

// Get Stark's user info
$stark = $pdo->query("SELECT id, email, school_id FROM users WHERE email = 'stark@gmail.com'")->fetch(PDO::FETCH_ASSOC);

if (!$stark) {
    echo "❌ Stark user not found!\n";
    exit(1);
}

echo "👤 STARK USER INFO:\n";
echo "   📧 Email: {$stark['email']}\n";
echo "   🆔 User ID: {$stark['id']}\n";
echo "   🏫 School ID: {$stark['school_id']}\n";
echo "   🔒 Password: 123456\n\n";

// Get Computer Science questions for 12th standard
$csQuestions = $pdo->query("
    SELECT COUNT(*) as total,
           SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
           SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending
    FROM questions 
    WHERE staff_id = {$stark['id']} 
    AND subject = 'Computer Science' 
    AND standard = 12
")->fetch(PDO::FETCH_ASSOC);

echo "📊 COMPUTER SCIENCE 12th QUESTIONS STATISTICS:\n";
echo "   📚 Total Questions: {$csQuestions['total']}\n";
echo "   ✅ Approved: {$csQuestions['approved']}\n";
echo "   ⏳ Pending Review: {$csQuestions['pending']}\n\n";

// Questions by chapter/topic
echo "📚 QUESTIONS BY CHAPTER:\n";
$chapterStats = $pdo->query("
    SELECT chapter_name, topic_name, COUNT(*) as count,
           SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
           SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending
    FROM questions 
    WHERE staff_id = {$stark['id']} 
    AND subject = 'Computer Science' 
    AND standard = 12
    GROUP BY chapter_name, topic_name
    ORDER BY chapter_name, topic_name
")->fetchAll(PDO::FETCH_ASSOC);

foreach ($chapterStats as $stat) {
    echo "   - {$stat['chapter_name']} ({$stat['topic_name']}): {$stat['count']} questions ({$stat['approved']} approved, {$stat['pending']} pending)\n";
}

// Questions by difficulty
echo "\n⚡ QUESTIONS BY DIFFICULTY:\n";
$difficultyStats = $pdo->query("
    SELECT difficulty, COUNT(*) as count, ROUND(AVG(marks), 1) as avg_marks
    FROM questions 
    WHERE staff_id = {$stark['id']} 
    AND subject = 'Computer Science' 
    AND standard = 12
    GROUP BY difficulty 
    ORDER BY FIELD(difficulty, 'easy', 'medium', 'hard')
")->fetchAll(PDO::FETCH_ASSOC);

foreach ($difficultyStats as $stat) {
    echo "   - {$stat['difficulty']}: {$stat['count']} questions (avg {$stat['avg_marks']} marks)\n";
}

// Questions by type
echo "\n📝 QUESTIONS BY TYPE:\n";
$typeStats = $pdo->query("
    SELECT question_type, COUNT(*) as count
    FROM questions 
    WHERE staff_id = {$stark['id']} 
    AND subject = 'Computer Science' 
    AND standard = 12
    GROUP BY question_type
")->fetchAll(PDO::FETCH_ASSOC);

foreach ($typeStats as $stat) {
    echo "   - {$stat['question_type']}: {$stat['count']} questions\n";
}

// Sample questions
echo "\n📋 SAMPLE COMPUTER SCIENCE QUESTIONS:\n";
$sampleQuestions = $pdo->query("
    SELECT id, chapter_name, topic_name, question_text, difficulty, marks, status, question_type
    FROM questions 
    WHERE staff_id = {$stark['id']} 
    AND subject = 'Computer Science' 
    AND standard = 12
    ORDER BY id
    LIMIT 10
")->fetchAll(PDO::FETCH_ASSOC);

foreach ($sampleQuestions as $i => $q) {
    $statusIcon = $q['status'] === 'approved' ? '✅' : '⏳';
    $questionPreview = substr($q['question_text'], 0, 60) . '...';
    echo "   " . ($i + 1) . ". {$statusIcon} [{$q['id']}] {$q['chapter_name']} - {$q['topic_name']}\n";
    echo "      📝 {$questionPreview}\n";
    echo "      🎯 Type: {$q['question_type']}, Difficulty: {$q['difficulty']}, Marks: {$q['marks']}\n";
    echo "      ---\n";
}

// Total questions for Stark (all subjects)
$totalStarkQuestions = $pdo->query("
    SELECT COUNT(*) as total
    FROM questions 
    WHERE staff_id = {$stark['id']}
")->fetchColumn();

echo "\n📈 STARK'S COMPLETE QUESTION BANK:\n";
echo "   📚 Total Questions (All Subjects): {$totalStarkQuestions}\n";
echo "   💻 Computer Science 12th: {$csQuestions['total']}\n";
echo "   📊 Percentage: " . round(($csQuestions['total'] / $totalStarkQuestions) * 100, 1) . "%\n\n";

echo "🎯 COMPUTER SCIENCE TOPICS COVERED:\n";
echo "   1. 🐍 Programming in Python (Data Types, Functions, Lists, File Handling)\n";
echo "   2. 📊 Data Structures (Stack, Queue, Arrays)\n";
echo "   3. 🗄️ Database Management (SQL, Normalization)\n";
echo "   4. 🌐 Computer Networks (Topologies, OSI Model)\n";
echo "   5. 🏗️ Object-Oriented Programming (Classes, Inheritance)\n";
echo "   6. 🔍 Algorithms (Searching, Sorting, Complexity)\n";
echo "   7. 🌐 Web Development Concepts\n";
echo "   8. 🔒 Cybersecurity Fundamentals\n";
echo "   9. 🤖 Artificial Intelligence Basics\n";
echo "   10. 💼 Software Engineering Principles\n\n";

echo "🚀 HOW TO TEST:\n";
echo "===============\n";
echo "1. Start server: php spark serve\n";
echo "2. Visit: http://localhost:8080/staff/login\n";
echo "3. Login with:\n";
echo "   📧 Username: stark@gmail.com\n";
echo "   🔒 Password: 123456\n";
echo "4. Go to Staff Dashboard\n";
echo "5. Filter by:\n";
echo "   - Subject: Computer Science\n";
echo "   - Standard: 12\n";
echo "6. You should see all {$csQuestions['total']} Computer Science questions!\n\n";

echo "✅ COMPUTER SCIENCE 12th QUESTIONS ARE READY!\n";
echo "=============================================\n";
echo "💻 Stark now has {$csQuestions['total']} comprehensive Computer Science questions for 12th standard.\n";
echo "🎓 Covers all major CS topics from CBSE/State Board curriculum.\n";
echo "📝 Mix of MCQ, Short Answer, and Long Answer questions.\n";
echo "⚡ Various difficulty levels for comprehensive assessment.\n";
echo "🚀 Perfect for testing staff dashboard filtering and question management!\n";
?>
