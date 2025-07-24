<?php
// Simple script to check available questions and marks
$host = 'localhost';
$dbname = 'school';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get all approved mathematics questions
    $stmt = $pdo->query("
        SELECT 
            marks, 
            COUNT(*) as count,
            SUM(marks) as total_marks_for_this_value
        FROM questions 
        WHERE subject = 'Mathematics' 
        AND status = 'approved' 
        GROUP BY marks 
        ORDER BY marks
    ");
    
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "📊 Available Mathematics Questions by Marks:\n";
    echo str_repeat("-", 60) . "\n";
    printf("%-10s %-10s %-20s\n", "Marks", "Count", "Total Available");
    echo str_repeat("-", 60) . "\n";
    
    $grandTotal = 0;
    foreach ($results as $row) {
        printf("%-10s %-10s %-20s\n", 
            $row['marks'], 
            $row['count'], 
            $row['total_marks_for_this_value']
        );
        $grandTotal += $row['total_marks_for_this_value'];
    }
    
    echo str_repeat("-", 60) . "\n";
    echo "Total marks available: " . $grandTotal . "\n\n";
    
    // Show some example combinations to reach 100 marks
    echo "🎯 Example combinations to reach exactly 100 marks:\n";
    echo "1. 10 questions of 10 marks each = 100 marks\n";
    echo "2. 5 questions of 10 marks + 5 questions of 10 marks = 100 marks\n";
    echo "3. Mix: 8×10 + 2×6 + 1×8 = 80 + 12 + 8 = 100 marks\n";
    echo "4. Mix: 6×10 + 4×6 + 2×8 = 60 + 24 + 16 = 100 marks\n";
    echo "5. Mix: 10×5 + 10×3 + 10×2 = 50 + 30 + 20 = 100 marks\n\n";
    
    // Get total count of questions
    $stmt = $pdo->query("
        SELECT COUNT(*) as total_questions 
        FROM questions 
        WHERE subject = 'Mathematics' 
        AND status = 'approved'
    ");
    $totalQuestions = $stmt->fetch(PDO::FETCH_ASSOC)['total_questions'];
    
    echo "📈 Summary:\n";
    echo "- Total approved Mathematics questions: " . $totalQuestions . "\n";
    echo "- Total marks available: " . $grandTotal . "\n";
    echo "- You can now easily create question papers with exactly 100 marks!\n";
    echo "- Save Paper button will only enable when you reach exactly 100 marks\n";
    echo "- Preview button will enable at 80+ marks\n";
    
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
}
?>
