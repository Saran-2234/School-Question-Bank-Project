<?php
/**
 * Debug Staff Questions Issue
 * Run this to see why questions aren't showing in staff dashboard
 */

echo "🔍 Debugging Staff Questions Issue\n";
echo "==================================\n\n";

// Database connection
$host = 'localhost';
$database = 'school';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "\n";
    exit(1);
}

echo "1. 📊 Questions Assignment Analysis:\n";
$questionStats = $pdo->query("
    SELECT 
        q.staff_id,
        u.email,
        u.status as user_status,
        up.designation,
        COUNT(q.id) as question_count,
        q.school_id
    FROM questions q
    LEFT JOIN users u ON q.staff_id = u.id
    LEFT JOIN user_profiles up ON u.id = up.user_id
    GROUP BY q.staff_id, u.email, u.status, up.designation, q.school_id
    ORDER BY question_count DESC
")->fetchAll(PDO::FETCH_ASSOC);

foreach ($questionStats as $stat) {
    $status = $stat['user_status'] ?: 'NOT_FOUND';
    $email = $stat['email'] ?: 'NO_EMAIL';
    $designation = $stat['designation'] ?: 'NO_DESIGNATION';
    echo "   Staff ID {$stat['staff_id']}: {$email} ({$designation}) - {$stat['question_count']} questions (Status: {$status}, School: {$stat['school_id']})\n";
}

echo "\n2. 👥 All Active Staff Members:\n";
$activeStaff = $pdo->query("
    SELECT 
        u.id,
        u.email,
        u.school_id,
        u.status,
        up.designation,
        COUNT(q.id) as assigned_questions
    FROM users u
    LEFT JOIN user_profiles up ON u.id = up.user_id
    LEFT JOIN questions q ON u.id = q.staff_id
    WHERE u.status = 'active'
    GROUP BY u.id, u.email, u.school_id, u.status, up.designation
    ORDER BY u.school_id, u.id
")->fetchAll(PDO::FETCH_ASSOC);

foreach ($activeStaff as $staff) {
    $designation = $staff['designation'] ?: 'Staff';
    echo "   User ID {$staff['id']}: {$staff['email']} ({$designation}) - School {$staff['school_id']} - {$staff['assigned_questions']} questions\n";
}

echo "\n3. 🏫 Schools with Questions:\n";
$schoolStats = $pdo->query("
    SELECT 
        s.id,
        s.name,
        s.status,
        COUNT(q.id) as question_count,
        COUNT(DISTINCT q.staff_id) as staff_count
    FROM schools s
    LEFT JOIN questions q ON s.id = q.school_id
    GROUP BY s.id, s.name, s.status
    HAVING question_count > 0
    ORDER BY question_count DESC
")->fetchAll(PDO::FETCH_ASSOC);

foreach ($schoolStats as $school) {
    echo "   School {$school['id']}: {$school['name']} ({$school['status']}) - {$school['question_count']} questions from {$school['staff_count']} staff\n";
}

echo "\n4. 🔑 Login Credentials for Testing:\n";
echo "   Use these credentials to login and see questions:\n\n";

$staffWithQuestions = $pdo->query("
    SELECT DISTINCT
        u.id,
        u.email,
        u.school_id,
        s.name as school_name,
        up.designation,
        COUNT(q.id) as question_count
    FROM users u
    JOIN questions q ON u.id = q.staff_id
    JOIN schools s ON u.school_id = s.id
    LEFT JOIN user_profiles up ON u.id = up.user_id
    WHERE u.status = 'active'
    GROUP BY u.id, u.email, u.school_id, s.name, up.designation
    ORDER BY question_count DESC
")->fetchAll(PDO::FETCH_ASSOC);

if (empty($staffWithQuestions)) {
    echo "   ❌ NO ACTIVE STAFF MEMBERS HAVE QUESTIONS ASSIGNED!\n";
    echo "   This is the problem - questions are assigned to inactive or non-existent users.\n\n";
    
    echo "5. 🔧 SOLUTION:\n";
    echo "   Run this command to reassign questions to active staff:\n";
    echo "   php fix_question_assignments.php\n\n";
} else {
    foreach ($staffWithQuestions as $staff) {
        $designation = $staff['designation'] ?: 'Staff';
        echo "   📧 Email: {$staff['email']}\n";
        echo "   🏫 School: {$staff['school_name']}\n";
        echo "   👤 Role: {$designation}\n";
        echo "   📚 Questions: {$staff['question_count']}\n";
        echo "   🔗 Login URL: http://localhost:8080/staff/login\n";
        echo "   ---\n";
    }
}

echo "\n6. 🐛 Common Issues & Solutions:\n";
echo "   ❌ Issue: Questions assigned to inactive users\n";
echo "   ✅ Solution: Run the fix script to reassign questions\n\n";
echo "   ❌ Issue: Wrong user logged in\n";
echo "   ✅ Solution: Use the credentials shown above\n\n";
echo "   ❌ Issue: Session problems\n";
echo "   ✅ Solution: Clear browser cache and login again\n\n";
echo "   ❌ Issue: Database connection\n";
echo "   ✅ Solution: Check database credentials in .env\n\n";

echo "7. 🧪 Quick Test:\n";
echo "   1. Start server: php spark serve\n";
echo "   2. Visit: http://localhost:8080/staff/login\n";
echo "   3. Login with one of the emails above\n";
echo "   4. Go to staff dashboard and check 'My Questions'\n\n";

echo "Debug completed! 🔍\n";
?>
