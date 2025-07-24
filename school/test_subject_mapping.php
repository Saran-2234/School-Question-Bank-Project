<?php
/**
 * Test Subject Mapping Fix for Question Paper Creation
 */

echo "🔧 Testing Subject Mapping Fix\n";
echo "==============================\n\n";

$pdo = new PDO('mysql:host=localhost;dbname=school', 'root', '');

// Get Stark's user info
$stark = $pdo->query("SELECT id, email, school_id FROM users WHERE email = 'stark@gmail.com'")->fetch(PDO::FETCH_ASSOC);

if (!$stark) {
    echo "❌ Stark user not found!\n";
    exit(1);
}

echo "👤 Testing for Stark: {$stark['email']} (ID: {$stark['id']}, School: {$stark['school_id']})\n\n";

// Test the subject mapping
echo "🗺️  SUBJECT MAPPING TEST:\n";
echo "========================\n";

$templateSubjects = [
    'computerScience' => 'Computer Science',
    'mathematics' => 'Mathematics',
    'physics' => 'Physics',
    'chemistry' => 'Chemistry',
    'biology' => 'Biology',
    'english' => 'English',
    'tamil' => 'Tamil'
];

foreach ($templateSubjects as $templateKey => $dbSubject) {
    echo "📝 Template Key: '{$templateKey}' → Database Subject: '{$dbSubject}'\n";
    
    // Check if questions exist for this subject
    $questionCount = $pdo->query("
        SELECT COUNT(*) 
        FROM questions 
        WHERE staff_id = {$stark['id']} 
        AND school_id = {$stark['school_id']} 
        AND subject = '{$dbSubject}'
        AND status = 'approved'
    ")->fetchColumn();
    
    if ($questionCount > 0) {
        echo "   ✅ {$questionCount} approved questions found\n";
        
        // Check question types
        $types = $pdo->query("
            SELECT question_type, COUNT(*) as count 
            FROM questions 
            WHERE staff_id = {$stark['id']} 
            AND school_id = {$stark['school_id']} 
            AND subject = '{$dbSubject}'
            AND status = 'approved'
            GROUP BY question_type
        ")->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($types as $type) {
            echo "      - {$type['question_type']}: {$type['count']} questions\n";
        }
    } else {
        echo "   ⚠️  No approved questions found\n";
    }
    echo "\n";
}

echo "🎯 COMPUTER SCIENCE DETAILED TEST:\n";
echo "==================================\n";

$csQuestions = $pdo->query("
    SELECT question_type, difficulty, marks, COUNT(*) as count
    FROM questions 
    WHERE staff_id = {$stark['id']} 
    AND school_id = {$stark['school_id']} 
    AND subject = 'Computer Science'
    AND status = 'approved'
    GROUP BY question_type, difficulty, marks
    ORDER BY question_type, marks
")->fetchAll(PDO::FETCH_ASSOC);

if (count($csQuestions) > 0) {
    echo "✅ Computer Science Questions Available:\n";
    echo "---------------------------------------\n";
    
    $totalQuestions = 0;
    $currentType = '';
    
    foreach ($csQuestions as $q) {
        if ($currentType !== $q['question_type']) {
            if ($currentType !== '') echo "\n";
            $currentType = $q['question_type'];
            echo "📋 {$currentType}:\n";
        }
        echo "   • {$q['difficulty']} ({$q['marks']} marks): {$q['count']} questions\n";
        $totalQuestions += $q['count'];
    }
    
    echo "\n🎯 Total: {$totalQuestions} approved Computer Science questions\n\n";
    
    echo "🚀 TEMPLATE SECTION MATCHING:\n";
    echo "============================\n";
    echo "HSC Computer Science Template expects:\n";
    echo "• Section A: multiple_choice (1 mark each) - Need 25 questions\n";
    echo "• Section B: short_answer (2 marks each) - Need 17 questions  \n";
    echo "• Section C: long_answer (5 marks each) - Need 8 questions\n\n";
    
    // Check if we have enough questions for each section
    $mcqCount = $pdo->query("
        SELECT COUNT(*) 
        FROM questions 
        WHERE staff_id = {$stark['id']} 
        AND subject = 'Computer Science'
        AND status = 'approved'
        AND question_type = 'multiple_choice'
    ")->fetchColumn();
    
    $shortCount = $pdo->query("
        SELECT COUNT(*) 
        FROM questions 
        WHERE staff_id = {$stark['id']} 
        AND subject = 'Computer Science'
        AND status = 'approved'
        AND question_type = 'short_answer'
    ")->fetchColumn();
    
    $longCount = $pdo->query("
        SELECT COUNT(*) 
        FROM questions 
        WHERE staff_id = {$stark['id']} 
        AND subject = 'Computer Science'
        AND status = 'approved'
        AND question_type = 'long_answer'
    ")->fetchColumn();
    
    echo "Available Questions:\n";
    echo "• MCQ: {$mcqCount} available (need 25) " . ($mcqCount >= 25 ? "✅" : "❌") . "\n";
    echo "• Short Answer: {$shortCount} available (need 17) " . ($shortCount >= 17 ? "✅" : "❌") . "\n";
    echo "• Long Answer: {$longCount} available (need 8) " . ($longCount >= 8 ? "✅" : "❌") . "\n\n";
    
    if ($mcqCount >= 25 && $shortCount >= 17 && $longCount >= 8) {
        echo "🎉 SUCCESS: Enough questions available for complete HSC Computer Science paper!\n";
        echo "✅ Manual question paper creation should work perfectly now!\n";
    } else {
        echo "⚠️  WARNING: Not enough questions for some sections\n";
        echo "💡 TIP: The system will show available questions and allow partial selection\n";
    }
    
} else {
    echo "❌ No Computer Science questions found!\n";
}

echo "\n" . str_repeat("=", 60) . "\n";
echo "Subject Mapping Test Completed! 🧪\n";
echo "\n🧪 NEXT STEPS TO TEST THE FIX:\n";
echo "1. Login as stark@gmail.com\n";
echo "2. Go to Question Papers → Create Question Paper\n";
echo "3. Select 'Manual Selection' mode\n";
echo "4. Choose 'Tamil Nadu HSC 2' template\n";
echo "5. Select 'Computer Science' subject\n";
echo "6. Questions should now load in all sections!\n";
?>
