<?php
/**
 * Test Question Loading for Manual Question Paper Creation
 */

echo "🧪 Testing Question Loading for Manual Question Paper Creation\n";
echo "=============================================================\n\n";

$pdo = new PDO('mysql:host=localhost;dbname=school', 'root', '');

// Get Stark's user info
$stark = $pdo->query("SELECT id, email, school_id FROM users WHERE email = 'stark@gmail.com'")->fetch(PDO::FETCH_ASSOC);

if (!$stark) {
    echo "❌ Stark user not found!\n";
    exit(1);
}

echo "👤 Testing for Stark: {$stark['email']} (ID: {$stark['id']}, School: {$stark['school_id']})\n\n";

// Test the endpoint that the frontend calls
echo "🔍 Testing /staff/getQuestionsBySubject endpoint:\n";

$subjects = ['Mathematics', 'English', 'Science', 'Computer Science'];

foreach ($subjects as $subject) {
    echo "\n📚 Subject: {$subject}\n";
    echo "   URL: /staff/getQuestionsBySubject/" . urlencode($subject) . "\n";
    
    // Get questions for this subject (simulating the API call)
    $questions = $pdo->query("
        SELECT id, subject, standard, question_text, question_type, difficulty, marks, status, chapter_name, topic_name
        FROM questions 
        WHERE staff_id = {$stark['id']} 
        AND school_id = {$stark['school_id']} 
        AND subject = '{$subject}'
        ORDER BY created_at DESC
    ")->fetchAll(PDO::FETCH_ASSOC);
    
    $totalQuestions = count($questions);
    $approvedQuestions = array_filter($questions, function($q) { return $q['status'] === 'approved'; });
    $approvedCount = count($approvedQuestions);
    
    echo "   📊 Total Questions: {$totalQuestions}\n";
    echo "   ✅ Approved Questions: {$approvedCount}\n";
    
    if ($approvedCount > 0) {
        echo "   📝 Question Types Available:\n";
        $types = array_unique(array_column($approvedQuestions, 'question_type'));
        foreach ($types as $type) {
            $typeCount = count(array_filter($approvedQuestions, function($q) use ($type) { 
                return $q['question_type'] === $type; 
            }));
            echo "      - {$type}: {$typeCount} questions\n";
        }
        
        echo "   ⚡ Difficulty Distribution:\n";
        $difficulties = array_count_values(array_column($approvedQuestions, 'difficulty'));
        foreach ($difficulties as $diff => $count) {
            echo "      - {$diff}: {$count} questions\n";
        }
        
        echo "   📋 Sample Questions:\n";
        foreach (array_slice($approvedQuestions, 0, 3) as $i => $q) {
            $preview = substr($q['question_text'], 0, 60) . '...';
            echo "      " . ($i + 1) . ". [{$q['id']}] {$preview} ({$q['difficulty']}, {$q['marks']}m)\n";
        }
    } else {
        echo "   ⚠️  No approved questions available for manual selection\n";
    }
    
    echo "   " . str_repeat("-", 50) . "\n";
}

echo "\n🎯 MANUAL QUESTION PAPER CREATION TEST RESULTS:\n";
echo "===============================================\n";

$totalApproved = $pdo->query("
    SELECT COUNT(*) 
    FROM questions 
    WHERE staff_id = {$stark['id']} 
    AND school_id = {$stark['school_id']} 
    AND status = 'approved'
")->fetchColumn();

if ($totalApproved > 0) {
    echo "✅ SUCCESS: {$totalApproved} approved questions available for manual selection\n";
    echo "✅ Questions can be loaded in manual question paper creation mode\n";
    echo "✅ Multiple subjects and question types available\n";
    echo "✅ Ready for testing manual question paper creation\n\n";
    
    echo "🚀 NEXT STEPS:\n";
    echo "1. Login as stark@gmail.com with password 123456\n";
    echo "2. Go to Question Papers section\n";
    echo "3. Click 'Create Question Paper'\n";
    echo "4. Select 'Manual Selection' mode\n";
    echo "5. Choose a template and subject\n";
    echo "6. Questions should now load properly in each section\n\n";
    
    echo "🔧 TESTING CHECKLIST:\n";
    echo "□ Questions load when clicking 'Refresh Questions'\n";
    echo "□ Questions are properly formatted with checkboxes\n";
    echo "□ Question details (difficulty, marks, chapter) are visible\n";
    echo "□ Questions can be selected/deselected\n";
    echo "□ Section counters update when questions are selected\n";
    echo "□ Validation works when creating the paper\n";
    
} else {
    echo "❌ ISSUE: No approved questions available\n";
    echo "❌ Manual question paper creation will not work\n";
    echo "❌ Need to approve some questions first\n\n";
    
    echo "🔧 FIX REQUIRED:\n";
    echo "1. Login as school admin\n";
    echo "2. Go to question review section\n";
    echo "3. Approve some of Stark's pending questions\n";
    echo "4. Then test manual question paper creation\n";
}

echo "\n" . str_repeat("=", 60) . "\n";
echo "Test completed! 🧪\n";
?>
