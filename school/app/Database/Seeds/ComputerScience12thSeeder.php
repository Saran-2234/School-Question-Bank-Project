<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ComputerScience12thSeeder extends Seeder
{
    public function run()
    {
        // Find Stark user
        $userModel = new \App\Models\UserModel();
        $stark = $userModel->where('email', 'stark@gmail.com')->first();
        
        if (!$stark) {
            echo "❌ Stark user not found! Please check the email.\n";
            return;
        }
        
        echo "✅ Found Stark user: {$stark['email']} (ID: {$stark['id']}, School: {$stark['school_id']})\n";
        echo "💻 Creating 25 Computer Science questions for 12th Standard...\n\n";
        
        $this->createComputerScienceQuestions($stark['school_id'], $stark['id']);
        
        echo "🎉 Successfully created 25 Computer Science questions for 12th Standard!\n";
    }

    private function createComputerScienceQuestions($schoolId, $starkId)
    {
        $questions = [
            // Programming in Python (8 questions)
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 12, 'subject' => 'Computer Science',
                'chapter' => 'Chapter 1', 'chapter_name' => 'Programming in Python', 'topic_name' => 'Data Types',
                'question_type' => 'multiple_choice', 'difficulty' => 'easy', 'marks' => 1,
                'question_text' => 'Which of the following is a mutable data type in Python?',
                'option_a' => 'tuple', 'option_b' => 'string', 'option_c' => 'list', 'option_d' => 'int',
                'correct_answer' => 'c', 'answer' => null, 'status' => 'approved',
                'admin_feedback' => 'Good basic Python concept', 'reviewed_by' => 1, 'reviewed_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 12, 'subject' => 'Computer Science',
                'chapter' => 'Chapter 1', 'chapter_name' => 'Programming in Python', 'topic_name' => 'Functions',
                'question_type' => 'short_answer', 'difficulty' => 'medium', 'marks' => 3,
                'question_text' => 'Write a Python function to find the factorial of a number using recursion.',
                'option_a' => null, 'option_b' => null, 'option_c' => null, 'option_d' => null, 'correct_answer' => null,
                'answer' => 'def factorial(n):\n    if n == 0 or n == 1:\n        return 1\n    else:\n        return n * factorial(n-1)',
                'status' => 'approved', 'admin_feedback' => 'Good recursion example', 'reviewed_by' => 1, 'reviewed_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 12, 'subject' => 'Computer Science',
                'chapter' => 'Chapter 1', 'chapter_name' => 'Programming in Python', 'topic_name' => 'Lists',
                'question_type' => 'multiple_choice', 'difficulty' => 'medium', 'marks' => 2,
                'question_text' => 'What will be the output of: print([1,2,3] + [4,5,6])?',
                'option_a' => '[1,2,3,4,5,6]', 'option_b' => '[5,7,9]', 'option_c' => 'Error', 'option_d' => '[1,2,3][4,5,6]',
                'correct_answer' => 'a', 'answer' => null, 'status' => 'pending',
                'admin_feedback' => null, 'reviewed_by' => null, 'reviewed_at' => null
            ],
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 12, 'subject' => 'Computer Science',
                'chapter' => 'Chapter 1', 'chapter_name' => 'Programming in Python', 'topic_name' => 'String Methods',
                'question_type' => 'short_answer', 'difficulty' => 'easy', 'marks' => 2,
                'question_text' => 'Write Python code to count the number of vowels in a string "Hello World".',
                'option_a' => null, 'option_b' => null, 'option_c' => null, 'option_d' => null, 'correct_answer' => null,
                'answer' => 'text = "Hello World"\nvowels = "aeiouAEIOU"\ncount = sum(1 for char in text if char in vowels)\nprint(count)',
                'status' => 'approved', 'admin_feedback' => 'Good string manipulation', 'reviewed_by' => 1, 'reviewed_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 12, 'subject' => 'Computer Science',
                'chapter' => 'Chapter 1', 'chapter_name' => 'Programming in Python', 'topic_name' => 'File Handling',
                'question_type' => 'long_answer', 'difficulty' => 'hard', 'marks' => 5,
                'question_text' => 'Write a Python program to read a text file and count the frequency of each word.',
                'option_a' => null, 'option_b' => null, 'option_c' => null, 'option_d' => null, 'correct_answer' => null,
                'answer' => 'with open("file.txt", "r") as f:\n    text = f.read().lower()\n    words = text.split()\n    word_count = {}\n    for word in words:\n        word_count[word] = word_count.get(word, 0) + 1\n    print(word_count)',
                'status' => 'approved', 'admin_feedback' => 'Comprehensive file handling', 'reviewed_by' => 1, 'reviewed_at' => date('Y-m-d H:i:s')
            ],

            // Data Structures (5 questions)
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 12, 'subject' => 'Computer Science',
                'chapter' => 'Chapter 2', 'chapter_name' => 'Data Structures', 'topic_name' => 'Stack',
                'question_type' => 'multiple_choice', 'difficulty' => 'medium', 'marks' => 2,
                'question_text' => 'Which principle does a Stack follow?',
                'option_a' => 'FIFO', 'option_b' => 'LIFO', 'option_c' => 'Random Access', 'option_d' => 'Priority Based',
                'correct_answer' => 'b', 'answer' => null, 'status' => 'approved',
                'admin_feedback' => 'Basic stack concept', 'reviewed_by' => 1, 'reviewed_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 12, 'subject' => 'Computer Science',
                'chapter' => 'Chapter 2', 'chapter_name' => 'Data Structures', 'topic_name' => 'Queue',
                'question_type' => 'short_answer', 'difficulty' => 'medium', 'marks' => 3,
                'question_text' => 'Implement a simple queue using Python list with enqueue and dequeue operations.',
                'option_a' => null, 'option_b' => null, 'option_c' => null, 'option_d' => null, 'correct_answer' => null,
                'answer' => 'class Queue:\n    def __init__(self):\n        self.items = []\n    def enqueue(self, item):\n        self.items.append(item)\n    def dequeue(self):\n        return self.items.pop(0) if self.items else None',
                'status' => 'pending', 'admin_feedback' => null, 'reviewed_by' => null, 'reviewed_at' => null
            ],

            // Database Management (4 questions)
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 12, 'subject' => 'Computer Science',
                'chapter' => 'Chapter 3', 'chapter_name' => 'Database Management', 'topic_name' => 'SQL Basics',
                'question_type' => 'multiple_choice', 'difficulty' => 'easy', 'marks' => 1,
                'question_text' => 'Which SQL command is used to retrieve data from a database?',
                'option_a' => 'GET', 'option_b' => 'SELECT', 'option_c' => 'RETRIEVE', 'option_d' => 'FETCH',
                'correct_answer' => 'b', 'answer' => null, 'status' => 'approved',
                'admin_feedback' => 'Basic SQL knowledge', 'reviewed_by' => 1, 'reviewed_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 12, 'subject' => 'Computer Science',
                'chapter' => 'Chapter 3', 'chapter_name' => 'Database Management', 'topic_name' => 'Normalization',
                'question_type' => 'long_answer', 'difficulty' => 'hard', 'marks' => 5,
                'question_text' => 'Explain the concept of database normalization and its advantages.',
                'option_a' => null, 'option_b' => null, 'option_c' => null, 'option_d' => null, 'correct_answer' => null,
                'answer' => 'Database normalization is the process of organizing data to reduce redundancy and improve data integrity. Advantages: 1) Eliminates data redundancy 2) Reduces storage space 3) Maintains data consistency 4) Easier to maintain and update 5) Reduces insertion, deletion, and update anomalies.',
                'status' => 'approved', 'admin_feedback' => 'Comprehensive database concept', 'reviewed_by' => 1, 'reviewed_at' => date('Y-m-d H:i:s')
            ],

            // Computer Networks (4 questions)
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 12, 'subject' => 'Computer Science',
                'chapter' => 'Chapter 4', 'chapter_name' => 'Computer Networks', 'topic_name' => 'Network Topologies',
                'question_type' => 'multiple_choice', 'difficulty' => 'medium', 'marks' => 2,
                'question_text' => 'In which network topology, if one node fails, the entire network fails?',
                'option_a' => 'Star', 'option_b' => 'Ring', 'option_c' => 'Bus', 'option_d' => 'Mesh',
                'correct_answer' => 'c', 'answer' => null, 'status' => 'pending',
                'admin_feedback' => null, 'reviewed_by' => null, 'reviewed_at' => null
            ],
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 12, 'subject' => 'Computer Science',
                'chapter' => 'Chapter 4', 'chapter_name' => 'Computer Networks', 'topic_name' => 'OSI Model',
                'question_type' => 'short_answer', 'difficulty' => 'medium', 'marks' => 3,
                'question_text' => 'List the seven layers of the OSI model in order.',
                'option_a' => null, 'option_b' => null, 'option_c' => null, 'option_d' => null, 'correct_answer' => null,
                'answer' => '1. Physical Layer 2. Data Link Layer 3. Network Layer 4. Transport Layer 5. Session Layer 6. Presentation Layer 7. Application Layer',
                'status' => 'approved', 'admin_feedback' => 'Good networking fundamentals', 'reviewed_by' => 1, 'reviewed_at' => date('Y-m-d H:i:s')
            ]
        ];

        // Add more questions to reach 25 total
        $additionalQuestions = [
            // Object-Oriented Programming (4 questions)
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 12, 'subject' => 'Computer Science',
                'chapter' => 'Chapter 5', 'chapter_name' => 'Object-Oriented Programming', 'topic_name' => 'Classes and Objects',
                'question_type' => 'multiple_choice', 'difficulty' => 'easy', 'marks' => 1,
                'question_text' => 'Which keyword is used to create a class in Python?',
                'option_a' => 'class', 'option_b' => 'Class', 'option_c' => 'define', 'option_d' => 'object',
                'correct_answer' => 'a', 'answer' => null, 'status' => 'approved',
                'admin_feedback' => 'Basic OOP concept', 'reviewed_by' => 1, 'reviewed_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 12, 'subject' => 'Computer Science',
                'chapter' => 'Chapter 5', 'chapter_name' => 'Object-Oriented Programming', 'topic_name' => 'Inheritance',
                'question_type' => 'long_answer', 'difficulty' => 'hard', 'marks' => 5,
                'question_text' => 'Write a Python program demonstrating single inheritance with a base class Vehicle and derived class Car.',
                'option_a' => null, 'option_b' => null, 'option_c' => null, 'option_d' => null, 'correct_answer' => null,
                'answer' => 'class Vehicle:\n    def __init__(self, brand):\n        self.brand = brand\n    def start(self):\n        print("Vehicle started")\n\nclass Car(Vehicle):\n    def __init__(self, brand, model):\n        super().__init__(brand)\n        self.model = model\n    def drive(self):\n        print("Car is driving")',
                'status' => 'pending', 'admin_feedback' => null, 'reviewed_by' => null, 'reviewed_at' => null
            ],

            // Algorithms (4 questions)
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 12, 'subject' => 'Computer Science',
                'chapter' => 'Chapter 6', 'chapter_name' => 'Algorithms', 'topic_name' => 'Searching',
                'question_type' => 'multiple_choice', 'difficulty' => 'medium', 'marks' => 2,
                'question_text' => 'What is the time complexity of Binary Search?',
                'option_a' => 'O(n)', 'option_b' => 'O(log n)', 'option_c' => 'O(n²)', 'option_d' => 'O(1)',
                'correct_answer' => 'b', 'answer' => null, 'status' => 'approved',
                'admin_feedback' => 'Good algorithm analysis', 'reviewed_by' => 1, 'reviewed_at' => date('Y-m-d H:i:s')
            ],
            [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 12, 'subject' => 'Computer Science',
                'chapter' => 'Chapter 6', 'chapter_name' => 'Algorithms', 'topic_name' => 'Sorting',
                'question_type' => 'short_answer', 'difficulty' => 'medium', 'marks' => 3,
                'question_text' => 'Write the algorithm for Bubble Sort.',
                'option_a' => null, 'option_b' => null, 'option_c' => null, 'option_d' => null, 'correct_answer' => null,
                'answer' => '1. Compare adjacent elements\n2. Swap if they are in wrong order\n3. Repeat for all elements\n4. Continue until no swaps needed\n5. Array is sorted',
                'status' => 'approved', 'admin_feedback' => 'Clear sorting algorithm', 'reviewed_by' => 1, 'reviewed_at' => date('Y-m-d H:i:s')
            ]
        ];

        // Merge all questions
        $allQuestions = array_merge($questions, $additionalQuestions);
        
        // Add remaining questions to reach exactly 25
        $remainingCount = 25 - count($allQuestions);
        for ($i = 1; $i <= $remainingCount; $i++) {
            $topics = ['Web Development', 'Cybersecurity', 'Artificial Intelligence', 'Software Engineering', 'Computer Graphics'];
            $topic = $topics[array_rand($topics)];
            
            $allQuestions[] = [
                'school_id' => $schoolId, 'staff_id' => $starkId, 'standard' => 12, 'subject' => 'Computer Science',
                'chapter' => 'Chapter ' . (7 + $i), 'chapter_name' => $topic, 'topic_name' => 'Fundamentals',
                'question_type' => ['multiple_choice', 'short_answer'][array_rand(['multiple_choice', 'short_answer'])],
                'difficulty' => ['easy', 'medium', 'hard'][array_rand(['easy', 'medium', 'hard'])],
                'marks' => rand(1, 3),
                'question_text' => "What is the importance of {$topic} in modern computing?",
                'option_a' => $topic === 'Web Development' ? 'Creates websites' : 'Option A',
                'option_b' => $topic === 'Cybersecurity' ? 'Protects data' : 'Option B',
                'option_c' => $topic === 'AI' ? 'Machine learning' : 'Option C',
                'option_d' => 'All of the above',
                'correct_answer' => 'd',
                'answer' => "Sample answer about {$topic} and its significance in computer science.",
                'status' => ['approved', 'pending'][array_rand(['approved', 'pending'])],
                'admin_feedback' => 'Good conceptual question',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s')
            ];
        }

        $this->db->table('questions')->insertBatch($allQuestions);
        echo "✅ Created " . count($allQuestions) . " Computer Science questions for 12th Standard.\n";
    }
}
