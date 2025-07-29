<?php
// Test the submitQuestionPaperForReview endpoint directly

$url = 'http://localhost:8080/staff/submitQuestionPaperForReview';

$testData = [
    'title' => 'Test Question Paper - Direct API Call',
    'subject' => 'Mathematics',
    'standard' => '10',
    'duration' => 3.0,
    'totalMarks' => 100,
    'examDate' => '2025-08-15',
    'instructions' => 'Test instructions for direct API call',
    'selectedQuestions' => [
        [
            'id' => 1,
            'marks' => 5,
            'section_name' => 'Section A',
            'sectionIndex' => 0
        ]
    ]
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($testData));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'X-Requested-With: XMLHttpRequest'
]);

// Start session to simulate logged-in user
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['school_id'] = 4;
$_SESSION['logged_in'] = true;
$_SESSION['role'] = 'staff';

echo "🧪 Testing submitQuestionPaperForReview endpoint...\n";
echo "URL: $url\n";
echo "Data: " . json_encode($testData, JSON_PRETTY_PRINT) . "\n\n";

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_error($ch)) {
    echo "❌ cURL Error: " . curl_error($ch) . "\n";
} else {
    echo "📡 HTTP Status: $httpCode\n";
    echo "📄 Response: $response\n";
    
    $responseData = json_decode($response, true);
    if ($responseData) {
        if ($responseData['success']) {
            echo "✅ Success! Paper ID: " . $responseData['paper_id'] . "\n";
            echo "💡 Now check the database for the new paper with 'pending_review' status\n";
        } else {
            echo "❌ Error: " . $responseData['message'] . "\n";
        }
    }
}

curl_close($ch);
?>
