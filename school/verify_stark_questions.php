<?php
/**
 * Verify Stark's Questions
 */

echo "🦾 STARK'S QUESTION BANK VERIFICATION\n";
echo "====================================\n\n";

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
echo "   🔒 Password: 123456\n";
echo "   🔗 Login URL: http://localhost:8080/staff/login\n\n";

// Get Stark's questions
$starkQuestions = $pdo->query("
    SELECT COUNT(*) as total,
           SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
           SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
           SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) as draft
    FROM questions 
    WHERE staff_id = {$stark['id']}
")->fetch(PDO::FETCH_ASSOC);

echo "📊 STARK'S QUESTION STATISTICS:\n";
echo "   📚 Total Questions: {$starkQuestions['total']}\n";
echo "   ✅ Approved: {$starkQuestions['approved']}\n";
echo "   ⏳ Pending Review: {$starkQuestions['pending']}\n";
echo "   📝 Drafts: {$starkQuestions['draft']}\n\n";

// Questions by subject
echo "📚 QUESTIONS BY SUBJECT:\n";
$subjectStats = $pdo->query("
    SELECT subject, 
           COUNT(*) as count,
           SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
           SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending
    FROM questions 
    WHERE staff_id = {$stark['id']}
    GROUP BY subject 
    ORDER BY count DESC
")->fetchAll(PDO::FETCH_ASSOC);

foreach ($subjectStats as $stat) {
    echo "   - {$stat['subject']}: {$stat['count']} total ({$stat['approved']} approved, {$stat['pending']} pending)\n";
}

// Questions by difficulty
echo "\n⚡ QUESTIONS BY DIFFICULTY:\n";
$difficultyStats = $pdo->query("
    SELECT difficulty, 
           COUNT(*) as count,
           ROUND(AVG(marks), 1) as avg_marks
    FROM questions 
    WHERE staff_id = {$stark['id']}
    GROUP BY difficulty 
    ORDER BY FIELD(difficulty, 'easy', 'medium', 'hard')
")->fetchAll(PDO::FETCH_ASSOC);

foreach ($difficultyStats as $stat) {
    echo "   - {$stat['difficulty']}: {$stat['count']} questions (avg {$stat['avg_marks']} marks)\n";
}

// Questions by grade
echo "\n🎓 QUESTIONS BY GRADE:\n";
$gradeStats = $pdo->query("
    SELECT standard, COUNT(*) as count
    FROM questions 
    WHERE staff_id = {$stark['id']}
    GROUP BY standard 
    ORDER BY standard
")->fetchAll(PDO::FETCH_ASSOC);

foreach ($gradeStats as $stat) {
    echo "   - Grade {$stat['standard']}: {$stat['count']} questions\n";
}

// Sample questions
echo "\n📋 SAMPLE QUESTIONS (First 10):\n";
$sampleQuestions = $pdo->query("
    SELECT id, subject, standard, question_text, difficulty, marks, status
    FROM questions 
    WHERE staff_id = {$stark['id']}
    ORDER BY id
    LIMIT 10
")->fetchAll(PDO::FETCH_ASSOC);

foreach ($sampleQuestions as $q) {
    $statusIcon = $q['status'] === 'approved' ? '✅' : ($q['status'] === 'pending' ? '⏳' : '📝');
    $questionPreview = substr($q['question_text'], 0, 50) . '...';
    echo "   {$statusIcon} [{$q['id']}] Grade {$q['standard']} {$q['subject']} - {$questionPreview} ({$q['difficulty']}, {$q['marks']}m)\n";
}

echo "\n🎯 HOW TO TEST:\n";
echo "===============\n";
echo "1. Start server: php spark serve\n";
echo "2. Visit: http://localhost:8080/staff/login\n";
echo "3. Login with:\n";
echo "   📧 Username: stark@gmail.com\n";
echo "   🔒 Password: 123456\n";
echo "4. Go to Staff Dashboard\n";
echo "5. Check 'My Questions' section\n";
echo "6. You should see all {$starkQuestions['total']} questions!\n\n";

echo "✅ STARK'S QUESTION BANK IS READY!\n";
echo "==================================\n";
echo "🦾 Tony Stark now has {$starkQuestions['total']} questions across multiple subjects and grades.\n";
echo "🎓 Perfect for testing all staff dashboard features!\n";
echo "🚀 Ready for comprehensive testing!\n";
?>
