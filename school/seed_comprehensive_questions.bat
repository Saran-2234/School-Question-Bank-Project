@echo off
echo 🌟 Running Comprehensive Questions Seeder
echo ==========================================
echo.

echo 📚 Creating diverse questions across all subjects...
php spark db:seed ComprehensiveQuestionsSeeder

echo.
echo ✅ Seeder completed!
echo.
echo 🧪 Running validation tests...
php test_staff_questions.php

echo.
echo 🎉 All done! Your questions database is ready for testing.
pause
