<?php
$pdo = new PDO('mysql:host=localhost;dbname=school', 'root', '');

echo "🔄 Resetting paper status to 'draft' for testing...\n";

// Reset the paper to draft status
$stmt = $pdo->prepare("UPDATE question_papers SET status = 'draft', updated_at = NOW() WHERE id = 7");
$result = $stmt->execute();

if ($result) {
    echo "✅ Successfully reset paper ID 7 to 'draft' status\n";
    
    // Verify the update
    $paper = $pdo->query("SELECT id, title, status, updated_at FROM question_papers WHERE id = 7")->fetch(PDO::FETCH_ASSOC);
    echo "📄 Paper ID: {$paper['id']}\n";
    echo "   Title: {$paper['title']}\n";
    echo "   Status: {$paper['status']}\n";
    echo "   Updated: {$paper['updated_at']}\n";
    
    echo "\n🎯 Now you can test the 'Submit for Review' button in the staff dashboard!\n";
} else {
    echo "❌ Failed to reset paper status\n";
}
?>
