<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ComputerScienceHSCSeeder extends Seeder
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
        echo "💻 Creating comprehensive Computer Science HSC question bank...\n\n";
        
        $this->createHSCQuestionBank($stark['school_id'], $stark['id']);
        
        echo "🎉 Successfully created comprehensive Computer Science HSC question bank!\n";
    }

    private function createHSCQuestionBank($schoolId, $starkId)
    {
        $questions = [];
        
        // Part I: MCQ Questions (1 mark each) - 15 questions
        $mcqQuestions = [
            [
                'question_text' => 'Which of the following is a valid Python identifier?',
                'option_a' => '2variable', 'option_b' => 'variable_2', 'option_c' => 'variable-2', 'option_d' => 'variable 2',
                'correct_answer' => 'b', 'chapter_name' => 'Python Fundamentals', 'topic_name' => 'Identifiers'
            ],
            [
                'question_text' => 'What is the output of print(type([]))?',
                'option_a' => '<class \'tuple\'>', 'option_b' => '<class \'list\'>', 'option_c' => '<class \'dict\'>', 'option_d' => '<class \'set\'>',
                'correct_answer' => 'b', 'chapter_name' => 'Data Types', 'topic_name' => 'Built-in Types'
            ],
            [
                'question_text' => 'Which data structure follows LIFO principle?',
                'option_a' => 'Queue', 'option_b' => 'Stack', 'option_c' => 'List', 'option_d' => 'Tree',
                'correct_answer' => 'b', 'chapter_name' => 'Data Structures', 'topic_name' => 'Stack Operations'
            ],
            [
                'question_text' => 'In Python, which method is used to add an element to a list?',
                'option_a' => 'add()', 'option_b' => 'insert()', 'option_c' => 'append()', 'option_d' => 'push()',
                'correct_answer' => 'c', 'chapter_name' => 'Lists', 'topic_name' => 'List Methods'
            ],
            [
                'question_text' => 'What is the time complexity of binary search?',
                'option_a' => 'O(n)', 'option_b' => 'O(log n)', 'option_c' => 'O(n²)', 'option_d' => 'O(1)',
                'correct_answer' => 'b', 'chapter_name' => 'Algorithms', 'topic_name' => 'Search Algorithms'
            ],
            [
                'question_text' => 'Which SQL command is used to retrieve data?',
                'option_a' => 'GET', 'option_b' => 'SELECT', 'option_c' => 'FETCH', 'option_d' => 'RETRIEVE',
                'correct_answer' => 'b', 'chapter_name' => 'Database Management', 'topic_name' => 'SQL Commands'
            ],
            [
                'question_text' => 'In OOP, what does encapsulation mean?',
                'option_a' => 'Hiding data', 'option_b' => 'Code reuse', 'option_c' => 'Multiple inheritance', 'option_d' => 'Function overloading',
                'correct_answer' => 'a', 'chapter_name' => 'Object Oriented Programming', 'topic_name' => 'Encapsulation'
            ],
            [
                'question_text' => 'Which protocol is used for web browsing?',
                'option_a' => 'FTP', 'option_b' => 'SMTP', 'option_c' => 'HTTP', 'option_d' => 'TCP',
                'correct_answer' => 'c', 'chapter_name' => 'Computer Networks', 'topic_name' => 'Internet Protocols'
            ],
            [
                'question_text' => 'What is the default file mode in Python open() function?',
                'option_a' => 'w', 'option_b' => 'r', 'option_c' => 'a', 'option_d' => 'x',
                'correct_answer' => 'b', 'chapter_name' => 'File Handling', 'topic_name' => 'File Operations'
            ],
            [
                'question_text' => 'Which of the following is NOT a Python keyword?',
                'option_a' => 'def', 'option_b' => 'class', 'option_c' => 'function', 'option_d' => 'import',
                'correct_answer' => 'c', 'chapter_name' => 'Python Fundamentals', 'topic_name' => 'Keywords'
            ],
            [
                'question_text' => 'What does CSV stand for?',
                'option_a' => 'Computer System Values', 'option_b' => 'Comma Separated Values', 'option_c' => 'Character String Variables', 'option_d' => 'Code Structure Validation',
                'correct_answer' => 'b', 'chapter_name' => 'File Handling', 'topic_name' => 'CSV Files'
            ],
            [
                'question_text' => 'Which sorting algorithm has the best average case time complexity?',
                'option_a' => 'Bubble Sort', 'option_b' => 'Selection Sort', 'option_c' => 'Quick Sort', 'option_d' => 'Insertion Sort',
                'correct_answer' => 'c', 'chapter_name' => 'Algorithms', 'topic_name' => 'Sorting Algorithms'
            ],
            [
                'question_text' => 'In Python, what is the correct way to create a dictionary?',
                'option_a' => 'dict = []', 'option_b' => 'dict = ()', 'option_c' => 'dict = {}', 'option_d' => 'dict = ""',
                'correct_answer' => 'c', 'chapter_name' => 'Data Types', 'topic_name' => 'Dictionaries'
            ],
            [
                'question_text' => 'What is the purpose of the PRIMARY KEY in a database?',
                'option_a' => 'To sort data', 'option_b' => 'To uniquely identify records', 'option_c' => 'To encrypt data', 'option_d' => 'To backup data',
                'correct_answer' => 'b', 'chapter_name' => 'Database Management', 'topic_name' => 'Database Keys'
            ],
            [
                'question_text' => 'Which layer of OSI model handles routing?',
                'option_a' => 'Physical Layer', 'option_b' => 'Data Link Layer', 'option_c' => 'Network Layer', 'option_d' => 'Transport Layer',
                'correct_answer' => 'c', 'chapter_name' => 'Computer Networks', 'topic_name' => 'OSI Model'
            ]
        ];

        // Add MCQ questions to the main array
        foreach ($mcqQuestions as $i => $mcq) {
            $questions[] = [
                'school_id' => $schoolId,
                'staff_id' => $starkId,
                'standard' => 12,
                'subject' => 'Computer Science',
                'chapter' => 'Chapter ' . (($i % 8) + 1),
                'chapter_name' => $mcq['chapter_name'],
                'topic_name' => $mcq['topic_name'],
                'question_type' => 'multiple_choice',
                'difficulty' => 'easy',
                'marks' => 1,
                'question_text' => $mcq['question_text'],
                'option_a' => $mcq['option_a'],
                'option_b' => $mcq['option_b'],
                'option_c' => $mcq['option_c'],
                'option_d' => $mcq['option_d'],
                'correct_answer' => $mcq['correct_answer'],
                'answer' => null,
                'status' => 'approved',
                'admin_feedback' => 'Good MCQ for HSC level',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s')
            ];
        }

        // Part II: 2 Mark Questions (Short Answer) - 10 questions
        $twoMarkQuestions = [
            [
                'question_text' => 'Write a Python program to find the largest element in a list.',
                'answer' => 'numbers = [3, 7, 2, 9, 1]\nlargest = max(numbers)\nprint("Largest element:", largest)\n\n# Alternative method:\nlargest = numbers[0]\nfor num in numbers:\n    if num > largest:\n        largest = num\nprint("Largest element:", largest)',
                'chapter_name' => 'Lists', 'topic_name' => 'List Operations'
            ],
            [
                'question_text' => 'Explain the difference between append() and extend() methods in Python lists.',
                'answer' => 'append(): Adds a single element to the end of the list. The element can be of any data type.\nExample: list1.append(5) adds 5 as a single element.\n\nextend(): Adds multiple elements from an iterable to the end of the list.\nExample: list1.extend([1,2,3]) adds 1, 2, and 3 as separate elements.',
                'chapter_name' => 'Lists', 'topic_name' => 'List Methods'
            ],
            [
                'question_text' => 'Write a Python function to check if a number is prime.',
                'answer' => 'def is_prime(n):\n    if n < 2:\n        return False\n    for i in range(2, int(n**0.5) + 1):\n        if n % i == 0:\n            return False\n    return True\n\n# Usage\nnum = 17\nif is_prime(num):\n    print(f"{num} is prime")\nelse:\n    print(f"{num} is not prime")',
                'chapter_name' => 'Functions', 'topic_name' => 'Function Definition'
            ],
            [
                'question_text' => 'What is the difference between local and global variables in Python?',
                'answer' => 'Local Variables: Declared inside a function, accessible only within that function, destroyed when function execution ends.\n\nGlobal Variables: Declared outside functions, accessible throughout the program, exist until program terminates.\n\nExample:\nglobal_var = 10  # Global variable\n\ndef my_function():\n    local_var = 5  # Local variable\n    print(local_var, global_var)',
                'chapter_name' => 'Functions', 'topic_name' => 'Variable Scope'
            ],
            [
                'question_text' => 'Write a Python program to count vowels in a string.',
                'answer' => 'def count_vowels(text):\n    vowels = "aeiouAEIOU"\n    count = 0\n    for char in text:\n        if char in vowels:\n            count += 1\n    return count\n\n# Usage\nstring = "Hello World"\nresult = count_vowels(string)\nprint(f"Number of vowels: {result}")',
                'chapter_name' => 'Strings', 'topic_name' => 'String Processing'
            ]
        ];

        // Add more 2-mark questions to reach 10
        $additionalTwoMark = [
            ['question_text' => 'Explain the concept of inheritance in OOP.', 'answer' => 'Inheritance allows a class to inherit properties and methods from another class. The parent class is called base/super class, child class is called derived/sub class. It promotes code reusability and establishes IS-A relationship.', 'chapter_name' => 'Object Oriented Programming', 'topic_name' => 'Inheritance'],
            ['question_text' => 'What is the difference between stack and queue?', 'answer' => 'Stack: LIFO (Last In First Out) structure. Elements added/removed from top. Operations: push, pop, top.\nQueue: FIFO (First In First Out) structure. Elements added at rear, removed from front. Operations: enqueue, dequeue, front, rear.', 'chapter_name' => 'Data Structures', 'topic_name' => 'Linear Data Structures'],
            ['question_text' => 'Write SQL commands to create a table named "Students".', 'answer' => 'CREATE TABLE Students (\n    student_id INT PRIMARY KEY,\n    name VARCHAR(50) NOT NULL,\n    age INT,\n    grade CHAR(1),\n    email VARCHAR(100) UNIQUE\n);', 'chapter_name' => 'Database Management', 'topic_name' => 'DDL Commands'],
            ['question_text' => 'Explain the purpose of try-except block in Python.', 'answer' => 'try-except block handles exceptions/errors gracefully. Code that might raise exception is placed in try block. If exception occurs, except block executes. Prevents program crash and allows error handling.', 'chapter_name' => 'Exception Handling', 'topic_name' => 'Error Handling'],
            ['question_text' => 'What are the advantages of using functions in programming?', 'answer' => '1. Code Reusability: Same function can be called multiple times\n2. Modularity: Breaks complex problems into smaller parts\n3. Maintainability: Easy to debug and modify\n4. Readability: Makes code more organized and understandable', 'chapter_name' => 'Functions', 'topic_name' => 'Function Benefits']
        ];

        $twoMarkQuestions = array_merge($twoMarkQuestions, $additionalTwoMark);

        foreach ($twoMarkQuestions as $i => $question) {
            $questions[] = [
                'school_id' => $schoolId,
                'staff_id' => $starkId,
                'standard' => 12,
                'subject' => 'Computer Science',
                'chapter' => 'Chapter ' . (($i % 8) + 1),
                'chapter_name' => $question['chapter_name'],
                'topic_name' => $question['topic_name'],
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 2,
                'question_text' => $question['question_text'],
                'option_a' => null,
                'option_b' => null,
                'option_c' => null,
                'option_d' => null,
                'correct_answer' => null,
                'answer' => $question['answer'],
                'status' => 'approved',
                'admin_feedback' => 'Good 2-mark question',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s')
            ];
        }

        // Part III: 3 Mark Questions (Medium Answer) - 8 questions
        $threeMarkQuestions = [
            [
                'question_text' => 'Write a Python program to implement linear search algorithm.',
                'answer' => 'def linear_search(arr, target):\n    for i in range(len(arr)):\n        if arr[i] == target:\n            return i\n    return -1\n\n# Usage\nnumbers = [64, 34, 25, 12, 22, 11, 90]\ntarget = 22\nresult = linear_search(numbers, target)\nif result != -1:\n    print(f"Element found at index {result}")\nelse:\n    print("Element not found")',
                'chapter_name' => 'Algorithms', 'topic_name' => 'Search Algorithms'
            ],
            [
                'question_text' => 'Explain the concept of polymorphism in OOP with example.',
                'answer' => 'Polymorphism means "many forms". Same interface can be used for different data types or classes.\n\nExample:\nclass Animal:\n    def sound(self):\n        pass\n\nclass Dog(Animal):\n    def sound(self):\n        return "Woof!"\n\nclass Cat(Animal):\n    def sound(self):\n        return "Meow!"\n\n# Same method name, different implementations\ndog = Dog()\ncat = Cat()\nprint(dog.sound())  # Output: Woof!\nprint(cat.sound())  # Output: Meow!',
                'chapter_name' => 'Object Oriented Programming', 'topic_name' => 'Polymorphism'
            ],
            [
                'question_text' => 'Write a Python program to read and write data to a CSV file.',
                'answer' => 'import csv\n\n# Writing to CSV\ndata = [["Name", "Age", "City"],\n        ["Alice", 25, "Mumbai"],\n        ["Bob", 30, "Delhi"]]\n\nwith open("data.csv", "w", newline="") as file:\n    writer = csv.writer(file)\n    writer.writerows(data)\n\n# Reading from CSV\nwith open("data.csv", "r") as file:\n    reader = csv.reader(file)\n    for row in reader:\n        print(row)',
                'chapter_name' => 'File Handling', 'topic_name' => 'CSV Operations'
            ],
            [
                'question_text' => 'Explain different types of database keys with examples.',
                'answer' => '1. Primary Key: Uniquely identifies each record. Cannot be NULL.\n   Example: student_id in Students table\n\n2. Foreign Key: References primary key of another table.\n   Example: student_id in Grades table referencing Students table\n\n3. Candidate Key: Attributes that can serve as primary key.\n   Example: email, phone_number in Students table\n\n4. Composite Key: Primary key made of multiple attributes.\n   Example: (student_id, subject_id) in Enrollments table',
                'chapter_name' => 'Database Management', 'topic_name' => 'Database Keys'
            ],
            [
                'question_text' => 'Write a Python program to implement bubble sort algorithm.',
                'answer' => 'def bubble_sort(arr):\n    n = len(arr)\n    for i in range(n):\n        for j in range(0, n-i-1):\n            if arr[j] > arr[j+1]:\n                arr[j], arr[j+1] = arr[j+1], arr[j]\n    return arr\n\n# Usage\nnumbers = [64, 34, 25, 12, 22, 11, 90]\nprint("Original array:", numbers)\nsorted_array = bubble_sort(numbers.copy())\nprint("Sorted array:", sorted_array)',
                'chapter_name' => 'Algorithms', 'topic_name' => 'Sorting Algorithms'
            ],
            [
                'question_text' => 'Explain the TCP/IP protocol suite and its layers.',
                'answer' => 'TCP/IP has 4 layers:\n\n1. Application Layer: Provides network services to applications (HTTP, FTP, SMTP)\n2. Transport Layer: Ensures reliable data transmission (TCP, UDP)\n3. Internet Layer: Handles routing and addressing (IP, ICMP)\n4. Network Access Layer: Physical transmission of data (Ethernet, WiFi)\n\nTCP/IP is the foundation of internet communication.',
                'chapter_name' => 'Computer Networks', 'topic_name' => 'Network Protocols'
            ],
            [
                'question_text' => 'Write a Python class to represent a Bank Account with deposit and withdraw methods.',
                'answer' => 'class BankAccount:\n    def __init__(self, account_number, initial_balance=0):\n        self.account_number = account_number\n        self.balance = initial_balance\n    \n    def deposit(self, amount):\n        if amount > 0:\n            self.balance += amount\n            print(f"Deposited {amount}. New balance: {self.balance}")\n    \n    def withdraw(self, amount):\n        if amount > 0 and amount <= self.balance:\n            self.balance -= amount\n            print(f"Withdrew {amount}. New balance: {self.balance}")\n        else:\n            print("Insufficient funds")\n    \n    def get_balance(self):\n        return self.balance',
                'chapter_name' => 'Object Oriented Programming', 'topic_name' => 'Class Implementation'
            ],
            [
                'question_text' => 'Explain database normalization and its advantages.',
                'answer' => 'Database Normalization is the process of organizing data to reduce redundancy and improve data integrity.\n\nAdvantages:\n1. Eliminates data redundancy\n2. Reduces storage space\n3. Maintains data consistency\n4. Easier to maintain and update\n5. Reduces insertion, deletion, and update anomalies\n6. Improves data integrity\n\nNormal Forms: 1NF, 2NF, 3NF, BCNF ensure progressive reduction of redundancy.',
                'chapter_name' => 'Database Management', 'topic_name' => 'Normalization'
            ]
        ];

        foreach ($threeMarkQuestions as $i => $question) {
            $questions[] = [
                'school_id' => $schoolId,
                'staff_id' => $starkId,
                'standard' => 12,
                'subject' => 'Computer Science',
                'chapter' => 'Chapter ' . (($i % 8) + 1),
                'chapter_name' => $question['chapter_name'],
                'topic_name' => $question['topic_name'],
                'question_type' => 'short_answer',
                'difficulty' => 'medium',
                'marks' => 3,
                'question_text' => $question['question_text'],
                'option_a' => null,
                'option_b' => null,
                'option_c' => null,
                'option_d' => null,
                'correct_answer' => null,
                'answer' => $question['answer'],
                'status' => 'approved',
                'admin_feedback' => 'Good 3-mark question',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s')
            ];
        }

        // Part IV: 5 Mark Questions (Long Answer) - 6 questions
        $fiveMarkQuestions = [
            [
                'question_text' => 'Write a comprehensive Python program to manage a student database using file operations.',
                'answer' => 'import json\n\nclass StudentDatabase:\n    def __init__(self, filename="students.json"):\n        self.filename = filename\n        self.students = self.load_data()\n    \n    def load_data(self):\n        try:\n            with open(self.filename, "r") as file:\n                return json.load(file)\n        except FileNotFoundError:\n            return []\n    \n    def save_data(self):\n        with open(self.filename, "w") as file:\n            json.dump(self.students, file, indent=2)\n    \n    def add_student(self, student_id, name, grade, subjects):\n        student = {\n            "id": student_id,\n            "name": name,\n            "grade": grade,\n            "subjects": subjects\n        }\n        self.students.append(student)\n        self.save_data()\n        print(f"Student {name} added successfully")\n    \n    def search_student(self, student_id):\n        for student in self.students:\n            if student["id"] == student_id:\n                return student\n        return None\n    \n    def display_all(self):\n        for student in self.students:\n            print(f"ID: {student[\'id\']}, Name: {student[\'name\']}, Grade: {student[\'grade\']}")\n\n# Usage\ndb = StudentDatabase()\ndb.add_student(101, "Alice", "A", ["Math", "Science"])\ndb.display_all()',
                'chapter_name' => 'File Handling', 'topic_name' => 'Database Operations'
            ],
            [
                'question_text' => 'Explain the complete software development life cycle (SDLC) with its phases.',
                'answer' => 'Software Development Life Cycle (SDLC) is a systematic approach to software development:\n\n1. PLANNING:\n   - Define project scope and objectives\n   - Resource allocation and timeline\n   - Risk assessment\n\n2. ANALYSIS:\n   - Gather and analyze requirements\n   - Create functional specifications\n   - Feasibility study\n\n3. DESIGN:\n   - System architecture design\n   - Database design\n   - User interface design\n   - Technical specifications\n\n4. IMPLEMENTATION:\n   - Code development\n   - Unit testing\n   - Integration of modules\n\n5. TESTING:\n   - System testing\n   - User acceptance testing\n   - Bug fixing and validation\n\n6. DEPLOYMENT:\n   - Production release\n   - User training\n   - System installation\n\n7. MAINTENANCE:\n   - Bug fixes and updates\n   - Performance monitoring\n   - Feature enhancements\n\nSDLC ensures systematic, quality software development with proper documentation and testing.',
                'chapter_name' => 'Software Engineering', 'topic_name' => 'SDLC'
            ],
            [
                'question_text' => 'Design and implement a complete stack data structure in Python with all operations.',
                'answer' => 'class Stack:\n    def __init__(self):\n        self.items = []\n        self.max_size = None\n    \n    def __init__(self, max_size=None):\n        self.items = []\n        self.max_size = max_size\n    \n    def is_empty(self):\n        return len(self.items) == 0\n    \n    def is_full(self):\n        if self.max_size is None:\n            return False\n        return len(self.items) >= self.max_size\n    \n    def push(self, item):\n        if self.is_full():\n            raise Exception("Stack Overflow")\n        self.items.append(item)\n        print(f"Pushed {item} to stack")\n    \n    def pop(self):\n        if self.is_empty():\n            raise Exception("Stack Underflow")\n        item = self.items.pop()\n        print(f"Popped {item} from stack")\n        return item\n    \n    def peek(self):\n        if self.is_empty():\n            raise Exception("Stack is empty")\n        return self.items[-1]\n    \n    def size(self):\n        return len(self.items)\n    \n    def display(self):\n        if self.is_empty():\n            print("Stack is empty")\n        else:\n            print("Stack contents:", self.items)\n\n# Usage Example\nstack = Stack(5)\nstack.push(10)\nstack.push(20)\nstack.push(30)\nstack.display()\nprint("Top element:", stack.peek())\nstack.pop()\nstack.display()',
                'chapter_name' => 'Data Structures', 'topic_name' => 'Stack Implementation'
            ]
        ];

        // Add more 5-mark questions
        $additionalFiveMark = [
            ['question_text' => 'Explain different types of network topologies with their advantages and disadvantages.', 'answer' => '1. BUS TOPOLOGY:\nAdvantages: Simple, cost-effective, easy to extend\nDisadvantages: Single point of failure, performance degrades with more nodes\n\n2. STAR TOPOLOGY:\nAdvantages: Easy to troubleshoot, failure of one node doesn\'t affect others\nDisadvantages: Central hub failure affects entire network, more cables required\n\n3. RING TOPOLOGY:\nAdvantages: Equal access to network, no collisions\nDisadvantages: Single point of failure, difficult to troubleshoot\n\n4. MESH TOPOLOGY:\nAdvantages: High reliability, multiple paths for data\nDisadvantages: Expensive, complex installation\n\n5. HYBRID TOPOLOGY:\nAdvantages: Flexible, scalable, fault tolerant\nDisadvantages: Complex design, expensive implementation', 'chapter_name' => 'Computer Networks', 'topic_name' => 'Network Topologies'],
            ['question_text' => 'Write a detailed Python program to implement binary search algorithm with complexity analysis.', 'answer' => 'def binary_search(arr, target):\n    left, right = 0, len(arr) - 1\n    comparisons = 0\n    \n    while left <= right:\n        comparisons += 1\n        mid = (left + right) // 2\n        \n        if arr[mid] == target:\n            print(f"Element found at index {mid} after {comparisons} comparisons")\n            return mid\n        elif arr[mid] < target:\n            left = mid + 1\n        else:\n            right = mid - 1\n    \n    print(f"Element not found after {comparisons} comparisons")\n    return -1\n\n# Recursive implementation\ndef binary_search_recursive(arr, target, left=0, right=None):\n    if right is None:\n        right = len(arr) - 1\n    \n    if left > right:\n        return -1\n    \n    mid = (left + right) // 2\n    \n    if arr[mid] == target:\n        return mid\n    elif arr[mid] < target:\n        return binary_search_recursive(arr, target, mid + 1, right)\n    else:\n        return binary_search_recursive(arr, target, left, mid - 1)\n\n# Time Complexity: O(log n)\n# Space Complexity: O(1) for iterative, O(log n) for recursive\n# Usage\nsorted_array = [2, 5, 8, 12, 16, 23, 38, 45, 56, 67, 78]\ntarget = 23\nresult = binary_search(sorted_array, target)', 'chapter_name' => 'Algorithms', 'topic_name' => 'Binary Search'],
            ['question_text' => 'Explain database transactions and ACID properties with examples.', 'answer' => 'DATABASE TRANSACTION:\nA transaction is a sequence of database operations that are treated as a single unit of work.\n\nACID PROPERTIES:\n\n1. ATOMICITY:\n   - All operations in a transaction succeed or all fail\n   - Example: Bank transfer - both debit and credit must happen or neither\n   \n2. CONSISTENCY:\n   - Database remains in valid state before and after transaction\n   - Example: Total money in bank remains same after transfer\n   \n3. ISOLATION:\n   - Concurrent transactions don\'t interfere with each other\n   - Example: Two people can\'t withdraw from same account simultaneously\n   \n4. DURABILITY:\n   - Committed changes are permanent even after system failure\n   - Example: Once transfer is confirmed, it survives power outage\n\nSQL TRANSACTION EXAMPLE:\nBEGIN TRANSACTION;\nUPDATE accounts SET balance = balance - 1000 WHERE account_id = 1;\nUPDATE accounts SET balance = balance + 1000 WHERE account_id = 2;\nCOMMIT;\n\nIf any operation fails, ROLLBACK undoes all changes.', 'chapter_name' => 'Database Management', 'topic_name' => 'Transactions']
        ];

        $fiveMarkQuestions = array_merge($fiveMarkQuestions, $additionalFiveMark);

        foreach ($fiveMarkQuestions as $i => $question) {
            $questions[] = [
                'school_id' => $schoolId,
                'staff_id' => $starkId,
                'standard' => 12,
                'subject' => 'Computer Science',
                'chapter' => 'Chapter ' . (($i % 8) + 1),
                'chapter_name' => $question['chapter_name'],
                'topic_name' => $question['topic_name'],
                'question_type' => 'long_answer',
                'difficulty' => 'hard',
                'marks' => 5,
                'question_text' => $question['question_text'],
                'option_a' => null,
                'option_b' => null,
                'option_c' => null,
                'option_d' => null,
                'correct_answer' => null,
                'answer' => $question['answer'],
                'status' => 'approved',
                'admin_feedback' => 'Excellent 5-mark question',
                'reviewed_by' => 1,
                'reviewed_at' => date('Y-m-d H:i:s')
            ];
        }

        $this->db->table('questions')->insertBatch($questions);
        echo "✅ Created " . count($questions) . " Computer Science HSC questions:\n";
        echo "   📝 15 MCQ (1 mark each) = 15 marks\n";
        echo "   📝 10 Short Answer (2 marks each) = 20 marks\n";
        echo "   📝 8 Medium Answer (3 marks each) = 24 marks\n";
        echo "   📝 6 Long Answer (5 marks each) = 30 marks\n";
        echo "   🎯 Total: 39 questions covering 89 marks\n";
    }
}
