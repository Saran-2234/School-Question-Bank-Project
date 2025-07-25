<?php
// Simple test endpoint - save as test_api.php in school root
header("Content-Type: application/json");

$pdo = new PDO("mysql:host=localhost;dbname=school", "root", "");

$subject = $_GET["subject"] ?? "Computer Science";
$staffId = 13; // Stark's ID
$schoolId = 1;

$questions = $pdo->query("
    SELECT id, question_text, question_type, difficulty, marks, status, chapter_name, topic_name
    FROM questions 
    WHERE staff_id = {$staffId} 
    AND school_id = {$schoolId} 
    AND subject = '{$subject}'
    AND status = 'approved'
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
?>