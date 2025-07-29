<?php
$pdo = new PDO('mysql:host=localhost;dbname=school', 'root', '');

echo "🔧 Testing status update to pending_review...\n";

// Update the existing paper to pending_review status
$stmt = $pdo->prepare("UPDATE question_papers SET status = 'pending_review', updated_at = NOW() WHERE id = 7");
$result = $stmt->execute();

if ($result) {
    echo "✅ Successfully updated paper ID 7 to 'pending_review' status\n";
    
    // Verify the update
    $paper = $pdo->query("SELECT id, title, status, updated_at FROM question_papers WHERE id = 7")->fetch(PDO::FETCH_ASSOC);
    echo "📄 Paper ID: {$paper['id']}\n";
    echo "   Title: {$paper['title']}\n";
    echo "   Status: {$paper['status']}\n";
    echo "   Updated: {$paper['updated_at']}\n";
    
    echo "\n🎯 Now check the school admin dashboard - it should show this paper for review!\n";
} else {
    echo "❌ Failed to update paper status\n";
}
?>
