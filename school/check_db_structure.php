<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=school', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "=== QUESTION_PAPERS TABLE STRUCTURE ===\n";
    $result = $pdo->query('DESCRIBE question_papers');
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        echo sprintf("%-20s %-20s %-10s %-15s\n", $row['Field'], $row['Type'], $row['Null'], $row['Default']);
    }

    echo "\n=== PAPER_QUESTIONS TABLE STRUCTURE ===\n";
    $result = $pdo->query('DESCRIBE paper_questions');
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        echo sprintf("%-20s %-20s %-10s %-15s\n", $row['Field'], $row['Type'], $row['Null'], $row['Default']);
    }

    echo "\n=== QUESTIONS TABLE STRUCTURE ===\n";
    $result = $pdo->query('DESCRIBE questions');
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        echo sprintf("%-20s %-20s %-10s %-15s\n", $row['Field'], $row['Type'], $row['Null'], $row['Default']);
    }

    echo "\n=== SAMPLE QUESTION DATA ===\n";
    $result = $pdo->query('SELECT id, text, marks, difficulty, chapter, topic_name, question_type FROM questions LIMIT 3');
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        print_r($row);
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
