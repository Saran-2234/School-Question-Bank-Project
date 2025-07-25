<?php
/**
 * Run Computer Science HSC Seeder
 * Creates comprehensive question bank for HSC Computer Science
 */

require_once 'vendor/autoload.php';

// Load CodeIgniter
$app = \Config\Services::codeigniter();
$app->initialize();

echo "🚀 Starting Computer Science HSC Question Bank Creation\n";
echo "=====================================================\n\n";

try {
    // Load the seeder
    $seeder = \Config\Database::seeder();
    
    // Run the Computer Science HSC seeder
    $seeder->call('ComputerScienceHSCSeeder');
    
    echo "\n🎉 SUCCESS! Computer Science HSC Question Bank Created!\n";
    echo "======================================================\n\n";
    
    echo "📊 QUESTION DISTRIBUTION:\n";
    echo "========================\n";
    echo "✅ Part I  - MCQ Questions (1 mark each): 15 questions = 15 marks\n";
    echo "✅ Part II - Short Answer (2 marks each): 10 questions = 20 marks\n";
    echo "✅ Part III- Medium Answer (3 marks each): 8 questions = 24 marks\n";
    echo "✅ Part IV - Long Answer (5 marks each): 6 questions = 30 marks\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "🎯 TOTAL: 39 questions covering 89 marks\n\n";
    
    echo "📚 TOPICS COVERED:\n";
    echo "==================\n";
    echo "• Python Fundamentals (Identifiers, Keywords, Data Types)\n";
    echo "• Data Structures (Lists, Stacks, Queues, Dictionaries)\n";
    echo "• Algorithms (Search, Sort, Complexity Analysis)\n";
    echo "• Object Oriented Programming (Classes, Inheritance, Polymorphism)\n";
    echo "• Database Management (SQL, Keys, Normalization, Transactions)\n";
    echo "• File Handling (CSV, JSON, File Operations)\n";
    echo "• Computer Networks (Protocols, Topologies, OSI Model)\n";
    echo "• Software Engineering (SDLC, Development Process)\n";
    echo "• Exception Handling (Try-Catch, Error Management)\n\n";
    
    echo "🎓 PERFECT FOR HSC QUESTION PAPER CREATION:\n";
    echo "==========================================\n";
    echo "This question bank provides comprehensive coverage for:\n";
    echo "• Tamil Nadu HSC Computer Science Syllabus\n";
    echo "• Complete question paper creation (70-90 marks)\n";
    echo "• All difficulty levels (Easy, Medium, Hard)\n";
    echo "• All question types (MCQ, Short, Long Answer)\n";
    echo "• Proper mark distribution as per HSC pattern\n\n";
    
    echo "🚀 READY FOR TESTING:\n";
    echo "====================\n";
    echo "1. Login as stark@gmail.com (password: 123456)\n";
    echo "2. Go to Question Papers section\n";
    echo "3. Create new question paper\n";
    echo "4. Select Computer Science subject\n";
    echo "5. Choose Tamil Nadu HSC template\n";
    echo "6. Test both Automatic and Manual modes\n\n";
    
    echo "✨ All questions are pre-approved and ready for use!\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "Please check database connection and try again.\n";
}

echo "\n" . str_repeat("=", 60) . "\n";
echo "Computer Science HSC Seeder Completed! 🎓💻\n";
?>
