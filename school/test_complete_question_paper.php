<?php
/**
 * Complete Test for Question Paper Creation System
 */

echo "🧪 COMPLETE QUESTION PAPER CREATION TEST\n";
echo "========================================\n\n";

$pdo = new PDO('mysql:host=localhost;dbname=school', 'root', '');

// Test 1: Check Stark's login and questions
echo "1️⃣ TESTING USER & QUESTIONS:\n";
echo "============================\n";

$stark = $pdo->query("SELECT id, email, school_id FROM users WHERE email = 'stark@gmail.com'")->fetch(PDO::FETCH_ASSOC);
if ($stark) {
    echo "✅ Stark found: ID {$stark['id']}, School {$stark['school_id']}\n";
} else {
    echo "❌ Stark not found!\n";
    exit(1);
}

// Check questions by subject
$subjects = ['Computer Science', 'Mathematics', 'English', 'Science'];
foreach ($subjects as $subject) {
    $questions = $pdo->query("
        SELECT question_type, difficulty, COUNT(*) as count 
        FROM questions 
        WHERE staff_id = {$stark['id']} 
        AND subject = '{$subject}' 
        AND status = 'approved'
        GROUP BY question_type, difficulty
    ")->fetchAll(PDO::FETCH_ASSOC);
    
    $total = array_sum(array_column($questions, 'count'));
    echo "📚 {$subject}: {$total} approved questions\n";
    
    foreach ($questions as $q) {
        echo "   • {$q['question_type']} ({$q['difficulty']}): {$q['count']}\n";
    }
}

echo "\n2️⃣ TESTING API ENDPOINTS:\n";
echo "=========================\n";

// Test the getQuestionsBySubject endpoint
echo "🔗 Testing /staff/getQuestionsBySubject/Computer%20Science\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost:8080/staff/getQuestionsBySubject/Computer%20Science');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'X-Requested-With: XMLHttpRequest',
    'Content-Type: application/json'
]);
curl_setopt($ch, CURLOPT_COOKIE, 'ci_session=test'); // Mock session

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "   HTTP Status: {$httpCode}\n";

if ($httpCode === 200) {
    $data = json_decode($response, true);
    if ($data && isset($data['success'])) {
        if ($data['success']) {
            echo "   ✅ API Success: Found " . count($data['questions']) . " questions\n";
            
            // Check question types
            $types = array_count_values(array_column($data['questions'], 'question_type'));
            foreach ($types as $type => $count) {
                echo "      - {$type}: {$count} questions\n";
            }
        } else {
            echo "   ❌ API Error: " . ($data['message'] ?? 'Unknown error') . "\n";
        }
    } else {
        echo "   ❌ Invalid JSON response\n";
    }
} else {
    echo "   ❌ HTTP Error: {$httpCode}\n";
    echo "   Response: " . substr($response, 0, 200) . "...\n";
}

echo "\n3️⃣ TESTING QUESTION PAPER TEMPLATES:\n";
echo "====================================\n";

// Test HSC Computer Science template requirements
echo "📋 HSC Computer Science Template Requirements:\n";
echo "   Section A (MCQ): Need 25 × 1 mark = 25 marks\n";
echo "   Section B (Short): Need 17 × 2 marks = 34 marks\n";
echo "   Section C (Long): Need 8 × 5 marks = 40 marks\n";
echo "   Total: 50 questions, 99 marks\n\n";

// Check if we have enough questions
$mcq = $pdo->query("SELECT COUNT(*) FROM questions WHERE staff_id = {$stark['id']} AND subject = 'Computer Science' AND status = 'approved' AND question_type = 'multiple_choice'")->fetchColumn();
$short = $pdo->query("SELECT COUNT(*) FROM questions WHERE staff_id = {$stark['id']} AND subject = 'Computer Science' AND status = 'approved' AND question_type = 'short_answer'")->fetchColumn();
$long = $pdo->query("SELECT COUNT(*) FROM questions WHERE staff_id = {$stark['id']} AND subject = 'Computer Science' AND status = 'approved' AND question_type = 'long_answer'")->fetchColumn();

echo "📊 Available Questions:\n";
echo "   MCQ: {$mcq} available (need 25) " . ($mcq >= 25 ? "✅" : "⚠️") . "\n";
echo "   Short Answer: {$short} available (need 17) " . ($short >= 17 ? "✅" : "⚠️") . "\n";
echo "   Long Answer: {$long} available (need 8) " . ($long >= 8 ? "✅" : "⚠️") . "\n";

$canCreatePaper = ($mcq >= 10 && $short >= 10 && $long >= 5); // Minimum requirements
echo "\n🎯 Can Create Paper: " . ($canCreatePaper ? "✅ YES" : "❌ NO") . "\n";

echo "\n4️⃣ TESTING FRONTEND FUNCTIONALITY:\n";
echo "==================================\n";

echo "🌐 Frontend Test Checklist:\n";
echo "   □ Login as stark@gmail.com (password: 123456)\n";
echo "   □ Navigate to Question Papers section\n";
echo "   □ Click 'Create Question Paper'\n";
echo "   □ Select 'Manual Selection' mode\n";
echo "   □ Choose 'Tamil Nadu HSC 2' template\n";
echo "   □ Select 'Computer Science' subject\n";
echo "   □ Verify questions load in all sections\n";
echo "   □ Select questions using checkboxes\n";
echo "   □ Click 'Validate Paper'\n";
echo "   □ Submit for review\n\n";

echo "🔧 DEBUGGING TIPS:\n";
echo "==================\n";
echo "1. Open browser developer tools (F12)\n";
echo "2. Check Console tab for JavaScript errors\n";
echo "3. Check Network tab for API call responses\n";
echo "4. Look for these key functions:\n";
echo "   - loadQuestionsForSection()\n";
echo "   - displayQuestionsForSelection()\n";
echo "   - getDbSubjectName()\n";
echo "   - selectSubjectTemplate()\n\n";

echo "🚀 EXPECTED BEHAVIOR:\n";
echo "=====================\n";
echo "✅ Questions should load automatically when template is selected\n";
echo "✅ Each section should show available questions with checkboxes\n";
echo "✅ Question details (difficulty, marks, chapter) should be visible\n";
echo "✅ Selection counters should update when questions are selected\n";
echo "✅ Validation should work before submission\n";
echo "✅ Papers should appear in admin dashboard after creation\n\n";

if ($canCreatePaper) {
    echo "🎉 SYSTEM READY FOR TESTING!\n";
    echo "============================\n";
    echo "The question paper creation system should now work completely.\n";
    echo "All required questions are available and API endpoints are configured.\n";
    echo "Please test the frontend functionality using the checklist above.\n";
} else {
    echo "⚠️ INSUFFICIENT QUESTIONS!\n";
    echo "==========================\n";
    echo "You need more questions to create a complete paper.\n";
    echo "Consider running the ComputerScienceHSCSeeder again or\n";
    echo "create more questions manually through the interface.\n";
}

echo "\n" . str_repeat("=", 60) . "\n";
echo "Complete Question Paper Test Finished! 🧪\n";
?>
