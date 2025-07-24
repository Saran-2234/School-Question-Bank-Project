<?php
$pdo = new PDO('mysql:host=localhost;dbname=school', 'root', '');

echo "📋 question_papers table structure:\n";
echo "===================================\n";

$columns = $pdo->query('DESCRIBE question_papers')->fetchAll(PDO::FETCH_ASSOC);
foreach($columns as $col) {
    echo "• {$col['Field']} ({$col['Type']}) - {$col['Null']} - {$col['Key']}\n";
}

echo "\n📋 paper_questions table structure:\n";
echo "===================================\n";

try {
    $columns2 = $pdo->query('DESCRIBE paper_questions')->fetchAll(PDO::FETCH_ASSOC);
    foreach($columns2 as $col) {
        echo "• {$col['Field']} ({$col['Type']}) - {$col['Null']} - {$col['Key']}\n";
    }
} catch (Exception $e) {
    echo "❌ paper_questions table doesn't exist: " . $e->getMessage() . "\n";
}
?>
