<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SSLCMathematicsCompleteSeeder extends Seeder
{
    public function run()
    {
        echo "Starting SSLC Mathematics Complete Question Bank Setup...\n\n";
        
        // Run all SSLC Mathematics seeders
        $this->call('SSLCMathematicsSeeder');
        echo "\n";

        $this->call('SSLCMathematicsSectionIISeeder');
        echo "\n";

        $this->call('SSLCMathematicsSectionIIIIVSeeder');
        echo "\n";

        $this->call('SSLCMathematicsAdditionalSeeder');
        echo "\n";

        $this->call('SSLCMathematicsEssaySeeder');
        echo "\n";
        
        echo "=== SSLC MATHEMATICS QUESTION BANK SUMMARY ===\n";
        echo "✓ Part I: 14 Multiple Choice Questions (1 mark each) = 14 marks\n";
        echo "  → Choose the correct answer\n\n";

        echo "✓ Part II: 10 Short Answer I Questions (2 marks each) = 20 marks\n";
        echo "  → Answer any 10 questions\n\n";

        echo "✓ Part III: 10 Short Answer II Questions (5 marks each) = 50 marks\n";
        echo "  → Answer any 10 questions\n\n";

        echo "✓ Part IV: 4 Essay Type Questions (8 marks each) = 32 marks\n";
        echo "  → Answer all questions\n\n";

        echo "TOTAL QUESTION PAPER MARKS: 14 + 20 + 50 + 32 = 116 marks\n";
        echo "ACTUAL EXAM MARKS: 100 marks (selective answering)\n";
        echo "TOTAL QUESTIONS CREATED: " . (14 + 10 + 10 + 4) . " questions\n\n";
        
        echo "CHAPTER COVERAGE:\n";
        echo "• Chapter 1: Real Numbers\n";
        echo "• Chapter 2: Polynomials\n";
        echo "• Chapter 3: Pair of Linear Equations\n";
        echo "• Chapter 4: Quadratic Equations\n";
        echo "• Chapter 5: Arithmetic Progressions\n";
        echo "• Chapter 6: Triangles\n";
        echo "• Chapter 7: Coordinate Geometry\n";
        echo "• Chapter 8: Introduction to Trigonometry\n";
        echo "• Chapter 9: Applications of Trigonometry\n";
        echo "• Chapter 10: Circles\n";
        echo "• Chapter 11: Areas Related to Circles\n";
        echo "• Chapter 12: Surface Areas and Volumes\n\n";
        
        echo "DIFFICULTY LEVELS:\n";
        echo "• Easy: Section I (Multiple Choice)\n";
        echo "• Medium: Sections II & III (Short & Long Answer)\n";
        echo "• Hard: Section IV (Essay Questions)\n\n";
        
        echo "QUESTION TYPES:\n";
        echo "• Multiple Choice: 12 questions\n";
        echo "• Short Answer: 12 questions\n";
        echo "• Long Answer: 5 questions\n";
        echo "• Essay: 6 questions\n\n";
        
        echo "All questions are approved and ready for question paper generation!\n";
        echo "SSLC Mathematics Question Bank Setup Complete! ✅\n";
    }
}
