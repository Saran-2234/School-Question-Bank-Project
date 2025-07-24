<?php
/**
 * Debug Question Loading Issue
 */

echo "🔍 DEBUGGING QUESTION LOADING ISSUE\n";
echo "===================================\n\n";

$pdo = new PDO('mysql:host=localhost;dbname=school', 'root', '');

// Check Stark's questions
$stark = $pdo->query("SELECT id, email, school_id FROM users WHERE email = 'stark@gmail.com'")->fetch(PDO::FETCH_ASSOC);

if (!$stark) {
    echo "❌ Stark user not found!\n";
    exit(1);
}

echo "👤 Stark User: ID {$stark['id']}, School {$stark['school_id']}\n\n";

// Check Computer Science questions in detail
echo "📚 COMPUTER SCIENCE QUESTIONS ANALYSIS:\n";
echo "=======================================\n";

$csQuestions = $pdo->query("
    SELECT id, question_text, question_type, difficulty, marks, status, created_at
    FROM questions 
    WHERE staff_id = {$stark['id']} 
    AND school_id = {$stark['school_id']} 
    AND subject = 'Computer Science'
    ORDER BY question_type, difficulty, created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

echo "Total Computer Science Questions: " . count($csQuestions) . "\n\n";

if (count($csQuestions) > 0) {
    // Group by status
    $byStatus = [];
    foreach ($csQuestions as $q) {
        $byStatus[$q['status']][] = $q;
    }
    
    foreach ($byStatus as $status => $questions) {
        echo "📊 Status: {$status} - " . count($questions) . " questions\n";
        
        // Group by type within status
        $byType = [];
        foreach ($questions as $q) {
            $byType[$q['question_type']][] = $q;
        }
        
        foreach ($byType as $type => $typeQuestions) {
            echo "   • {$type}: " . count($typeQuestions) . " questions\n";
            
            // Show first few questions
            foreach (array_slice($typeQuestions, 0, 3) as $q) {
                $preview = substr($q['question_text'], 0, 50) . '...';
                echo "     - [{$q['id']}] {$preview} ({$q['difficulty']}, {$q['marks']}m)\n";
            }
        }
        echo "\n";
    }
} else {
    echo "❌ No Computer Science questions found!\n";
}

// Test the API endpoint directly
echo "🔗 TESTING API ENDPOINT:\n";
echo "========================\n";

// Simulate the API call
echo "Simulating: /staff/getQuestionsBySubject/Computer%20Science\n";

// Check what the API would return
$apiQuestions = $pdo->query("
    SELECT * FROM questions 
    WHERE staff_id = {$stark['id']} 
    AND school_id = {$stark['school_id']} 
    AND subject = 'Computer Science'
    ORDER BY created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

echo "API would return: " . count($apiQuestions) . " questions\n";

// Filter approved questions
$approvedQuestions = array_filter($apiQuestions, function($q) {
    return $q['status'] === 'approved';
});

echo "Approved questions: " . count($approvedQuestions) . "\n";

// Check by question type
$mcqQuestions = array_filter($approvedQuestions, function($q) {
    return $q['question_type'] === 'multiple_choice';
});

$shortQuestions = array_filter($approvedQuestions, function($q) {
    return $q['question_type'] === 'short_answer';
});

$longQuestions = array_filter($approvedQuestions, function($q) {
    return $q['question_type'] === 'long_answer';
});

echo "MCQ Questions: " . count($mcqQuestions) . "\n";
echo "Short Answer Questions: " . count($shortQuestions) . "\n";
echo "Long Answer Questions: " . count($longQuestions) . "\n\n";

// Check session simulation
echo "🔐 SESSION SIMULATION:\n";
echo "======================\n";

// Create a test session file to simulate login
$sessionData = [
    'logged_in' => true,
    'user_id' => $stark['id'],
    'school_id' => $stark['school_id'],
    'role' => 'staff',
    'email' => $stark['email']
];

echo "Session data that should be set:\n";
foreach ($sessionData as $key => $value) {
    echo "   {$key}: {$value}\n";
}

echo "\n🧪 FRONTEND DEBUGGING STEPS:\n";
echo "============================\n";
echo "1. Open browser developer tools (F12)\n";
echo "2. Go to Console tab\n";
echo "3. Look for these error messages:\n";
echo "   - 'Container questions-section-X not found'\n";
echo "   - 'API Response: {success: false}'\n";
echo "   - Network errors (404, 500, etc.)\n\n";

echo "4. Check Network tab for API calls:\n";
echo "   - Look for '/staff/getQuestionsBySubject/Computer%20Science'\n";
echo "   - Check response status and content\n";
echo "   - Verify request headers include session cookies\n\n";

echo "🔧 POTENTIAL ISSUES TO CHECK:\n";
echo "=============================\n";
echo "1. Session not properly set (user not logged in)\n";
echo "2. Container element IDs mismatch\n";
echo "3. Subject name encoding issues\n";
echo "4. JavaScript errors preventing execution\n";
echo "5. API endpoint authentication failing\n\n";

// Create a simple test API call
echo "📡 CREATING TEST API ENDPOINT:\n";
echo "==============================\n";

$testApiContent = '<?php
// Simple test endpoint - save as test_api.php in school root
header("Content-Type: application/json");

$pdo = new PDO("mysql:host=localhost;dbname=school", "root", "");

$subject = $_GET["subject"] ?? "Computer Science";
$staffId = 13; // Stark\'s ID
$schoolId = 1;

$questions = $pdo->query("
    SELECT id, question_text, question_type, difficulty, marks, status, chapter_name, topic_name
    FROM questions 
    WHERE staff_id = {$staffId} 
    AND school_id = {$schoolId} 
    AND subject = \'{$subject}\'
    AND status = \'approved\'
    ORDER BY question_type, created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "success" => true,
    "subject" => $subject,
    "questions" => $questions,
    "count" => count($questions),
    "debug" => [
        "staffId" => $staffId,
        "schoolId" => $schoolId,
        "subject" => $subject
    ]
]);
?>';

file_put_contents('test_api.php', $testApiContent);
echo "✅ Created test_api.php - Test with: http://localhost:8080/test_api.php?subject=Computer%20Science\n\n";

if (count($approvedQuestions) > 0) {
    echo "🎉 QUESTIONS ARE AVAILABLE!\n";
    echo "===========================\n";
    echo "The issue is likely in the frontend JavaScript or session handling.\n";
    echo "Questions exist in database and should be loadable.\n\n";
    
    echo "🔧 NEXT STEPS:\n";
    echo "1. Test the API endpoint: http://localhost:8080/test_api.php?subject=Computer%20Science\n";
    echo "2. Check browser console for JavaScript errors\n";
    echo "3. Verify user is properly logged in\n";
    echo "4. Check network requests in browser dev tools\n";
} else {
    echo "❌ NO APPROVED QUESTIONS FOUND!\n";
    echo "================================\n";
    echo "This is the root cause. Questions exist but none are approved.\n";
    echo "Need to approve questions first before they can be loaded.\n";
}

echo "\n" . str_repeat("=", 60) . "\n";
echo "Debug Analysis Complete! 🔍\n";
?>
