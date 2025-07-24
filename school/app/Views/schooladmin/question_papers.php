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
                    { name: 'Part I - Multiple Choice', type: 'multiple_choice', questionType: 'multiple_choice', questions: 20, marksEach: 1, totalMarks: 20 },
                    { name: 'Part II - Short Answer', type: 'short_answer', questionType: 'short_answer', questions: 16, marksEach: 2, totalMarks: 32 },
                    { name: 'Part III - Long Answer', type: 'long_answer', questionType: 'long_answer', questions: 8, marksEach: 3, totalMarks: 24 },
                    { name: 'Part IV - Essay Type', type: 'essay', questionType: 'essay', questions: 3, marksEach: 8, totalMarks: 24 }
                ]
            },
            hsc2: {
                name: 'HSC2 (Class 12)',
                type: 'hsc2',
                standard: 12,
                sections: [
                    { name: 'Part I - Multiple Choice', type: 'multiple_choice', questionType: 'multiple_choice', questions: 20, marksEach: 1, totalMarks: 20 },
                    { name: 'Part II - Short Answer', type: 'short_answer', questionType: 'short_answer', questions: 16, marksEach: 2, totalMarks: 32 },
                    { name: 'Part III - Long Answer', type: 'long_answer', questionType: 'long_answer', questions: 8, marksEach: 3, totalMarks: 24 },
                    { name: 'Part IV - Essay Type', type: 'essay', questionType: 'essay', questions: 3, marksEach: 8, totalMarks: 24 }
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

        // Create final question paper
        function createQuestionPaper() {
            showNotification('Question paper creation functionality has been removed', 'info');
        }



        // Initialize page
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
