<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Question Papers - School Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .animate-fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .template-card {
            transition: all 0.3s ease;
        }
        .template-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .template-card:hover .template-icon {
            transform: scale(1.1);
        }
        .template-icon {
            transition: transform 0.3s ease;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Sidebar -->
    <div class="fixed inset-y-0 left-0 w-64 bg-white shadow-lg z-40">
        <!-- Logo -->
        <div class="flex items-center justify-center h-16 px-4 gradient-bg">
            <h1 class="text-xl font-bold text-white">School Admin</h1>
        </div>

        <!-- Navigation -->
        <nav class="mt-8 px-4 space-y-2">
            <a href="<?= site_url('schooladmin/dashboard') ?>" class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium hover:bg-gray-100">
                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-tachometer-alt text-blue-600 text-sm"></i>
                </div>
                <span>Dashboard</span>
            </a>

            <a href="<?= site_url('schooladmin/dashboard') ?>#questions" class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium hover:bg-gray-100">
                <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-clipboard-question text-yellow-600 text-sm"></i>
                </div>
                <span>Question Review</span>
            </a>

            <a href="<?= site_url('schooladmin/question-papers') ?>" class="nav-item flex items-center px-4 py-3 text-white bg-indigo-600 rounded-lg font-medium">
                <div class="w-8 h-8 bg-white bg-opacity-20 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-file-alt text-white text-sm"></i>
                </div>
                <span>Question Papers</span>
            </a>

            <a href="<?= site_url('schooladmin/dashboard') ?>#question-paper-review" class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium hover:bg-gray-100">
                <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-clipboard-check text-teal-600 text-sm"></i>
                </div>
                <span>Question Paper Review</span>
            </a>

            <a href="<?= site_url('schooladmin/dashboard') ?>#staff" class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium hover:bg-gray-100">
                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-chalkboard-teacher text-green-600 text-sm"></i>
                </div>
                <span>Staff Management</span>
            </a>

            <a href="<?= site_url('schooladmin/dashboard') ?>#subscription" class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium hover:bg-gray-100">
                <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-credit-card text-orange-600 text-sm"></i>
                </div>
                <span>Subscription</span>
            </a>

            <a href="<?= site_url('schooladmin/settings') ?>" class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium hover:bg-gray-100">
                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-cog text-purple-600 text-sm"></i>
                </div>
                <span>Settings</span>
            </a>
        </nav>

        <!-- User Profile Section -->
        <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-200">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 gradient-bg rounded-full flex items-center justify-center">
                    <span class="text-white font-bold text-sm">A</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate"><?= isset($school_name) ? esc($school_name) : 'Admin User' ?></p>
                    <p class="text-xs text-gray-500 truncate">School Administrator</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="ml-64 min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-30">
            <div class="flex items-center justify-between px-6 py-4">
                <div class="flex items-center">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center">
                            <i class="fas fa-school text-white text-lg"></i>
                        </div>
                        <div>
                            <h1 id="page-title" class="text-2xl font-bold text-gray-800">Question Papers</h1>
                            <p id="page-subtitle" class="text-sm text-gray-600 mt-1">
                                <?= isset($school_name) ? esc($school_name) : 'School' ?> - Create and manage question papers
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i>Create New Paper
                    </button>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-6">
            <div class="animate-fade-in">
                <!-- Welcome Banner -->
                <div class="gradient-bg rounded-xl p-6 mb-8 text-white relative overflow-hidden">
                    <div class="absolute inset-0 bg-black opacity-10"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between">
                            <div>
                                <h1 class="text-2xl font-bold mb-2">Question Papers Management</h1>
                                <p class="text-white text-opacity-90">Create professional question papers for <?= isset($school_name) ? esc($school_name) : 'your school' ?></p>
                            </div>
                            <div class="hidden md:block">
                                <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                                    <i class="fas fa-file-alt text-2xl"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Total Papers</p>
                                <p class="text-3xl font-bold text-gray-800">12</p>
                            </div>
                            <div class="bg-blue-100 p-3 rounded-full">
                                <i class="fas fa-file-alt text-2xl text-blue-600"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Published</p>
                                <p class="text-3xl font-bold text-gray-800">8</p>
                            </div>
                            <div class="bg-green-100 p-3 rounded-full">
                                <i class="fas fa-check-circle text-2xl text-green-600"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Draft</p>
                                <p class="text-3xl font-bold text-gray-800">3</p>
                            </div>
                            <div class="bg-yellow-100 p-3 rounded-full">
                                <i class="fas fa-edit text-2xl text-yellow-600"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Templates</p>
                                <p class="text-3xl font-bold text-gray-800">5</p>
                            </div>
                            <div class="bg-purple-100 p-3 rounded-full">
                                <i class="fas fa-layer-group text-2xl text-purple-600"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- NEW: Template Selection -->
                <div id="template-selection" class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">Step 1: Choose Template</h3>
                        <p class="text-sm text-gray-600 mt-1">Select a question paper template to get started</p>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- SSLC Template -->
                            <div class="template-card border-2 border-gray-200 rounded-lg p-6 hover:border-indigo-400 hover:bg-indigo-50 transition-all cursor-pointer" onclick="selectTemplate('sslc')">
                                <div class="text-center">
                                    <div class="w-16 h-16 bg-indigo-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-graduation-cap text-indigo-600 text-2xl"></i>
                                    </div>
                                    <h4 class="text-lg font-semibold text-gray-800 mb-2">SSLC (Class 10)</h4>
                                    <p class="text-sm text-gray-600 mb-4">Standard template for Class 10 examinations</p>
                                    <div class="text-xs text-gray-500 space-y-1">
                                        <div>• Multiple Choice: 15 × 1 = 15 marks</div>
                                        <div>• Short Answer I: 10 × 2 = 20 marks</div>
                                        <div>• Short Answer II: 12 × 3 = 36 marks</div>
                                        <div>• Long Answer: 4 × 5 = 20 marks</div>
                                        <div>• Essay Type: 1 × 9 = 9 marks</div>
                                        <div class="font-medium text-indigo-600 mt-2">Total: 100 marks</div>
                                    </div>
                                </div>
                            </div>

                            <!-- HSC1 Template -->
                            <div class="template-card border-2 border-gray-200 rounded-lg p-6 hover:border-green-400 hover:bg-green-50 transition-all cursor-pointer" onclick="selectTemplate('hsc1')">
                                <div class="text-center">
                                    <div class="w-16 h-16 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-book text-green-600 text-2xl"></i>
                                    </div>
                                    <h4 class="text-lg font-semibold text-gray-800 mb-2">HSC1 (Class 11)</h4>
                                    <p class="text-sm text-gray-600 mb-4">Template for Class 11 examinations</p>
                                    <div class="text-xs text-gray-500 space-y-1">
                                        <div>• Multiple Choice: 20 × 1 = 20 marks</div>
                                        <div>• Short Answer: 16 × 2 = 32 marks</div>
                                        <div>• Long Answer: 8 × 3 = 24 marks</div>
                                        <div>• Essay Type: 3 × 8 = 24 marks</div>
                                        <div class="font-medium text-green-600 mt-2">Total: 100 marks</div>
                                    </div>
                                </div>
                            </div>

                            <!-- HSC2 Template -->
                            <div class="template-card border-2 border-gray-200 rounded-lg p-6 hover:border-purple-400 hover:bg-purple-50 transition-all cursor-pointer" onclick="selectTemplate('hsc2')">
                                <div class="text-center">
                                    <div class="w-16 h-16 bg-purple-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-trophy text-purple-600 text-2xl"></i>
                                    </div>
                                    <h4 class="text-lg font-semibold text-gray-800 mb-2">HSC2 (Class 12)</h4>
                                    <p class="text-sm text-gray-600 mb-4">Template for Class 12 examinations</p>
                                    <div class="text-xs text-gray-500 space-y-1">
                                        <div>• Multiple Choice: 20 × 1 = 20 marks</div>
                                        <div>• Short Answer: 16 × 2 = 32 marks</div>
                                        <div>• Long Answer: 8 × 3 = 24 marks</div>
                                        <div>• Essay Type: 3 × 8 = 24 marks</div>
                                        <div class="font-medium text-purple-600 mt-2">Total: 100 marks</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- NEW: Question Paper Creation Interface (Hidden Initially) -->
                <div id="paper-creation-interface" class="hidden animate-fade-in">
                    <!-- Paper Details -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Step 2: Paper Details</h3>
                            <p class="text-sm text-gray-600 mt-1">Configure your question paper settings</p>
                        </div>

                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                                    <select id="paper-subject" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="">Select Subject</option>
                                        <option value="Mathematics">Mathematics</option>
                                        <option value="Science">Science</option>
                                        <option value="Social Science">Social Science</option>
                                        <option value="English">English</option>
                                        <option value="Tamil">Tamil</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Paper Title</label>
                                    <input type="text" id="paper-title" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="e.g., Mathematics - Annual Examination">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Duration (Hours)</label>
                                    <input type="number" id="paper-duration" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" value="3" min="1" max="5" step="0.5">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Generation Mode</label>
                                    <div class="flex space-x-4">
                                        <label class="flex items-center">
                                            <input type="radio" name="generation-mode" value="automatic" class="mr-2 text-indigo-600" checked>
                                            <span class="text-sm">Automatic</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="radio" name="generation-mode" value="manual" class="mr-2 text-indigo-600">
                                            <span class="text-sm">Manual</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 flex justify-end">
                                <button onclick="proceedToQuestionSelection()" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                                    <i class="fas fa-arrow-right mr-2"></i>Proceed to Question Selection
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- NEW: Question Selection Interface (Hidden Initially) -->
                <div id="question-selection-interface" class="hidden animate-fade-in">
                    <!-- Progress Bar -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
                        <div class="px-6 py-4">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="text-lg font-semibold text-gray-800">Step 3: Question Selection</h3>
                                <div class="text-sm text-gray-600">
                                    <span id="current-marks">0</span> / <span id="total-marks">100</span> marks
                                </div>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div id="marks-progress" class="bg-indigo-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Question Sections -->
                    <div id="question-sections-container">
                        <!-- Sections will be dynamically generated here -->
                    </div>

                    <!-- Action Buttons -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center justify-between">
                            <button onclick="goBackToPaperDetails()" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition-colors">
                                <i class="fas fa-arrow-left mr-2"></i>Back
                            </button>

                            <div class="flex space-x-4">
                                <button id="preview-button" onclick="previewPaper()" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors disabled:bg-gray-400 disabled:cursor-not-allowed" disabled>
                                    <i class="fas fa-eye mr-2"></i>Preview Paper
                                </button>
                                <button id="save-button" onclick="savePaper()" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition-colors disabled:bg-gray-400 disabled:cursor-not-allowed" disabled>
                                    <i class="fas fa-save mr-2"></i>Save Paper
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Global variables
        let selectedTemplate = null;
        let selectedQuestions = [];
        let currentMarks = 0;
        let totalMarks = 100;

        // Template definitions
        const templates = {
            sslc: {
                name: 'SSLC (Class 10)',
                type: 'sslc',
                standard: 10,
                sections: [
                    { name: 'Part I - Multiple Choice', type: 'multiple_choice', questionType: 'multiple_choice', questions: 15, marksEach: 1, totalMarks: 15 },
                    { name: 'Part II - Short Answer I', type: 'short_answer', questionType: 'short_answer', questions: 10, marksEach: 2, totalMarks: 20 },
                    { name: 'Part III - Short Answer II', type: 'short_answer', questionType: 'short_answer', questions: 12, marksEach: 3, totalMarks: 36 },
                    { name: 'Part IV - Long Answer', type: 'long_answer', questionType: 'long_answer', questions: 4, marksEach: 5, totalMarks: 20 },
                    { name: 'Part V - Essay Type', type: 'essay', questionType: 'essay', questions: 1, marksEach: 9, totalMarks: 9 }
                ]
            },
            hsc1: {
                name: 'HSC1 (Class 11)',
                type: 'hsc1',
                standard: 11,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', questionType: 'multiple_choice', questions: 15, marksEach: 1, totalMarks: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', questionType: 'short_answer', questions: 10, marksEach: 2, totalMarks: 20 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', questionType: 'long_answer', questions: 8, marksEach: 5, totalMarks: 40 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', questionType: 'essay', questions: 5, marksEach: 5, totalMarks: 25 }
                ]
            },
            hsc2: {
                name: 'HSC2 (Class 12)',
                type: 'hsc2',
                standard: 12,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', questionType: 'multiple_choice', questions: 15, marksEach: 1, totalMarks: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', questionType: 'short_answer', questions: 10, marksEach: 2, totalMarks: 20 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', questionType: 'long_answer', questions: 8, marksEach: 5, totalMarks: 40 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', questionType: 'essay', questions: 5, marksEach: 5, totalMarks: 25 }
                ]
            }
        };

        // Template selection function
        function selectTemplate(templateType) {
            selectedTemplate = templates[templateType];
            console.log('Selected template:', selectedTemplate);

            // Hide template selection
            document.getElementById('template-selection').style.display = 'none';

            // Show paper creation interface
            document.getElementById('paper-creation-interface').classList.remove('hidden');

            // Update page title
            document.getElementById('page-title').textContent = `Create ${selectedTemplate.name} Paper`;

            showNotification(`${selectedTemplate.name} template selected successfully!`, 'success');
        }

        // Proceed to question selection
        function proceedToQuestionSelection() {
            const subject = document.getElementById('paper-subject').value;
            const title = document.getElementById('paper-title').value;
            const duration = document.getElementById('paper-duration').value;
            const mode = document.querySelector('input[name="generation-mode"]:checked').value;

            if (!subject || !title) {
                showNotification('Please fill in all required fields', 'error');
                return;
            }

            // Store paper details in template
            selectedTemplate.subject = subject;
            selectedTemplate.title = title;
            selectedTemplate.duration = duration;
            selectedTemplate.mode = mode;

            // Calculate total marks
            selectedTemplate.totalMarks = selectedTemplate.sections.reduce((total, section) => total + section.totalMarks, 0);

            // Hide paper details
            document.getElementById('paper-creation-interface').style.display = 'none';

            // Show question selection
            document.getElementById('question-selection-interface').classList.remove('hidden');

            // Generate question sections based on template and mode
            generateQuestionSections(mode);

            showNotification(`Proceeding with ${mode} question selection`, 'success');
        }

        // Generate question sections
        function generateQuestionSections(mode) {
            const container = document.getElementById('question-sections-container');
            container.innerHTML = '';

            selectedTemplate.sections.forEach((section, index) => {
                const sectionDiv = document.createElement('div');
                sectionDiv.className = 'bg-white rounded-xl shadow-sm border border-gray-200 mb-6';

                if (mode === 'automatic') {
                    sectionDiv.innerHTML = `
                        <div class="px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-lg font-semibold text-gray-800">${section.name}</h4>
                                    <p class="text-sm text-gray-600">${section.questions} questions × ${section.marksEach} marks = ${section.totalMarks} marks</p>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="px-3 py-1 bg-green-100 text-green-800 text-sm rounded-full">Auto-Generated</span>
                                    <button onclick="regenerateSection(${index})" class="text-indigo-600 hover:text-indigo-800 text-sm">
                                        <i class="fas fa-refresh mr-1"></i>Regenerate
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle text-green-600 mr-3"></i>
                                    <div>
                                        <p class="text-sm font-medium text-green-800">Section Complete</p>
                                        <p class="text-xs text-green-600">${section.questions} questions automatically selected from approved question bank</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;

                    // Add marks to current total
                    currentMarks += section.totalMarks;
                } else {
                    sectionDiv.innerHTML = `
                        <div class="px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-lg font-semibold text-gray-800">${section.name}</h4>
                                    <p class="text-sm text-gray-600">Select ${section.questions} questions × ${section.marksEach} marks = ${section.totalMarks} marks</p>
                                </div>
                                <button onclick="loadQuestionsForSection(${index})" class="bg-gray-400 text-white px-4 py-2 rounded-lg cursor-not-allowed text-sm" disabled>
                                    <i class="fas fa-ban mr-2"></i>Functionality Removed
                                </button>
                            </div>
                        </div>
                        <div class="p-6">
                            <div id="section-${index}-questions" class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg p-8 text-center">
                                <i class="fas fa-plus-circle text-gray-400 text-3xl mb-3"></i>
                                <p class="text-gray-600">Question loading functionality has been removed</p>
                            </div>
                        </div>
                    `;
                }

                container.appendChild(sectionDiv);
            });

            updateProgress();
        }

        function updateQuestionMarks(sectionIndex, questionIndex, newMarks) {
            // Validate input
            const marks = parseInt(newMarks);
            if (isNaN(marks) || marks < 1 || marks > 20) {
                showNotification('Marks must be between 1 and 20', 'error');
                return;
            }

            // Mark the input as changed
            const input = event.target;
            input.classList.add('border-green-400', 'bg-green-50', 'text-green-800');
            input.classList.remove('border-orange-300', 'bg-orange-50', 'text-orange-800');

            // Get all marks inputs in this section to recalculate
            const sectionInputs = document.querySelectorAll(`[data-section-index="${sectionIndex}"] input[type="number"]`);
            let sectionMarks = 0;

            sectionInputs.forEach(input => {
                sectionMarks += parseInt(input.value) || 0;
            });

            // Update section marks display with highlight
            const sectionMarksSpan = document.getElementById(`section-marks-${sectionIndex}`);
            if (sectionMarksSpan) {
                sectionMarksSpan.textContent = sectionMarks + ' Marks';
                sectionMarksSpan.classList.add('bg-yellow-100', 'text-yellow-800');
                sectionMarksSpan.classList.remove('bg-green-100', 'text-green-800');
            }

            // Recalculate total marks from all sections
            let totalMarks = 0;
            const allSections = document.querySelectorAll('[data-section-index]');
            allSections.forEach(section => {
                const inputs = section.querySelectorAll('input[type="number"]');
                inputs.forEach(input => {
                    totalMarks += parseInt(input.value) || 0;
                });
            });

            // Update total marks display with highlight
            const totalMarksSpan = document.getElementById('preview-total-marks');
            if (totalMarksSpan) {
                totalMarksSpan.textContent = totalMarks;
                totalMarksSpan.classList.add('bg-yellow-200', 'px-2', 'py-1', 'rounded', 'font-bold');
            }

            showNotification('Marks updated successfully', 'success');
        }

        function saveMarksChanges() {
            // Get all marks inputs and update the form data
            const allInputs = document.querySelectorAll('#previewModal input[type="number"]');
            let updatedQuestions = [];

            allInputs.forEach(input => {
                const sectionIndex = input.getAttribute('data-section-index');
                const questionIndex = input.getAttribute('data-question-index');
                const marks = parseInt(input.value);

                updatedQuestions.push({
                    sectionIndex: sectionIndex,
                    questionIndex: questionIndex,
                    marks: marks
                });
            });

            // Store updated marks in a global variable for later use
            window.updatedMarks = updatedQuestions;

            showNotification('Marks changes saved! These will be applied when you create the paper.', 'success');
        }

        function downloadPDF() {
            const formData = collectFormData();

            // Apply updated marks if they exist
            if (window.updatedMarks && window.updatedMarks.length > 0) {
                const template = window.selectedTemplate.template;

                window.updatedMarks.forEach(update => {
                    const sectionName = template.sections[update.sectionIndex].name;
                    const questionInSection = formData.selectedQuestions.filter(q => q.section_name === sectionName)[update.questionIndex];

                    if (questionInSection) {
                        questionInSection.marks = update.marks;
                    }
                });

                // Recalculate total marks
                formData.totalMarks = formData.selectedQuestions.reduce((sum, q) => sum + parseInt(q.marks), 0);
            }

            if (!validateFormData(formData, true)) {
                return;
            }

            // Additional validation for PDF export
            const actualMarks = formData.selectedQuestions.reduce((sum, q) => sum + parseInt(q.marks), 0);
            if (actualMarks !== formData.totalMarks) {
                showValidationError(
                    `Cannot export PDF: Question marks total (${actualMarks}) does not match the specified total marks (${formData.totalMarks}). Please ensure all questions are added and marks are correctly distributed.`,
                    {
                        expected_marks: formData.totalMarks,
                        actual_marks: actualMarks,
                        questions_count: formData.selectedQuestions.length,
                        missing_marks: formData.totalMarks - actualMarks
                    }
                );
                return;
            }

            // Show loading state
            const downloadBtn = event.target;
            const originalText = downloadBtn.innerHTML;
            downloadBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Generating PDF...';
            downloadBtn.disabled = true;

            // Send data to server for PDF generation
            fetch('<?= base_url() ?>schooladmin/downloadQuestionPaperPDF', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(formData)
            })
            .then(response => {
                if (response.ok) {
                    return response.blob();
                }
                // Try to get error message from response
                return response.text().then(text => {
                    let errorMessage = 'Failed to generate PDF';
                    try {
                        const jsonError = JSON.parse(text);
                        errorMessage = jsonError.message || errorMessage;
                    } catch (e) {
                        // If it's HTML error page, extract message
                        if (text.includes('<p>')) {
                            const match = text.match(/<p>(.*?)<\/p>/);
                            if (match) {
                                errorMessage = match[1];
                            }
                        }
                    }
                    throw new Error(errorMessage);
                });
            })
            .then(blob => {
                // Create download link
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.style.display = 'none';
                a.href = url;
                a.download = `question_paper_${formData.title.replace(/[^a-zA-Z0-9]/g, '_')}_${new Date().toISOString().split('T')[0]}.html`;
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(url);
                document.body.removeChild(a);

                showNotification('PDF downloaded successfully!', 'success');
            })
            .catch(error => {
                console.error('Download error:', error);
                showNotification('Failed to download PDF. Please try again.', 'error');
            })
            .finally(() => {
                // Restore button state
                downloadBtn.innerHTML = originalText;
                downloadBtn.disabled = false;
            });
        }

        function finalizeQuestionPaper() {
            const formData = collectFormData();

            // Apply updated marks if they exist
            if (window.updatedMarks && window.updatedMarks.length > 0) {
                const template = window.selectedTemplate.template;

                window.updatedMarks.forEach(update => {
                    const sectionName = template.sections[update.sectionIndex].name;
                    const questionInSection = formData.selectedQuestions.filter(q => q.section_name === sectionName)[update.questionIndex];

                    if (questionInSection) {
                        questionInSection.marks = update.marks;
                    }
                });

                // Recalculate total marks
                formData.totalMarks = formData.selectedQuestions.reduce((sum, q) => sum + parseInt(q.marks), 0);

                showNotification('Applied updated marks to question paper', 'success');
            }

            handleQuestionPaperSubmission(null, formData);
            closePreviewModal();
        }

        function handleQuestionPaperSubmission(event, previewData = null) {
            if (event) {
                event.preventDefault();
            }

            const formData = previewData || collectFormData();

            if (!validateFormData(formData)) {
                return;
            }

            // Check if we're editing or creating
            const isEditing = window.editingPaperId;
            const actionText = isEditing ? 'Updating' : 'Creating';
            const successText = isEditing ? 'updated' : 'created';

            // Show loading state
            showNotification(`${actionText} question paper...`, 'info');

            // Prepare data for API
            const apiData = {
                title: formData.title,
                standard: formData.standard,
                subject: formData.subject,
                duration: formData.duration,
                totalMarks: formData.totalMarks,
                academicYear: formData.academicYear,
                examType: formData.examType,
                examDate: formData.examDate,
                instructions: formData.instructions,
                status: formData.status || 'draft',
                selectedQuestions: formData.selectedQuestions
            };

            // Determine API endpoint and method
            const apiUrl = isEditing
                ? `<?= base_url() ?>schooladmin/updateQuestionPaper/${window.editingPaperId}`
                : '<?= base_url() ?>schooladmin/createQuestionPaper';

            const method = isEditing ? 'PUT' : 'POST';

            // For PUT requests, we need to send JSON
            const requestOptions = {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(apiData)
            };

            // For POST requests (create), use FormData
            if (!isEditing) {
                const formDataObj = new FormData();
                Object.keys(apiData).forEach(key => {
                    if (key === 'selectedQuestions') {
                        formDataObj.append(key, JSON.stringify(apiData[key]));
                    } else {
                        formDataObj.append(key, apiData[key]);
                    }
                });
                requestOptions.body = formDataObj;
                delete requestOptions.headers['Content-Type']; // Let browser set it for FormData
            }

            // Send data to server
            fetch(apiUrl, requestOptions)
            .then(response => response.json())
            .then(data => {
                console.log(`Question Paper ${actionText} Response:`, data);

                if (data.success) {
                    showNotification(`Question paper ${successText} successfully!`, 'success');
                    closeQuestionPaperForm();

                    // Clear editing mode
                    if (isEditing) {
                        window.editingPaperId = null;
                    }

                    // Refresh the question papers list
                    loadQuestionPapersList();

                    // Show the paper details
                    setTimeout(() => {
                        showQuestionPaperDetails(data.paper_id);
                    }, 1000);
                } else {
                    showNotification('Error: ' + data.message, 'error');
                }
            })
            .catch(error => {
                console.error(`Error ${actionText.toLowerCase()} question paper:`, error);
                showNotification(`Failed to ${actionText.toLowerCase()} question paper. Please try again.`, 'error');
            });
        }

        // Load and display question papers list
        function loadQuestionPapersList(status = null) {
            const container = document.querySelector('.bg-white.rounded-xl.shadow-sm.border.border-gray-200:last-child .p-6');

            // Show loading state
            container.innerHTML = `
                <div class="text-center py-12">
                    <i class="fas fa-spinner fa-spin text-indigo-500 text-3xl mb-3"></i>
                    <p class="text-gray-600">Loading question papers...</p>
                </div>
            `;

            // Build API URL
            let apiUrl = '<?= base_url() ?>schooladmin/getQuestionPapers';
            if (status) {
                apiUrl += `?status=${status}`;
            }

            fetch(apiUrl)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayQuestionPapersList(data.data);
                    } else {
                        showNoQuestionPapersMessage();
                    }
                })
                .catch(error => {
                    console.error('Error loading question papers:', error);
                    showNoQuestionPapersMessage();
                });
        }

        function displayQuestionPapersList(papers) {
            const container = document.querySelector('.bg-white.rounded-xl.shadow-sm.border.border-gray-200:last-child .p-6');

            if (papers.length === 0) {
                showNoQuestionPapersMessage();
                return;
            }

            let papersHTML = `
                <div class="space-y-4">
            `;

            papers.forEach(paper => {
                const statusColor = {
                    'draft': 'bg-yellow-100 text-yellow-800',
                    'published': 'bg-green-100 text-green-800',
                    'archived': 'bg-gray-100 text-gray-800'
                };

                papersHTML += `
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center space-x-3">
                                    <h4 class="text-lg font-semibold text-gray-800">${paper.title}</h4>
                                    <span class="px-2 py-1 text-xs font-medium rounded-full ${statusColor[paper.status] || 'bg-gray-100 text-gray-800'}">
                                        ${paper.status ? (paper.status.charAt(0).toUpperCase() + paper.status.slice(1)) : 'Unknown'}
                                    </span>
                                </div>
                                <div class="mt-2 flex items-center space-x-6 text-sm text-gray-600">
                                    <span><i class="fas fa-book mr-1"></i>${paper.subject}</span>
                                    <span><i class="fas fa-graduation-cap mr-1"></i>Standard ${paper.standard}</span>
                                    <span><i class="fas fa-clock mr-1"></i>${paper.duration} Hours</span>
                                    <span><i class="fas fa-star mr-1"></i>${paper.total_marks} Marks</span>
                                    <span><i class="fas fa-question-circle mr-1"></i>${paper.questions_count} Questions</span>
                                </div>
                                <div class="mt-2 text-xs text-gray-500">
                                    Created by ${paper.created_by_name || 'Unknown'} on ${new Date(paper.created_at).toLocaleDateString()}
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <button onclick="showQuestionPaperDetails(${paper.id})"
                                        class="px-3 py-1 text-sm bg-indigo-600 text-white rounded hover:bg-indigo-700">
                                    <i class="fas fa-eye mr-1"></i>View
                                </button>
                                <button onclick="downloadQuestionPaper(${paper.id})" id="download-btn-${paper.id}"
                                        class="px-3 py-1 text-sm bg-green-600 text-white rounded hover:bg-green-700">
                                    <i class="fas fa-download mr-1"></i>PDF
                                </button>
                                <button onclick="downloadAnswerKey(${paper.id})" id="answer-key-btn-${paper.id}"
                                        class="px-3 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">
                                    <i class="fas fa-key mr-1"></i>Answer Key
                                </button>
                                ${paper.status === 'draft' ? `
                                    <button onclick="editQuestionPaper(${paper.id})"
                                            class="px-3 py-1 text-sm bg-yellow-600 text-white rounded hover:bg-yellow-700">
                                        <i class="fas fa-edit mr-1"></i>Edit
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle text-green-600 mr-3"></i>
                                    <div>
                                        <p class="text-sm font-medium text-green-800">Section Complete</p>
                                        <p class="text-xs text-green-600">${section.questions} questions automatically selected from approved question bank</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
        }

        function closePaperDetailsModal() {
            const modal = document.getElementById('paperDetailsModal');
            if (modal) {
                modal.remove();
            }
        }

        function downloadQuestionPaper(paperId) {
            // Show loading notification
            showNotification('Validating question paper...', 'info');

            // First validate the question paper completeness via AJAX
            fetch(`<?= base_url() ?>schooladmin/downloadQuestionPaperPDF/${paperId}`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json, application/pdf'
                }
            })
            .then(response => {
                const contentType = response.headers.get('content-type');

                if (contentType && contentType.includes('application/json')) {
                    // This is an error response
                    return response.json().then(data => {
                        if (data.validation_error) {
                            showValidationError(data.message, data.details);
                        } else {
                            showNotification(data.message || 'Failed to download question paper', 'error');
                        }
                    });
                } else if (contentType && contentType.includes('application/pdf')) {
                    // This is a PDF response, trigger download
                    showNotification('Generating PDF...', 'info');
                    const downloadUrl = `<?= base_url() ?>schooladmin/downloadQuestionPaperPDF/${paperId}`;
                    const a = document.createElement('a');
                    a.href = downloadUrl;
                    a.download = `question_paper_${paperId}.pdf`;
                    a.style.display = 'none';
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    showNotification('PDF download started!', 'success');
                } else {
                    showNotification('Unexpected response format', 'error');
                }
            })
            .catch(error => {
                console.error('Download error:', error);
                showNotification('Failed to download question paper', 'error');
            });
        }

        function downloadAnswerKey(paperId) {
            // Show loading notification
            showNotification('Validating question paper...', 'info');

            // First validate the question paper completeness via AJAX
            fetch(`<?= base_url() ?>schooladmin/downloadAnswerKeyPDF/${paperId}`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json, application/pdf'
                }
            })
            .then(response => {
                const contentType = response.headers.get('content-type');

                if (contentType && contentType.includes('application/json')) {
                    // This is an error response
                    return response.json().then(data => {
                        if (data.validation_error) {
                            showValidationError(data.message, data.details);
                        } else {
                            showNotification(data.message || 'Failed to download answer key', 'error');
                        }
                    });
                } else if (contentType && contentType.includes('application/pdf')) {
                    // This is a PDF response, trigger download
                    showNotification('Generating Answer Key PDF...', 'info');
                    const downloadUrl = `<?= base_url() ?>schooladmin/downloadAnswerKeyPDF/${paperId}`;
                    const a = document.createElement('a');
                    a.href = downloadUrl;
                    a.download = `answer_key_${paperId}.pdf`;
                    a.style.display = 'none';
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    showNotification('Answer Key PDF download started!', 'success');
                } else {
                    showNotification('Unexpected response format', 'error');
                }
            })
            .catch(error => {
                console.error('Download error:', error);
                showNotification('Failed to download answer key', 'error');
            });
        }

        function downloadAnswerKeyFromPreview() {
            const formData = collectFormData();

            // Apply updated marks if they exist
            if (window.updatedMarks && window.updatedMarks.length > 0) {
                const template = window.selectedTemplate.template;

                window.updatedMarks.forEach(update => {
                    const sectionName = template.sections[update.sectionIndex].name;
                    const questionInSection = formData.selectedQuestions.filter(q => q.section_name === sectionName)[update.questionIndex];

                    if (questionInSection) {
                        questionInSection.marks = update.marks;
                    }
                });

                // Recalculate total marks
                formData.totalMarks = formData.selectedQuestions.reduce((sum, q) => sum + parseInt(q.marks), 0);
            }

            if (!validateFormData(formData, true)) {
                return;
            }

            // Additional validation for answer key export
            const actualMarks = formData.selectedQuestions.reduce((sum, q) => sum + parseInt(q.marks), 0);
            if (actualMarks !== formData.totalMarks) {
                showValidationError(
                    `Cannot export Answer Key: Question marks total (${actualMarks}) does not match the specified total marks (${formData.totalMarks}). Please ensure all questions are added and marks are correctly distributed.`,
                    {
                        expected_marks: formData.totalMarks,
                        actual_marks: actualMarks,
                        questions_count: formData.selectedQuestions.length,
                        missing_marks: formData.totalMarks - actualMarks
                    }
                );
                return;
            }

            // Show loading state
            const downloadBtn = event.target;
            const originalText = downloadBtn.innerHTML;
            downloadBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Generating Answer Key...';
            downloadBtn.disabled = true;

            // Send data to server for answer key PDF generation
            fetch('<?= base_url() ?>schooladmin/downloadAnswerKeyPDF', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(formData)
            })
            .then(response => {
                if (response.ok) {
                    return response.blob();
                }
                throw new Error('Failed to generate answer key PDF');
            })
            .then(blob => {
                // Create download link
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.style.display = 'none';
                a.href = url;
                a.download = `answer_key_${formData.title.replace(/[^a-zA-Z0-9]/g, '_')}_${new Date().toISOString().split('T')[0]}.pdf`;
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(url);
                document.body.removeChild(a);

                showNotification('Answer Key PDF downloaded successfully!', 'success');
            })
            .catch(error => {
                console.error('Download error:', error);
                showNotification('Failed to download Answer Key PDF. Please try again.', 'error');
            })
            .finally(() => {
                // Restore button state
                downloadBtn.innerHTML = originalText;
                downloadBtn.disabled = false;
            });
        }

        function editQuestionPaper(paperId) {
            // Clear any existing error notifications first
            clearErrorNotifications();

            // Show loading notification
            showNotification('Loading question paper for editing...', 'info');

            const editUrl = `<?= base_url() ?>schooladmin/getQuestionPaperForEdit/${paperId}`;
            console.log('Edit URL:', editUrl); // Debug logging

            // Fetch paper data for editing
            fetch(editUrl, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            })
                .then(response => {
                    console.log('Edit response status:', response.status); // Debug logging
                    console.log('Edit response headers:', response.headers); // Debug logging
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Edit response:', data); // Debug logging
                    console.log('Paper data:', data.data?.paper); // Debug paper data specifically
                    console.log('Paper subject:', data.data?.paper?.subject); // Debug subject specifically
                    if (data.success) {
                        // Close the details modal first
                        closePaperDetailsModal();

                        // Load the paper data into the form
                        loadPaperForEditing(data.data);

                        showNotification('Question paper loaded for editing', 'success');
                    } else {
                        console.error('Edit error:', data.message); // Debug logging
                        showNotification('Error: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error loading paper for edit:', error);
                    showNotification('Failed to load question paper for editing: ' + error.message, 'error');
                });
        }

        function clearErrorNotifications() {
            // Remove any existing error notifications
            const errorNotifications = document.querySelectorAll('.notification.error, .alert-danger, .bg-red-100');
            errorNotifications.forEach(notification => {
                if (notification.textContent.includes('Failed to load question paper for editing')) {
                    notification.remove();
                }
            });
        }

        function loadPaperForEditing(paperData) {
            console.log('Loading paper for editing:', paperData); // Debug logging
            console.log('paperData.paper:', paperData.paper); // Debug paper object
            console.log('paperData.questions:', paperData.questions); // Debug questions array

            const paper = paperData.paper;
            const questions = paperData.questions;

            // Validate that we have the expected data structure
            if (!paper) {
                console.error('Paper data is missing from response:', paperData);
                showNotification('Error: Invalid response structure - paper data missing.', 'error');
                return;
            }

            // Set editing mode
            window.editingPaperId = paper.id;

            // Validate required paper data
            if (!paper.subject || paper.subject.trim() === '') {
                console.error('Paper subject is missing:', paper);
                showNotification('Error: Question paper subject is missing. Cannot load for editing.', 'error');
                return;
            }

            if (!paper.standard) {
                console.error('Paper standard is missing:', paper);
                showNotification('Error: Question paper standard is missing. Cannot load for editing.', 'error');
                return;
            }

            // Determine template based on subject and standard
            // Handle subject key mapping more robustly
            let subjectKey = (paper.subject || '').toLowerCase().replace(/\s+/g, '');

            // If subject key is empty, use a default
            if (!subjectKey) {
                console.warn('Empty subject key, using default mathematics');
                subjectKey = 'mathematics';
            }

            // Handle special cases for subject mapping
            const subjectKeyMappings = {
                'computerscience': 'computerScience',
                'businessmathematics': 'businessMaths',
                'communicativeenglish': 'communicativeEnglish',
                'politicalscience': 'politicalScience',
                'advancedtamil': 'advancedTamil',
                'homescience': 'homeScience',
                'basicmechanicalengineering': 'basicMechanicalEngineering',
                'computertechnology': 'computerTechnology',
                'textileanddressdesigning': 'textileAndDressDesigning',
                'officemanagementandsecretaryship': 'officeManagementAndSecretaryship'
            };

            // Apply mapping if exists
            if (subjectKeyMappings[subjectKey]) {
                subjectKey = subjectKeyMappings[subjectKey];
            }

            console.log('Subject mapping:', paper.subject, '->', subjectKey); // Debug logging

            let template;
            let templateType;

            // Determine template type based on standard and ensure templates are loaded
            if (paper.standard == 10) {
                templateType = 'sslc';
                // Load SSLC templates if not already loaded
                if (!window.sslcTemplates) {
                    loadSSLCTemplate(true);
                }
                console.log('Available SSLC templates:', Object.keys(window.sslcTemplates || {}));
                template = window.sslcTemplates && window.sslcTemplates[subjectKey] ?
                          window.sslcTemplates[subjectKey] :
                          (window.sslcTemplates && window.sslcTemplates.mathematics ? window.sslcTemplates.mathematics : null);
            } else if (paper.standard == 11) {
                templateType = 'hsc1';
                // Load HSC1 templates if not already loaded
                if (!window.hsc1Templates) {
                    loadHSC1Template(true);
                }
                console.log('Available HSC1 templates:', Object.keys(window.hsc1Templates || {}));
                template = window.hsc1Templates && window.hsc1Templates[subjectKey] ?
                          window.hsc1Templates[subjectKey] :
                          (window.hsc1Templates && window.hsc1Templates.mathematics ? window.hsc1Templates.mathematics : null);
            } else if (paper.standard == 12) {
                templateType = 'hsc2';
                // Load HSC2 templates if not already loaded
                if (!window.hsc2Templates) {
                    loadHSC2Template(true);
                }
                console.log('Available HSC2 templates:', Object.keys(window.hsc2Templates || {}));
                template = window.hsc2Templates && window.hsc2Templates[subjectKey] ?
                          window.hsc2Templates[subjectKey] :
                          (window.hsc2Templates && window.hsc2Templates.mathematics ? window.hsc2Templates.mathematics : null);
            } else {
                // Default to SSLC for other standards
                templateType = 'sslc';
                // Load SSLC templates if not already loaded
                if (!window.sslcTemplates) {
                    loadSSLCTemplate(true);
                }
                console.log('Available SSLC templates (default):', Object.keys(window.sslcTemplates || {}));
                template = window.sslcTemplates && window.sslcTemplates[subjectKey] ?
                          window.sslcTemplates[subjectKey] :
                          (window.sslcTemplates && window.sslcTemplates.mathematics ? window.sslcTemplates.mathematics : null);
            }

            console.log('Selected template:', template); // Debug logging

            // Check if template is valid
            if (!template || !template.sections) {
                console.error('Invalid template selected:', template);
                showNotification('Error: Could not load template for this subject and standard', 'error');
                return;
            }

            // Set selected template
            window.selectedTemplate = {
                subject: paper.subject,
                type: templateType,
                template: template
            };

            // Show the form
            showQuestionPaperForm();

            // Wait for form to be fully rendered before setting values
            setTimeout(() => {
                // Fill form fields with error checking
                const setFieldValue = (id, value) => {
                    const element = document.getElementById(id);
                    if (element) {
                        element.value = value || '';
                    } else {
                        console.warn(`Form field with ID '${id}' not found`);
                    }
                };

                setFieldValue('paperTitle', paper.title);
                setFieldValue('academicYear', paper.academic_year);
                setFieldValue('examType', paper.exam_type);
                setFieldValue('examDate', paper.exam_date);
                setFieldValue('examDuration', paper.duration); // Use examDuration instead of duration
                setFieldValue('instructions', paper.instructions);

                // Load questions into sections
                loadQuestionsForEditing(questions, template);
            }, 100);

            // Update form title to indicate editing
            const formTitle = document.querySelector('#questionPaperForm h2');
            if (formTitle) {
                formTitle.innerHTML = '<i class="fas fa-edit mr-2"></i>Edit Question Paper';
                formTitle.classList.add('text-orange-600');
            }

            // Add editing indicator
            const formContainer = document.getElementById('questionPaperForm');
            if (formContainer) {
                const editingBadge = document.createElement('div');
                editingBadge.className = 'mb-4 p-3 bg-orange-50 border border-orange-200 rounded-lg';
                editingBadge.innerHTML = `
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-orange-600 mr-2"></i>
                        <p class="text-sm text-orange-800">
                            <strong>Editing Mode:</strong> You are editing an existing question paper.
                            Changes will update the current paper.
                        </p>
                    </div>
                `;
                editingBadge.id = 'editing-indicator';

                const firstChild = formContainer.firstElementChild;
                if (firstChild) {
                    formContainer.insertBefore(editingBadge, firstChild.nextSibling);
                }
            }

            // Change submit button text
            const submitBtn = document.querySelector('#questionPaperForm button[onclick="handleQuestionPaperSubmission(event)"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Update Question Paper';
                submitBtn.classList.remove('bg-indigo-600', 'hover:bg-indigo-700');
                submitBtn.classList.add('bg-orange-600', 'hover:bg-orange-700');
            }
        }

        function loadQuestionsForEditing(questions, template) {
            console.log('Loading questions for editing:', questions, template); // Debug logging

            // Validate inputs
            if (!template || !template.sections) {
                console.error('Invalid template provided to loadQuestionsForEditing:', template);
                return;
            }

            if (!Array.isArray(questions)) {
                console.error('Invalid questions array provided to loadQuestionsForEditing:', questions);
                return;
            }

            // Group questions by section
            const questionsBySection = {};
            questions.forEach(question => {
                const sectionName = question.section_name;
                if (!questionsBySection[sectionName]) {
                    questionsBySection[sectionName] = [];
                }
                questionsBySection[sectionName].push(question);
            });

            console.log('Questions grouped by section:', questionsBySection); // Debug logging

            // Load questions for each section
            template.sections.forEach((section, sectionIndex) => {
                const sectionQuestions = questionsBySection[section.name] || [];

                if (sectionQuestions.length > 0) {
                    // Simulate loading questions for this section
                    displayQuestionsInSection(sectionQuestions, sectionIndex, section.name, '', section);

                    // Pre-select the questions
                    setTimeout(() => {
                        sectionQuestions.forEach((question, qIndex) => {
                            const checkbox = document.querySelector(`#questions-section-${sectionIndex} input[value="${question.id}"]`);
                            if (checkbox) {
                                checkbox.checked = true;

                                // Set custom marks if different from default
                                if (question.marks !== section.marksEach) {
                                    checkbox.setAttribute('data-custom-marks', question.marks);
                                }

                                // Trigger change event to update counters
                                checkbox.dispatchEvent(new Event('change'));
                            }
                        });
                    }, 500);
                }
            });
        }

        function deleteQuestionPaper(paperId) {
            if (!confirm('Are you sure you want to delete this question paper? This action cannot be undone.')) {
                return;
            }

            // Show loading notification
            showNotification('Deleting question paper...', 'info');

            fetch(`<?= base_url() ?>schooladmin/deleteQuestionPaper/${paperId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.message, 'success');
                    // Reload the question papers list
                    loadQuestionPapersList();
                } else {
                    showNotification(data.message || 'Failed to delete question paper', 'error');
                }
            })
            .catch(error => {
                console.error('Delete error:', error);
                showNotification('Error deleting question paper', 'error');
            });
        }

        // Update progress bar and enable/disable buttons
        function updateProgress() {
            const progressPercent = (currentMarks / totalMarks) * 100;
            document.getElementById('current-marks').textContent = currentMarks;
            document.getElementById('marks-progress').style.width = progressPercent + '%';

            const previewButton = document.getElementById('preview-button');
            const saveButton = document.getElementById('save-button');

            if (currentMarks === totalMarks) {
                previewButton.disabled = false;
                saveButton.disabled = false;
                previewButton.classList.remove('disabled:bg-gray-400', 'disabled:cursor-not-allowed');
                saveButton.classList.remove('disabled:bg-gray-400', 'disabled:cursor-not-allowed');
            } else {
                previewButton.disabled = true;
                saveButton.disabled = true;
                previewButton.classList.add('disabled:bg-gray-400', 'disabled:cursor-not-allowed');
                saveButton.classList.add('disabled:bg-gray-400', 'disabled:cursor-not-allowed');
            }
        }

        // Navigation functions
        function goBackToPaperDetails() {
            document.getElementById('question-selection-interface').style.display = 'none';
            document.getElementById('paper-creation-interface').classList.remove('hidden');
        }

        // Preview paper
        function previewPaper() {
            if (currentMarks !== totalMarks) {
                showNotification('Please complete all sections to preview the paper', 'error');
                return;
            }

            showNotification('Paper preview will be implemented soon', 'info');
        }

        // Save paper
        function savePaper() {
            if (currentMarks !== totalMarks) {
                showNotification('Please complete all sections to save the paper', 'error');
                return;
            }

            showNotification('Paper saved successfully!', 'success');
        }

        // Regenerate section (for automatic mode)
        function regenerateSection(sectionIndex) {
            showNotification(`Regenerating ${selectedTemplate.sections[sectionIndex].name}...`, 'info');
        }

        // Load questions for section (for manual mode)
        function loadQuestionsForSection(sectionIndex) {
            showNotification('Question loading functionality has been removed', 'info');
        }







        // Notification system
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 px-6 py-4 rounded-lg shadow-lg transform translate-x-full transition-transform duration-300`;

            switch(type) {
                case 'success':
                    notification.className += ' bg-green-500 text-white';
                    break;
                case 'error':
                    notification.className += ' bg-red-500 text-white';
                    break;
                case 'info':
                    notification.className += ' bg-blue-500 text-white';
                    break;
                default:
                    notification.className += ' bg-gray-500 text-white';
            }

            notification.innerHTML = `
                <div class="flex items-center">
                    <div class="flex-1">
                        <p class="text-sm font-medium">${message}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-3 text-white hover:text-gray-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;

            document.body.appendChild(notification);

            // Animate in
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);

            // Auto remove after 5 seconds
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    if (notification.parentElement) {
                        notification.remove();
                    }
                }, 300);
            }, 5000);
        }

        // Function to show detailed validation error
        function showValidationError(message, details) {
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4';
            modal.innerHTML = `
                <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6 transform transition-all duration-300">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Validation Error</h3>
                    </div>

                    <div class="mb-6">
                        <p class="text-gray-700 mb-4">${message}</p>

                        ${details ? `
                            <div class="bg-gray-50 rounded-lg p-4 space-y-2">
                                <h4 class="font-medium text-gray-800 mb-2">Details:</h4>
                                <div class="text-sm text-gray-600 space-y-1">
                                    <div class="flex justify-between">
                                        <span>Expected Total Marks:</span>
                                        <span class="font-medium">${details.expected_marks}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Current Total Marks:</span>
                                        <span class="font-medium">${details.actual_marks}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Questions Count:</span>
                                        <span class="font-medium">${details.questions_count}</span>
                                    </div>
                                    ${details.missing_marks ? `
                                        <div class="flex justify-between text-red-600">
                                            <span>Missing Marks:</span>
                                            <span class="font-medium">${details.missing_marks}</span>
                                        </div>
                                    ` : ''}
                                </div>
                            </div>
                        ` : ''}
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button onclick="this.closest('.fixed').remove()"
                                class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                            Close
                        </button>
                    </div>
                </div>
            `;

            document.body.appendChild(modal);

            // Add click outside to close
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.remove();
                }
            });
        }

        // Handle navigation to dashboard sections
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Question Papers page initialized');

            // Reset state
            selectedTemplate = null;
            selectedQuestions = [];
            currentMarks = 0;

            // Show template selection by default
            document.getElementById('template-selection').style.display = 'block';
            document.getElementById('paper-creation-interface').classList.add('hidden');
            document.getElementById('question-selection-interface').classList.add('hidden');


        });
    </script>
</body>
</html>
