<?php
/**
 * Create More Computer Science Questions for 12th Standard
 * This script adds comprehensive dummy questions across all chapters
 */

echo "🚀 CREATING MORE COMPUTER SCIENCE QUESTIONS\n";
echo "==========================================\n\n";

$pdo = new PDO('mysql:host=localhost;dbname=school', 'root', '');

// Get Stark's details
$stark = $pdo->query("SELECT id, school_id FROM users WHERE email = 'stark@gmail.com'")->fetch(PDO::FETCH_ASSOC);

if (!$stark) {
    echo "❌ Stark user not found!\n";
    exit(1);
}

$staffId = $stark['id'];
$schoolId = $stark['school_id'];

echo "👤 Adding questions for Stark (ID: {$staffId}, School: {$schoolId})\n\n";

// Define comprehensive question data
$questionData = [
    // Chapter 1: Python Fundamentals - More MCQs (1 mark each)
    [
        'chapter' => 'Chapter 1',
        'chapter_name' => 'Python Fundamentals',
        'topic_name' => 'Data Types',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'Which of the following is an immutable data type in Python?',
        'option_a' => 'List',
        'option_b' => 'Dictionary',
        'option_c' => 'Tuple',
        'option_d' => 'Set',
        'correct_answer' => 'c'
    ],
    [
        'chapter' => 'Chapter 1',
        'chapter_name' => 'Python Fundamentals',
        'topic_name' => 'Variables',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'What is the correct way to declare a variable in Python?',
        'option_a' => 'int x = 5',
        'option_b' => 'x = 5',
        'option_c' => 'var x = 5',
        'option_d' => 'declare x = 5',
        'correct_answer' => 'b'
    ],
    [
        'chapter' => 'Chapter 1',
        'chapter_name' => 'Python Fundamentals',
        'topic_name' => 'Operators',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'What is the output of 10 // 3 in Python?',
        'option_a' => '3.33',
        'option_b' => '3',
        'option_c' => '4',
        'option_d' => '1',
        'correct_answer' => 'b'
    ],
    [
        'chapter' => 'Chapter 1',
        'chapter_name' => 'Python Fundamentals',
        'topic_name' => 'String Operations',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'Which method is used to convert a string to uppercase?',
        'option_a' => 'upper()',
        'option_b' => 'uppercase()',
        'option_c' => 'toUpper()',
        'option_d' => 'capitalize()',
        'correct_answer' => 'a'
    ],
    [
        'chapter' => 'Chapter 1',
        'chapter_name' => 'Python Fundamentals',
        'topic_name' => 'Input/Output',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'Which function is used to take input from user in Python?',
        'option_a' => 'get()',
        'option_b' => 'input()',
        'option_c' => 'read()',
        'option_d' => 'scan()',
        'correct_answer' => 'b'
    ],

    // Chapter 2: Control Structures - MCQs
    [
        'chapter' => 'Chapter 2',
        'chapter_name' => 'Control Structures',
        'topic_name' => 'Conditional Statements',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'Which keyword is used for conditional statements in Python?',
        'option_a' => 'if',
        'option_b' => 'when',
        'option_c' => 'condition',
        'option_d' => 'check',
        'correct_answer' => 'a'
    ],
    [
        'chapter' => 'Chapter 2',
        'chapter_name' => 'Control Structures',
        'topic_name' => 'Loops',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'Which loop is used when the number of iterations is known?',
        'option_a' => 'while loop',
        'option_b' => 'for loop',
        'option_c' => 'do-while loop',
        'option_d' => 'repeat loop',
        'correct_answer' => 'b'
    ],
    [
        'chapter' => 'Chapter 2',
        'chapter_name' => 'Control Structures',
        'topic_name' => 'Break and Continue',
        'question_type' => 'multiple_choice',
        'difficulty' => 'medium',
        'marks' => 1,
        'question_text' => 'What does the continue statement do in a loop?',
        'option_a' => 'Exits the loop',
        'option_b' => 'Skips current iteration',
        'option_c' => 'Restarts the loop',
        'option_d' => 'Pauses the loop',
        'correct_answer' => 'b'
    ],

    // Chapter 3: Functions - MCQs
    [
        'chapter' => 'Chapter 3',
        'chapter_name' => 'Functions',
        'topic_name' => 'Function Definition',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'Which keyword is used to define a function in Python?',
        'option_a' => 'function',
        'option_b' => 'def',
        'option_c' => 'define',
        'option_d' => 'func',
        'correct_answer' => 'b'
    ],
    [
        'chapter' => 'Chapter 3',
        'chapter_name' => 'Functions',
        'topic_name' => 'Return Statement',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'What happens if a function does not have a return statement?',
        'option_a' => 'Error occurs',
        'option_b' => 'Returns None',
        'option_c' => 'Returns 0',
        'option_d' => 'Returns empty string',
        'correct_answer' => 'b'
    ],

    // Chapter 4: Data Structures - MCQs
    [
        'chapter' => 'Chapter 4',
        'chapter_name' => 'Data Structures',
        'topic_name' => 'Lists',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'Which method adds an element to the end of a list?',
        'option_a' => 'add()',
        'option_b' => 'append()',
        'option_c' => 'insert()',
        'option_d' => 'push()',
        'correct_answer' => 'b'
    ],
    [
        'chapter' => 'Chapter 4',
        'chapter_name' => 'Data Structures',
        'topic_name' => 'Dictionaries',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'Which symbol is used to create a dictionary in Python?',
        'option_a' => '[]',
        'option_b' => '()',
        'option_c' => '{}',
        'option_d' => '<>',
        'correct_answer' => 'c'
    ],
    [
        'chapter' => 'Chapter 4',
        'chapter_name' => 'Data Structures',
        'topic_name' => 'Tuples',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'Can we modify elements of a tuple after creation?',
        'option_a' => 'Yes, always',
        'option_b' => 'No, tuples are immutable',
        'option_c' => 'Only with special methods',
        'option_d' => 'Only the first element',
        'correct_answer' => 'b'
    ],

    // Chapter 5: File Handling - MCQs
    [
        'chapter' => 'Chapter 5',
        'chapter_name' => 'File Handling',
        'topic_name' => 'File Operations',
        'question_type' => 'multiple_choice',
        'difficulty' => 'easy',
        'marks' => 1,
        'question_text' => 'Which mode opens a file for reading in Python?',
        'option_a' => 'w',
        'option_b' => 'r',
        'option_c' => 'a',
        'option_d' => 'x',
        'correct_answer' => 'b'
    ],
    [
        'chapter' => 'Chapter 5',
        'chapter_name' => 'File Handling',
        'topic_name' => 'CSV Files',
        'question_type' => 'multiple_choice',
        'difficulty' => 'medium',
        'marks' => 1,
        'question_text' => 'Which module is used to work with CSV files in Python?',
        'option_a' => 'csv',
        'option_b' => 'file',
        'option_c' => 'data',
        'option_d' => 'excel',
        'correct_answer' => 'a'
    ],

    // Short Answer Questions (2 marks each)
    [
        'chapter' => 'Chapter 1',
        'chapter_name' => 'Python Fundamentals',
        'topic_name' => 'Data Types',
        'question_type' => 'short_answer',
        'difficulty' => 'easy',
        'marks' => 2,
        'question_text' => 'List any four built-in data types in Python with examples.',
        'answer' => '1. int - Integer numbers (e.g., 5, -3, 100)\n2. float - Decimal numbers (e.g., 3.14, -2.5)\n3. str - Strings (e.g., "Hello", \'Python\')\n4. bool - Boolean values (True, False)'
    ],
    [
        'chapter' => 'Chapter 1',
        'chapter_name' => 'Python Fundamentals',
        'topic_name' => 'Variables',
        'question_type' => 'short_answer',
        'difficulty' => 'easy',
        'marks' => 2,
        'question_text' => 'What are the rules for naming variables in Python?',
        'answer' => '1. Must start with letter or underscore\n2. Can contain letters, numbers, and underscores\n3. Case sensitive\n4. Cannot use Python keywords\n5. No spaces allowed'
    ],
    [
        'chapter' => 'Chapter 2',
        'chapter_name' => 'Control Structures',
        'topic_name' => 'Conditional Statements',
        'question_type' => 'short_answer',
        'difficulty' => 'medium',
        'marks' => 2,
        'question_text' => 'Write a Python program to check if a number is positive, negative, or zero.',
        'answer' => 'num = int(input("Enter a number: "))\nif num > 0:\n    print("Positive")\nelif num < 0:\n    print("Negative")\nelse:\n    print("Zero")'
    ],
    [
        'chapter' => 'Chapter 2',
        'chapter_name' => 'Control Structures',
        'topic_name' => 'Loops',
        'question_type' => 'short_answer',
        'difficulty' => 'medium',
        'marks' => 2,
        'question_text' => 'Write a Python program to print first 10 natural numbers using for loop.',
        'answer' => 'for i in range(1, 11):\n    print(i)\n\n# Alternative:\nfor i in range(10):\n    print(i + 1)'
    ],
    [
        'chapter' => 'Chapter 3',
        'chapter_name' => 'Functions',
        'topic_name' => 'Function Parameters',
        'question_type' => 'short_answer',
        'difficulty' => 'medium',
        'marks' => 2,
        'question_text' => 'What is the difference between parameters and arguments in Python functions?',
        'answer' => 'Parameters: Variables defined in function definition (formal parameters)\nArguments: Actual values passed to function when called (actual parameters)\n\nExample:\ndef add(a, b):  # a, b are parameters\n    return a + b\n\nresult = add(5, 3)  # 5, 3 are arguments'
    ],

    // More Short Answer Questions (2 marks each)
    [
        'chapter' => 'Chapter 4',
        'chapter_name' => 'Data Structures',
        'topic_name' => 'Lists',
        'question_type' => 'short_answer',
        'difficulty' => 'medium',
        'marks' => 2,
        'question_text' => 'Write Python code to remove duplicates from a list.',
        'answer' => 'Method 1: Using set\noriginal_list = [1, 2, 2, 3, 4, 4, 5]\nunique_list = list(set(original_list))\n\nMethod 2: Using loop\nunique_list = []\nfor item in original_list:\n    if item not in unique_list:\n        unique_list.append(item)'
    ],
    [
        'chapter' => 'Chapter 4',
        'chapter_name' => 'Data Structures',
        'topic_name' => 'Dictionaries',
        'question_type' => 'short_answer',
        'difficulty' => 'medium',
        'marks' => 2,
        'question_text' => 'How do you add and remove elements from a dictionary in Python?',
        'answer' => 'Adding elements:\ndict_name[key] = value\ndict_name.update({key: value})\n\nRemoving elements:\ndel dict_name[key]\ndict_name.pop(key)\ndict_name.popitem()  # removes last item'
    ],
    [
        'chapter' => 'Chapter 5',
        'chapter_name' => 'File Handling',
        'topic_name' => 'Text Files',
        'question_type' => 'short_answer',
        'difficulty' => 'medium',
        'marks' => 2,
        'question_text' => 'Write Python code to count the number of lines in a text file.',
        'answer' => 'Method 1:\nwith open("file.txt", "r") as file:\n    lines = file.readlines()\n    print(f"Number of lines: {len(lines)}")\n\nMethod 2:\nwith open("file.txt", "r") as file:\n    count = sum(1 for line in file)\n    print(f"Number of lines: {count}")'
    ],

    // Long Answer Questions (5 marks each)
    [
        'chapter' => 'Chapter 1',
        'chapter_name' => 'Python Fundamentals',
        'topic_name' => 'Programming Concepts',
        'question_type' => 'long_answer',
        'difficulty' => 'hard',
        'marks' => 5,
        'question_text' => 'Write a comprehensive Python program to create a simple calculator that performs basic arithmetic operations.',
        'answer' => 'def calculator():\n    print("Simple Calculator")\n    print("Operations: +, -, *, /, %, **")\n    \n    while True:\n        try:\n            num1 = float(input("Enter first number: "))\n            operator = input("Enter operator (+, -, *, /, %, **): ")\n            num2 = float(input("Enter second number: "))\n            \n            if operator == "+":\n                result = num1 + num2\n            elif operator == "-":\n                result = num1 - num2\n            elif operator == "*":\n                result = num1 * num2\n            elif operator == "/":\n                if num2 != 0:\n                    result = num1 / num2\n                else:\n                    print("Error: Division by zero!")\n                    continue\n            elif operator == "%":\n                result = num1 % num2\n            elif operator == "**":\n                result = num1 ** num2\n            else:\n                print("Invalid operator!")\n                continue\n                \n            print(f"Result: {num1} {operator} {num2} = {result}")\n            \n            choice = input("Continue? (y/n): ")\n            if choice.lower() != "y":\n                break\n                \n        except ValueError:\n            print("Invalid input! Please enter numbers only.")\n        except Exception as e:\n            print(f"Error: {e}")\n\ncalculator()'
    ],
    [
        'chapter' => 'Chapter 2',
        'chapter_name' => 'Control Structures',
        'topic_name' => 'Pattern Programming',
        'question_type' => 'long_answer',
        'difficulty' => 'hard',
        'marks' => 5,
        'question_text' => 'Write a Python program to print various number patterns using nested loops.',
        'answer' => '# Pattern 1: Right Triangle\nprint("Pattern 1: Right Triangle")\nn = 5\nfor i in range(1, n+1):\n    for j in range(1, i+1):\n        print(j, end=" ")\n    print()\n\n# Pattern 2: Pyramid\nprint("\\nPattern 2: Pyramid")\nfor i in range(1, n+1):\n    # Print spaces\n    for j in range(n-i):\n        print(" ", end="")\n    # Print numbers\n    for j in range(1, i+1):\n        print(j, end=" ")\n    print()\n\n# Pattern 3: Diamond\nprint("\\nPattern 3: Diamond")\n# Upper half\nfor i in range(1, n+1):\n    for j in range(n-i):\n        print(" ", end="")\n    for j in range(1, i+1):\n        print("*", end=" ")\n    print()\n# Lower half\nfor i in range(n-1, 0, -1):\n    for j in range(n-i):\n        print(" ", end="")\n    for j in range(1, i+1):\n        print("*", end=" ")\n    print()'
    ],
    [
        'chapter' => 'Chapter 3',
        'chapter_name' => 'Functions',
        'topic_name' => 'Advanced Functions',
        'question_type' => 'long_answer',
        'difficulty' => 'hard',
        'marks' => 5,
        'question_text' => 'Create a Python program with functions to manage a student grade system.',
        'answer' => 'def add_student(students, name, grades):\n    """Add a new student with grades"""\n    students[name] = grades\n    print(f"Student {name} added successfully!")\n\ndef calculate_average(grades):\n    """Calculate average of grades"""\n    return sum(grades) / len(grades) if grades else 0\n\ndef get_grade_letter(average):\n    """Convert numeric average to letter grade"""\n    if average >= 90:\n        return "A"\n    elif average >= 80:\n        return "B"\n    elif average >= 70:\n        return "C"\n    elif average >= 60:\n        return "D"\n    else:\n        return "F"\n\ndef display_student_info(students, name):\n    """Display complete student information"""\n    if name in students:\n        grades = students[name]\n        avg = calculate_average(grades)\n        letter = get_grade_letter(avg)\n        print(f"Student: {name}")\n        print(f"Grades: {grades}")\n        print(f"Average: {avg:.2f}")\n        print(f"Letter Grade: {letter}")\n    else:\n        print("Student not found!")\n\ndef main():\n    students = {}\n    \n    while True:\n        print("\\n1. Add Student")\n        print("2. View Student")\n        print("3. Exit")\n        \n        choice = input("Enter choice: ")\n        \n        if choice == "1":\n            name = input("Enter student name: ")\n            grades = list(map(float, input("Enter grades (space-separated): ").split()))\n            add_student(students, name, grades)\n        elif choice == "2":\n            name = input("Enter student name: ")\n            display_student_info(students, name)\n        elif choice == "3":\n            break\n        else:\n            print("Invalid choice!")\n\nif __name__ == "__main__":\n    main()'
    ],
    [
        'chapter' => 'Chapter 4',
        'chapter_name' => 'Data Structures',
        'topic_name' => 'Advanced Data Manipulation',
        'question_type' => 'long_answer',
        'difficulty' => 'hard',
        'marks' => 5,
        'question_text' => 'Write a Python program to implement a simple library management system using lists and dictionaries.',
        'answer' => 'class LibraryManagement:\n    def __init__(self):\n        self.books = []\n        self.issued_books = {}\n    \n    def add_book(self, book_id, title, author):\n        """Add a new book to library"""\n        book = {\n            "id": book_id,\n            "title": title,\n            "author": author,\n            "available": True\n        }\n        self.books.append(book)\n        print(f"Book \'{title}\' added successfully!")\n    \n    def display_books(self):\n        """Display all books"""\n        print("\\nLibrary Books:")\n        print("-" * 50)\n        for book in self.books:\n            status = "Available" if book["available"] else "Issued"\n            print(f"ID: {book[\'id\']}, Title: {book[\'title\']}, Author: {book[\'author\']}, Status: {status}")\n    \n    def issue_book(self, book_id, student_name):\n        """Issue a book to student"""\n        for book in self.books:\n            if book["id"] == book_id:\n                if book["available"]:\n                    book["available"] = False\n                    self.issued_books[book_id] = student_name\n                    print(f"Book \'{book[\'title\']}\' issued to {student_name}")\n                    return\n                else:\n                    print("Book is already issued!")\n                    return\n        print("Book not found!")\n    \n    def return_book(self, book_id):\n        """Return a book"""\n        if book_id in self.issued_books:\n            for book in self.books:\n                if book["id"] == book_id:\n                    book["available"] = True\n                    student = self.issued_books.pop(book_id)\n                    print(f"Book \'{book[\'title\']}\' returned by {student}")\n                    return\n        print("Book was not issued or invalid book ID!")\n    \n    def search_book(self, title):\n        """Search book by title"""\n        found = False\n        for book in self.books:\n            if title.lower() in book["title"].lower():\n                status = "Available" if book["available"] else "Issued"\n                print(f"Found: {book[\'title\']} by {book[\'author\']} - {status}")\n                found = True\n        if not found:\n            print("No books found with that title!")\n\n# Usage example\nlibrary = LibraryManagement()\nlibrary.add_book(1, "Python Programming", "John Doe")\nlibrary.add_book(2, "Data Structures", "Jane Smith")\nlibrary.display_books()\nlibrary.issue_book(1, "Alice")\nlibrary.display_books()\nlibrary.return_book(1)\nlibrary.search_book("Python")'
    ],
    [
        'chapter' => 'Chapter 5',
        'chapter_name' => 'File Handling',
        'topic_name' => 'File Processing',
        'question_type' => 'long_answer',
        'difficulty' => 'hard',
        'marks' => 5,
        'question_text' => 'Create a Python program to process student data from a CSV file and generate a report.',
        'answer' => 'import csv\n\ndef read_student_data(filename):\n    """Read student data from CSV file"""\n    students = []\n    try:\n        with open(filename, "r") as file:\n            reader = csv.DictReader(file)\n            for row in reader:\n                # Convert grades to integers\n                row["math"] = int(row["math"])\n                row["science"] = int(row["science"])\n                row["english"] = int(row["english"])\n                students.append(row)\n        return students\n    except FileNotFoundError:\n        print(f"File {filename} not found!")\n        return []\n    except Exception as e:\n        print(f"Error reading file: {e}")\n        return []\n\ndef calculate_statistics(students):\n    """Calculate various statistics"""\n    if not students:\n        return None\n    \n    total_students = len(students)\n    math_scores = [s["math"] for s in students]\n    science_scores = [s["science"] for s in students]\n    english_scores = [s["english"] for s in students]\n    \n    stats = {\n        "total_students": total_students,\n        "math_avg": sum(math_scores) / total_students,\n        "science_avg": sum(science_scores) / total_students,\n        "english_avg": sum(english_scores) / total_students,\n        "math_highest": max(math_scores),\n        "science_highest": max(science_scores),\n        "english_highest": max(english_scores)\n    }\n    return stats\n\ndef generate_report(students, output_file):\n    """Generate detailed report"""\n    stats = calculate_statistics(students)\n    \n    with open(output_file, "w") as file:\n        file.write("STUDENT PERFORMANCE REPORT\\n")\n        file.write("=" * 40 + "\\n\\n")\n        \n        # Overall statistics\n        file.write(f"Total Students: {stats[\'total_students\']}\\n")\n        file.write(f"Average Scores:\\n")\n        file.write(f"  Math: {stats[\'math_avg\']:.2f}\\n")\n        file.write(f"  Science: {stats[\'science_avg\']:.2f}\\n")\n        file.write(f"  English: {stats[\'english_avg\']:.2f}\\n\\n")\n        \n        file.write(f"Highest Scores:\\n")\n        file.write(f"  Math: {stats[\'math_highest\']}\\n")\n        file.write(f"  Science: {stats[\'science_highest\']}\\n")\n        file.write(f"  English: {stats[\'english_highest\']}\\n\\n")\n        \n        # Individual student details\n        file.write("INDIVIDUAL STUDENT DETAILS:\\n")\n        file.write("-" * 40 + "\\n")\n        \n        for student in students:\n            total = student["math"] + student["science"] + student["english"]\n            average = total / 3\n            \n            file.write(f"Name: {student[\'name\']}\\n")\n            file.write(f"Math: {student[\'math\']}, Science: {student[\'science\']}, English: {student[\'english\']}\\n")\n            file.write(f"Total: {total}, Average: {average:.2f}\\n")\n            file.write("-" * 20 + "\\n")\n    \n    print(f"Report generated successfully: {output_file}")\n\ndef create_sample_data():\n    """Create sample CSV file for testing"""\n    sample_data = [\n        ["name", "math", "science", "english"],\n        ["Alice", "85", "90", "88"],\n        ["Bob", "78", "82", "85"],\n        ["Charlie", "92", "88", "90"],\n        ["Diana", "88", "85", "92"]\n    ]\n    \n    with open("students.csv", "w", newline="") as file:\n        writer = csv.writer(file)\n        writer.writerows(sample_data)\n    print("Sample data file created: students.csv")\n\n# Main execution\nif __name__ == "__main__":\n    # Create sample data\n    create_sample_data()\n    \n    # Process the data\n    students = read_student_data("students.csv")\n    if students:\n        generate_report(students, "student_report.txt")\n        print("\\nProcessing completed successfully!")\n    else:\n        print("No data to process!")'
    ]
];

echo "📝 Preparing to insert " . count($questionData) . " questions...\n\n";

// Insert questions
$insertedCount = 0;
$stmt = $pdo->prepare("
    INSERT INTO questions (
        school_id, staff_id, standard, subject, chapter, chapter_name, topic_name,
        question_type, difficulty, marks, question_text, option_a, option_b, 
        option_c, option_d, correct_answer, answer, status, admin_feedback, 
        reviewed_by, reviewed_at, created_at, updated_at
    ) VALUES (
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
    )
");

foreach ($questionData as $question) {
    try {
        $stmt->execute([
            $schoolId,                                    // school_id
            $staffId,                                     // staff_id
            '12',                                         // standard
            'Computer Science',                           // subject
            $question['chapter'],                         // chapter
            $question['chapter_name'],                    // chapter_name
            $question['topic_name'],                      // topic_name
            $question['question_type'],                   // question_type
            $question['difficulty'],                      // difficulty
            $question['marks'],                           // marks
            $question['question_text'],                   // question_text
            $question['option_a'] ?? null,               // option_a
            $question['option_b'] ?? null,               // option_b
            $question['option_c'] ?? null,               // option_c
            $question['option_d'] ?? null,               // option_d
            $question['correct_answer'] ?? null,         // correct_answer
            $question['answer'] ?? null,                 // answer
            'approved',                                   // status
            'Auto-approved dummy question',               // admin_feedback
            1,                                            // reviewed_by (admin)
            date('Y-m-d H:i:s'),                         // reviewed_at
            date('Y-m-d H:i:s'),                         // created_at
            date('Y-m-d H:i:s')                          // updated_at
        ]);
        
        $insertedCount++;
        echo "✅ Added: {$question['chapter_name']} - {$question['question_text']}\n";
        
    } catch (Exception $e) {
        echo "❌ Error inserting question: " . $e->getMessage() . "\n";
    }
}

echo "\n" . str_repeat("=", 60) . "\n";
echo "🎉 SUCCESSFULLY ADDED {$insertedCount} QUESTIONS!\n";
echo "📊 Summary:\n";

// Get updated counts
$counts = $pdo->query("
    SELECT 
        question_type,
        difficulty,
        COUNT(*) as count
    FROM questions 
    WHERE staff_id = {$staffId} 
    AND subject = 'Computer Science' 
    AND status = 'approved'
    GROUP BY question_type, difficulty
    ORDER BY question_type, difficulty
")->fetchAll(PDO::FETCH_ASSOC);

foreach ($counts as $count) {
    echo "   • {$count['question_type']} ({$count['difficulty']}): {$count['count']} questions\n";
}

$total = $pdo->query("
    SELECT COUNT(*) 
    FROM questions 
    WHERE staff_id = {$staffId} 
    AND subject = 'Computer Science' 
    AND status = 'approved'
")->fetchColumn();

echo "\n📈 Total Computer Science Questions: {$total}\n";
echo "🎓 Ready for question paper creation!\n";
?>
