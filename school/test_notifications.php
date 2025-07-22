<?php

// Simple test script to create recent data for notifications
// Direct database connection
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'school';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected to database successfully!\n";
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage() . "\n";
    exit;
}

// Get first active school
$stmt = $pdo->query("SELECT * FROM schools WHERE status = 'active' LIMIT 1");
$school = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$school) {
    echo "No active school found!\n";
    exit;
}

echo "Testing notifications for school: " . $school['name'] . " (ID: " . $school['id'] . ")\n";

// Create a recent pending question
$questionData = [
    'school_id' => $school['id'],
    'staff_id' => 1, // Assuming first user exists
    'standard' => 9,
    'subject' => 'English',
    'chapter' => 'Grammar',
    'chapter_name' => 'Tenses',
    'topic_name' => 'Present Perfect Tense',
    'question_type' => 'multiple_choice',
    'difficulty' => 'medium',
    'marks' => 2,
    'question_text' => 'Which sentence uses the present perfect tense correctly?',
    'option_a' => 'I have finished my homework.',
    'option_b' => 'I finished my homework.',
    'option_c' => 'I am finishing my homework.',
    'option_d' => 'I will finish my homework.',
    'correct_answer' => 'a',
    'status' => 'pending',
    'created_at' => date('Y-m-d H:i:s', strtotime('-30 minutes')),
    'updated_at' => date('Y-m-d H:i:s', strtotime('-30 minutes'))
];

$sql = "INSERT INTO questions (school_id, staff_id, standard, subject, chapter, chapter_name, topic_name, question_type, difficulty, marks, question_text, option_a, option_b, option_c, option_d, correct_answer, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
$result = $stmt->execute([
    $questionData['school_id'], $questionData['staff_id'], $questionData['standard'],
    $questionData['subject'], $questionData['chapter'], $questionData['chapter_name'],
    $questionData['topic_name'], $questionData['question_type'], $questionData['difficulty'],
    $questionData['marks'], $questionData['question_text'], $questionData['option_a'],
    $questionData['option_b'], $questionData['option_c'], $questionData['option_d'],
    $questionData['correct_answer'], $questionData['status'], $questionData['created_at'],
    $questionData['updated_at']
]);

if ($result) {
    echo "✓ Created pending question for notifications\n";
} else {
    echo "✗ Failed to create pending question\n";
}

// Update a user to have recent creation date
$updateSql = "UPDATE users SET created_at = ? WHERE school_id = ? LIMIT 1";
$updateStmt = $pdo->prepare($updateSql);
$updateResult = $updateStmt->execute([date('Y-m-d H:i:s', strtotime('-2 hours')), $school['id']]);

if ($updateResult) {
    echo "✓ Updated user creation date for staff notification\n";
} else {
    echo "✗ Failed to update user creation date\n";
}

// Create a recent audit log entry
$auditSql = "INSERT INTO audit_logs (school_id, user_id, action, entity_type, entity_id, entity_name, description, severity, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$auditStmt = $pdo->prepare($auditSql);
$auditResult = $auditStmt->execute([
    $school['id'], 1, 'question_submitted', 'question', $pdo->lastInsertId(),
    'English Grammar Question', 'New question submitted for review', 'medium', 'success',
    date('Y-m-d H:i:s', strtotime('-15 minutes')), date('Y-m-d H:i:s', strtotime('-15 minutes'))
]);

if ($auditResult) {
    echo "✓ Created audit log entry\n";
} else {
    echo "✗ Failed to create audit log entry\n";
}

echo "\nTest data created successfully!\n";
echo "Now you can test the notifications at: http://localhost:8080/schooladmin/dashboard\n";
