<?php
$pdo = new PDO('mysql:host=localhost;dbname=school', 'root', '');

echo "📋 Current Question Papers in Database:\n";
echo "=====================================\n";

$papers = $pdo->query('SELECT * FROM question_papers ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);

if (count($papers) == 0) {
    echo "❌ No question papers found in database\n";
    echo "💡 This explains why admin dashboard is empty\n\n";
} else {
    echo "✅ Found " . count($papers) . " question papers:\n\n";
    foreach($papers as $paper) {
        echo "📄 Paper ID: {$paper['id']}\n";
        echo "   Title: {$paper['title']}\n";
        echo "   Status: {$paper['status']}\n";
        echo "   Created by: {$paper['created_by']}\n";
        echo "   School ID: {$paper['school_id']}\n";
        echo "   Created: {$paper['created_at']}\n";
        echo "   Updated: {$paper['updated_at']}\n";
        echo "   " . str_repeat("-", 40) . "\n";
    }
}

echo "\n🔍 Checking for pending_review papers:\n";
$pendingPapers = $pdo->query("SELECT * FROM question_papers WHERE status = 'pending_review'")->fetchAll(PDO::FETCH_ASSOC);
if (count($pendingPapers) == 0) {
    echo "❌ No papers with 'pending_review' status found\n";
    echo "💡 This is why admin dashboard shows 'No Question Papers Found'\n\n";
} else {
    echo "✅ Found " . count($pendingPapers) . " pending review papers:\n";
    foreach($pendingPapers as $paper) {
        echo "📄 Paper ID: {$paper['id']} | Title: {$paper['title']} | Status: {$paper['status']}\n";
    }
}

// Check if Stark user exists
$stark = $pdo->query("SELECT id, email FROM users WHERE email = 'stark@gmail.com'")->fetch(PDO::FETCH_ASSOC);
if ($stark) {
    echo "✅ Stark user found: ID {$stark['id']}, Email: {$stark['email']}\n";
} else {
    echo "❌ Stark user not found!\n";
}

// Check if question_papers table exists
try {
    $pdo->query("DESCRIBE question_papers");
    echo "✅ question_papers table exists\n";
} catch (Exception $e) {
    echo "❌ question_papers table missing: " . $e->getMessage() . "\n";
}
?>
