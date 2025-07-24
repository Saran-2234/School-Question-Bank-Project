<?php
/**
 * Comprehensive Questions Seeder Runner
 * Run this from the school directory: php run_comprehensive_seeder.php
 */

require_once 'vendor/autoload.php';

// Load CodeIgniter
$pathsPath = realpath(FCPATH . '../app/Config/Paths.php');
if (!$pathsPath) {
    $pathsPath = realpath('app/Config/Paths.php');
}

require $pathsPath;
$paths = new Config\Paths();
require $paths->systemDirectory . '/Boot.php';

// Boot the application
$app = CodeIgniter\Boot::bootConsole($paths);

echo "🌟 Comprehensive Questions Database Seeder\n";
echo "==========================================\n\n";

try {
    // Get database instance
    $db = \Config\Database::connect();
    
    // Check if schools exist
    $schoolCount = $db->table('schools')->countAllResults();
    if ($schoolCount === 0) {
        echo "❌ No schools found in database!\n";
        echo "   Please run the school seeder first:\n";
        echo "   php spark db:seed TestSchoolSeeder\n\n";
        exit(1);
    }
    
    // Check if users exist
    $userCount = $db->table('users')->countAllResults();
    if ($userCount === 0) {
        echo "❌ No users found in database!\n";
        echo "   Please run the user seeder first:\n";
        echo "   php spark db:seed UserSeeder\n\n";
        exit(1);
    }
    
    echo "✅ Found {$schoolCount} school(s) and {$userCount} user(s)\n";
    echo "📚 Creating comprehensive questions database...\n\n";
    
    // Run the seeder
    $seeder = new \App\Database\Seeds\ComprehensiveQuestionsSeeder();
    $seeder->run();
    
    // Get final count
    $questionCount = $db->table('questions')->countAllResults();
    
    echo "\n🎉 SUCCESS!\n";
    echo "===========\n";
    echo "✅ Total questions created: {$questionCount}\n";
    echo "✅ Subjects covered: Mathematics, English, Science, Social Science, Physics, Chemistry, Biology, Computer Science\n";
    echo "✅ Grade levels: 6-12\n";
    echo "✅ Question types: Multiple Choice, Short Answer, Long Answer\n";
    echo "✅ Difficulty levels: Easy, Medium, Hard\n";
    echo "✅ Status variety: Approved, Pending (for testing review workflow)\n\n";
    
    echo "📊 Question Distribution by Subject:\n";
    $subjects = $db->query("SELECT subject, COUNT(*) as count FROM questions GROUP BY subject ORDER BY count DESC")->getResultArray();
    foreach ($subjects as $subject) {
        echo "   - {$subject['subject']}: {$subject['count']} questions\n";
    }
    
    echo "\n📈 Question Distribution by Status:\n";
    $statuses = $db->query("SELECT status, COUNT(*) as count FROM questions GROUP BY status")->getResultArray();
    foreach ($statuses as $status) {
        echo "   - {$status['status']}: {$status['count']} questions\n";
    }
    
    echo "\n🚀 Next Steps:\n";
    echo "1. Start your development server: php spark serve\n";
    echo "2. Login as a staff member to see questions in dashboard\n";
    echo "3. Login as school admin to review pending questions\n";
    echo "4. Test question paper creation with the new questions\n";
    echo "5. Test the question review and approval workflow\n\n";
    
    echo "🎯 Staff Dashboard Features to Test:\n";
    echo "- View questions by subject and grade\n";
    echo "- Create new questions\n";
    echo "- Edit existing questions\n";
    echo "- Filter questions by difficulty and status\n";
    echo "- Create question papers from available questions\n\n";
    
    echo "👨‍💼 School Admin Features to Test:\n";
    echo "- Review pending questions\n";
    echo "- Approve/reject questions with feedback\n";
    echo "- View question statistics\n";
    echo "- Monitor staff question creation activity\n\n";
    
    echo "Database seeding completed successfully! 🎊\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}
?>
